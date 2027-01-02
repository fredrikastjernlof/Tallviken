<?php get_header(); ?>

<?php
$hero_image = get_field('hero_image');
$hero_tagline = get_field('hero_tagline');
$hero_button = get_field('hero_button');
$intro_heading = get_field('intro_heading');
$intro_text = get_field('intro_text');
$puff_ids = [
    get_field('puff_left'),
    get_field('puff_center'),
    get_field('puff_right')
];

$hero_image_url = wp_get_attachment_image_url($hero_image, 'full');
?>

<main id="main-content">
    <div class="hero"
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
    </div>
    <section class="home-intro">
        <div class="home-intro__content">
            <h1><?php echo esc_html($intro_heading); ?></h1>

            <?php echo wpautop(esc_html($intro_text)); ?>
        </div>
    </section>
    <div class="home-puffs">
        <div class="home-puffs__container">

            <?php foreach ($puff_ids as $puff_id) : ?>

                <?php
                if (!$puff_id || get_post_status($puff_id) !== 'publish') {
                    continue;
                }

                $image = get_field('puff_image', $puff_id);
                $description = get_field('puff_description', $puff_id);
                $button = get_field('puff_button', $puff_id);
                ?>

                <article class="home-puff">

                    <?php echo wp_get_attachment_image(
                        $image,
                        'medium_large',
                        false,
                        ['class' => 'home-puff__image']
                    ); ?>

                    <div class="home-puff__content">
                        <h2><?php echo esc_html(get_the_title($puff_id)); ?></h2>

                        <?php echo wpautop(esc_html($description)); ?>

                        <?php if (!empty($button['url']) && !empty($button['title'])) : ?>
                            <a class="button button-accent" href="<?php echo esc_url($button['url']); ?>">
                                <?php echo esc_html($button['title']); ?>
                            </a>
                        <?php endif; ?>
                    </div>

                </article>

            <?php endforeach; ?>

        </div>

        <div class="home-puffs__controls" hidden>
            <button type="button" class="puff-prev" aria-label="Föregående puff">
                <span aria-hidden="true"></span>
            </button>

            <div class="home-puffs__dots" aria-hidden="true"></div>

            <button type="button" class="puff-next" aria-label="Nästa puff">
                <span aria-hidden="true"></span>
            </button>
        </div>
    </div>

</main>

<?php get_footer(); ?>