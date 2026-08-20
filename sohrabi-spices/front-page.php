<?php
/**
 * Front Page Template
 *
 * Homepage with hero, categories, featured products
 *
 * @package Sohrabi_Spices
 * @since 1.0.0
 */

get_header();
?>

<main id="primary" class="site-main">
    
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-content">
            <h1 class="hero-title"><?php esc_html_e('Experience the Taste of Quality', 'sohrabi-spices'); ?></h1>
            <p class="hero-subtitle"><?php esc_html_e('Premium spices and seasonings for your kitchen', 'sohrabi-spices'); ?></p>
            <a href="<?php echo esc_url(get_permalink(get_option('woocommerce_shop_page_id'))); ?>" class="button button-primary button-large">
                <?php esc_html_e('Shop Now', 'sohrabi-spices'); ?>
            </a>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories-section">
        <div class="container">
            <h2 class="section-title"><?php esc_html_e('Shop by Category', 'sohrabi-spices'); ?></h2>
            
            <div class="categories-grid">
                <?php
                $product_categories = get_terms(array(
                    'taxonomy'   => 'product_cat',
                    'number'     => 6,
                    'hide_empty' => true,
                    'parent'     => 0,
                ));

                if ($product_categories && !is_wp_error($product_categories)) :
                    foreach ($product_categories as $category) :
                        $thumbnail_id = get_term_meta($category->term_id, 'thumbnail_id', true);
                        $image_url = $thumbnail_id ? wp_get_attachment_url($thumbnail_id) : wc_placeholder_img_src();
                        ?>
                        <a href="<?php echo esc_url(get_term_link($category)); ?>" class="category-card">
                            <div class="category-image">
                                <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($category->name); ?>">
                            </div>
                            <h3 class="category-name"><?php echo esc_html($category->name); ?></h3>
                        </a>
                        <?php
                    endforeach;
                endif;
                ?>
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="featured-products-section">
        <div class="container">
            <h2 class="section-title"><?php esc_html_e('Featured Products', 'sohrabi-spices'); ?></h2>
            
            <?php
            echo do_shortcode('[products limit="8" columns="4" visibility="featured"]');
            ?>
        </div>
    </section>

    <!-- Brand Advantages -->
    <section class="advantages-section">
        <div class="container">
            <div class="advantages-grid">
                <div class="advantage-card">
                    <div class="advantage-icon">✨</div>
                    <h3><?php esc_html_e('Premium Quality', 'sohrabi-spices'); ?></h3>
                    <p><?php esc_html_e('Carefully selected spices from the best sources', 'sohrabi-spices'); ?></p>
                </div>
                <div class="advantage-card">
                    <div class="advantage-icon">🌿</div>
                    <h3><?php esc_html_e('100% Natural', 'sohrabi-spices'); ?></h3>
                    <p><?php esc_html_e('No additives, pure and natural products', 'sohrabi-spices'); ?></p>
                </div>
                <div class="advantage-card">
                    <div class="advantage-icon">🚚</div>
                    <h3><?php esc_html_e('Fast Delivery', 'sohrabi-spices'); ?></h3>
                    <p><?php esc_html_e('Quick shipping to your doorstep', 'sohrabi-spices'); ?></p>
                </div>
                <div class="advantage-card">
                    <div class="advantage-icon">🔒</div>
                    <h3><?php esc_html_e('Secure Payment', 'sohrabi-spices'); ?></h3>
                    <p><?php esc_html_e('Safe and encrypted transactions', 'sohrabi-spices'); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Best Sellers -->
    <section class="bestsellers-section">
        <div class="container">
            <h2 class="section-title"><?php esc_html_e('Best Sellers', 'sohrabi-spices'); ?></h2>
            
            <?php
            echo do_shortcode('[products limit="8" columns="4" best_selling="true"]');
            ?>
        </div>
    </section>

    <!-- About Section -->
    <section class="about-section">
        <div class="container">
            <div class="about-content">
                <h2 class="section-title"><?php esc_html_e('About Sohrabi Spices', 'sohrabi-spices'); ?></h2>
                <p><?php esc_html_e('We are committed to bringing you the finest selection of spices and seasonings. Our products are sourced from trusted suppliers and carefully packaged to ensure freshness and quality.', 'sohrabi-spices'); ?></p>
                <a href="<?php echo esc_url(get_permalink(get_page_by_path('about-us'))); ?>" class="button button-secondary">
                    <?php esc_html_e('Learn More', 'sohrabi-spices'); ?>
                </a>
            </div>
        </div>
    </section>

</main>

<?php
get_footer();
