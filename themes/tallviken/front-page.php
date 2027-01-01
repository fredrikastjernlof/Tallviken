<?php get_header(); ?>

<?php
$hero_image = get_field('hero_image');
$hero_tagline = get_field('hero_tagline');
$hero_button = get_field('hero_button');

$hero_image_url = wp_get_attachment_image_url($hero_image, 'full');
?>

<main id="main-content">
    <section class="hero"
        <?php if ($hero_image_url) : ?>
        style="<?php echo esc_attr('background-image: url("' . esc_url_raw($hero_image_url) . '");'); ?>"
        <?php endif; ?>>
        <div class="hero-content">
            <img
                class="hero-logo"
                src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/branding/logo-light.svg'); ?>"
                alt="Tallviken Gård">

            <p class="hero-tagline">
                <?php echo esc_html($hero_tagline); ?>
            </p>

            <?php if (!empty($hero_button['url']) && !empty($hero_button['title'])) : ?>
                <a class="button button-primary"
                    href="<?php echo esc_url($hero_button['url']); ?>">
                    <?php echo esc_html($hero_button['title']); ?>
                </a>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>