<?php
/**
 * Transaction Header Template Part
 *
 * Simplified header for Cart and Checkout pages
 * No navigation, just logo and security badges
 *
 * @package Sohrabi_Spices
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<header class="transaction-header">
    <div class="transaction-header-inner">
        <!-- Logo -->
        <div class="transaction-logo">
            <?php if (has_custom_logo()) : ?>
                <?php 
                $custom_logo_id = get_theme_mod('custom_logo');
                $custom_logo_data = wp_get_attachment_image_src($custom_logo_id, 'medium');
                if ($custom_logo_data) :
                ?>
                    <img src="<?php echo esc_url($custom_logo_data[0]); ?>" alt="<?php bloginfo('name'); ?>" height="40">
                <?php else : ?>
                    <span class="site-title"><?php bloginfo('name'); ?></span>
                <?php endif; ?>
            <?php else : ?>
                <span class="site-title"><?php bloginfo('name'); ?></span>
            <?php endif; ?>
        </div>

        <!-- Security Badge -->
        <div class="transaction-security">
            <svg class="security-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
            </svg>
            <span><?php esc_html_e('Secure Checkout', 'sohrabi-spices'); ?></span>
        </div>
    </div>
</header>
