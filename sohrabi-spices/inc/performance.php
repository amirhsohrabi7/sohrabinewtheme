<?php
/**
 * Performance Optimizations
 *
 * @package Sohrabi_Spices
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Preload critical resources
 */
function sohrabi_spices_preload_resources() {
    // Preload primary font
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
}
add_action('wp_head', 'sohrabi_spices_preload_resources', 1);

/**
 * Remove unnecessary WordPress features for better performance
 */
function sohrabi_spices_cleanup_head() {
    // Remove emoji scripts
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('admin_print_styles', 'print_emoji_styles');
    
    // Remove WP version
    remove_action('wp_head', 'wp_generator');
    
    // Remove wlwmanifest
    remove_action('wp_head', 'wlwmanifest_link');
    
    // Remove shortlink
    remove_action('wp_head', 'wp_shortlink_wp_head');
    
    // Remove RSD
    remove_action('wp_head', 'rsd_link');
    
    // Remove REST API link
    remove_action('wp_head', 'rest_output_link_wp_head');
    
    // Remove oEmbed discovery links
    remove_action('wp_head', 'wp_oembed_add_discovery_links');
}
add_action('init', 'sohrabi_spices_cleanup_head');

/**
 * Dequeue jQuery Migrate
 */
function sohrabi_spices_dequeue_jquery_migrate($scripts) {
    if (!is_admin() && isset($scripts->registered['jquery'])) {
        $script = $scripts->registered['jquery'];
        if ($script->deps) {
            $script->deps = array_diff($script->deps, array('jquery-migrate'));
        }
    }
}
add_action('wp_default_scripts', 'sohrabi_spices_dequeue_jquery_migrate');

/**
 * Add async/defer to scripts
 */
function sohrabi_spices_script_async($tag, $handle) {
    $scripts_to_async = array('sohrabi-spices-main');
    
    foreach ($scripts_to_async as $async_script) {
        if ($async_script === $handle) {
            return str_replace(' src', ' async="async" src', $tag);
        }
    }
    
    return $tag;
}
add_filter('script_loader_tag', 'sohrabi_spices_script_async', 10, 2);

/**
 * Lazy load images
 */
function sohrabi_spices_lazy_load_images($attr, $attachment, $size) {
    $attr['loading'] = 'lazy';
    return $attr;
}
add_filter('wp_get_attachment_image_attributes', 'sohrabi_spices_lazy_load_images', 10, 3);

/**
 * Preconnect to Google Fonts
 */
function sohrabi_spices_google_fonts_preconnect($html, $url) {
    if (strpos($url, 'fonts.googleapis.com') !== false) {
        $html = '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n" .
                '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n" .
                $html;
    }
    return $html;
}
add_filter('style_loader_tag', 'sohrabi_spices_google_fonts_preconnect', 10, 2);

/**
 * Optimize CSS delivery
 */
function sohrabi_spices_resource_hints($urls, $relation_type) {
    if ('preconnect' === $relation_type) {
        $urls[] = array(
            'href' => 'https://fonts.googleapis.com',
        );
        $urls[] = array(
            'href' => 'https://fonts.gstatic.com',
        );
    }
    return $urls;
}
add_filter('wp_resource_hints', 'sohrabi_spices_resource_hints', 10, 2);

/**
 * Disable Gutenberg CSS on frontend if not needed
 */
function sohrabi_spices_disable_gutenberg_css() {
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');
    wp_dequeue_style('wc-block-style');
}
// Uncomment if not using Gutenberg blocks
// add_action('wp_enqueue_scripts', 'sohrabi_spices_disable_gutenberg_css', 100);

/**
 * Minify HTML output
 */
function sohrabi_spices_minify_html($buffer) {
    if (is_admin()) {
        return $buffer;
    }
    
    // Remove comments
    $buffer = preg_replace('/<!--[^>]*>/', '', $buffer);
    
    // Remove whitespace between tags
    $buffer = preg_replace('/>\s+</', '><', $buffer);
    
    return $buffer;
}
// Uncomment for production
// add_action('wp_footer', 'sohrabi_spices_minify_html');
