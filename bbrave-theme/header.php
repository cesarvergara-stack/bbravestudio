<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php bbrave_cursor(); ?>
<?php bbrave_curtain(); ?>
<?php bbrave_float_img(); ?>

<nav class="bbrave-nav" role="navigation" aria-label="<?php esc_attr_e('Primary', 'bbrave'); ?>">

    <a href="<?php echo esc_url(home_url('/')); ?>" class="bbrave-nav__logo">
        bbrave.studio
    </a>

    <ul class="bbrave-nav__links">
        <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'bbrave'); ?></a></li>
        <li><a href="<?php echo esc_url(home_url('/gallery/')); ?>"><?php esc_html_e('Gallery', 'bbrave'); ?></a></li>
        <li><a href="<?php echo esc_url(home_url('/about/')); ?>"><?php esc_html_e('About', 'bbrave'); ?></a></li>
        <li><a href="<?php echo esc_url(home_url('/works/')); ?>"><?php esc_html_e('Work', 'bbrave'); ?></a></li>
    </ul>

    <span class="bbrave-nav__label">(Bbrave® / Santiago™)</span>

    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="bbrave-nav__contact">
        contact
    </a>

</nav>
