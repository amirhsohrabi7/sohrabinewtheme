<?php
/**
 * Footer Template Part
 *
 * @package Sohrabi_Spices
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<footer id="colophon" class="site-footer">
    <div class="footer-main">
        <!-- Footer Widgets -->
        <?php if (is_active_sidebar('footer-1')) : ?>
            <div class="footer-widgets">
                <?php dynamic_sidebar('footer-1'); ?>
            </div>
        <?php endif; ?>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <div class="footer-bottom-content">
                <!-- Copyright -->
                <div class="copyright">
                    <p>
                        &copy; <?php echo esc_html(date('Y')); ?> 
                        <a href="<?php echo esc_url(home_url('/')); ?>"><?php bloginfo('name'); ?></a>.
                        <?php esc_html_e('All rights reserved.', 'sohrabi-spices'); ?>
                    </p>
                </div>

                <!-- Footer Menu -->
                <?php
                if (has_nav_menu('footer')) :
                    wp_nav_menu(array(
                        'theme_location' => 'footer',
                        'menu_class'     => 'footer-menu',
                        'container'      => false,
                        'depth'          => 1,
                    ));
                endif;
                ?>

                <!-- Payment Icons -->
                <div class="payment-methods">
                    <span class="payment-icon">💳</span>
                    <span class="payment-text"><?php esc_html_e('Secure Payment', 'sohrabi-spices'); ?></span>
                </div>
            </div>
        </div>
    </div>
</footer>
