<?php get_header(); ?>

<main id="main-content">
    <section class="hero">
        <div class="hero-content">
            <img
                class="hero-logo"
                src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/branding/logo-light.svg'); ?>"
                alt="Tallviken Gård">

            <p class="hero-tagline">– Nära naturen. Långt från vardagen.</p>

            <a class="button button-primary"
                href="<?php echo esc_url(home_url('/om-oss/')); ?>">
                Hitta ledigt boende
            </a>
        </div>
    </section>
</main>

<?php get_footer(); ?>