<?php
/**
 * Plugin Name:       VB Responsive Header
 * Plugin URI:        https://github.com/victorbusayo/vb-responsive-header
 * Description:       A fully responsive, WCAG-compliant header widget with a hamburger mobile menu. Place it anywhere using the shortcode [vb_header]. Logo and CTA areas are widget-ready so you can drop in any WordPress block, image, or shortcode. Fully compatible with Elementor.
 * Version:           1.0.0
 * Requires at least: 5.8
 * Requires PHP:      7.4
 * Author:            Victor Busayo
 * Author URI:        https://victorbusayo.com
 * License:           GPL-2.0+
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       vb-responsive-header
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'VB_HEADER_VERSION',  '1.2.0' );
define( 'VB_HEADER_PATH',     plugin_dir_path( __FILE__ ) );
define( 'VB_HEADER_URL',      plugin_dir_url( __FILE__ ) );
define( 'VB_HEADER_SETTINGS', 'vb_header_settings' );

/* ─────────────────────────────────────────
   1. LOAD FILES
───────────────────────────────────────── */
require_once VB_HEADER_PATH . 'includes/class-vb-header-widgets.php';
require_once VB_HEADER_PATH . 'includes/class-vb-header-shortcode.php';
require_once VB_HEADER_PATH . 'admin/class-vb-header-admin.php';

/* ─────────────────────────────────────────
   2. ENQUEUE ASSETS
───────────────────────────────────────── */
add_action( 'wp_enqueue_scripts', 'vb_header_enqueue_assets' );
function vb_header_enqueue_assets() {
    wp_enqueue_style(
        'vb-responsive-header',
        VB_HEADER_URL . 'assets/css/vb-header.css',
        [],
        VB_HEADER_VERSION
    );

    wp_enqueue_script(
        'vb-responsive-header',
        VB_HEADER_URL . 'assets/js/vb-header.js',
        [],
        VB_HEADER_VERSION,
        true
    );

    /* ── Inject live settings as CSS custom properties ── */
    $opts = get_option( VB_HEADER_SETTINGS, [] );
    $css  = vb_header_build_css_vars( $opts );
    wp_add_inline_style( 'vb-responsive-header', $css );
}

