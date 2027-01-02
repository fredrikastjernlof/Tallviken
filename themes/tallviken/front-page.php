<?php get_header(); ?>

<?php
$hero_image = get_field('hero_image');
$hero_tagline = get_field('hero_tagline');
$hero_button = get_field('hero_button');
$hero_image_url = wp_get_attachment_image_url($hero_image, 'full');

$intro_heading = get_field('intro_heading');
$intro_text = get_field('intro_text');
$puff_ids = [
    get_field('puff_left'),
    get_field('puff_center'),
    get_field('puff_right')
];
$activities_image = get_field('activities_image');
$activities_image_url = wp_get_attachment_image_url($activities_image, 'full');
$activities_heading = get_field('activities_heading');
$activities_description = get_field('activities_description');
$activities_button = get_field('activities_button');

$news_heading = get_field('news_heading');
$news_intro = get_field('news_intro');

$news_posts = get_posts([
    'post_type' => 'post',
    'post_status' => 'publish',
    'numberposts' => 2,
    'orderby' => 'date',
    'order' => 'DESC'
]);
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
                <a class="button button-accent"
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
                            <a class="button button-primary" href="<?php echo esc_url($button['url']); ?>">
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
    <section class="home-activities"
        <?php if ($activities_image_url) : ?>
        style="<?php echo esc_attr('background-image: url("' . esc_url_raw($activities_image_url) . '");'); ?>"
        <?php endif; ?>>

        <div class="home-activities__content">
            <h2><?php echo esc_html($activities_heading); ?></h2>

            <?php echo wpautop(esc_html($activities_description)); ?>

            <?php if (!empty($activities_button['url']) && !empty($activities_button['title'])) : ?>
                <a class="button button-accent" href="<?php echo esc_url($activities_button['url']); ?>">
                    <?php echo esc_html($activities_button['title']); ?>
                </a>
            <?php endif; ?>
        </div>

    </section>

    <section class="home-news">
        <div class="home-news__intro">
            <h2><?php echo esc_html($news_heading); ?></h2>

            <?php echo wpautop(esc_html($news_intro)); ?>
        </div>

        <div class="home-news__list">
            <div class="home-news__container">

                <?php foreach ($news_posts as $news_post) : ?>

                    <article class="home-news__item">

                        <?php echo get_the_post_thumbnail(
                            $news_post,
                            'medium_large',
                            ['class' => 'home-news__image']
                        ); ?>

                        <div class="home-news__content">
                            <h3><?php echo esc_html(get_the_title($news_post)); ?></h3>

                            <?php echo wpautop(esc_html(get_the_excerpt($news_post))); ?>

                            <a class="button button-primary" href="<?php echo esc_url(get_permalink($news_post)); ?>">
                                Läs inlägget
                            </a>
                        </div>

                    </article>

                <?php endforeach; ?>

            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>