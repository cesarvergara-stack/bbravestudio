<?php
/**
 * BBRAVE.STUDIO — functions.php
 * Theme setup · Custom Post Types · Enqueues · Menus · Options
 */

defined('ABSPATH') || exit;

/* ═══════════════════════════════════════════════════
   THEME SETUP
   ═══════════════════════════════════════════════════ */
function bbrave_setup() {
    load_theme_textdomain('bbrave', get_template_directory() . '/languages');

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form','comment-form','comment-list','gallery','caption','style','script']);
    add_theme_support('custom-logo', [
        'height'      => 40,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ]);

    // Custom image sizes
    add_image_size('bbrave-work-thumb',  400, 533, true);   // 3:4 portrait
    add_image_size('bbrave-work-hero',  1400, 788, true);   // 16:9 hero
    add_image_size('bbrave-gallery',     800, 1067, true);  // 3:4 gallery

    register_nav_menus([
        'primary' => __('Primary Navigation', 'bbrave'),
        'footer'  => __('Footer Navigation',  'bbrave'),
    ]);
}
add_action('after_setup_theme', 'bbrave_setup');


/* ═══════════════════════════════════════════════════
   ENQUEUE STYLES & SCRIPTS
   ═══════════════════════════════════════════════════ */
function bbrave_enqueue() {
    $v = wp_get_theme()->get('Version');

    // Google Fonts
    wp_enqueue_style(
        'bbrave-fonts',
        'https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Space+Grotesk:wght@300;400;500&display=swap',
        [],
        null
    );

    // Main stylesheet
    wp_enqueue_style('bbrave-main', get_template_directory_uri() . '/assets/css/main.css', ['bbrave-fonts'], $v);

    // Main script (deferred)
    wp_enqueue_script('bbrave-main', get_template_directory_uri() . '/assets/js/main.js', [], $v, true);
}
add_action('wp_enqueue_scripts', 'bbrave_enqueue');


/* ═══════════════════════════════════════════════════
   CUSTOM POST TYPE — WORKS
   ═══════════════════════════════════════════════════ */
function bbrave_register_cpt_works() {
    $labels = [
        'name'               => _x('Works', 'post type general name', 'bbrave'),
        'singular_name'      => _x('Work', 'post type singular name', 'bbrave'),
        'menu_name'          => _x('Works', 'admin menu', 'bbrave'),
        'add_new'            => __('Add New Work', 'bbrave'),
        'add_new_item'       => __('Add New Work', 'bbrave'),
        'edit_item'          => __('Edit Work', 'bbrave'),
        'new_item'           => __('New Work', 'bbrave'),
        'view_item'          => __('View Work', 'bbrave'),
        'search_items'       => __('Search Works', 'bbrave'),
        'not_found'          => __('No works found', 'bbrave'),
        'not_found_in_trash' => __('No works found in trash', 'bbrave'),
    ];

    register_post_type('bbrave_work', [
        'labels'             => $labels,
        'public'             => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'show_in_rest'       => true,
        'menu_icon'          => 'dashicons-portfolio',
        'menu_position'      => 5,
        'supports'           => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields', 'page-attributes'],
        'has_archive'        => 'works',
        'rewrite'            => ['slug' => 'works', 'with_front' => false],
        'publicly_queryable' => true,
        'query_var'          => true,
    ]);

    // Work Category taxonomy
    register_taxonomy('work_category', 'bbrave_work', [
        'label'        => __('Work Categories', 'bbrave'),
        'hierarchical' => true,
        'show_in_rest' => true,
        'rewrite'      => ['slug' => 'work-category'],
    ]);
}
add_action('init', 'bbrave_register_cpt_works');


/* ═══════════════════════════════════════════════════
   CUSTOM POST TYPE — GALLERY
   ═══════════════════════════════════════════════════ */
