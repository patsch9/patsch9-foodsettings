<?php
/** Minimal purchase protection, including unsupported WooCommerce versions. */
namespace PATSCH9FS;

defined( 'ABSPATH' ) || exit;

final class SalesGuard {

	private static bool $unsupported = false;

	public static function init( bool $unsupported = false ): void {
		self::$unsupported = $unsupported;
		add_filter( 'woocommerce_is_purchasable', array( __CLASS__, 'purchasable' ), 20, 2 );
		add_filter( 'woocommerce_variation_is_purchasable', array( __CLASS__, 'purchasable' ), 20, 2 );
		add_action( 'woocommerce_check_cart_items', array( __CLASS__, 'check_cart' ) );
		add_action( 'woocommerce_store_api_cart_errors', array( __CLASS__, 'cart_errors' ), 10, 2 );
		add_action( 'woocommerce_store_api_checkout_update_order_from_request', array( __CLASS__, 'check_order' ), 1, 2 );
	}

	public static function blocked( $product ): bool {
		if ( ! $product ) {
			return false;
		}
		if ( $product->is_type( 'variation' ) ) {
			$product = wc_get_product( $product->get_parent_id() );
		}
		if ( ! $product ) {
			return false;
		}
		$raw = $product->get_meta( '_patsch9fs_food', true );
		$raw = is_array( $raw ) ? $raw : array();
		if ( self::$unsupported ) {
			$flag = $product->get_meta( '_patsch9fs_withdrawal_ack', true );
			return 'yes' === $flag || ( '' === $flag && ! empty( $raw['enabled'] ) && ! empty( $raw['withdrawal_ack'] ) );
		}
		if ( 'yes' !== get_option( 'patsch9fs_strict_sales', 'no' ) || empty( $raw['enabled'] ) ) {
			return false;
		}
		$data = ProductData::get( $product );
		return ! ProductData::approved( $data ) || (bool) ProductData::publication_errors( $data, $product->is_type( 'variable' ) );
	}

	public static function purchasable( bool $allowed, $product ): bool {
		return $allowed && ! self::blocked( $product );
	}

	private static function message(): string {
		return __( 'Food information for an item is currently unavailable. Please remove that item or contact the shop.', 'patsch9-foodsettings' );
	}

	public static function cart_errors( $errors, $cart ): void {
		foreach ( $cart->get_cart() as $item ) {
			if ( self::blocked( $item['data'] ?? null ) ) {
				$errors->add( 'patsch9fs_food_unavailable', self::message() );
				return;
			}
		}
	}

	public static function check_cart(): void {
		if ( ! WC()->cart ) {
			return;
		}
		$errors = new \WP_Error();
		self::cart_errors( $errors, WC()->cart );
		if ( $errors->has_errors() ) {
			wc_add_notice( self::message(), 'error' );
		}
	}

	public static function check_order( $order, $request ): void {
		if ( 'POST' !== $request->get_method() ) {
			return;
		}
		foreach ( $order->get_items() as $item ) {
			if ( self::blocked( $item->get_product() ) ) {
				throw new \Automattic\WooCommerce\StoreApi\Exceptions\RouteException( 'patsch9fs_food_unavailable', esc_html( self::message() ), 400 );
			}
		}
	}
}
