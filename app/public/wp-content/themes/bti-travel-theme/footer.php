<?php
/**
 * BTI Travel – Footer
 * Matches Figma node 412:2928
 */
$img_uri = get_template_directory_uri() . '/images';
?>
<footer id="colophon" class="site-footer py-2 py-xl-0" role="contentinfo">

    <div class="site-footer__upper p-4 p-xl-5">
        <!-- Logo Footer -->
        <div class="site-footer__logo px-xl-0 px-xxl-5">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php bloginfo( 'name' ); ?>">
                <img class="footer-brand__logo"
                        src="<?php echo esc_url( "$img_uri/logo-BTItravel-white-text.webp" ); ?>"
                        alt="<?php bloginfo( 'name' ); ?>" loading="lazy">
            </a>
        </div>

        <!-- Main content -->
        <div class="site-footer__inner px-xl-0 px-xxl-5">
            <!-- Col 1: Brand + social + payments -->
            <div class="footer-brand">
                <p class="footer-brand__desc">
                    <?php esc_html_e( 'Family-run since 2011, Back To Iceland Travel offers private tours and small-group tours led by friendly local driver-guides who treat every guest like part of the family.', 'bti-travel' ); ?>
                </p>
                <div class="footer-brand__meta">
                    <div class="footer-brand__social">
                        <p class="footer-brand__social-label"><?php esc_html_e( 'FOLLOW US', 'bti-travel' ); ?></p>
                        <div class="footer-brand__social-icons">
                            <a href="https://www.facebook.com/BacktoIcelandtravel/" target="_blank" rel="noopener" aria-label="Facebook">
                                <img src="<?php echo esc_url( "$img_uri/header-icon-facebook.svg" ); ?>" alt="Facebook" width="24" height="24" loading="lazy">
                            </a>
                            <a href="https://www.instagram.com/backtoiceland/" target="_blank" rel="noopener" aria-label="Instagram">
                                <img src="<?php echo esc_url( "$img_uri/header-icon-intagram.svg" ); ?>" alt="Instagram" width="24" height="24" loading="lazy">
                            </a>
                            <a href="https://www.tripadvisor.com/Attraction_Review-g189970-d7114387-Reviews-Back_to_Iceland_travel-Reykjavik_Capital_Region.html" target="_blank" rel="noopener" aria-label="TripAdvisor">
                                <img src="<?php echo esc_url( "$img_uri/footer-icon-tripadvisory.svg" ); ?>" alt="TripAdvisor" width="36" height="24" loading="lazy">
                            </a>
                        </div>
                    </div>
                    <div class="footer-brand__payments">
                        <p class="footer-brand__payments-label"><?php esc_html_e( 'PAYMENTS', 'bti-travel' ); ?></p>
                        <div class="footer-brand__payments-icons">
                            <img src="<?php echo esc_url( "$img_uri/payments-america-express.svg" ); ?>" alt="American Express" width="44" height="24" loading="lazy">
                            <img src="<?php echo esc_url( "$img_uri/payments-mastercard-logo.svg" ); ?>" alt="Mastercard" width="30" height="24" loading="lazy">
                            <img src="<?php echo esc_url( "$img_uri/payments-visa-logo.svg" ); ?>" alt="Visa" width="40" height="24" loading="lazy">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Col 2: Explore -->
            <div class="footer-col">
                <h4 class="footer-col__heading"><?php esc_html_e( 'EXPLORE', 'bti-travel' ); ?></h4>
                <?php
                wp_nav_menu( [
                    'theme_location' => 'footer_explore',
                    'menu_class'     => 'footer-col__list',
                    'container'      => false,
                    'depth'          => 1,
                    'fallback_cb'    => function() {
                        echo '<ul class="footer-col__list">';
                        $links = [
                            '/private-tours'    => 'Private Tours',
                            '/tailor-made-tours' => 'Tailor-Made Tours',
                            '/mini-bus-day-tours' => 'Mini Bus Day Tours',
                            '/northern-lights'  => 'Northern Lights',
                            '/private-airport-transfer' => 'Private Airport Transfer',
                        ];
                        foreach ( $links as $path => $label ) {
                            printf( '<li><a href="%s">%s</a></li>', esc_url( home_url( $path ) ), esc_html__( $label, 'bti-travel' ) );
                        }
                        echo '</ul>';
                    },
                ] );
                ?>
            </div>

            <!-- Col 3: Company -->
            <div class="footer-col">
                <h4 class="footer-col__heading"><?php esc_html_e( 'COMPANY', 'bti-travel' ); ?></h4>
                <?php
                wp_nav_menu( [
                    'theme_location' => 'footer_company',
                    'menu_class'     => 'footer-col__list',
                    'container'      => false,
                    'depth'          => 1,
                    'fallback_cb'    => function() {
                        echo '<ul class="footer-col__list">';
                        $links = [
                            '/faq'          => 'FAQ',
                            '/about-us'        => 'About Us',
                            '/cancellation-policy' => 'Cancellation Policy',
                            '/terms-and-conditions'        => 'Terms and Conditions',
                        ];
                        foreach ( $links as $path => $label ) {
                            printf( '<li><a href="%s">%s</a></li>', esc_url( home_url( $path ) ), esc_html__( $label, 'bti-travel' ) );
                        }
                        echo '</ul>';
                    },
                ] );
                ?>
            </div>

            <!-- Col 4: Contact -->
            <div class="footer-col">
                <h4 class="footer-col__heading"><?php esc_html_e( 'CONTACT', 'bti-travel' ); ?></h4>
                <ul class="footer-col__list">
                    <li class="footer-col__contact-item footer-col__contact-item__first-child">
                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="16" viewBox="0 0 10 16" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M5 0.999629C4.60603 0.999629 4.21593 1.07723 3.85195 1.22799C3.48797 1.37875 3.15726 1.59973 2.87868 1.87831C2.6001 2.15688 2.37913 2.4876 2.22836 2.85158C2.0776 3.21556 2 3.60566 2 3.99963C2 4.39359 2.0776 4.7837 2.22836 5.14768C2.37913 5.51166 2.6001 5.84237 2.87868 6.12095C3.15726 6.39953 3.48797 6.6205 3.85195 6.77127C4.21593 6.92203 4.60603 6.99963 5 6.99963C5.79565 6.99963 6.55871 6.68356 7.12132 6.12095C7.68393 5.55834 8 4.79528 8 3.99963C8 3.20398 7.68393 2.44092 7.12132 1.87831C6.55871 1.3157 5.79565 0.999629 5 0.999629ZM1 3.99963C1.00007 3.22986 1.22226 2.47645 1.63989 1.82982C2.05753 1.18319 2.65288 0.670801 3.3545 0.354136C4.05613 0.0374708 4.83422 -0.0700184 5.59542 0.044566C6.35662 0.15915 7.06858 0.490941 7.64589 1.00013C8.2232 1.50931 8.64132 2.17426 8.85009 2.91518C9.05885 3.65611 9.0494 4.44153 8.82285 5.17722C8.5963 5.9129 8.16229 6.56759 7.57289 7.06272C6.98349 7.55786 6.26374 7.87241 5.5 7.96863V13.4996C5.5 13.6322 5.44732 13.7594 5.35355 13.8532C5.25979 13.947 5.13261 13.9996 5 13.9996C4.86739 13.9996 4.74021 13.947 4.64645 13.8532C4.55268 13.7594 4.5 13.6322 4.5 13.4996V7.96963C3.53296 7.84779 2.64369 7.37707 1.99921 6.64586C1.35474 5.91466 0.999422 4.97431 1 3.99963ZM3.493 12.5736C3.51469 12.7044 3.48358 12.8384 3.40651 12.9462C3.32944 13.054 3.21272 13.1268 3.082 13.1486C2.37 13.2666 1.802 13.4436 1.427 13.6416C1.28904 13.7075 1.16379 13.7972 1.057 13.9066C1.03278 13.933 1.01348 13.9635 1 13.9966V13.9996L1.002 14.0076L1.018 14.0406C1.0572 14.0987 1.10628 14.1495 1.163 14.1906C1.328 14.3206 1.598 14.4606 1.976 14.5856C2.727 14.8356 3.796 14.9996 5 14.9996C6.204 14.9996 7.273 14.8366 8.024 14.5856C8.402 14.4596 8.672 14.3206 8.837 14.1906C8.89408 14.1496 8.9435 14.0988 8.983 14.0406L8.998 14.0076L9 13.9996V13.9956C8.98652 13.9625 8.96722 13.932 8.943 13.9056C8.83613 13.7966 8.71088 13.7072 8.573 13.6416C8.197 13.4436 7.63 13.2666 6.918 13.1486C6.85168 13.1396 6.78783 13.1174 6.73025 13.0833C6.67267 13.0492 6.62253 13.0039 6.58279 12.95C6.54306 12.8961 6.51454 12.8349 6.49893 12.7698C6.48332 12.7047 6.48093 12.6371 6.49191 12.5711C6.5029 12.5051 6.52702 12.442 6.56286 12.3854C6.5987 12.3289 6.64552 12.2801 6.70055 12.2421C6.75558 12.204 6.81769 12.1773 6.88322 12.1637C6.94874 12.15 7.01634 12.1497 7.082 12.1626C7.852 12.2896 8.534 12.4906 9.039 12.7566C9.5 12.9996 10 13.3996 10 13.9996C10 14.4256 9.74 14.7516 9.456 14.9766C9.166 15.2046 8.776 15.3896 8.34 15.5346C7.462 15.8276 6.281 15.9996 5 15.9996C3.719 15.9996 2.538 15.8276 1.66 15.5346C1.224 15.3896 0.834 15.2046 0.544 14.9766C0.26 14.7516 0 14.4256 0 13.9996C0 13.4006 0.5 12.9996 0.961 12.7566C1.466 12.4906 2.148 12.2896 2.918 12.1626C3.04874 12.1409 3.18275 12.1721 3.29057 12.2491C3.39838 12.3262 3.4712 12.4429 3.493 12.5736Z" fill="white"/>
                        </svg>
                        <span>
                            <?php esc_html_e( 'RTG Travel ehf. 460519-1010', 'bti-travel' ); ?><br>
                            <?php esc_html_e( 'Fiskislóð 81, 101 Reykjavík', 'bti-travel' ); ?>
                        </span>
                    </li>
                    <li class="footer-col__contact-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M3.65447 1.32829C3.59544 1.25236 3.52092 1.18985 3.43587 1.14492C3.35082 1.09999 3.25719 1.07368 3.16119 1.06772C3.06519 1.06176 2.96902 1.07629 2.87907 1.11036C2.78912 1.14442 2.70744 1.19724 2.63947 1.26529L1.60547 2.30029C1.12247 2.78429 0.944471 3.4693 1.15547 4.0703C2.0322 6.5574 3.45662 8.8157 5.32347 10.6783C7.18606 12.5451 9.44436 13.9696 11.9315 14.8463C12.5325 15.0573 13.2175 14.8793 13.7015 14.3963L14.7355 13.3623C14.8035 13.2943 14.8563 13.2127 14.8904 13.1227C14.9245 13.0327 14.939 12.9366 14.933 12.8406C14.9271 12.7446 14.9008 12.6509 14.8558 12.5659C14.8109 12.4808 14.7484 12.4063 14.6725 12.3473L12.3655 10.5533C12.2843 10.4905 12.1899 10.4469 12.0895 10.4258C11.989 10.4046 11.8851 10.4065 11.7855 10.4313L9.59547 10.9783C9.30313 11.0509 8.997 11.0467 8.70671 10.9663C8.41643 10.8859 8.15181 10.7319 7.93847 10.5193L5.48247 8.06229C5.26965 7.84906 5.11549 7.58449 5.0349 7.2942C4.95431 7.0039 4.95003 6.69773 5.02247 6.4053L5.57047 4.2153C5.59523 4.11568 5.59712 4.01175 5.57599 3.9113C5.55486 3.81086 5.51126 3.71649 5.44847 3.63529L3.65447 1.32829ZM1.88447 0.511295C2.05947 0.336244 2.2697 0.200425 2.50121 0.112856C2.73272 0.0252871 2.98021 -0.0120282 3.22725 0.00338804C3.47429 0.0188043 3.71522 0.0865995 3.93405 0.202272C4.15288 0.317944 4.3446 0.478846 4.49647 0.674295L6.29047 2.98029C6.61947 3.4033 6.73547 3.9543 6.60547 4.4743L6.05847 6.6643C6.03039 6.77773 6.03201 6.8965 6.06319 7.00913C6.09437 7.12175 6.15405 7.22445 6.23647 7.3073L8.69347 9.76429C8.77642 9.84688 8.87928 9.90666 8.9921 9.93785C9.10492 9.96903 9.22388 9.97056 9.33747 9.9423L11.5265 9.3953C11.7831 9.33151 12.0509 9.32671 12.3096 9.38127C12.5684 9.43583 12.8114 9.54832 13.0205 9.71029L15.3265 11.5043C16.1555 12.1493 16.2315 13.3743 15.4895 14.1153L14.4555 15.1493C13.7155 15.8893 12.6095 16.2143 11.5785 15.8513C8.93914 14.9239 6.54301 13.413 4.56847 11.4313C2.58684 9.45704 1.07602 7.06126 0.148471 4.4223C-0.213529 3.3923 0.111471 2.2853 0.851471 1.54529L1.88447 0.511295Z" fill="white"/>
                        </svg>
                        <a href="tel:+3547896355">+354 789 6355</a>
                    </li>
                    <li class="footer-col__contact-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="14" viewBox="0 0 16 14" fill="none">
                            <path d="M2 0C1.46957 0 0.960859 0.210714 0.585786 0.585786C0.210714 0.960859 0 1.46957 0 2V10.01C0.00264352 10.5387 0.214524 11.0448 0.58931 11.4178C0.964097 11.7907 1.4713 12 2 12H7.5C7.63261 12 7.75979 11.9473 7.85355 11.8536C7.94732 11.7598 8 11.6326 8 11.5C8 11.3674 7.94732 11.2402 7.85355 11.1464C7.75979 11.0527 7.63261 11 7.5 11H2C1.77988 11 1.5659 10.9274 1.39124 10.7934C1.21658 10.6595 1.09101 10.4716 1.034 10.259L6.674 6.788L8 7.583L15 3.383V6.5C15 6.63261 15.0527 6.75979 15.1464 6.85355C15.2402 6.94732 15.3674 7 15.5 7C15.6326 7 15.7598 6.94732 15.8536 6.85355C15.9473 6.75979 16 6.63261 16 6.5V2C16 1.46957 15.7893 0.960859 15.4142 0.585786C15.0391 0.210714 14.5304 0 14 0H2ZM5.708 6.208L1 9.105V3.383L5.708 6.208ZM1 2.217V2C1 1.73478 1.10536 1.48043 1.29289 1.29289C1.48043 1.10536 1.73478 1 2 1H14C14.2652 1 14.5196 1.10536 14.7071 1.29289C14.8946 1.48043 15 1.73478 15 2V2.217L8 6.417L1 2.217Z" fill="white"/>
                            <path d="M14.247 12.269C15.257 12.269 15.834 11.412 15.834 10.244V10.034C15.834 8.43 14.64 7 12.52 7H12.485C10.42 7 9 8.36 9 10.432V10.646C9 12.82 10.438 14 12.358 14H12.402C12.996 14 13.42 13.926 13.639 13.825V13.095C13.394 13.205 12.966 13.275 12.459 13.275H12.415C11.081 13.275 9.844 12.487 9.844 10.62V10.463C9.844 8.806 10.902 7.739 12.484 7.739H12.524C14.059 7.739 15.008 8.789 15.008 10.065V10.183C15.008 11.158 14.684 11.573 14.369 11.573C14.137 11.573 13.959 11.425 13.959 11.153V8.963H13.053V9.532H13.023C12.939 9.234 12.655 8.902 12.069 8.902C11.291 8.902 10.81 9.457 10.81 10.302V10.83C10.81 11.722 11.3 12.264 12.07 12.264C12.541 12.264 12.966 12.037 13.084 11.621H13.127C13.245 12.041 13.744 12.269 14.247 12.269ZM11.794 10.454C11.794 9.908 12.021 9.663 12.367 9.663C12.664 9.663 12.939 9.855 12.939 10.371V10.738C12.939 11.311 12.686 11.482 12.375 11.482C12.021 11.482 11.794 11.267 11.794 10.682V10.454Z" fill="white"/>
                        </svg>
                        <a href="mailto:info@btitravel.is">info@btitravel.is</a>
                    </li>
                </ul>
            </div>

            <!-- Col 5: Certifications -->
            <div class="footer-col">
                <h4 class="footer-col__heading"><?php esc_html_e( 'CERTIFICATIONS', 'bti-travel' ); ?></h4>
                <div class="footer-certs">
                    <img src="<?php echo esc_url( bti_webp_url( "$img_uri/footer-auth-dealer.png" ) ); ?>"
                        alt="<?php esc_attr_e( 'Authorized by The Icelandic Tourist Board', 'bti-travel' ); ?>" width="120" loading="lazy" decoding="async">
                    <img src="<?php echo esc_url( "$img_uri/footer-travellerchoice.svg" ); ?>"
                        alt="<?php esc_attr_e( "Tripadvisor Travellers' Choice — Best of the Best in Iceland", 'bti-travel' ); ?>" width="120" loading="lazy">
                </div>
            </div>

        </div>
    </div>

    <!-- Bottom bar -->
    <div class="site-footer__bottom p-4 py-xx-3 px-xl-5">
        <p class="site-footer__copy ps-xl-0 ps-xxl-5">
            &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php esc_html_e( 'BTI Travel. All Rights Reserved.', 'bti-travel' ); ?>
        </p>
        <div class="site-footer__legal pe-xl-0 pe-xxl-5">
            <button type="button" class="cookie-reopen js-cookie-open"><i class="bi bi-cookie"></i><?php esc_html_e( 'Cookies', 'bti-travel' ); ?></button>
        </div>
    </div>

