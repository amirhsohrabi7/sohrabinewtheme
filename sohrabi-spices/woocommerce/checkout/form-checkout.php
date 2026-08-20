<?php
/**
 * WooCommerce Checkout Template Override
 *
 * Custom checkout page with focused, distraction-free layout
 * CRITICAL: This is a transaction page - no distractions allowed
 *
 * @package Sohrabi_Spices
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main id="primary" class="site-main sohrabi-checkout-page">
    <div class="woocommerce-transaction-container">
        
        <!-- Page Header -->
        <header class="checkout-page-header">
            <h1 class="checkout-title"><?php esc_html_e('Checkout', 'sohrabi-spices'); ?></h1>
            
            <!-- Checkout Steps -->
            <div class="checkout-steps">
                <div class="checkout-step active">
                    <span class="checkout-step-number">1</span>
                    <span><?php esc_html_e('Information', 'sohrabi-spices'); ?></span>
                </div>
                <div class="checkout-step">
                    <span class="checkout-step-number">2</span>
                    <span><?php esc_html_e('Shipping', 'sohrabi-spices'); ?></span>
                </div>
                <div class="checkout-step">
                    <span class="checkout-step-number">3</span>
                    <span><?php esc_html_e('Payment', 'sohrabi-spices'); ?></span>
                </div>
            </div>
        </header>

        <?php wc_print_notices(); ?>

        <div class="woocommerce-form-coupon-toggle">
            <?php wc_get_template('single-product/add-to-cart/variable.php'); ?>
        </div>

        <form name="checkout" method="post" class="checkout woocommerce-checkout" action="<?php echo esc_url(wc_get_checkout_url()); ?>" enctype="multipart/form-data">
            
            <!-- Left Column: Customer & Shipping Info -->
            <div class="checkout-forms">
                
                <?php if (wc_ship_to_billing_address_only() && WC()->cart->needs_shipping()) : ?>
                    
                    <div class="billing-fields billing-shipping-fields">
                        <h3><?php esc_html_e('Billing & Shipping', 'sohrabi-spices'); ?></h3>
                        <?php do_action('woocommerce_before_checkout_billing_form'); ?>
                        <?php foreach ($checkout->get_checkout_fields('billing') as $key => $field) : ?>
                            <?php woocommerce_form_field($key, $field, $checkout->get_value($key)); ?>
                        <?php endforeach; ?>
                        <?php do_action('woocommerce_after_checkout_billing_form'); ?>
                    </div>

                <?php else : ?>
                    
                    <!-- Billing Fields -->
                    <div class="billing-fields">
                        <h3><?php esc_html_e('Contact Information', 'sohrabi-spices'); ?></h3>
                        <?php do_action('woocommerce_before_checkout_billing_form'); ?>
                        <?php foreach ($checkout->get_checkout_fields('billing') as $key => $field) : ?>
                            <?php woocommerce_form_field($key, $field, $checkout->get_value($key)); ?>
                        <?php endforeach; ?>
                        <?php do_action('woocommerce_after_checkout_billing_form'); ?>
                    </div>

                    <?php if (WC()->cart->needs_shipping() && WC()->cart->show_shipping()) : ?>
                        
                        <!-- Shipping Fields -->
                        <div class="shipping-fields">
                            <h3><?php esc_html_e('Shipping Address', 'sohrabi-spices'); ?></h3>
                            <?php do_action('woocommerce_before_checkout_shipping_form'); ?>
                            <?php foreach ($checkout->get_checkout_fields('shipping') as $key => $field) : ?>
                                <?php woocommerce_form_field($key, $field, $checkout->get_value($key)); ?>
                            <?php endforeach; ?>
                            <?php do_action('woocommerce_after_checkout_shipping_form'); ?>
                        </div>

                    <?php endif; ?>

                <?php endif; ?>

                <!-- Additional Information -->
                <div class="additional-fields">
                    <h3><?php esc_html_e('Additional Information', 'sohrabi-spices'); ?></h3>
                    <?php foreach ($checkout->get_checkout_fields('order') as $key => $field) : ?>
                        <?php woocommerce_form_field($key, $field, $checkout->get_value($key)); ?>
                    <?php endforeach; ?>
                </div>

            </div>

            <!-- Right Column: Order Review & Payment -->
            <div class="order-review-column">
                
                <div class="order-review">
                    <h3><?php esc_html_e('Order Summary', 'sohrabi-spices'); ?></h3>

                    <!-- Order Items -->
                    <table class="order-items-table">
                        <tbody>
                            <?php
                            foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) :
                                $_product = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
                                
                                if ($_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters('woocommerce_checkout_cart_item_visible', true, $cart_item, $cart_item_key)) :
                                    ?>
                                    <tr class="order-item <?php echo esc_attr(apply_filters('woocommerce_checkout_cart_item_class', 'cart_item', $cart_item, $cart_item_key)); ?>">
                                        <td class="order-item-image">
                                            <?php
                                            $thumbnail = apply_filters('woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key);
                                            if (!$_product->is_visible()) :
                                                echo $thumbnail;
                                            else :
                                                printf('<a href="%s">%s</a>', esc_url($_product->get_permalink()), $thumbnail);
                                            endif;
                                            ?>
                                        </td>
                                        <td class="order-item-details">
                                            <div class="order-item-name">
                                                <?php
                                                if (!$_product->is_visible()) :
                                                    echo wp_kses_post(apply_filters('woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key));
                                                else :
                                                    echo wp_kses_post(apply_filters('woocommerce_cart_item_name', sprintf('<a href="%s">%s</a>', $_product->get_permalink(), $_product->get_name()), $cart_item, $cart_item_key));
                                                endif;
                                                ?>
                                            </div>
                                            <div class="order-item-quantity">
                                                <?php echo esc_html(sprintf(__('Qty: %d', 'sohrabi-spices'), $cart_item['quantity'])); ?>
                                            </div>
                                        </td>
                                        <td class="order-item-total">
                                            <?php echo apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']), $cart_item, $cart_item_key); ?>
                                        </td>
                                    </tr>
                                    <?php
                                endif;
                            endforeach;
                            ?>
                        </tbody>
                    </table>

                    <!-- Cart Totals -->
                    <div class="cart-totals-section">
                        <div class="cart-total-row">
                            <span><?php esc_html_e('Subtotal', 'sohrabi-spices'); ?></span>
                            <span><?php wc_cart_totals_subtotal_html(); ?></span>
                        </div>

                        <?php if (WC()->cart->needs_shipping() && WC()->cart->show_shipping()) : ?>
                            <div class="cart-total-row">
                                <span><?php esc_html_e('Shipping', 'sohrabi-spices'); ?></span>
                                <span><?php wc_cart_totals_shipping_html(); ?></span>
                            </div>
                        <?php endif; ?>

                        <?php
                        $coupons = WC()->cart->get_coupons();
                        if ($coupons) :
                            foreach ($coupons as $code => $coupon) :
                                ?>
                                <div class="cart-total-row">
                                    <span><?php esc_html_e('Discount', 'sohrabi-spices'); ?> (<?php echo esc_html($code); ?>)</span>
                                    <span>-<?php echo wc_cart_totals_coupon_html($coupon); ?></span>
                                </div>
                                <?php
                            endforeach;
                        endif;
                        ?>

                        <div class="cart-total-row order-total">
                            <span><?php esc_html_e('Total', 'sohrabi-spices'); ?></span>
                            <span><?php wc_cart_totals_total_html(); ?></span>
                        </div>
                    </div>

                    <!-- Payment Methods -->
                    <div class="payment-methods">
                        <?php if (WC()->payment_gateways->get_available_payment_gateways()) : ?>
                            <?php woocommerce_checkout_payment(); ?>
                        <?php else : ?>
                            <div class="no-payment-methods">
                                <?php esc_html_e('Sorry, it seems that there are no available payment methods for your state. Please contact us if you require assistance or wish to make alternate arrangements.', 'sohrabi-spices'); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Place Order Button -->
                    <div class="place-order">
                        <?php wc_get_template('checkout/terms.php'); ?>
                        <?php do_action('woocommerce_review_order_before_submit'); ?>
                        <?php echo apply_filters('woocommerce_order_button_html', '<button type="submit" class="button button-primary" name="woocommerce_checkout_place_order" id="place_order" value="' . esc_attr__('Complete Purchase', 'sohrabi-spices') . '" data-value="' . esc_attr__('Complete Purchase', 'sohrabi-spices') . '">' . esc_html__('Complete Purchase', 'sohrabi-spices') . '</button>'); ?>
                        <?php do_action('woocommerce_review_order_after_submit'); ?>
                    </div>
                </div>

            </div>

        </form>

        <!-- Trust Badges -->
        <div class="checkout-trust-badges">
            <div class="trust-badge-item">
                <svg class="trust-badge-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                </svg>
                <span><?php esc_html_e('Secure Payment', 'sohrabi-spices'); ?></span>
            </div>
            <div class="trust-badge-item">
                <svg class="trust-badge-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                </svg>
                <span><?php esc_html_e('Buyer Protection', 'sohrabi-spices'); ?></span>
            </div>
            <div class="trust-badge-item">
                <svg class="trust-badge-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
                <span><?php esc_html_e('Quality Guarantee', 'sohrabi-spices'); ?></span>
            </div>
        </div>

    </div>
</main>

<?php
get_footer();
