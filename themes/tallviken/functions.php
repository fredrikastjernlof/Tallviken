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
}

add_action('wp_enqueue_scripts', 'tallviken_enqueue_assets');