/* ─────────────────────────────────────────
   3. BUILD CSS VARIABLES FROM SETTINGS
───────────────────────────────────────── */
function vb_header_build_css_vars( $opts ) {
    $defaults = vb_header_defaults();
    $o        = wp_parse_args( $opts, $defaults );

    /* Convert 0 to 'auto' so browsers actually respect the value */
    $cta_min_w = intval( $o['cta_min_width']  ) > 0 ? intval( $o['cta_min_width']  ) . 'px' : 'auto';
    $cta_min_h = intval( $o['cta_min_height'] ) > 0 ? intval( $o['cta_min_height'] ) . 'px' : 'auto';
    $cta_pad_x = intval( $o['cta_padding_x']  ) . 'px';
    $cta_pad_y = intval( $o['cta_padding_y']  ) . 'px';
    $cta_gap   = intval( $o['cta_gap'] ) . 'px';

    /*
     * IMPORTANT: CSS custom properties (var()) cannot be used inside @media queries.
     * The breakpoint MUST be a real px value in the media query — so we inject it here
     * via PHP as a dynamic inline <style> block. The static CSS file has no hardcoded
     * breakpoint media query anymore; this is the single source of truth.
     */
    $bp        = intval( $o['breakpoint'] );        // e.g. 1024  — nav collapse
    $bp_mobile = intval( $o['breakpoint_mobile'] ); // e.g.  768  — extra mobile tweaks

    /* Ensure mobile bp is never larger than the nav-collapse bp */
    if ( $bp_mobile >= $bp ) {
        $bp_mobile = max( 320, $bp - 1 );
    }

    $vars = "
:root {
    --vbh-bg:              {$o['bg_color']};
    --vbh-text:            {$o['text_color']};
    --vbh-link-hover:      {$o['link_hover_color']};
    --vbh-border:          {$o['border_color']};
    --vbh-mobile-bg:       {$o['mobile_menu_bg']};
    --vbh-hamburger:       {$o['hamburger_color']};
    --vbh-height-desktop:  {$o['height_desktop']}px;
    --vbh-height-mobile:   {$o['height_mobile']}px;
    --vbh-breakpoint:      {$bp}px;
    --vbh-font-size:       {$o['font_size']}px;
    --vbh-font-weight:     {$o['font_weight']};
    --vbh-font-family:     {$o['font_family']};
    --vbh-logo-max-width:  {$o['logo_max_width']}px;
    --vbh-logo-max-height: {$o['logo_max_height']}px;
    --vbh-cta-min-width:   {$cta_min_w};
    --vbh-cta-min-height:  {$cta_min_h};
    --vbh-cta-padding-x:   {$cta_pad_x};
    --vbh-cta-padding-y:   {$cta_pad_y};
    --vbh-cta-gap:         {$cta_gap};
    --vbh-cta-align:       {$o['cta_align']};
    --vbh-radius:          {$o['border_radius']}px;
    --vbh-shadow:          {$o['box_shadow']};
    --vbh-z-index:         {$o['z_index']};
    --vbh-sticky:          {$o['sticky']};
}

/* ── DYNAMIC NAV-COLLAPSE BREAKPOINT (set in admin: {$bp}px) ──
   At or below this width the desktop nav hides and the hamburger appears.
   Covers tablets, iPad, and smaller laptops as configured.
   NOTE: @media queries cannot use CSS variables — this block is generated
   by PHP from the saved admin setting on every page load. ── */
@media (max-width: {$bp}px) {
    .vbh-container {
        padding: 0 1.25rem;
        height: var(--vbh-height-mobile, 60px);
    }
    .vbh-nav,
    .vbh-cta-desktop { display: none !important; }
    .vbh-hamburger   { display: flex; }
}";

    /* Optional second breakpoint for extra small-screen tweaks */
    if ( $bp_mobile > 0 && $bp_mobile < $bp ) {
        $vars .= "

/* ── DYNAMIC MOBILE BREAKPOINT (set in admin: {$bp_mobile}px) ──
   Additional tweaks for small phones below this width. ── */
@media (max-width: {$bp_mobile}px) {
    .vbh-container {
        padding: 0 1rem;
    }
    .vbh-mobile-inner {
        padding: 0.5rem 1rem 1.25rem;
    }
}";
    }

    /* Append user's custom CSS */
    if ( ! empty( $o['custom_css'] ) ) {
        $vars .= "\n\n/* ── User Custom CSS ── */\n" . $o['custom_css'];
    }

    return $vars;
}

/* ─────────────────────────────────────────
   4. DEFAULT SETTINGS
───────────────────────────────────────── */
function vb_header_defaults() {
    return [
        'bg_color'        => '#ffffff',
        'text_color'      => '#1a1a2e',
        'link_hover_color'=> '#e94560',
        'border_color'    => 'rgba(0,0,0,0.08)',
        'mobile_menu_bg'  => '#ffffff',
        'hamburger_color' => '#1a1a2e',
        'height_desktop'    => '72',
        'height_mobile'     => '60',
        'breakpoint'        => '1024', // Nav-collapse breakpoint — covers iPad/tablet
        'breakpoint_mobile' => '768',  // Extra small-screen tweaks
        'font_size'       => '15',
        'font_weight'     => '400',
        'font_family'     => 'inherit',
        'logo_max_width'  => '180',
        'logo_max_height' => '50',
        'cta_min_width'   => '0',
        'cta_min_height'  => '0',
        'cta_padding_x'   => '0',
        'cta_padding_y'   => '0',
        'cta_gap'         => '8',
        'cta_align'       => 'center',
        'border_radius'   => '0',
        'box_shadow'      => '0 1px 4px rgba(0,0,0,0.06)',
        'z_index'           => '9999',
        'sticky'          => 'relative',
        'nav_menu'        => '',
        'custom_css'      => '',
    ];
}

/* ─────────────────────────────────────────
   5. ACTIVATION / DEACTIVATION
───────────────────────────────────────── */
register_activation_hook( __FILE__, 'vb_header_activate' );
function vb_header_activate() {
    if ( ! get_option( VB_HEADER_SETTINGS ) ) {
        add_option( VB_HEADER_SETTINGS, vb_header_defaults() );
    }
}

register_deactivation_hook( __FILE__, 'vb_header_deactivate' );
function vb_header_deactivate() {
    // Intentionally left clean — settings are preserved on deactivation.
}
