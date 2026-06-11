<?php
/**
 * Theme Customizer settings
 */

add_action('customize_register', 'commerce_ticketing_customize_register');
function commerce_ticketing_customize_register($wp_customize)
{
    $wp_customize->add_section('commerce_ticketing_theme_options', array(
        'title'    => __('Theme Options', 'commercetickettingapis'),
        'priority' => 130,
    ));

    $wp_customize->add_setting('primary_color', array(
        'default'           => '#2563eb',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'refresh',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'primary_color', array(
        'label'    => __('Primary Color', 'commercetickettingapis'),
        'section'  => 'colors',
        'settings' => 'primary_color',
    )));

    $wp_customize->add_setting('header_layout', array(
        'default'           => 'default',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('header_layout', array(
        'label'   => __('Header Layout', 'commercetickettingapis'),
        'section' => 'commerce_ticketing_theme_options',
        'type'    => 'select',
        'choices' => array(
            'default' => __('Default', 'commercetickettingapis'),
            'centered' => __('Centered', 'commercetickettingapis'),
        ),
    ));

    $wp_customize->add_setting('footer_text', array(
        'default'           => '',
        'sanitize_callback' => 'wp_kses_post',
    ));

    $wp_customize->add_control('footer_text', array(
        'label'       => __('Footer Copyright Text', 'commercetickettingapis'),
        'section'     => 'commerce_ticketing_theme_options',
        'type'        => 'textarea',
    ));
}
