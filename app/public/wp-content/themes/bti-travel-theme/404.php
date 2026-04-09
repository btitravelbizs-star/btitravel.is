<?php
/**
 * 404 Page Template
 */
get_header();
?>

<main id="primary" class="section">
    <div class="container">
        <div class="error-404">
            <div class="error-code">404</div>
            <h1><?php esc_html_e( 'Page Not Found', 'bti-travel' ); ?></h1>
            <p class="text-muted" style="max-width:480px;margin:1rem auto 2rem;">
                <?php esc_html_e( 'Looks like this destination doesn\'t exist. Let\'s get you back on track.', 'bti-travel' ); ?>
            </p>
            <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary"><?php esc_html_e( 'Back to Home', 'bti-travel' ); ?></a>
                <a href="<?php echo esc_url( home_url( '/tours' ) ); ?>" class="btn btn--outline"><?php esc_html_e( 'Browse Tours', 'bti-travel' ); ?></a>
            </div>

            <div style="margin-top:3rem;">
                <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="search-form" style="max-width:480px;margin:0 auto;">
                    <input type="search" name="s" placeholder="<?php esc_attr_e( 'Search destinations, tours&hellip;', 'bti-travel' ); ?>">
                    <button type="submit" class="btn btn--primary"><?php esc_html_e( 'Search', 'bti-travel' ); ?></button>
                </form>
            </div>
        </div>
    </div>
</main>

<?php get_footer(); ?>