function bbrave_register_cpt_gallery() {
    $labels = [
        'name'          => _x('Gallery Items', 'post type general name', 'bbrave'),
        'singular_name' => _x('Gallery Item', 'post type singular name', 'bbrave'),
        'menu_name'     => _x('Gallery', 'admin menu', 'bbrave'),
        'add_new'       => __('Add Image', 'bbrave'),
        'add_new_item'  => __('Add New Gallery Image', 'bbrave'),
        'edit_item'     => __('Edit Gallery Image', 'bbrave'),
    ];

    register_post_type('bbrave_gallery', [
        'labels'         => $labels,
        'public'         => true,
        'show_ui'        => true,
        'show_in_menu'   => true,
        'show_in_rest'   => true,
        'menu_icon'      => 'dashicons-images-alt2',
        'menu_position'  => 6,
        'supports'       => ['title', 'thumbnail', 'page-attributes'],
        'has_archive'    => 'gallery',
        'rewrite'        => ['slug' => 'gallery', 'with_front' => false],
    ]);
}
add_action('init', 'bbrave_register_cpt_gallery');


/* ═══════════════════════════════════════════════════
   CUSTOM META BOXES — WORK
   ═══════════════════════════════════════════════════ */
function bbrave_register_meta_boxes() {
    add_meta_box(
        'bbrave_work_details',
        __('Work Details', 'bbrave'),
        'bbrave_work_details_callback',
        'bbrave_work',
        'side',
        'high'
    );
}
add_action('add_meta_boxes', 'bbrave_register_meta_boxes');

function bbrave_work_details_callback($post) {
    wp_nonce_field('bbrave_work_nonce', 'bbrave_work_nonce');
    $year     = get_post_meta($post->ID, '_bbrave_work_year',     true);
    $subtitle = get_post_meta($post->ID, '_bbrave_work_subtitle', true);
    $tags     = get_post_meta($post->ID, '_bbrave_work_tags',     true);
    $hover    = get_post_meta($post->ID, '_bbrave_work_hover_img', true);
    ?>
    <p>
        <label for="bbrave_year"><strong><?php _e('Year', 'bbrave'); ?></strong></label><br>
        <input type="number" id="bbrave_year" name="bbrave_year"
               value="<?php echo esc_attr($year ?: date('Y')); ?>"
               style="width:100%">
    </p>
    <p>
        <label for="bbrave_subtitle"><strong><?php _e('Subtitle (e.g. -/ Branding & Identity)', 'bbrave'); ?></strong></label><br>
        <input type="text" id="bbrave_subtitle" name="bbrave_subtitle"
               value="<?php echo esc_attr($subtitle); ?>"
               style="width:100%">
    </p>
    <p>
        <label for="bbrave_tags"><strong><?php _e('Tags (comma-separated)', 'bbrave'); ?></strong></label><br>
        <input type="text" id="bbrave_tags" name="bbrave_tags"
               value="<?php echo esc_attr($tags); ?>"
               style="width:100%">
    </p>
    <p>
        <label for="bbrave_hover_img"><strong><?php _e('Hover Preview Image URL (optional)', 'bbrave'); ?></strong></label><br>
        <input type="url" id="bbrave_hover_img" name="bbrave_hover_img"
               value="<?php echo esc_attr($hover); ?>"
               style="width:100%">
        <small><?php _e('Overrides featured image thumbnail for list hover. Leave blank to use featured image.', 'bbrave'); ?></small>
    </p>
    <?php
}

