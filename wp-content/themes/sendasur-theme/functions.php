<?php
/**
 * Senda Sur Theme Functions
 *
 * @package SendaSur
 * @version 1.0.0
 */

defined('ABSPATH') || exit;

define('SENDASUR_VERSION', '1.0.0');
define('SENDASUR_DIR', get_template_directory());
define('SENDASUR_URI', get_template_directory_uri());

/**
 * Theme Setup
 */
function sendasur_setup() {
    load_theme_textdomain('sendasur', SENDASUR_DIR . '/languages');

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', [
        'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'
    ]);
    add_theme_support('custom-logo', [
        'height'      => 100,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
    add_theme_support('automatic-feed-links');
    add_theme_support('responsive-embeds');

    set_post_thumbnail_size(1200, 675, true);
    add_image_size('sendasur-card', 600, 375, true);
    add_image_size('sendasur-hero', 1920, 800, true);

    register_nav_menus([
        'primary' => __('Menu Principal', 'sendasur'),
        'footer'  => __('Menu Footer', 'sendasur'),
    ]);
}
add_action('after_setup_theme', 'sendasur_setup');

/**
 * Enqueue Scripts & Styles
 */
function sendasur_scripts() {
    wp_enqueue_style(
        'sendasur-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700;800&display=swap',
        [],
        null
    );

    wp_enqueue_style(
        'sendasur-main',
        SENDASUR_URI . '/assets/css/main.css',
        [],
        SENDASUR_VERSION
    );

    wp_enqueue_style(
        'sendasur-style',
        get_stylesheet_uri(),
        ['sendasur-main'],
        SENDASUR_VERSION
    );

    wp_enqueue_script(
        'sendasur-main',
        SENDASUR_URI . '/assets/js/main.js',
        [],
        SENDASUR_VERSION,
        true
    );
}
add_action('wp_enqueue_scripts', 'sendasur_scripts');

/**
 * Widget Areas
 */
function sendasur_widgets() {
    register_sidebar([
        'name'          => __('Sidebar', 'sendasur'),
        'id'            => 'sidebar-1',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ]);

    register_sidebar([
        'name'          => __('Footer 1', 'sendasur'),
        'id'            => 'footer-1',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ]);

    register_sidebar([
        'name'          => __('Footer 2', 'sendasur'),
        'id'            => 'footer-2',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ]);

    register_sidebar([
        'name'          => __('Footer 3', 'sendasur'),
        'id'            => 'footer-3',
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ]);
}
add_action('widgets_init', 'sendasur_widgets');

/**
 * Excerpt length
 */
function sendasur_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'sendasur_excerpt_length');

function sendasur_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'sendasur_excerpt_more');

/**
 * Helper: Post category badge
 */
function sendasur_category_badge($post_id = null) {
    $categories = get_the_category($post_id);
    if (empty($categories)) return '';

    $cat = $categories[0];
    $color_map = [
        'ambiente'  => 'badge-ambiente',
        'ddhh'      => 'badge-ddhh',
        'cultura'   => 'badge-cultura',
        'educacion' => 'badge-educacion',
        'genero'    => 'badge-genero',
        'economia'  => 'badge-economia',
    ];

    $class = $color_map[$cat->slug] ?? 'badge-ambiente';
    return '<span class="card__badge ' . esc_attr($class) . '">' . esc_html($cat->name) . '</span>';
}

/**
 * Helper: Reading time
 */
function sendasur_reading_time($post_id = null) {
    $content = get_post_field('post_content', $post_id ?: get_the_ID());
    $words = str_word_count(strip_tags($content));
    $minutes = max(1, ceil($words / 200));
    return $minutes . ' min de lectura';
}

/**
 * Helper: Custom logo or site title
 */
function sendasur_logo() {
    if (has_custom_logo()) {
        the_custom_logo();
    } else {
        echo '<div class="site-branding-text">';
        echo '<span class="site-title"><a href="' . esc_url(home_url('/')) . '">' . get_bloginfo('name') . '</a></span>';
        $desc = get_bloginfo('description');
        if ($desc) {
            echo '<span class="site-description">' . esc_html($desc) . '</span>';
        }
        echo '</div>';
    }
}
