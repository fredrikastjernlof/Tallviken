<?php

/**
 * Plugin Name: Tallviken Booking
 * Description: Content administration and booking management.
 * Version: 1.0.0
 * Author: Fredrika Stjernlöf
 */

defined('ABSPATH') || exit;

// Register content administration
add_action('admin_menu', function () {
    $hook = add_menu_page(
        'Redigera startsidan',
        'Innehåll',
        'manage_options',
        'tallviken-content',
        'tallviken_content_page',
        'dashicons-admin-page',
        3
    );
    add_submenu_page(
        'tallviken-content',
        'Redigera startsidan',
        'Startsida',
        'manage_options',
        'tallviken-content',
        'tallviken_content_page'
    );

    add_action('load-' . $hook, 'tallviken_prepare_content_form');
}, 9);

// Prepare ACF form
function tallviken_prepare_content_form()
{
    $page_id = (int) get_option('page_on_front');

    if (!$page_id || !current_user_can('edit_post', $page_id)) {
        wp_die('Du saknar behörighet att redigera startsidan.');
    }

    if (function_exists('acf_form_head')) {
        wp_enqueue_media();
        acf_form_head();
    }
}

// Render homepage administration
function tallviken_content_page()
{
    $page_id = (int) get_option('page_on_front');

    if (!function_exists('acf_form')) {
        echo '<p>Advanced Custom Fields behöver vara aktiverat.</p>';
        return;
    }
?>

    <div class="wrap tallviken-admin">
        <h1>Redigera startsidan</h1>

        <?php
        acf_form([
            'post_id' => $page_id,
            'post_title' => false,
            'post_content' => false,
            'submit_value' => 'Spara ändringar',
            'updated_message' => 'Ändringarna har sparats.',
            'return' => admin_url('admin.php?page=tallviken-content&updated=true')
        ]);
        ?>
    </div>

<?php
}

// Register promotional cards
add_action('init', function () {
    register_post_type('tallviken_puff', [
        'labels' => [
            'name' => 'Puffar',
            'singular_name' => 'Puff',
            'add_new' => 'Lägg till puff',
            'add_new_item' => 'Skapa ny puff',
            'edit_item' => 'Redigera puff'
        ],
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => 'tallviken-content',
        'show_in_rest' => false,
        'supports' => ['title'],
        'has_archive' => false,
        'rewrite' => false
    ]);
});

require_once __DIR__ . '/includes/admin-puffs.php';

// Enqueue custom administration styles
add_action('admin_enqueue_scripts', function () {
    $pages = [
        'tallviken-content',
        'tallviken-puff-form'
    ];

    if (!in_array($_GET['page'] ?? '', $pages, true)) {
        return;
    }

    wp_enqueue_style(
        'tallviken-admin',
        plugin_dir_url(__FILE__) . 'assets/css/admin.css',
        [],
        filemtime(__DIR__ . '/assets/css/admin.css')
    );
});