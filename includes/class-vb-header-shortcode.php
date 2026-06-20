<?php
/**
 * Registers and renders the [vb_header] shortcode.
 *
 * Usage:
 *   [vb_header]
 *   [vb_header menu="main-menu" class="my-custom-header"]
 *
 * Attributes:
 *   menu  — slug of the WordPress menu to display (overrides the admin setting)
 *   class — extra CSS classes on the outer wrapper
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_shortcode( 'vb_header', 'vb_header_render_shortcode' );

function vb_header_render_shortcode( $atts ) {

    $atts = shortcode_atts( [
        'menu'  => '',
        'class' => '',
    ], $atts, 'vb_header' );

    $opts     = get_option( VB_HEADER_SETTINGS, [] );
    $defaults = vb_header_defaults();
    $opts     = wp_parse_args( $opts, $defaults );

    /* ── Choose the nav menu ── */
    $menu_slug = ! empty( $atts['menu'] ) ? sanitize_text_field( $atts['menu'] ) : $opts['nav_menu'];
    $has_menu  = ! empty( $menu_slug ) && is_nav_menu( $menu_slug );

    /* ── Extra classes ── */
    $extra_class = ! empty( $atts['class'] ) ? ' ' . sanitize_html_class( $atts['class'] ) : '';

    /* ── Position class (sticky / fixed / relative) ── */
    $position_class = 'vbh-position-' . esc_attr( $opts['sticky'] );

    ob_start();
    ?>
    <header class="vbh-header <?php echo $position_class . $extra_class; ?>"
            role="banner"
            aria-label="<?php esc_attr_e( 'Site header', 'vb-responsive-header' ); ?>">

        <div class="vbh-container">

            <!-- ── LOGO AREA ── -->
            <div class="vbh-logo" role="img" aria-label="<?php esc_attr_e( 'Site logo', 'vb-responsive-header' ); ?>">
                <?php if ( is_active_sidebar( 'vb-header-logo' ) ) : ?>
                    <?php dynamic_sidebar( 'vb-header-logo' ); ?>
                <?php else : ?>
                    <span class="vbh-logo-placeholder" aria-hidden="true">
                        <?php _e( 'Logo', 'vb-responsive-header' ); ?>
                    </span>
                <?php endif; ?>
            </div>

            <!-- ── NAVIGATION ── -->
            <nav class="vbh-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'vb-responsive-header' ); ?>">
                <?php if ( $has_menu ) : ?>
                    <?php wp_nav_menu( [
                        'menu'            => $menu_slug,
                        'menu_class'      => 'vbh-nav-list',
                        'container'       => false,
                        'fallback_cb'     => false,
                        'items_wrap'      => '<ul id="%1$s" class="%2$s" role="list">%3$s</ul>',
                    ] ); ?>
                <?php else : ?>
                    <ul class="vbh-nav-list vbh-nav-placeholder" role="list">
                        <li><a href="#"><?php _e( 'Menu item', 'vb-responsive-header' ); ?></a></li>
                        <li><a href="#"><?php _e( 'Menu item', 'vb-responsive-header' ); ?></a></li>
                        <li><a href="#"><?php _e( 'Menu item', 'vb-responsive-header' ); ?></a></li>
                    </ul>
                <?php endif; ?>
            </nav>

            <!-- ── DESKTOP CTA (hidden on mobile via CSS) ── -->
            <div class="vbh-cta vbh-cta-desktop" aria-label="<?php esc_attr_e( 'Call to action', 'vb-responsive-header' ); ?>">
                <?php if ( is_active_sidebar( 'vb-header-cta' ) ) : ?>
                    <?php dynamic_sidebar( 'vb-header-cta' ); ?>
                <?php else : ?>
                    <span class="vbh-cta-placeholder"><?php _e( '← Add your button widget here', 'vb-responsive-header' ); ?></span>
                <?php endif; ?>
            </div>

            <!-- ── HAMBURGER BUTTON (mobile only) ── -->
            <button class="vbh-hamburger"
                    aria-controls="vbh-mobile-menu"
                    aria-expanded="false"
                    aria-label="<?php esc_attr_e( 'Toggle navigation menu', 'vb-responsive-header' ); ?>">
                <span class="vbh-bar" aria-hidden="true"></span>
                <span class="vbh-bar" aria-hidden="true"></span>
                <span class="vbh-bar" aria-hidden="true"></span>
                <span class="screen-reader-text"><?php _e( 'Menu', 'vb-responsive-header' ); ?></span>
            </button>

        </div><!-- .vbh-container -->

        <!-- ── MOBILE DROPDOWN MENU ── -->
        <div class="vbh-mobile-menu"
             id="vbh-mobile-menu"
             aria-hidden="true"
             role="navigation"
             aria-label="<?php esc_attr_e( 'Mobile navigation', 'vb-responsive-header' ); ?>">

            <div class="vbh-mobile-inner">

                <!-- Nav links repeated for mobile -->
                <?php if ( $has_menu ) : ?>
                    <?php wp_nav_menu( [
                        'menu'        => $menu_slug,
                        'menu_class'  => 'vbh-mobile-nav-list',
                        'container'   => false,
                        'fallback_cb' => false,
                        'items_wrap'  => '<ul id="%1$s" class="%2$s" role="list">%3$s</ul>',
                    ] ); ?>
                <?php else : ?>
                    <ul class="vbh-mobile-nav-list vbh-nav-placeholder" role="list">
                        <li><a href="#"><?php _e( 'Menu item', 'vb-responsive-header' ); ?></a></li>
                        <li><a href="#"><?php _e( 'Menu item', 'vb-responsive-header' ); ?></a></li>
                        <li><a href="#"><?php _e( 'Menu item', 'vb-responsive-header' ); ?></a></li>
                    </ul>
                <?php endif; ?>

                <!-- CTA repeated inside the mobile wrapper -->
                <div class="vbh-cta vbh-cta-mobile" aria-label="<?php esc_attr_e( 'Call to action', 'vb-responsive-header' ); ?>">
                    <?php if ( is_active_sidebar( 'vb-header-cta' ) ) : ?>
                        <?php dynamic_sidebar( 'vb-header-cta' ); ?>
                    <?php else : ?>
                        <span class="vbh-cta-placeholder"><?php _e( '← Add your button widget here', 'vb-responsive-header' ); ?></span>
                    <?php endif; ?>
                </div>

            </div><!-- .vbh-mobile-inner -->
        </div><!-- .vbh-mobile-menu -->

    </header><!-- .vbh-header -->

    <?php if ( ! empty( $opts['custom_css'] ) ) : ?>
    <style id="vbh-custom-css"><?php echo wp_strip_all_tags( $opts['custom_css'] ); ?></style>
    <?php endif; ?>

    <?php
    return ob_get_clean();
}
