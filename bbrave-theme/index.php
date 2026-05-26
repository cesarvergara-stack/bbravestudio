<?php
/**
 * Fallback index template — redirects to front page
 * WordPress requires this file to exist.
 */
get_header();
?>

<main class="site-main" id="main" role="main" style="padding: 7rem 2.2rem 5rem">

    <?php if (have_posts()) : ?>

        <div class="works-header">
            <h1 style="font-family:var(--serif);font-size:clamp(3rem,7vw,6rem);line-height:1">
                <?php the_archive_title(); ?>
            </h1>
        </div>

        <div class="works-list">
            <?php while (have_posts()) : the_post(); ?>
            <a class="work-row" href="<?php the_permalink(); ?>">
                <span class="work-row__num">—</span>
                <div>
                    <div class="work-row__name"><?php the_title(); ?></div>
                    <div class="work-row__sub"><?php echo get_the_date(); ?></div>
                </div>
                <span class="work-row__arrow">→</span>
            </a>
            <?php endwhile; ?>
        </div>

        <div style="padding: 2rem 2.2rem">
            <?php the_posts_pagination(); ?>
        </div>

    <?php else : ?>

        <p style="color:var(--mid)">
            <?php esc_html_e('Nothing found.', 'bbrave'); ?>
        </p>

    <?php endif; ?>

</main>

<?php get_footer(); ?>
