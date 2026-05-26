<?php
/**
 * Single Work — bbrave_work post type
 */
get_header();

while (have_posts()) : the_post();
    $post_id  = get_the_ID();
    $year     = get_post_meta($post_id, '_bbrave_work_year',     true) ?: date('Y');
    $subtitle = get_post_meta($post_id, '_bbrave_work_subtitle', true);
    $tags     = bbrave_get_work_tags($post_id);
    $hero_url = get_the_post_thumbnail_url(null, 'bbrave-work-hero');

    // Additional gallery images from ACF or custom meta (stored as attachment IDs, comma-separated)
    $gallery_ids_raw = get_post_meta($post_id, '_bbrave_work_gallery', true);
    $gallery_ids     = $gallery_ids_raw ? array_filter(array_map('intval', explode(',', $gallery_ids_raw))) : [];
?>

<main class="site-main" id="main" role="main">
    <article class="work-single">

        <!-- Back link -->
        <a class="work-single__back" href="<?php echo esc_url(get_post_type_archive_link('bbrave_work')); ?>">
            ← <?php esc_html_e('All Works', 'bbrave'); ?>
        </a>

        <!-- Header -->
        <div class="work-single__header fade-in">
            <h1 class="work-single__title"><?php the_title(); ?></h1>
            <div class="work-single__meta">
                <?php if ($subtitle) : ?>
                    <div class="work-single__cat"><?php echo esc_html($subtitle); ?></div>
                <?php endif; ?>
                <div class="work-single__year"><?php echo esc_html($year); ?></div>
                <?php if (!empty($tags)) : ?>
                    <div class="work-row__tags" style="justify-content:flex-end;margin-top:.8rem">
                        <?php foreach ($tags as $tag) : ?>
                            <span class="work-tag"><?php echo esc_html($tag); ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Featured / Hero Image -->
        <?php if ($hero_url) : ?>
        <img class="work-single__featured fade-in d1"
             src="<?php echo esc_url($hero_url); ?>"
             alt="<?php the_title_attribute(); ?>"
             loading="lazy">
        <?php endif; ?>

        <!-- Body: Description + Gallery -->
        <div class="work-single__body">

            <div class="work-single__desc fade-in d1">
                <?php
                $content = get_the_content();
                if ($content) {
                    echo apply_filters('the_content', $content);
                } else {
                    $excerpt = get_the_excerpt();
                    if ($excerpt) echo '<p>' . esc_html($excerpt) . '</p>';
                }
                ?>
            </div>

            <?php if (!empty($gallery_ids)) : ?>
            <div class="work-single__gallery fade-in d2">
                <?php foreach ($gallery_ids as $att_id) :
                    $src = wp_get_attachment_image_src($att_id, 'bbrave-work-thumb');
                    if ($src) : ?>
                    <img src="<?php echo esc_url($src[0]); ?>"
                         alt="<?php echo esc_attr(get_post_meta($att_id, '_wp_attachment_image_alt', true)); ?>"
                         loading="lazy">
                    <?php endif;
                endforeach; ?>
            </div>
            <?php endif; ?>

        </div>

        <!-- Next/Prev navigation -->
        <?php
        $prev = get_previous_post(false, '', 'bbrave_work');
        $next = get_next_post(false, '', 'bbrave_work');
        if ($prev || $next) : ?>
        <nav class="work-nav" aria-label="<?php esc_attr_e('Work Navigation', 'bbrave'); ?>"
             style="display:flex;justify-content:space-between;border-top:1px solid var(--border);padding-top:2rem;margin-top:4rem">
            <?php if ($prev) : ?>
            <a href="<?php echo esc_url(get_permalink($prev->ID)); ?>"
               style="font-family:var(--serif);font-size:1rem;color:var(--mid);text-decoration:none">
                ← <?php echo esc_html(get_the_title($prev->ID)); ?>
            </a>
            <?php else: echo '<span></span>'; endif; ?>
            <?php if ($next) : ?>
            <a href="<?php echo esc_url(get_permalink($next->ID)); ?>"
               style="font-family:var(--serif);font-size:1rem;color:var(--mid);text-decoration:none">
                <?php echo esc_html(get_the_title($next->ID)); ?> →
            </a>
            <?php endif; ?>
        </nav>
        <?php endif; ?>

    </article>
</main>

<?php
endwhile;
get_footer();
?>
