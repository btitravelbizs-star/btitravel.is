<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="sr-only" href="#home"><?php esc_html_e( 'Skip to content', 'bti-travel' ); ?></a>

<header id="masthead" class="site-header p-0 m-0 p-xxl-5 p-xl-2 p-lg-0 p-md-0 p-sm-2" role="banner">
    <div class="header-inner container-fluid px-0 px-xxl-5 px-xl-2 px-lg-0 px-md-0">

        <!-- Logo -->
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" rel="home" aria-label="<?php bloginfo( 'name' ); ?>">
            <img class="site-logo__img site-logo__img--white"
                 src="<?php echo esc_url( get_template_directory_uri() . '/images/logo-BTItravel-white-text.webp' ); ?>"
                 alt="<?php bloginfo( 'name' ); ?>"
                 width="160" height="48" loading="eager">
            <img class="site-logo__img site-logo__img--dark"
                 src="<?php echo esc_url( get_template_directory_uri() . '/images/logo-BTItravel-black-text.png' ); ?>"
                 alt="<?php bloginfo( 'name' ); ?>"
                 width="160" height="48" loading="eager">
        </a>

        <!-- Mobile toggle -->
        <button class="menu-toggle" aria-controls="site-nav" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle menu', 'bti-travel' ); ?>">
            <span></span><span></span><span></span>
        </button>

        <!-- Nav (center) -->
        <nav id="site-nav" class="site-nav" role="navigation" aria-label="<?php esc_attr_e( 'Primary navigation', 'bti-travel' ); ?>">
            <div class="nav-pill">
                <?php
                wp_nav_menu( [
                    'theme_location' => 'primary',
                    'menu_id'        => 'primary-menu',
                    'container'      => false,
                    'fallback_cb'    => function() {
                        echo '<ul id="primary-menu">';

                        // Home
                        printf(
                            '<li class="menu-item%s"><a href="%s">%s</a></li>',
                            is_front_page() ? ' current-menu-item' : '',
                            esc_url( home_url( '/' ) ),
                            esc_html__( 'Home', 'bti-travel' )
                        );

                        // Private Tours
                        printf(
                            '<li class="menu-item"><a href="%s">%s</a></li>',
                            esc_url( home_url( '/private-tours' ) ),
                            esc_html__( 'Private Tours', 'bti-travel' )
                        );

                        // All Tours — with dropdown
                        echo '<li class="menu-item menu-item-has-children">';
                        printf( '<a href="%s">%s</a>', esc_url( home_url( '/tours' ) ), esc_html__( 'All Tours', 'bti-travel' ) );
                        echo '<ul class="sub-menu">';
                        $sub = [
                            home_url( '/tailor-made-tours' ) => __( 'Tailor-Made Tours',       'bti-travel' ),
                            home_url( '/minibus-day-tours' ) => __( 'Mini Bus Day Tours',       'bti-travel' ),
                            home_url( '/northern-lights' )   => __( 'Northern Lights',          'bti-travel' ),
                            home_url( '/private-transfer' )  => __( 'Private Airport Transfer', 'bti-travel' ),
                        ];
                        foreach ( $sub as $url => $label ) {
                            printf( '<li class="menu-item"><a href="%s">%s</a></li>', esc_url( $url ), esc_html( $label ) );
                        }
                        echo '</ul>';
                        echo '</li>';

                        // About Us
                        printf(
                            '<li class="menu-item"><a href="%s">%s</a></li>',
                            esc_url( home_url( '/about' ) ),
                            esc_html__( 'About Us', 'bti-travel' )
                        );

                        echo '</ul>';
                    },
                ] );
                ?>
            </div>
        </nav>

        <!-- Right: social icons + CTA -->
        <div class="header-actions">
            <?php $img = get_template_directory_uri() . '/images'; ?>
            <div class="header-social">
                <a href="#" aria-label="Facebook">
                    <img src="<?php echo esc_url( "$img/header-icon-facebook.svg" ); ?>" alt="Facebook" width="24" height="24">
                </a>
                <a href="#" aria-label="Instagram">
                    <img src="<?php echo esc_url( "$img/footer-icon-intragram.svg" ); ?>" alt="Instagram" width="24" height="24">
                </a>
                <a href="#" aria-label="TripAdvisor">
                    <img src="<?php echo esc_url( "$img/header-icon-tripadvisory.svg" ); ?>" alt="TripAdvisor" width="36" height="24">
                </a>
                <a href="mailto:info@backtoiceland.is" aria-label="Email">
                    <img src="<?php echo esc_url( "$img/header-icon-email.svg" ); ?>" alt="Email" width="24" height="24">
                </a>
            </div>
            <a href="<?php echo esc_url( home_url( '/contact' ) ); ?>" class="nav-cta">
                <img src="<?php echo esc_url( "$img/header-icon-call.svg" ); ?>" alt="" width="18" height="18" aria-hidden="true">
                <?php esc_html_e( 'Call Now', 'bti-travel' ); ?>
            </a>
        </div>

    </div>
</header>
