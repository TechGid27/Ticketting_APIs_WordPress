<?php
/**
 * Theme Setup: Widget areas, image sizes, and additional theme configurations
 */

add_action('widgets_init', 'commerce_ticketing_widgets_init');
function commerce_ticketing_widgets_init()
{
    register_sidebar(array(
        'name'          => __('Sidebar', 'commercetickettingapis'),
        'id'            => 'sidebar-1',
        'description'   => __('Add widgets here.', 'commercetickettingapis'),
        'before_widget' => '<section id="%1$s" class="widget glass-card p-6 mb-6 %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title text-sm font-semibold text-primary uppercase tracking-wider mb-4">',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => __('Footer Column 1', 'commercetickettingapis'),
        'id'            => 'footer-1',
        'description'   => __('Footer widget area column 1', 'commercetickettingapis'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="text-sm font-semibold text-[var(--text-muted)] uppercase tracking-widest mb-5">',
        'after_title'   => '</h3>',
    ));

    register_sidebar(array(
        'name'          => __('Footer Column 2', 'commercetickettingapis'),
        'id'            => 'footer-2',
        'description'   => __('Footer widget area column 2', 'commercetickettingapis'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="text-sm font-semibold text-[var(--text-muted)] uppercase tracking-widest mb-5">',
        'after_title'   => '</h3>',
    ));
}

add_filter('excerpt_length', 'commerce_ticketing_excerpt_length');
function commerce_ticketing_excerpt_length($length)
{
    return 25;
}

add_filter('excerpt_more', 'commerce_ticketing_excerpt_more');
function commerce_ticketing_excerpt_more($more)
{
    return '...';
}

add_filter('body_class', 'commerce_ticketing_body_classes');
function commerce_ticketing_body_classes($classes)
{
    if (is_singular()) $classes[] = 'singular';
    if (is_active_sidebar('sidebar-1')) $classes[] = 'has-sidebar';
    return $classes;
}
