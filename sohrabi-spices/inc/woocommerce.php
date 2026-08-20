<?php
/**
 * WooCommerce Integration
 *
 * @package Sohrabi_Spices
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Declare WooCommerce support
 */
function sohrabi_spices_woocommerce_support() {
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
}
add_action('after_setup_theme', 'sohrabi_spices_woocommerce_support');

/**
 * Remove default WooCommerce styles
 * We'll use our own minimal styles
 */
add_filter('woocommerce_enqueue_styles', '__return_empty_array');

/**
 * Customize WooCommerce container
 */
function sohrabi_spices_woocommerce_wrapper_before() {
    if (is_cart() || is_checkout()) {
        echo '<div class="woocommerce-transaction-container">';
    } else {
        echo '<div class="woocommerce-container">';
    }
}
add_action('woocommerce_before_main_content', 'sohrabi_spices_woocommerce_wrapper_before', 10);

function sohrabi_spices_woocommerce_wrapper_after() {
    echo '</div>';
}
add_action('woocommerce_after_main_content', 'sohrabi_spices_woocommerce_wrapper_after', 10);

/**
 * Change number of products per page
 */
function sohrabi_spices_products_per_page() {
    return 12;
}
add_filter('loop_shop_per_page', 'sohrabi_spices_products_per_page', 20);

/**
 * Change number of columns
 */
function sohrabi_spices_loop_columns() {
    return 4; // 4 columns on desktop
}
add_filter('loop_shop_columns', 'sohrabi_spices_loop_columns');

/**
 * Remove sidebar from cart and checkout
 */
function sohrabi_spices_remove_sidebar_cart_checkout() {
    if (is_cart() || is_checkout()) {
        remove_action('woocommerce_sidebar', 'woocommerce_get_sidebar', 10);
    }
}
add_action('wp', 'sohrabi_spices_remove_sidebar_cart_checkout');

/**
 * Add custom body classes for cart and checkout
 */
function sohrabi_spices_cart_checkout_body_class($classes) {
    if (is_cart()) {
        $classes[] = 'sohrabi-cart-page';
    }
    if (is_checkout()) {
        $classes[] = 'sohrabi-checkout-page';
    }
    return $classes;
}
add_filter('body_class', 'sohrabi_spices_cart_checkout_body_class');

/**
 * Simplify cart table
 */
function sohrabi_spices_cart_table_heading() {
    return '';
}
add_filter('woocommerce_cart_table_heading', 'sohrabi_spices_cart_table_heading');

/**
 * Update cart button text
 */
function sohrabi_spices_update_cart_button_text($text) {
    return __('Update Cart', 'sohrabi-spices');
}
add_filter('woocommerce_update_cart_text', 'sohrabi_spices_update_cart_button_text');

/**
 * Change coupon code label
 */
function sohrabi_spices_coupon_code_label() {
    return __('Discount Code', 'sohrabi-spices');
}
add_filter('woocommerce_coupon_code_placeholder', 'sohrabi_spices_coupon_code_label');

/**
 * Customize order button text
 */
function sohrabi_spices_order_button_text($text) {
    return __('Complete Purchase', 'sohrabi-spices');
}
add_filter('woocommerce_order_button_text', 'sohrabi_spices_order_button_text');

/**
 * Add trust badges to product page
 */
function sohrabi_spices_product_trust_badges() {
    ?>
    <div class="product-trust-badges">
        <div class="trust-badge">
            <span class="trust-icon">✓</span>
            <span><?php esc_html_e('Quality Guaranteed', 'sohrabi-spices'); ?></span>
        </div>
        <div class="trust-badge">
            <span class="trust-icon">📦</span>
            <span><?php esc_html_e('Secure Packaging', 'sohrabi-spices'); ?></span>
        </div>
        <div class="trust-badge">
            <span class="trust-icon">🚚</span>
            <span><?php esc_html_e('Fast Shipping', 'sohrabi-spices'); ?></span>
        </div>
    </div>
    <?php
}
add_action('woocommerce_single_product_summary', 'sohrabi_spices_product_trust_badges', 25);

/**
 * Modify add to cart button text for single product
 */
function sohrabi_spices_single_add_to_cart_text($text, $product) {
    return __('Add to Cart', 'sohrabi-spices');
}
add_filter('woocommerce_product_single_add_to_cart_text', 'sohrabi_spices_single_add_to_cart_text', 10, 2);

/**
 * Modify add to cart button text for loop
 */
function sohrabi_spices_loop_add_to_cart_text($text, $product) {
    return __('Add to Cart', 'sohrabi-spices');
}
add_filter('woocommerce_product_add_to_cart_text', 'sohrabi_spices_loop_add_to_cart_text', 10, 2);

/**
 * Remove related products section if needed
 * Uncomment to disable:
 */
// remove_action('woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20);

/**
 * Customize breadcrumb defaults
 */
function sohrabi_spices_woocommerce_breadcrumbs() {
    return array(
        'delimiter'   => ' <span class="breadcrumb-separator">/</span> ',
        'wrap_before' => '<nav class="woocommerce-breadcrumb" aria-label="' . esc_attr__('Breadcrumb', 'sohrabi-spices') . '">',
        'wrap_after'  => '</nav>',
        'before'      => '<span class="breadcrumb-item">',
        'after'       => '</span>',
        'home'        => _x('Home', 'breadcrumb', 'sohrabi-spices'),
    );
}
add_filter('woocommerce_breadcrumb_defaults', 'sohrabi_spices_woocommerce_breadcrumbs');

/**
 * Hide unnecessary fields in checkout
 */
function sohrabi_spices_checkout_fields($fields) {
    // Remove company name field
    unset($fields['billing']['billing_company']);
    
    // Remove address line 2 if not needed
    // unset($fields['billing']['billing_address_2']);
    
    return $fields;
}
add_filter('woocommerce_checkout_fields', 'sohrabi_spices_checkout_fields');

/**
 * Add custom cart/checkout header
 */
function sohrabi_spices_transaction_header() {
    if (is_cart() || is_checkout()) {
        get_template_part('parts/transaction-header');
    }
}
add_action('wp_body_open', 'sohrabi_spices_transaction_header');
