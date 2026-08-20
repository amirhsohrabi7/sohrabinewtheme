<?php
/**
 * Enqueue Scripts and Styles
 *
 * @package Sohrabi_Spices
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Enqueue frontend scripts and styles
 */
function sohrabi_spices_enqueue_scripts() {
    // Main stylesheet
    wp_enqueue_style(
        'sohrabi-spices-style',
        get_stylesheet_uri(),
        array(),
        SOHRABI_SPICES_VERSION
    );

    // Google Fonts - Vazirmatn (Persian Font)
    wp_enqueue_style(
        'sohrabi-spices-fonts',
        'https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700&display=swap',
        array(),
        null
    );

    // Main JavaScript
    wp_enqueue_script(
        'sohrabi-spices-main',
        SOHRABI_SPICES_URI . '/assets/js/main.js',
        array(),
        SOHRABI_SPICES_VERSION,
        true
    );

    // Pass AJAX URL to JavaScript
    wp_localize_script('sohrabi-spices-main', 'sohrabiSpices', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('sohrabi_spices_nonce'),
        'isRTL'   => is_rtl(),
    ));

    // Comment reply script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'sohrabi_spices_enqueue_scripts');

/**
 * Enqueue admin scripts and styles
 */
function sohrabi_spices_admin_enqueue_scripts($hook) {
    wp_enqueue_style(
        'sohrabi-spices-admin',
        SOHRABI_SPICES_URI . '/assets/css/admin.css',
        array(),
        SOHRABI_SPICES_VERSION
    );
}
add_action('admin_enqueue_scripts', 'sohrabi_spices_admin_enqueue_scripts');
