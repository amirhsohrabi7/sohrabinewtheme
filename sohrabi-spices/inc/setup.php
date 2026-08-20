<?php
/**
 * Theme Setup
 *
 * @package Sohrabi_Spices
 * @since 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme setup function
 */
function sohrabi_spices_setup() {
    // Add default posts and comments RSS feed links to head
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title
    add_theme_support('title-tag');

    // Enable support for Post Thumbnails
    add_theme_support('post-thumbnails');
    
    // Set post thumbnail size
    set_post_thumbnail_size(600, 400, true);
    
    // Add custom image sizes for products
    add_image_size('sohrabi-product-card', 400, 400, true);
    add_image_size('sohrabi-product-large', 800, 800, true);

    // Register navigation menus
    register_nav_menus(array(
        'primary' => esc_html__('Primary Menu', 'sohrabi-spices'),
        'footer'  => esc_html__('Footer Menu', 'sohrabi-spices'),
        'mobile'  => esc_html__('Mobile Menu', 'sohrabi-spices'),
    ));

    // Switch default core markup for various elements to HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    // Add theme support for selective refresh for widgets
    add_theme_support('customize-selective-refresh-widgets');

    // Add support for core custom logo
    add_theme_support('custom-logo', array(
        'height'      => 60,
        'width'       => 200,
        'flex-width'  => true,
        'flex-height' => true,
    ));

    // Add support for custom background
    add_theme_support('custom-background');

    // Add support for responsive embeds
    add_theme_support('responsive-embeds');

    // Add support for full and wide align images
    add_theme_support('align-wide');

    // Add support for editor styles
    add_theme_support('editor-styles');

    // Add support for custom line height in editor
    add_theme_support('custom-line-height');

    // Add support for experimental link color
    add_theme_support('experimental-link-color');

    // WooCommerce support
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');

    // Custom color palette
    add_theme_support('editor-color-palette', array(
        array(
            'name'  => esc_html__('Primary', 'sohrabi-spices'),
            'slug'  => 'primary',
            'color' => '#8B4513',
        ),
        array(
            'name'  => esc_html__('Primary Hover', 'sohrabi-spices'),
            'slug'  => 'primary-hover',
            'color' => '#A0522D',
        ),
        array(
            'name'  => esc_html__('Background', 'sohrabi-spices'),
            'slug'  => 'background',
            'color' => '#FAFAFA',
        ),
        array(
            'name'  => esc_html__('Surface', 'sohrabi-spices'),
            'slug'  => 'surface',
            'color' => '#FFFFFF',
        ),
        array(
            'name'  => esc_html__('Text', 'sohrabi-spices'),
            'slug'  => 'text',
            'color' => '#1A1A1A',
        ),
        array(
            'name'  => esc_html__('Text Secondary', 'sohrabi-spices'),
            'slug'  => 'text-secondary',
            'color' => '#666666',
        ),
    ));
}
add_action('after_setup_theme', 'sohrabi_spices_setup');

/**
 * Set the content width in pixels
 */
function sohrabi_spices_content_width() {
    $GLOBALS['content_width'] = apply_filters('sohrabi_spices_content_width', 1100);
}
add_action('after_setup_theme', 'sohrabi_spices_content_width', 0);

/**
 * Register widget areas
 */
function sohrabi_spices_widgets_init() {
    register_sidebar(array(
        'name'          => esc_html__('Sidebar', 'sohrabi-spices'),
        'id'            => 'sidebar-1',
        'description'   => esc_html__('Add widgets here.', 'sohrabi-spices'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));

    register_sidebar(array(
        'name'          => esc_html__('Shop Sidebar', 'sohrabi-spices'),
        'id'            => 'shop-sidebar',
        'description'   => esc_html__('Widgets for shop pages.', 'sohrabi-spices'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => esc_html__('Footer', 'sohrabi-spices'),
        'id'            => 'footer-1',
        'description'   => esc_html__('Add widgets here.', 'sohrabi-spices'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'sohrabi_spices_widgets_init');
