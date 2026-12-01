<?php
namespace PATSCH9FS;

defined( 'ABSPATH' ) || exit;

final class Sources {
	public static function search_bls( string $query ): array {
		$index = json_decode( file_get_contents( PATSCH9FS_PATH . 'data/bls/index.json' ), true );
		$query = strtolower( remove_accents( $query ) );
		$words = preg_split( '/\s+/', $query, -1, PREG_SPLIT_NO_EMPTY );
		$out = array();
		foreach ( $index as $id => $name ) {
			$haystack = strtolower( remove_accents( $id . ' ' . $name ) );
			if ( ! array_filter( $words, static fn( $word ) => false === strpos( $haystack, $word ) ) ) {
				$out[] = array( 'id' => $id, 'name' => $name );
				if ( count( $out ) >= 30 ) {
					break;
				}
			}
		}
		return $out;
	}

	public static function bls( string $id ): array {
		if ( ! preg_match( '/^[A-Z][A-Z0-9]{6}$/D', $id ) ) {
			throw new \InvalidArgumentException( esc_html__( 'Invalid BLS code.', 'patsch9-foodsettings' ) );
		}
		$path = PATSCH9FS_PATH . 'data/bls/' . $id[0] . '.json';
		$data = is_file( $path ) ? json_decode( file_get_contents( $path ), true ) : array();
		if ( ! isset( $data[ $id ] ) ) {
			throw new \InvalidArgumentException( esc_html__( 'BLS record not found.', 'patsch9-foodsettings' ) );
		}
		$record = $data[ $id ];
		$warning = __( 'BLS average values. Check the ingredient and its raw/cooked state. Supply verified ingredient and allergen information separately.', 'patsch9-foodsettings' );
		foreach ( array( 'saturates' => 'fat', 'sugars' => 'carbs' ) as $child => $parent ) {
			if ( isset( $record['nutrients'][ $child ], $record['nutrients'][ $parent ] ) && $record['nutrients'][ $child ] > $record['nutrients'][ $parent ] + .000001 ) {
				$labels = ProductData::labels();
				/* translators: 1: nutrient label, 2: amount, 3: total nutrient label, 4: total amount. */
				$warning .= sprintf( __( ' Affected: %1$s (%2$s g) exceeds %3$s (%4$s g).', 'patsch9-foodsettings' ), $labels[ $child ], $record['nutrients'][ $child ], $labels[ $parent ], $record['nutrients'][ $parent ] );
				$warning .= __( ' This source contains inconsistent component/total values. Correct them using verified manufacturer data or choose another source before saving.', 'patsch9-foodsettings' );
			}
		}
		return array(
			'name' => $record['name'], 'basis' => 'g', 'nutrients' => $record['nutrients'],
			'declaration' => '', 'allergens' => array(), 'traces' => '',
			'source' => array( 'provider' => 'bls', 'id' => $id, 'version' => '4.0', 'name' => $record['name'], 'license' => 'CC BY 4.0', 'retrieved' => gmdate( 'c' ) ),
			'warning' => $warning,
		);
	}

	public static function off( string $barcode ): array {
		if ( ! preg_match( '/^\d{8,14}$/D', $barcode ) ) {
			throw new \InvalidArgumentException( esc_html__( 'The barcode must contain 8 to 14 digits.', 'patsch9-foodsettings' ) );
		}
		if ( 'yes' !== get_option( 'patsch9fs_off_enabled', 'no' ) ) {
			throw new \RuntimeException( esc_html__( 'Enable Open Food Facts under WooCommerce > Food information first.', 'patsch9-foodsettings' ) );
		}
		$cached = get_transient( 'patsch9fs_off_' . $barcode );
		if ( is_array( $cached ) ) {
			return $cached;
		}
		// Atomic per-site lock spaces requests by 5 seconds (<=12/minute).
		if ( ! add_option( 'patsch9fs_off_lock', time(), '', false ) ) {
			global $wpdb;
			// An atomic compare-and-swap is required; separate get_option()/update_option() calls race.
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery
			$acquired = $wpdb->query( $wpdb->prepare(
				"UPDATE {$wpdb->options} SET option_value = %s WHERE option_name = %s AND CAST(option_value AS UNSIGNED) <= %d",
				(string) time(), 'patsch9fs_off_lock', time() - 5
			) );
			if ( 1 !== $acquired ) {
				throw new \RuntimeException( esc_html__( 'Please wait five seconds before the next barcode request.', 'patsch9-foodsettings' ) );
			}
			wp_cache_delete( 'patsch9fs_off_lock', 'options' );
		}
		$fields = 'code,product_name,product_name_de,brands,ingredients_text_de,ingredients_text,ingredients_text_with_allergens_de,allergens_tags,traces_tags,nutrition,nutriments,nutrition_data_per,nutriscore,nutriscore_grade,nutriscore_version,last_modified_t,product_quantity_unit';
		$url = 'https://world.openfoodfacts.org/api/v3.6/product/' . $barcode . '.json?lc=de&fields=' . rawurlencode( $fields );
		$response = wp_safe_remote_get( $url, array(
			'timeout' => 12, 'redirection' => 0, 'limit_response_size' => 512000,
			'user-agent' => 'Patsch9FoodSettings/' . PATSCH9FS_VERSION . ' (https://github.com/patsch9/patsch9-foodsettings)',
		) );
		if ( is_wp_error( $response ) ) {
			throw new \RuntimeException( esc_html__( 'Open Food Facts is currently unavailable.', 'patsch9-foodsettings' ) );
		}
		$status = wp_remote_retrieve_response_code( $response );
		if ( 429 === $status || $status >= 500 ) {
			update_option( 'patsch9fs_off_lock', time() + 60, false );
			throw new \RuntimeException( esc_html__( 'Open Food Facts is rate limiting requests or is busy. Please try again later.', 'patsch9-foodsettings' ) );
		}
		$body = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( 200 !== $status || empty( $body['product'] ) || ! is_array( $body['product'] ) ) {
			throw new \RuntimeException( esc_html__( 'No matching food product was found on Open Food Facts.', 'patsch9-foodsettings' ) );
		}
		$record = self::normalize_off( $body['product'], $barcode );
		set_transient( 'patsch9fs_off_' . $barcode, $record, DAY_IN_SECONDS );
		return $record;
	}

