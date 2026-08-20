<?php
/**
 * WooCommerce Cart Template Override
 *
 * Custom cart page with focused, distraction-free layout
 *
 * @package Sohrabi_Spices
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();
?>

<main id="primary" class="site-main sohrabi-cart-page">
    <div class="woocommerce-transaction-container">
        
        <!-- Page Header -->
        <header class="cart-page-header">
            <h1 class="cart-title"><?php esc_html_e('Shopping Cart', 'sohrabi-spices'); ?></h1>
            <p class="cart-subtitle"><?php esc_html_e('Review your items before checkout', 'sohrabi-spices'); ?></p>
        </header>

        <?php wc_print_notices(); ?>

        <?php if (WC()->cart->is_empty()) : ?>
            
            <!-- Empty Cart State -->
            <div class="empty-cart-message">
                <div class="empty-cart-icon">🛒</div>
                <h2><?php esc_html_e('Your cart is empty', 'sohrabi-spices'); ?></h2>
                <p><?php esc_html_e('Looks like you haven\'t added anything to your cart yet.', 'sohrabi-spices'); ?></p>
                <a href="<?php echo esc_url(get_permalink(get_option('woocommerce_shop_page_id'))); ?>" class="button button-primary">
                    <?php esc_html_e('Start Shopping', 'sohrabi-spices'); ?>
                </a>
            </div>

        <?php else : ?>

            <!-- Cart Form -->
            <form class="woocommerce-cart-form" action="<?php echo esc_url(wc_get_cart_url()); ?>" method="post">
                
                <table class="shop_table cart">
                    <thead>
                        <tr>
                            <th class="product-thumbnail">&nbsp;</th>
                            <th class="product-name"><?php esc_html_e('Product', 'sohrabi-spices'); ?></th>
                            <th class="product-price"><?php esc_html_e('Price', 'sohrabi-spices'); ?></th>
                            <th class="product-quantity"><?php esc_html_e('Quantity', 'sohrabi-spices'); ?></th>
                            <th class="product-subtotal"><?php esc_html_e('Subtotal', 'sohrabi-spices'); ?></th>
                            <th class="product-remove">&nbsp;</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) :
                            $_product = apply_filters('woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key);
                            $product_id = apply_filters('woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key);

                            if ($_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters('woocommerce_cart_item_visible', true, $cart_item, $cart_item_key)) :
                                ?>
                                <tr class="cart-item <?php echo esc_attr(apply_filters('woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key)); ?>">
                                    
                                    <!-- Product Thumbnail -->
                                    <td class="product-thumbnail">
                                        <?php
                                        $thumbnail = apply_filters('woocommerce_cart_item_thumbnail', $_product->get_image(), $cart_item, $cart_item_key);
                                        if (!$_product->is_visible()) :
                                            echo $thumbnail;
                                        else :
                                            printf('<a href="%s">%s</a>', esc_url($_product->get_permalink()), $thumbnail);
                                        endif;
                                        ?>
                                    </td>

                                    <!-- Product Name -->
                                    <td class="product-name">
                                        <?php
                                        if (!$_product->is_visible()) :
                                            echo wp_kses_post(apply_filters('woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key));
                                        else :
                                            echo wp_kses_post(apply_filters('woocommerce_cart_item_name', sprintf('<a href="%s">%s</a>', $_product->get_permalink(), $_product->get_name()), $cart_item, $cart_item_key));
                                        endif;

                                        // Meta data
                                        echo wc_get_formatted_cart_item_data($cart_item);

                                        // Backorder notification
                                        if ($_product->backorders_require_notification() && $_product->is_on_backorder($cart_item['quantity'])) :
                                            echo '<p class="backorder-notification">' . esc_html__('Available on backorder', 'sohrabi-spices') . '</p>';
                                        endif;
                                        ?>
                                    </td>

                                    <!-- Product Price -->
                                    <td class="product-price">
                                        <?php
                                        echo apply_filters('woocommerce_cart_item_price', WC()->cart->get_product_price($_product), $cart_item, $cart_item_key);
                                        ?>
                                    </td>

                                    <!-- Product Quantity -->
                                    <td class="product-quantity">
                                        <?php
                                        if ($_product->is_sold_individually()) :
                                            $min_qty = 1;
                                            $max_qty = 1;
                                        else :
                                            $min_qty = 0;
                                            $max_qty = $_product->backorders_allowed() ? '' : $_product->get_stock_quantity();
                                        endif;

                                        echo apply_filters('woocommerce_cart_item_quantity', sprintf(
                                            '<div class="quantity"><input type="number" id="qty-%s" class="qty-input" min="%d" max="%d" step="%d" name="cart[%s][qty]" value="%d" /></div>',
                                            esc_attr($cart_item_key),
                                            esc_attr($min_qty),
                                            esc_attr($max_qty ? $max_qty : ''),
                                            esc_attr($_product->is_sold_individually() ? 1 : $_product->get_purchase_step()),
                                            esc_attr($cart_item_key),
                                            esc_attr($cart_item['quantity'])
                                        ), $cart_item, $cart_item_key);
                                        ?>
                                    </td>

                                    <!-- Product Subtotal -->
                                    <td class="product-subtotal">
                                        <?php
                                        echo apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($_product, $cart_item['quantity']), $cart_item, $cart_item_key);
                                        ?>
                                    </td>

                                    <!-- Remove Product -->
                                    <td class="product-remove">
                                        <?php
                                        echo apply_filters('woocommerce_cart_item_remove_link', sprintf(
                                            '<a href="%s" class="remove-product" aria-label="%s">×</a>',
                                            esc_url(wc_get_cart_remove_url($cart_item_key)),
                                            esc_html__('Remove this item', 'sohrabi-spices')
                                        ), $cart_item_key);
                                        ?>
                                    </td>
                                </tr>
                                <?php
                            endif;
                        endforeach;
                        ?>
                    </tbody>
                </table>

                <!-- Cart Actions -->
                <div class="cart-actions">
                    <div class="coupon-form">
                        <label for="coupon_code" class="screen-reader-text"><?php esc_html_e('Coupon code', 'sohrabi-spices'); ?></label>
                        <input type="text" name="coupon_code" class="coupon-input" id="coupon_code" value="" placeholder="<?php esc_attr_e('Discount code', 'sohrabi-spices'); ?>" />
                        <button type="submit" class="button button-secondary" name="apply_coupon"><?php esc_html_e('Apply', 'sohrabi-spices'); ?></button>
                    </div>

                    <button type="submit" class="button button-secondary" name="update_cart"><?php esc_html_e('Update Cart', 'sohrabi-spices'); ?></button>
                </div>

                <?php do_action('woocommerce_cart_actions'); ?>
                <?php wp_nonce_field('woocommerce-cart', 'woocommerce-cart-nonce'); ?>
            </form>

            <!-- Cart Totals -->
            <div class="cart-totals">
                <h3><?php esc_html_e('Order Summary', 'sohrabi-spices'); ?></h3>
                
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

                <div class="cart-total-row">
                    <span><?php esc_html_e('Subtotal', 'sohrabi-spices'); ?></span>
                    <span><?php wc_cart_totals_subtotal_html(); ?></span>
                </div>

                <?php if (WC()->cart->needs_shipping() && WC()->cart->show_shipping()) : ?>
                    <?php do_action('woocommerce_cart_totals_before_shipping'); ?>
                    <div class="cart-total-row">
                        <span><?php esc_html_e('Shipping', 'sohrabi-spices'); ?></span>
                        <span><?php wc_cart_totals_shipping_html(); ?></span>
                    </div>
                    <?php do_action('woocommerce_cart_totals_after_shipping'); ?>
                <?php endif; ?>

                <div class="cart-total-row order-total">
                    <span><?php esc_html_e('Total', 'sohrabi-spices'); ?></span>
                    <span><?php wc_cart_totals_total_html(); ?></span>
                </div>

                <a href="<?php echo esc_url(wc_get_checkout_url()); ?>" class="button button-primary checkout-button">
                    <?php esc_html_e('Proceed to Checkout', 'sohrabi-spices'); ?>
                </a>

                <a href="<?php echo esc_url(get_permalink(get_option('woocommerce_shop_page_id'))); ?>" class="continue-shopping">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M19 12H5M12 19l-7-7 7-7"/>
                    </svg>
                    <?php esc_html_e('Continue Shopping', 'sohrabi-spices'); ?>
                </a>
            </div>

        <?php endif; ?>
    </div>
</main>

<?php
get_footer();
