<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#primary">
        <?php esc_html_e('Skip to content', 'sohrabi-spices'); ?>
    </a>

    <?php
    // Show transaction header for cart/checkout, regular header otherwise
    if (is_cart() || is_checkout()) {
        get_template_part('parts/transaction-header');
    } else {
        get_template_part('parts/header');
    }
    ?>

    <div id="content" class="site-content">
