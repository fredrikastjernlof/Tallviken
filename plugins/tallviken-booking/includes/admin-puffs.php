<?php

defined('ABSPATH') || exit;

// Register the puff form
add_action('admin_menu', function () {
    $hook = add_submenu_page(
        '',
        'Skapa puff',
        'Skapa puff',
        'manage_options',
        'tallviken-puff-form',
        'tallviken_puff_form_page'
    );

    add_action('load-' . $hook, 'tallviken_prepare_puff_form');
});

// Prepare form processing and media uploader
function tallviken_prepare_puff_form()
{
    if (!current_user_can('manage_options')) {
        wp_die('Du saknar behörighet.');
    }

    // Validate the selected puff
    if (isset($_GET['puff_id'])) {
        $puff_id = absint($_GET['puff_id']);

        if (
            !$puff_id ||
            get_post_type($puff_id) !== 'tallviken_puff' ||
            !current_user_can('edit_post', $puff_id)
        ) {
            wp_die('Puffen kan inte redigeras.');
        }
    }

    if (function_exists('acf_form_head')) {
        wp_enqueue_media();
        acf_form_head();
    }
}

// Render the puff form
function tallviken_puff_form_page()
{
    if (!function_exists('acf_form')) {
        echo '<p>Advanced Custom Fields behöver vara aktiverat.</p>';
        return;
    }

    $puff_id = absint($_GET['puff_id'] ?? 0);
    $is_editing = $puff_id > 0;
?>
    <div class="wrap tallviken-admin">
        <h1>
            <?php echo $is_editing ? 'Redigera puff' : 'Skapa puff'; ?>
        </h1>

        <?php acf_form([
            'post_id' => $is_editing ? $puff_id : 'new_post',
            'new_post' => [
                'post_type' => 'tallviken_puff',
                'post_status' => 'publish'
            ],
            'post_title' => true,
            'post_content' => false,
            'submit_value' => 'Spara puff',
            'return' => admin_url('edit.php?post_type=tallviken_puff')
        ]); ?>
    </div>
<?php
}

// Redirect to the custom puff creation form
add_action('load-post-new.php', function () {
    if (
        current_user_can('manage_options') &&
        isset($_GET['post_type']) &&
        $_GET['post_type'] === 'tallviken_puff'
    ) {
        wp_safe_redirect(
            admin_url('admin.php?page=tallviken-puff-form')
        );
        exit;
    }
});

// Redirect to the custom puff editing form
add_action('load-post.php', function () {
    $puff_id = absint($_GET['post'] ?? 0);

    if (
        current_user_can('manage_options') &&
        get_post_type($puff_id) === 'tallviken_puff' &&
        ($_GET['action'] ?? '') === 'edit' &&
        current_user_can('edit_post', $puff_id)
    ) {
        wp_safe_redirect(
            admin_url('admin.php?page=tallviken-puff-form&puff_id=' . $puff_id)
        );
        exit;
    }
});
