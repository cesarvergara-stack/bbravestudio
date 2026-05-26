<?php
/**
 * Template Name: About
 * Template for the About page
 */
get_header();
the_post();
?>

<main class="site-main" id="main" role="main">

    <!-- ── HERO ── -->
    <div class="about-hero">
        <div class="about-label">Bbrave Studio</div>
        <h1 class="about-big fade-in">
            Creative direction is not<br>
            a finishing layer, but<br>
            the <em>starting point.</em>
        </h1>
    </div>

    <!-- ── BODY GRID ── -->
    <div class="about-body-grid">
        <div class="about-body fade-in">
            <?php
            $content = get_the_content();
            if ($content) {
                echo apply_filters('the_content', $content);
            } else { ?>
            <p>We focus on understanding brands at their origin: their purpose, cultural context, and the people behind them. We design identities that don't just look good, but carry character, coherence, and intent.</p>
            <p>We collaborate with original products, emerging businesses, and people aiming to build something meaningful. We partner with startups and established brands to shape identities, launch products, and create digital experiences that perform as well as they look.</p>
            <p>We are involved throughout the entire process — from insight and strategy to design and activation. We understand that every brand operates at a different scale, with different timelines and needs.</p>
            <p>Creative studio based in Santiago, Chile. Working with brands across Latin America and beyond to build identities that last.</p>
            <?php } ?>
        </div>

        <div class="about-photos fade-in d2">
            <?php
            // Pull up to 3 images from page's attached media or featured image
            $about_imgs = get_post_meta(get_the_ID(), '_bbrave_about_images', true);
            $img_ids    = $about_imgs ? array_filter(array_map('intval', explode(',', $about_imgs))) : [];

            if (!empty($img_ids)) :
                foreach (array_slice($img_ids, 0, 3) as $idx => $att_id) :
                    $src = wp_get_attachment_image_src($att_id, 'bbrave-work-thumb');
                    if ($src) : ?>
                    <div class="about-photo" <?php if ($idx === 2) echo 'style="grid-column:1/-1;aspect-ratio:16/9"'; ?>>
                        <img src="<?php echo esc_url($src[0]); ?>"
                             alt=""
                             loading="lazy"
                             <?php if ($idx === 2) echo 'style="aspect-ratio:16/9"'; ?>>
                    </div>
                    <?php endif;
                endforeach;
            else :
                // Placeholder blocks when no images are set
                for ($p = 0; $p < 3; $p++) : ?>
                <div class="about-photo" <?php if ($p === 2) echo 'style="grid-column:1/-1;aspect-ratio:16/9;background:#d4cfc7"'; ?>
                     style="background:#d4cfc7"></div>
                <?php endfor;
            endif; ?>
        </div>
    </div>

    <!-- ── SERVICES ── -->
    <div class="services-section">
        <h2>Services</h2>
        <div class="services-grid">

            <div class="svc-card fade-in">
                <div class="svc-head">
                    <div class="svc-name">Branding &amp; Identity</div>
                    <div class="svc-code">(Studio / Signal™)</div>
                </div>
                <p class="svc-text">We build brands through creative direction. We don't start from assets, but from a central idea that defines how a brand thinks, speaks, and looks. The outcome is an identity with intent, tension, and long-term consistency.</p>
            </div>

            <div class="svc-card fade-in d1">
                <div class="svc-head">
                    <div class="svc-name">Design</div>
                    <div class="svc-code">(System / Sight©)</div>
                </div>
                <p class="svc-text">Design is the materialization of the concept. We translate creative direction into visual systems where form, rhythm, and contrast operate with purpose. This is the construction of a precise, flexible language.</p>
            </div>

            <div class="svc-card fade-in d2">
                <div class="svc-head">
                    <div class="svc-name">Art &amp; Creative Direction</div>
                    <div class="svc-code">(Concept / Core™)</div>
                </div>
                <p class="svc-text">We define and govern how the brand expresses itself across every touchpoint. From imagery to narrative, each decision follows a unified vision, ensuring consistency, clarity, and distinctiveness.</p>
            </div>

            <div class="svc-card fade-in d3">
                <div class="svc-head">
                    <div class="svc-name">Strategy &amp; Consulting</div>
                    <div class="svc-code">(Origin / Output®)</div>
                </div>
                <p class="svc-text">Strategy provides the framework that makes the work coherent. We align logic and intuition to identify tensions, opportunities, and territory — enabling deliberate, directional decisions rather than reactive ones.</p>
            </div>

        </div>
    </div>

</main>

<?php get_footer(); ?>