	private static function first_nonempty_text( array $values, string $fallback = '' ): string {
		foreach ( $values as $value ) {
			if ( is_string( $value ) && '' !== trim( $value ) ) {
				return $value;
			}
		}
		return $fallback;
	}

	/** Current v3 nutrition schema, with explicit support for the legacy per-100 fields. */
	public static function normalize_off( array $p, string $barcode ): array {
		$map = array( 'energy_kj' => 'energy-kj', 'energy_kcal' => 'energy-kcal', 'fat' => 'fat', 'saturates' => 'saturated-fat', 'carbs' => 'carbohydrates', 'sugars' => 'sugars', 'fibre' => 'fiber', 'protein' => 'proteins', 'salt' => 'salt' );
		$n = array_fill_keys( Nutrition::KEYS, null );
		$set = $p['nutrition']['aggregated_set'] ?? null;
		$basis = 'g';
		if ( is_array( $set ) ) {
			if ( 'as_sold' !== ( $set['preparation'] ?? '' ) || ! in_array( $set['per'] ?? '', array( '100g', '100ml' ), true ) ) {
				throw new \RuntimeException( esc_html__( 'OFF data is not provided per 100 g/ml as sold. Enter verified manufacturer values manually.', 'patsch9-foodsettings' ) );
			}
			$basis = '100ml' === $set['per'] ? 'ml' : 'g';
			foreach ( $map as $key => $off_key ) {
				$entry = $set['nutrients'][ $off_key ] ?? array();
				if ( empty( $entry ) || ! empty( $entry['modifier'] ) ) {
					continue;
				}
				$unit = strtolower( $entry['unit'] ?? '' );
				$expected = 'energy_kj' === $key ? 'kj' : ( 'energy_kcal' === $key ? 'kcal' : 'g' );
				$factor = 'mg' === $unit && 'g' === $expected ? .001 : 1;
				if ( $unit !== $expected && .001 !== $factor ) {
					continue;
				}
				$value = Nutrition::number( $entry['value'] ?? null, 100000 );
				$n[ $key ] = null === $value ? null : $value * $factor;
			}
		} else {
			$legacy = $p['nutriments'] ?? array();
			$basis = '100ml' === ( $p['nutrition_data_per'] ?? '' ) ? 'ml' : 'g';
			foreach ( $map as $key => $off_key ) {
				if ( empty( $legacy[ $off_key . '_modifier' ] ) ) {
					$n[ $key ] = Nutrition::number( $legacy[ $off_key . '_100g' ] ?? null, 10000 );
				}
			}
			if ( null === $n['salt'] && isset( $legacy['sodium_100g'] ) && empty( $legacy['sodium_modifier'] ) ) {
				$sodium = Nutrition::number( $legacy['sodium_100g'] );
				$n['salt'] = null === $sodium ? null : $sodium * 2.5;
			}
		}
		$n = Nutrition::clean( $n, $basis );
		// OFF often returns requested localized fields as empty strings. Fall back
		// to the next populated field instead of treating an empty string as final.
		$declaration = self::first_nonempty_text(
			array( $p['ingredients_text_with_allergens_de'] ?? null, $p['ingredients_text_de'] ?? null, $p['ingredients_text'] ?? null )
		);
		$declaration = preg_replace( '/<span\b[^>]*class=["\x27]allergen["\x27][^>]*>(.*?)<\/span>/is', '<strong>$1</strong>', $declaration );
		$declaration = wp_kses( $declaration, array( 'strong' => array(), 'b' => array(), 'em' => array() ) );
		$name = sanitize_text_field( self::first_nonempty_text( array( $p['product_name_de'] ?? null, $p['product_name'] ?? null ), $barcode ) );
		$allergen_names = ProductData::allergens();
		$traces = array();
		foreach ( (array) ( $p['traces_tags'] ?? array() ) as $tag ) {
			if ( is_string( $tag ) ) {
				$traces[] = $allergen_names[ $tag ] ?? sanitize_text_field( $tag );
			}
		}
		return array(
			'name' => $name,
			'brands' => sanitize_text_field( $p['brands'] ?? '' ), 'basis' => $basis, 'nutrients' => $n,
			'declaration' => $declaration, 'allergens' => array_values( array_intersect( ProductData::ALLERGEN_IDS, $p['allergens_tags'] ?? array() ) ),
			/* translators: %s: comma-separated allergen names. */
			'traces' => $traces ? sprintf( __( 'May contain traces of %s.', 'patsch9-foodsettings' ), implode( ', ', $traces ) ) : '',
			'source' => array( 'provider' => 'off', 'id' => $barcode, 'version' => (string) ( $p['last_modified_t'] ?? '' ), 'name' => $name, 'license' => 'ODbL-1.0', 'retrieved' => gmdate( 'c' ) ),
			'external_grade' => sanitize_text_field( $p['nutriscore']['2023']['grade'] ?? '' ),
			'warning' => __( 'Community data: check the packaging, ingredient list, allergens, traces and reference quantity. Missing values and less-than values remain unknown. Imported Nutri-Score grades are not published automatically.', 'patsch9-foodsettings' ),
		);
	}
}
