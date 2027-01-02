<?php

// Prevent direct access
defined('ABSPATH') || exit;

// Enqueue theme styles
function tallviken_enqueue_assets()
{
    wp_enqueue_style(
        'tallviken-main',
        get_template_directory_uri() . '/assets/css/main.css',
        [],
        filemtime(get_template_directory() . '/assets/css/main.css')
    );

    if (is_front_page()) {
        wp_enqueue_script(
            'tallviken-puffs',
            get_template_directory_uri() . '/assets/js/puffs.js',
            [],
            filemtime(get_template_directory() . '/assets/js/puffs.js'),
            true
        );
    }
}

add_action('wp_enqueue_scripts', 'tallviken_enqueue_assets');

// Configure theme features
function tallviken_theme_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');

    register_nav_menus([
        'primary' => 'Huvudmeny'
    ]);
}

add_action('after_setup_theme', 'tallviken_theme_setup');
