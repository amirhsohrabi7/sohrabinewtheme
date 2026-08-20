<?php
/**
 * Accessibility Features
 *
 * @package Sohrabi_Spices
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add skip link for keyboard navigation
 */
function sohrabi_spices_skip_link() {
    ?>
    <a class="skip-link screen-reader-text" href="#main-content">
        <?php esc_html_e('Skip to content', 'sohrabi-spices'); ?>
    </a>
    <?php
}
add_action('wp_body_open', 'sohrabi_spices_skip_link');

/**
 * Add ARIA labels to navigation
 */
function sohrabi_spices_nav_menu_args($args) {
    $args['aria_label'] = esc_attr__('Primary Menu', 'sohrabi-spices');
    return $args;
}
add_filter('wp_nav_menu_args', 'sohrabi_spices_nav_menu_args');

/**
 * Add accessible attributes to search form
 */
function sohrabi_spices_search_form($form) {
    $form = str_replace(
        'role="search"',
        'role="search" aria-label="' . esc_attr__('Search', 'sohrabi-spices') . '"',
        $form
    );
    return $form;
}
add_filter('get_search_form', 'sohrabi_spices_search_form');

/**
 * Improve comment form accessibility
 */
function sohrabi_spices_comment_form_defaults($defaults) {
    $defaults['comment_field'] = '<p class="comment-form-comment">
        <label for="comment">' . esc_html__('Comment', 'sohrabi-spices') . '</label>
        <textarea id="comment" name="comment" cols="45" rows="8" maxlength="65525" required></textarea>
    </p>';
    return $defaults;
}
add_filter('comment_form_defaults', 'sohrabi_spices_comment_form_defaults');

/**
 * Add lang attribute to html tag
 */
function sohrabi_spices_language_attributes($output) {
    $lang = get_bloginfo('language');
    if ($lang) {
        $output .= ' lang="' . esc_attr($lang) . '"';
    }
    return $output;
}
add_filter('language_attributes', 'sohrabi_spices_language_attributes');

/**
 * Ensure all images have alt text
 */
function sohrabi_spices_image_alt_fallback($attr, $attachment) {
    if (empty($attr['alt'])) {
        $attr['alt'] = get_the_title($attachment->ID);
    }
    return $attr;
}
add_filter('wp_get_attachment_image_attributes', 'sohrabi_spices_image_alt_fallback', 10, 2);

/**
 * Add role to main content area
 */
function sohrabi_spices_main_content_role() {
    echo ' role="main"';
}
add_action('sohrabi_spices_before_main_content', 'sohrabi_spices_main_content_role');

/**
 * Screen reader text helper
 */
function sohrabi_spices_screen_reader_text($text) {
    ?>
    <span class="screen-reader-text"><?php echo esc_html($text); ?></span>
    <?php
}

/**
 * Add accessible error messages for forms
 */
function sohrabi_spices_form_error_message($message, $error_code) {
    return '<div class="form-error" role="alert">' . esc_html($message) . '</div>';
}
add_filter('woocommerce_form_field_error', 'sohrabi_spices_form_error_message', 10, 2);

/**
 * Add ARIA live regions for dynamic content
 */
function sohrabi_spices_aria_live_regions() {
    ?>
    <div id="cart-live-region" class="aria-live-region" aria-live="polite" aria-atomic="true"></div>
    <div id="notification-live-region" class="aria-live-region" aria-live="assertive" aria-atomic="true"></div>
    <?php
}
add_action('wp_footer', 'sohrabi_spices_aria_live_regions');

/**
 * Improve focus visibility
 */
function sohrabi_spices_focus_styles() {
    ?>
    <style>
        .skip-link:focus {
            clip: auto !important;
            clip-path: none !important;
            display: block;
            height: auto;
            width: auto;
            top: 5px;
            left: 5px;
            z-index: 999999;
            padding: 15px 23px 14px;
            background-color: #f1f1f1;
            color: #21759b;
            text-decoration: none;
            font-weight: bold;
            box-shadow: 0 0 2px 2px rgba(0, 0, 0, 0.6);
        }
        
        .screen-reader-text {
            border: 0;
            clip: rect(1px, 1px, 1px, 1px);
            clip-path: inset(50%);
            height: 1px;
            margin: -1px;
            overflow: hidden;
            padding: 0;
            position: absolute;
            width: 1px;
            word-wrap: normal !important;
        }
        
        .aria-live-region {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border-width: 0;
        }
    </style>
    <?php
}
add_action('wp_head', 'sohrabi_spices_focus_styles');
