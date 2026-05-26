<?php
/**
 * Template Name: Contact
 * Contact page with large email hero and info grid
 */
get_header();
the_post();

$email = get_post_meta(get_the_ID(), '_bbrave_contact_email', true) ?: 'hola@bbrave.studio';
$phone = get_post_meta(get_the_ID(), '_bbrave_contact_phone', true) ?: '+56 9 6208 0410';
$insta = get_post_meta(get_the_ID(), '_bbrave_contact_instagram', true) ?: '@wearebbrave.studio';
?>

<main class="site-main" id="main" role="main">

    <!-- ── EMAIL HERO ── -->
    <div class="contact-hero">
        <div class="contact-big fade-in">
            <a href="mailto:<?php echo esc_attr($email); ?>">
                <?php echo esc_html($email); ?>
            </a>
        </div>
        <div class="contact-sub fade-in d2">
            Let's build something<br><em>worth remembering.</em>
        </div>
    </div>

    <!-- ── INFO GRID ── -->
    <div class="contact-info-grid">

        <div class="contact-col fade-in">
            <h3><?php esc_html_e('Email', 'bbrave'); ?></h3>
            <a href="mailto:<?php echo esc_attr($email); ?>">
                <?php echo esc_html($email); ?>
            </a>
        </div>

        <div class="contact-col fade-in d1">
            <h3><?php esc_html_e('Phone', 'bbrave'); ?></h3>
            <a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', $phone)); ?>">
                <?php echo esc_html($phone); ?>
            </a>
        </div>

        <div class="contact-col fade-in d2">
            <h3><?php esc_html_e('Social', 'bbrave'); ?></h3>
            <a href="https://instagram.com" target="_blank" rel="noopener">
                <?php echo esc_html($insta); ?>
            </a>
        </div>

        <div class="contact-col fade-in">
            <h3><?php esc_html_e('Location', 'bbrave'); ?></h3>
            <p>Santiago, Chile</p>
        </div>

        <div class="contact-col fade-in d1">
            <h3><?php esc_html_e('Studio', 'bbrave'); ?></h3>
            <p>Independent Brand<br>Design Studio</p>
        </div>

        <?php
        // Optional: Contact Form 7 shortcode
        $cf7_id = get_post_meta(get_the_ID(), '_bbrave_cf7_id', true);
        if ($cf7_id && function_exists('wpcf7_contact_form')) : ?>
        <div class="contact-col fade-in d2" style="grid-column:1/-1;padding-top:3rem;padding-bottom:3rem">
            <h3 style="margin-bottom:2rem"><?php esc_html_e('Send a message', 'bbrave'); ?></h3>
            <?php echo do_shortcode('[contact-form-7 id="' . intval($cf7_id) . '" title="Contact"]'); ?>
        </div>
        <?php else : ?>
        <div class="contact-col fade-in d2">
            <h3><?php esc_html_e('Est.', 'bbrave'); ?></h3>
            <p>Santiago<br>2019 ——</p>
        </div>
        <?php endif; ?>

    </div>

</main>

<?php get_footer(); ?>