</footer>

<!-- ── Photo Gallery Lightbox ───────────────────────────────── -->
<div id="gallery-lb" class="gallery-lb" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Photo gallery', 'bti-travel' ); ?>" hidden>
    <div class="gallery-lb__stage">
        <img id="gallery-lb-img" class="gallery-lb__img" src="" alt="">
    </div>
    <aside class="gallery-lb__thumbs" id="gallery-lb-thumbs" aria-label="<?php esc_attr_e( 'Thumbnails', 'bti-travel' ); ?>"></aside>
    <div class="gallery-lb__bar">
        <span class="gallery-lb__counter" id="gallery-lb-counter" aria-live="polite"></span>
        <div class="gallery-lb__nav">
            <button class="gallery-lb__nav-btn" id="gallery-lb-prev" aria-label="<?php esc_attr_e( 'Previous photo', 'bti-travel' ); ?>">&#8249;</button>
            <button class="gallery-lb__nav-btn" id="gallery-lb-next" aria-label="<?php esc_attr_e( 'Next photo', 'bti-travel' ); ?>">&#8250;</button>
        </div>
        <button class="gallery-lb__close" id="gallery-lb-close">
            <i class="bi bi-x" aria-hidden="true"></i> <?php esc_html_e( 'Close', 'bti-travel' ); ?>
        </button>
    </div>
