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

    add_action('load-' . $hook, 'tallviken_prepare_content_form');
});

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
        <h2>Hero</h2>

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
