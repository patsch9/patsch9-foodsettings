<?php
/** Cart-scoped schema and fail-closed sales regression tests, no network/database. */
namespace Automattic\WooCommerce\StoreApi\Schemas\V1 {
    final class CartSchema { public const IDENTIFIER = 'cart'; }
}
namespace {
    require __DIR__ . '/bootstrap.php';
    require PATSCH9FS_PATH . 'includes/class-checkout.php';
    require PATSCH9FS_PATH . 'includes/class-sales-guard.php';
    define( 'ARRAY_A', 'ARRAY_A' );
    $options = array( 'patsch9fs_withdrawal_product_ids' => array( 999 ) );
    $products = array();
    $cart = new class {
        public array $items = array();
        public function get_cart() { return $this->items; }
    };
    function WC() { return (object) array( 'cart' => $GLOBALS['cart'] ); }
    function get_option( $key, $default = false ) { return $GLOBALS['options'][ $key ] ?? $default; }
    function delete_option( $key ) { unset( $GLOBALS['options'][ $key ] ); }
    function add_filter( ...$args ) {}
    function add_action( ...$args ) {}
    function wc_get_product( $id ) { return $GLOBALS['products'][ $id ] ?? null; }
    function woocommerce_store_api_register_endpoint_data( $data ) { $GLOBALS['endpoint'] = $data; }
    function woocommerce_register_additional_checkout_field( $data ) { $GLOBALS['field'] = $data; }
    final class ReviewFoodProduct {
        public function __construct( public array $data, public string $ack = '', public int $parent = 0 ) {}
        public function is_type( $type ) { return $this->parent ? 'variation' === $type : 'simple' === $type; }
        public function get_parent_id() { return $this->parent; }
        public function get_meta( $key, $single = true ) { return '_patsch9fs_food' === $key ? $this->data : $this->ack; }
    }
    $checks = 0;
    $assert = static function ( $condition, $message ) use ( &$checks ) {
        if ( ! $condition ) { throw new \RuntimeException( $message ); }
        ++$checks;
    };
    $food = new ReviewFoodProduct( array( 'enabled' => true, 'withdrawal_ack' => true ) );
    $other = new ReviewFoodProduct( array() );
    $products[1] = $food;
    $variant = new ReviewFoodProduct( array(), '', 1 );
    \PATSCH9FS\Checkout::register_block_field();
    $initial = json_encode( $field );
    $assert( ! str_contains( $initial, '999' ) && ! str_contains( $initial, 'enum' ), 'Schema contains no stale global catalogue index.' );
    $assert( strlen( $initial ) < 2000, 'Schema size is independent of catalogue size.' );
    $cart->items = array( array( 'data' => $food ), array( 'data' => $other ) );
    $assert( \PATSCH9FS\Checkout::cart_data()['requires_ack'], 'Canonical product data requires acknowledgement even when absent from the old index.' );
    $cart->items = array( array( 'data' => $variant ) );
    $assert( \PATSCH9FS\Checkout::cart_data()['requires_ack'], 'Variations inherit the canonical parent requirement.' );
    $food->data['withdrawal_ack'] = false;
    $assert( ! \PATSCH9FS\Checkout::cart_data()['requires_ack'], 'Removing a requirement takes effect without global read/modify/write.' );
    $food->data['withdrawal_ack'] = true;
    \PATSCH9FS\SalesGuard::init( true );
    $assert( \PATSCH9FS\SalesGuard::blocked( $food ) && \PATSCH9FS\SalesGuard::blocked( $variant ), 'Unsupported WooCommerce blocks required parent and variation purchases.' );
    $assert( ! \PATSCH9FS\SalesGuard::blocked( $other ), 'Unsupported WooCommerce keeps unrelated products purchasable.' );
    \PATSCH9FS\SalesGuard::init();
    $assert( ! \PATSCH9FS\SalesGuard::blocked( $food ), 'Strict sales mode is opt-in.' );
    $options['patsch9fs_strict_sales'] = 'yes';
    $assert( \PATSCH9FS\SalesGuard::blocked( $food ), 'Strict mode rejects unapproved food.' );
    $food->data = \PATSCH9FS\ProductData::defaults();
    $food->data['enabled'] = true;
    $food->data['ingredients'] = 'Sugar';
    $food->data['review_hash'] = \PATSCH9FS\ProductData::fingerprint( $food->data );
    $assert( ! \PATSCH9FS\SalesGuard::blocked( $food ), 'An approved declaration with no optional nutrition table remains sellable.' );
    $food->data['ingredients'] = 'Other ingredient';
    $assert( \PATSCH9FS\SalesGuard::blocked( $food ), 'Editing a declaration requires approval again.' );
    $assert( ! \PATSCH9FS\SalesGuard::purchasable( false, $other ), 'The guard never overrides another purchase restriction.' );
    echo "PASS: $checks cart schema and sales guard assertions.\n";
}
