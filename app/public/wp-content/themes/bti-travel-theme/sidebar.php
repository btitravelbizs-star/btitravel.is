<?php
/**
 * Blog Sidebar
 */
if ( ! is_active_sidebar( 'sidebar-blog' ) ) {
    return;
}
?>
<aside id="secondary" class="widget-area">
    <?php dynamic_sidebar( 'sidebar-blog' ); ?>
</aside>
