<?php
/**
 * Front Page Template — Bbrave.Studio Home
 */
get_header();

// Fetch latest 2 works for hero gallery
$hero_works = new WP_Query([
    'post_type'      => 'bbrave_work',
    'posts_per_page' => 2,
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
]);
?>

<main class="site-main" id="main" role="main">

    <div class="home-inner">

        <!-- ── LEFT COLUMN ── -->
        <div class="home-left">
            <p class="home-tag">
                <?php esc_html_e('Independent Brand Design Studio', 'bbrave'); ?>
            </p>

            <div>
                <h1 class="home-title fade-in">
                    Brand<br><em>Design</em><br>Studio
                </h1>
                <p class="home-desc fade-in d2">
                    <?php esc_html_e('Working through art & creative direction. Building brands with purpose, character, and intent.', 'bbrave'); ?>
                </p>
            </div>
        </div>

        <!-- ── RIGHT COLUMN — Hero Gallery ── -->
        <div class="home-right" aria-hidden="true">
            <div class="home-gallery">
                <?php
                if ($hero_works->have_posts()) :
                    while ($hero_works->have_posts()) : $hero_works->the_post();
                        $thumb = get_the_post_thumbnail_url(null, 'bbrave-work-hero');
                        if ($thumb) : ?>
                            <div class="home-gallery__item">
                                <img src="<?php echo esc_url($thumb); ?>"
                                     alt="<?php the_title_attribute(); ?>"
                                     loading="lazy">
                            </div>
                        <?php endif;
                    endwhile;
                    wp_reset_postdata();
                endif;
                ?>
            </div>
        </div>

    </div><!-- .home-inner -->

    <div class="home-bottom" aria-hidden="true">
        <span class="home-location">
            <?php esc_html_e('Based in Santiago // Chile', 'bbrave'); ?>
        </span>
        <span class="home-scroll-hint">Scroll ↓</span>
    </div>

</main>

<?php get_footer(); ?>
