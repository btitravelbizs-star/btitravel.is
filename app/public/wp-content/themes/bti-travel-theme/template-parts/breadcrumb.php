<?php
/**
 * Fixed-Hierarchy Breadcrumb Component
 *
 * Renders a 1–3 segment breadcrumb based on the page's position in the
 * site's information architecture — NOT the user's navigation history.
 *
 * Level 1 (homepage):   [no breadcrumb — do not call this template]
 * Level 2 (category):   Home | [Category ← current, not linked]
 * Level 3 (detail):     Home | [Category → linked] | [Detail ← current, not linked]
 *
 * ── Usage ─────────────────────────────────────────────────────────────
 *
 * Level 2 — a category landing page:
 *   get_template_part( 'template-parts/breadcrumb', null, [
 *       'level'         => 2,
 *       'category'      => 'northern-lights',          // slug from bti_breadcrumb_categories()
 *       'current_label' => __( 'Northern Lights Tours', 'bti-travel' ),
 *   ] );
 *
 * Level 3 — a destination / product detail page:
 *   get_template_part( 'template-parts/breadcrumb', null, [
 *       'level'         => 3,
 *       'category'      => 'private-tour',             // parent category slug
 *       'current_label' => $tour['title'],             // the specific page title
 *   ] );
 *
 * ── Args ──────────────────────────────────────────────────────────────
 * level         (int, required)    2 or 3.
 * category      (string)           Category slug (key in bti_breadcrumb_categories()).
 *                                  Required for level 3; used for the link on level 2.
 * current_label (string, required) Human-readable title of the current page (last segment,
 *                                  never a link, gets aria-current="page").
 */

if ( ! defined( 'ABSPATH' ) ) exit;

$level         = (int)    ( $args['level']         ?? 2 );
$category_slug = (string) ( $args['category']      ?? '' );
$current_label = (string) ( $args['current_label'] ?? '' );
$variant       = (string) ( $args['variant']       ?? '' );

if ( ! $current_label ) return;

// ── Resolve category metadata ─────────────────────────────
$categories    = function_exists( 'bti_breadcrumb_categories' ) ? bti_breadcrumb_categories() : [];
$category_meta = $categories[ $category_slug ] ?? null;

// ── Build the trail ───────────────────────────────────────
$trail = [];

// Root — always present
$trail[] = [
    'label' => __( 'Home', 'bti-travel' ),
    'url'   => home_url( '/' ),
];

if ( $level === 3 && $category_meta ) {
    // Level 3: Home → Category → Current
    $trail[] = [
        'label' => $category_meta['label'],
        'url'   => home_url( $category_meta['path'] ),
    ];
}

// Current page — non-clickable last segment
$trail[] = [ 'label' => $current_label ];
?>
<div class="bti-breadcrumb-bar px-3 px-xl-5" data-bc-level="<?php echo $level; ?>">
    <div class="<?php echo $variant === 'tour-product' ? 'container px-0 px-xxl-5' : 'container-fluid px-0 px-xxl-5'; ?>">
        <nav class="bti-breadcrumb"
             aria-label="<?php esc_attr_e( 'Breadcrumb', 'bti-travel' ); ?>">
            <?php
            $last = count( $trail ) - 1;
            foreach ( $trail as $i => $item ) :
                $is_current = ( $i === $last );
            ?>
                <?php if ( $is_current ) : ?>
                    <span aria-current="page"><?php echo esc_html( $item['label'] ); ?></span>
                <?php else : ?>
                    <a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
                    <span class="bti-breadcrumb__sep" aria-hidden="true">|</span>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>
    </div>
</div>
