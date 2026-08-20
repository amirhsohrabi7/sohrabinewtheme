<?php
/**
 * The main template file
 *
 * @package Sohrabi_Spices
 * @since 1.0.0
 */

get_header();
?>

<main id="primary" class="site-main">
    <div class="container">
        <?php
        if (is_home() && !is_front_page()) :
            ?>
            <header>
                <h1 class="page-title"><?php single_post_title(); ?></h1>
            </header>
            <?php
        endif;

        if (have_posts()) :
            ?>
            <div class="posts-grid">
                <?php
                while (have_posts()) :
                    the_post();
                    get_template_part('templates/content', get_post_type());
                endwhile;
                ?>
            </div>

            <?php
            the_posts_pagination(array(
                'mid_size'  => 2,
                'prev_text' => __('Previous', 'sohrabi-spices'),
                'next_text' => __('Next', 'sohrabi-spices'),
            ));

        else :
            get_template_part('templates/content', 'none');
        endif;
        ?>
    </div>
</main>

<?php
get_footer();
