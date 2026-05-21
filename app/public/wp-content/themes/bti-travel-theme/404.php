<?php
/**
 * 404 Page Template
 *
 * Standalone layout — no site header / footer.
 */

$img_uri   = get_template_directory_uri() . '/images';
$video_uri = get_template_directory_uri() . '/videos/404-body-vid.mp4';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class( 'error404-standalone' ); ?>>
<?php wp_body_open(); ?>

<main id="primary" class="error-404-page py-3">
    <div class="error-404-page__inner">

        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="error-404-page__logo" rel="home" aria-label="<?php bloginfo( 'name' ); ?>">
            <img src="<?php echo esc_url( $img_uri . '/logo-BTItravel-green-text.png' ); ?>"
                 alt="<?php bloginfo( 'name' ); ?>"
                 width="200" height="60" loading="eager">
        </a>

        <div class="error-404-page__media">
            <video class="error-404-page__video"
                   src="<?php echo esc_url( $video_uri ); ?>"
                   autoplay muted loop playsinline
                   aria-hidden="true"></video>
        </div>

        <h1 class="error-404-page__code">404</h1>

        

        <h2 class="error-404-page__title"><?php esc_html_e( 'Page Not Found', 'bti-travel' ); ?></h2>

        <p class="error-404-page__desc">
            <?php esc_html_e( "Looks like this destination doesn't exist.", 'bti-travel' ); ?>
            <br>
            <?php esc_html_e( "Let's get you back on track.", 'bti-travel' ); ?>
        </p>

        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="error-404-page__cta mt-4">
            <span class="error-404-page__cta-text">
                <span><?php esc_html_e( 'Back to home', 'bti-travel' ); ?></span>
                <span><?php esc_html_e( 'Explore more', 'bti-travel' ); ?></span>
            </span>
            <span class="error-404-page__cta-icon" aria-hidden="true">
                <i class="bi bi-arrow-right"></i>
            </span>
        </a>

    </div>
</main>

<?php wp_footer(); ?>
</body>
</html>