</div>


<!-- ── Cookie Consent Banner ────────────────────────────────── -->
<div id="cookie-banner" class="cookie-banner" role="dialog" aria-modal="false" aria-labelledby="cookie-banner-title" aria-describedby="cookie-banner-desc" hidden>
    <button type="button" class="cookie-banner__close js-cookie-close" aria-label="<?php esc_attr_e( 'Close', 'bti-travel' ); ?>">
        <i class="bi bi-x" aria-hidden="true"></i>
    </button>
    <div class="cookie-banner__media">
        <img src="<?php echo esc_url( get_template_directory_uri() . '/images/coooookies.webp' ); ?>" alt="" loading="lazy" width="240" height="180">
    </div>
    <h3 id="cookie-banner-title" class="cookie-banner__title"><?php esc_html_e( 'Cookies!', 'bti-travel' ); ?></h3>
    <p id="cookie-banner-desc" class="cookie-banner__desc">
        <?php esc_html_e( 'We use cookies to enhance your browsing experience, provide personalized content, and analyze our traffic. By clicking "Accept All", you consent to our use of cookies. You can manage your preferences or learn more about our', 'bti-travel' ); ?>
    </p>
    <div class="cookie-banner__actions">
        <a class="cookie-banner__link" href="<?php echo esc_url( home_url( '/terms' ) ); ?>"><?php esc_html_e( 'Terms and Conditions', 'bti-travel' ); ?></a>
        <button type="button" class="cookie-banner__accept js-cookie-accept"><?php esc_html_e( 'Accept All', 'bti-travel' ); ?></button>
    </div>
</div>

<?php wp_footer(); ?>
</body>
</html>
