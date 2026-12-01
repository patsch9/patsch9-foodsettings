<?php
/** Optional cleanup must never delete historical order-line declarations. */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI || '1' !== getenv( 'PATSCH9FS_RUN_INTEGRATION_TESTS' ) ) {
    throw new RuntimeException( 'Disposable database required.' );
}
$product = new WC_Product_Simple();
$product->set_name( 'Uninstall retention fixture' );
$product->set_regular_price( 5 );
$product->update_meta_data( '_patsch9fs_food', array( 'enabled' => true ) );
$product->save();
$order = wc_create_order();
$item_id = $order->add_product( $product );
$item = $order->get_item( $item_id );
$item->update_meta_data( '_patsch9fs_food_snapshot', array( 'ingredients' => 'Historical declaration' ) );
$item->save();
update_option( 'patsch9fs_delete_data_on_uninstall', 'yes', false );
set_transient( 'patsch9fs_draft_retention_fixture', array( 'private' => 'draft' ), HOUR_IN_SECONDS );
try {
    if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) { define( 'WP_UNINSTALL_PLUGIN', 'patsch9-foodsettings/patsch9-foodsettings.php' ); }
    require PATSCH9FS_PATH . 'uninstall.php';
    if ( get_post_meta( $product->get_id(), '_patsch9fs_food', true ) || get_option( 'patsch9fs_delete_data_on_uninstall', false ) ) {
        throw new RuntimeException( 'Explicit uninstall cleanup did not remove product/settings data.' );
    }
    $snapshot = wc_get_order( $order->get_id() )->get_item( $item_id )->get_meta( '_patsch9fs_food_snapshot', true );
    if ( 'Historical declaration' !== ( $snapshot['ingredients'] ?? '' ) ) {
        throw new RuntimeException( 'Uninstall removed a historical order snapshot.' );
    }
} finally {
    $order->delete( true );
    $product->delete( true );
    delete_transient( 'patsch9fs_draft_retention_fixture' );
}
WP_CLI::success( 'Optional uninstall removes product data and retains historical order declarations.' );
