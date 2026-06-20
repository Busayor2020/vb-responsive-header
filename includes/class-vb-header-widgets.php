<?php
/**
 * Registers the two sidebar/widget areas used by the header:
 *   1. vb-header-logo  — drop an Image block, HTML, or any widget here
 *   2. vb-header-cta   — drop a Button block, shortcode widget, or HTML here
 */

if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'widgets_init', 'vb_header_register_widget_areas' );

function vb_header_register_widget_areas() {

    register_sidebar( [
        'name'          => __( 'VB Header — Logo Area', 'vb-responsive-header' ),
        'id'            => 'vb-header-logo',
        'description'   => __( 'Place your site logo here. Use the Image widget, Custom HTML widget, or any shortcode widget. Recommended size: up to 180 × 50 px.', 'vb-responsive-header' ),
        'before_widget' => '<div id="%1$s" class="vbh-logo-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '',
        'after_title'   => '',
    ] );

    register_sidebar( [
        'name'          => __( 'VB Header — CTA / Button Area', 'vb-responsive-header' ),
        'id'            => 'vb-header-cta',
        'description'   => __( 'Place your call-to-action button here. Use the Button block shortcode, Custom HTML widget, or any shortcode widget. On mobile this area appears inside the hamburger menu wrapper.', 'vb-responsive-header' ),
        'before_widget' => '<div id="%1$s" class="vbh-cta-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '',
        'after_title'   => '',
    ] );
}
