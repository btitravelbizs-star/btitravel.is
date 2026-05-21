<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Minibus Tours &amp; Private Tours in Iceland | Back To Iceland Travel</title>
    <meta name="description" content="BTI travel is a family run company that specializes in tourism in Iceland and has an excellent reputation in the tourist industry in Iceland.">

    <!-- Open Graph -->
    <meta property="og:title" content="Minibus Tours &amp; Private Tours in Iceland | Back To Iceland Traveloy">
    <meta property="og:description" content="BTI travel is a family run company that specializes in tourism in Iceland and has an excellent reputation in the tourist industry in Iceland.">
    <meta property="og:image" content="<?php echo esc_url( get_template_directory_uri() . '/images/preview.jpg' ); ?>">
    <meta property="og:url" content="<?php echo esc_url( home_url( '/' ) ); ?>">
    <meta property="og:type" content="website">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Minibus Tours &amp; Private Tours in Iceland | Back To Iceland Travel">
    <meta name="twitter:description" content="BTI travel is a family run company that specializes in tourism in Iceland and has an excellent reputation in the tourist industry in Iceland.">
    <meta name="twitter:image" content="<?php echo esc_url( get_template_directory_uri() . '/images/preview.jpg' ); ?>">

    <!-- Canonical -->
    <link rel="canonical" href="<?php echo esc_url( home_url( '/' ) ); ?>">

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="sr-only" href="#home"><?php esc_html_e( 'Skip to content', 'bti-travel' ); ?></a>

<?php
$bti_force_solid_header = is_page_template( [ 'page-cancellation.php', 'page-terms.php', 'page-cookies.php' ] );
$bti_header_classes     = 'site-header px-xxl-5' . ( $bti_force_solid_header ? ' is-scrolled' : '' );
?>
<header id="masthead" class="<?php echo esc_attr( $bti_header_classes ); ?>" role="banner"<?php echo $bti_force_solid_header ? ' data-nav-force-solid="true"' : ''; ?>>
    <div class="header-inner container-fluid p-xxl-5">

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
                        // Current path for active-state matching
                        $current_path = '/' . trim( wp_parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH ), '/' );

                        // Sub-menu items with their paths
                        $sub = [
                            '/tailor-made-tours'  => __( 'Tailor-Made Tours',       'bti-travel' ),
                            '/mini-bus-day-tours' => __( 'Mini Bus Day Tours',      'bti-travel' ),
                            '/northern-lights'    => __( 'Northern Lights',         'bti-travel' ),
                            '/private-airport-transfer'   => __( 'Private Airport Transfer','bti-travel' ),
                        ];

                        // Check if current page is a sub-menu child of "All Tours"
                        $is_sub_active = isset( $sub[ $current_path ] );
                        $is_tours      = $current_path === '/tours' || $is_sub_active || is_post_type_archive( 'tour' ) || is_singular( 'tour' );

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
                            '<li class="menu-item%s"><a href="%s">%s</a></li>',
                            $current_path === '/private-tours' ? ' current-menu-item' : '',
                            esc_url( home_url( '/private-tours' ) ),
                            esc_html__( 'Private Tours', 'bti-travel' )
                        );

                        // All Tours — dropdown trigger only (no link)
                        $tours_classes = 'menu-item menu-item-has-children';
                        if ( $is_tours ) {
                            $tours_classes .= ' current-menu-ancestor';
                        }
                        printf( '<li class="%s">', esc_attr( $tours_classes ) );
                        printf( '<a href="#" aria-haspopup="true" aria-expanded="false" onclick="return false;">%s</a>', esc_html__( 'All Tours', 'bti-travel' ) );
                        echo '<ul class="sub-menu">';
                        foreach ( $sub as $path => $label ) {
                            printf(
                                '<li class="menu-item%s"><a href="%s">%s</a></li>',
                                $current_path === $path ? ' current-menu-item' : '',
                                esc_url( home_url( $path ) ),
                                esc_html( $label )
                            );
                        }
                        echo '</ul>';
                        echo '</li>';

                        // About Us
                        printf(
                            '<li class="menu-item%s"><a href="%s">%s</a></li>',
                            $current_path === '/about-us' ? ' current-menu-item' : '',
                            esc_url( home_url( '/about-us' ) ),
                            esc_html__( 'About Us', 'bti-travel' )
                        );

                        echo '</ul>';
                    },
                ] );
                ?>
            </div>

            <!-- Mobile-only: social icons at bottom of open menu panel -->
            <div class="site-nav__actions">
                <?php get_template_part( 'template-parts/components/header-social' ); ?>
            </div>
        </nav>

        <!-- Right: social icons + CTA -->
        <div class="header-actions">
            <?php get_template_part( 'template-parts/components/header-actions' ); ?>
        </div>

    </div>
</header>
