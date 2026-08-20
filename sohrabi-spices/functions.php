<?php
/**
 * Sohrabi Spices Theme Functions
 *
 * @package Sohrabi_Spices
 * @since 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Define theme constants
 */
define('SOHRABI_SPICES_VERSION', '1.0.0');
define('SOHRABI_SPICES_DIR', get_template_directory());
define('SOHRABI_SPICES_URI', get_template_directory_uri());

/**
 * Require core files
 */
require_once SOHRABI_SPICES_DIR . '/inc/setup.php';
require_once SOHRABI_SPICES_DIR . '/inc/enqueue.php';
require_once SOHRABI_SPICES_DIR . '/inc/woocommerce.php';
require_once SOHRABI_SPICES_DIR . '/inc/performance.php';
require_once SOHRABI_SPICES_DIR . '/inc/accessibility.php';
