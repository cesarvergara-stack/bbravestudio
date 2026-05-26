<?php
/**
 * Works Archive — List all bbrave_work posts
 */
get_header();

$works = new WP_Query([
    'post_type'      => 'bbrave_work',
    'posts_per_page' => -1,
    'orderby'        => 'menu_order',
    'order'          => 'ASC',
]);

$total = $works->found_posts;
?>

<main class="site-main" id="main" role="main">

    <header class="works-header">
        <h1>Work<em style="font-style:italic;font-family:var(--serif)">s</em></h1>
        <div class="works-header__label">(Works / all˙)</div>
    </header>

    <div class="works-list" role="list">
        <?php
        $i = 1;
        if ($works->have_posts()) :
            while ($works->have_posts()) : $works->the_post();
                $post_id  = get_the_ID();
                $subtitle = get_post_meta($post_id, '_bbrave_work_subtitle', true);
                $tags     = bbrave_get_work_tags($post_id);
                $hover    = bbrave_get_hover_img($post_id);
                $num      = str_pad($i, 2, '0', STR_PAD_LEFT);
                $delay    = ($i % 4 === 0) ? '' : 'd' . (($i - 1) % 3 + 1);
        ?>

        <a class="work-row fade-in <?php echo esc_attr($delay); ?>"
           href="<?php the_permalink(); ?>"
           role="listitem"
           <?php if ($hover) : ?>data-hover-img="<?php echo esc_url($hover); ?>"<?php endif; ?>>

            <span class="work-row__num"><?php echo esc_html($num); ?></span>

            <div class="work-row__info">
                <div class="work-row__name"><?php the_title(); ?></div>
                <?php if ($subtitle) : ?>
                    <div class="work-row__sub"><?php echo esc_html($subtitle); ?></div>
                <?php endif; ?>
            </div>

            <?php if (!empty($tags)) : ?>
            <div class="work-row__tags" aria-label="<?php esc_attr_e('Tags', 'bbrave'); ?>">
                <?php foreach (array_slice($tags, 0, 2) as $tag) : ?>
                    <span class="work-tag"><?php echo esc_html($tag); ?></span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <span class="work-row__arrow" aria-hidden="true">→</span>
        </a>

        <?php
                $i++;
            endwhile;
            wp_reset_postdata();
        else :
            echo '<p style="padding:3rem 2.2rem;color:var(--mid)">';
            esc_html_e('No works published yet.', 'bbrave');
            echo '</p>';
        endif;
        ?>
    </div>

</main>

<?php get_footer(); ?>