function bbrave_save_work_meta($post_id) {
    if (!isset($_POST['bbrave_work_nonce'])) return;
    if (!wp_verify_nonce($_POST['bbrave_work_nonce'], 'bbrave_work_nonce')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    $fields = ['year' => '_bbrave_work_year', 'subtitle' => '_bbrave_work_subtitle',
               'tags' => '_bbrave_work_tags', 'hover_img' => '_bbrave_work_hover_img'];

    foreach ($fields as $input => $meta_key) {
        if (isset($_POST['bbrave_' . $input])) {
            update_post_meta($post_id, $meta_key, sanitize_text_field($_POST['bbrave_' . $input]));
        }
    }
}
add_action('save_post_bbrave_work', 'bbrave_save_work_meta');


/* ═══════════════════════════════════════════════════
   FLUSH REWRITE ON ACTIVATION
   ═══════════════════════════════════════════════════ */
function bbrave_activate() {
    bbrave_register_cpt_works();
    bbrave_register_cpt_gallery();
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'bbrave_activate');
add_action('after_switch_theme', function() { flush_rewrite_rules(); });


/* ═══════════════════════════════════════════════════
   TEMPLATE HELPERS
   ═══════════════════════════════════════════════════ */

/**
 * Render the custom cursor HTML
 */
function bbrave_cursor() {
    echo '<div id="bbrave-cur" aria-hidden="true"></div>';
    echo '<div id="bbrave-cur-ring" aria-hidden="true"></div>';
}

/**
 * Render the curtain overlay
 */
function bbrave_curtain() {
    echo '<div id="bbrave-curtain" aria-hidden="true"></div>';
}

/**
 * Render the floating hover image element
 */
function bbrave_float_img() {
    echo '<div id="bbrave-float" aria-hidden="true"><img src="" alt=""></div>';
}

/**
 * Render the ticker bar
 */
function bbrave_ticker() {
    $items = ['Brand Identity', 'Art Direction', 'Creative Direction',
              'Visual Systems', 'Strategy', 'Naming'];
    $double = array_merge($items, $items); // duplicate for seamless loop
    echo '<div class="bbrave-ticker" aria-hidden="true"><div class="bbrave-ticker__track">';
    foreach ($double as $item) {
        echo '<span>' . esc_html($item) . ' <span class="bbrave-ticker__dot"></span></span>';
    }
    echo '</div></div>';
}

/**
 * Get hover image URL for a work post
 * Uses custom URL if set, falls back to featured image thumbnail
 */
function bbrave_get_hover_img($post_id) {
    $custom = get_post_meta($post_id, '_bbrave_work_hover_img', true);
    if ($custom) return esc_url($custom);

    $thumb_id = get_post_thumbnail_id($post_id);
    if ($thumb_id) {
        $src = wp_get_attachment_image_src($thumb_id, 'bbrave-work-thumb');
        return $src ? esc_url($src[0]) : '';
    }
    return '';
}

/**
 * Get tags array for a work post
 */
function bbrave_get_work_tags($post_id) {
    $raw = get_post_meta($post_id, '_bbrave_work_tags', true);
    if (!$raw) {
        // fall back to work_category terms
        $terms = get_the_terms($post_id, 'work_category');
        if ($terms && !is_wp_error($terms)) {
            return wp_list_pluck($terms, 'name');
        }
        return [];
    }
    return array_map('trim', explode(',', $raw));
}


/* ═══════════════════════════════════════════════════
   EXCERPT LENGTH
   ═══════════════════════════════════════════════════ */
add_filter('excerpt_length', fn() => 25, 999);
add_filter('excerpt_more',   fn() => '');


/* ═══════════════════════════════════════════════════
   DISABLE EMOJI (performance)
   ═══════════════════════════════════════════════════ */
remove_action('wp_head',             'print_emoji_detection_script', 7);
remove_action('wp_print_styles',     'print_emoji_styles');
remove_action('admin_print_scripts', 'print_emoji_detection_script');
remove_action('admin_print_styles',  'print_emoji_styles');


/* ═══════════════════════════════════════════════════
   BODY CLASS
   ═══════════════════════════════════════════════════ */
add_filter('body_class', function($classes) {
    global $post;
    if (is_singular('bbrave_work'))    $classes[] = 'is-work-single';
    if (is_post_type_archive('bbrave_work')) $classes[] = 'is-works-archive';
    if (is_page('gallery'))            $classes[] = 'is-gallery';
    if (is_page('about'))              $classes[] = 'is-about';
    if (is_page('contact'))            $classes[] = 'is-contact';
    return $classes;
});
