<?php
/**
 * CommerceTickettingAPIs Theme Functions
 */

define('COMMERCE_TICKETTING_VERSION', '2.0.0');

require_once get_template_directory() . '/inc/theme-setup.php';
require_once get_template_directory() . '/inc/seo.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/icons.php';
require_once get_template_directory() . '/inc/api.php';
require_once get_template_directory() . '/inc/context.php';

add_action('wp_enqueue_scripts', 'commerce_ticketing_enqueue_scripts');
function commerce_ticketing_enqueue_scripts()
{
    wp_enqueue_style(
        'commerce-ticketing-tailwind',
        get_template_directory_uri() . '/assets/css/tailwind.css',
        array(),
        COMMERCE_TICKETTING_VERSION
    );

    wp_enqueue_style(
        'commerce-ticketing-style',
        get_stylesheet_uri(),
        array('commerce-ticketing-tailwind'),
        COMMERCE_TICKETTING_VERSION
    );

    wp_enqueue_script(
        'commerce-ticketing-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        COMMERCE_TICKETTING_VERSION,
        true
    );

    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}

add_action('after_setup_theme', 'commerce_ticketing_theme_setup');
function commerce_ticketing_theme_setup()
{
    load_theme_textdomain('commercetickettingapis', get_template_directory() . '/languages');

    add_theme_support('wp-block-styles');
    add_theme_support('align-wide');
    add_theme_support('responsive-embeds');
    add_theme_support('custom-line-height');
    add_theme_support('custom-spacing');
    add_theme_support('custom-units');

    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
        'navigation-widgets',
    ));

    add_theme_support('post-thumbnails');
    set_post_thumbnail_size(1200, 675, true);
    add_image_size('commerce-ticketing-card', 600, 400, true);
    add_image_size('commerce-ticketing-wide', 1600, 600, true);

    add_theme_support('custom-logo', array(
        'height'      => 60,
        'width'       => 240,
        'flex-height' => true,
        'flex-width'  => true,
    ));

    add_theme_support('title-tag');
    add_theme_support('automatic-feed-links');

    register_nav_menus(array(
        'primary' => __('Primary Menu', 'commercetickettingapis'),
        'footer'  => __('Footer Menu', 'commercetickettingapis'),
    ));

    add_theme_support('widgets');
    add_theme_support('customize-selective-refresh-widgets');
}
