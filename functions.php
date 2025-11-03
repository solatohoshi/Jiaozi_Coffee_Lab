<?php

function wangcoffee_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('custom-logo');
    add_theme_support('post-thumbnails');
    // Register navigation menu
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'wangcoffeetheme'),
    ));
}

add_action('after_setup_theme', 'wangcoffee_theme_setup');

function wangcoffee_enqueue_assets() {
    wp_enqueue_style('wangcoffee', get_template_directory_uri() . '/assets/css/style.css');
    wp_enqueue_script('wangcoffee', get_template_directory_uri() . '/assets/js/main.js', array(), false, true);
}
add_action('wp_enqueue_scripts', 'wangcoffee_enqueue_assets');

function wangcoffee_customize_register($wp_customize) {
    // Section
    $wp_customize->add_section('contact_button_section', array(
        'title' => __('Contact Button', 'wangcoffee'),
        'priority' => 30,
    ));

    // Email setting
    $wp_customize->add_setting('contact_button_email', array(
        'default' => 'bai9010@outlook.com',
        'sanitize_callback' => 'sanitize_email',
    ));

    // Button text
    $wp_customize->add_setting('contact_button_text', array(
        'default' => 'Contact Me',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    // Controls
    $wp_customize->add_control('contact_button_email_control', array(
        'label' => __('Contact Email', 'wangcoffee'),
        'section' => 'contact_button_section',
        'settings' => 'contact_button_email',
        'type' => 'email',
    ));

    $wp_customize->add_control('contact_button_text_control', array(
        'label' => __('Button Text', 'wangcoffee'),
        'section' => 'contact_button_section',
        'settings' => 'contact_button_text',
        'type' => 'text',
    ));
}
add_action('customize_register', 'wangcoffee_customize_register');

?>