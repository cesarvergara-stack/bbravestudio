<?php
/**
 * Generic Page — used if no specific template is selected
 */
get_header();
the_post();
?>

<main class="site-main" id="main" role="main"
      style="padding: 7rem 2.2rem 5rem; max-width: 820px">

    <h1 class="fade-in" style="font-family:var(--serif);font-size:clamp(2.5rem,6vw,5rem);
       line-height:1;letter-spacing:-.01em;margin-bottom:3rem">
        <?php the_title(); ?>
    </h1>

    <div class="fade-in d1" style="font-size:.9rem;line-height:1.85;color:var(--ink2)">
        <?php the_content(); ?>
    </div>

</main>

<?php get_footer(); ?>
