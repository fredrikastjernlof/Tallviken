<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <header class="site-header">
        <a class="site-logo" href="<?php echo esc_url(home_url('/')); ?>">
            <img
                src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/branding/logo-light.svg'); ?>"
                alt="Tallviken Gård">
        </a>

        <nav class="main-navigation" aria-label="Huvudmeny">
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'container' => false,
                'menu_class' => 'nav-list',
                'fallback_cb' => false
            ]);
            ?>
        </nav>
    </header>