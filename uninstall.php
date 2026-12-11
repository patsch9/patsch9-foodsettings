<?php
/** Optional removal of product/settings data; historical order snapshots remain. */
defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

if ( 'yes' !== get_option( 'patsch9fs_delete_data_on_uninstall', 'no' ) ) {
	return;
}

foreach ( array( '_patsch9fs_food', '_patsch9fs_food_enabled', '_patsch9fs_withdrawal_ack' ) as $patsch9fs_key ) {
	delete_post_meta_by_key( $patsch9fs_key );
}

global $wpdb;
do {
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching -- Enumerate only plugin-owned options in bounded batches during explicit uninstall.
	$patsch9fs_options = $wpdb->get_col( $wpdb->prepare( 'SELECT option_name FROM %i WHERE option_name LIKE %s OR option_name LIKE %s OR option_name LIKE %s LIMIT 100', $wpdb->options, $wpdb->esc_like( 'patsch9fs_' ) . '%', $wpdb->esc_like( '_transient_patsch9fs_' ) . '%', $wpdb->esc_like( '_transient_timeout_patsch9fs_' ) . '%' ) );
	$patsch9fs_deleted = 0;
	foreach ( $patsch9fs_options as $patsch9fs_option ) {
		$patsch9fs_deleted += (int) delete_option( $patsch9fs_option );
	}
} while ( count( $patsch9fs_options ) === 100 && $patsch9fs_deleted );
