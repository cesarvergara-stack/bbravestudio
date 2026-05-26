<?php
/**
 * Template Name: Gallery
 * Displays bbrave_gallery CPT posts as a masonry grid
 */
get_header();

$gallery_items = new WP_Query([
    'post_type'      => 'bbrave_gallery',
    'posts_per_page' => -1,
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
]);
?>

<main class="site-main" id="main" role="main">

    <div class="gallery-header">
        <h1><em>Gallery</em></h1>
    </div>

    <div class="gallery-grid" role="list">
        <?php
        $i = 1;
        if ($gallery_items->have_posts()) :
            while ($gallery_items->have_posts()) : $gallery_items->the_post();
                $thumb = get_the_post_thumbnail_url(null, 'bbrave-gallery');
                $title = get_the_title();
                $delay_class = 'd' . (($i - 1) % 4 + 1);
                if ($i % 4 === 0) $delay_class = '';
                if ($thumb) : ?>
                <div class="gallery-cell fade-in <?php echo esc_attr($delay_class); ?>" role="listitem">
                    <img src="<?php echo esc_url($thumb); ?>"
                         alt="<?php echo esc_attr($title); ?>"
                         loading="lazy">
                </div>
                <?php endif;
                $i++;
            endwhile;
            wp_reset_postdata();
        else : ?>
            <p style="padding:3rem 2.2rem;color:var(--mid);grid-column:1/-1">
                <?php esc_html_e('No gallery items published yet.', 'bbrave'); ?>
            </p>
        <?php endif; ?>
    </div>

</main>

<?php get_footer(); ?>
