<?php
/**
 * Admin settings page for VB Responsive Header.
 * Appearance → VB Header Settings
 */

if ( ! defined( 'ABSPATH' ) ) exit;

class VB_Header_Admin {

    public function __construct() {
        add_action( 'admin_menu',       [ $this, 'add_menu' ] );
        add_action( 'admin_init',       [ $this, 'register_settings' ] );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_assets' ] );
    }

    /* ── ADMIN MENU ── */
    public function add_menu() {
        add_theme_page(
            __( 'VB Header Settings', 'vb-responsive-header' ),
            __( 'VB Header', 'vb-responsive-header' ),
            'manage_options',
            'vb-header-settings',
            [ $this, 'render_page' ]
        );
    }

    /* ── REGISTER SETTINGS ── */
    public function register_settings() {
        register_setting(
            'vb_header_group',
            VB_HEADER_SETTINGS,
            [ $this, 'sanitize_settings' ]
        );
    }

    /* ── SANITIZE ── */
    public function sanitize_settings( $raw ) {
        $clean    = [];
        $defaults = vb_header_defaults();

        $clean['bg_color']         = sanitize_hex_color( $raw['bg_color']         ?? $defaults['bg_color'] );
        $clean['text_color']       = sanitize_hex_color( $raw['text_color']       ?? $defaults['text_color'] );
        $clean['link_hover_color'] = sanitize_hex_color( $raw['link_hover_color'] ?? $defaults['link_hover_color'] );
        $clean['mobile_menu_bg']   = sanitize_hex_color( $raw['mobile_menu_bg']   ?? $defaults['mobile_menu_bg'] );
        $clean['hamburger_color']  = sanitize_hex_color( $raw['hamburger_color']  ?? $defaults['hamburger_color'] );

        // border_color allows rgba
        $clean['border_color']     = sanitize_text_field( $raw['border_color'] ?? $defaults['border_color'] );

        // Numeric
        foreach ( [ 'height_desktop', 'height_mobile', 'breakpoint', 'breakpoint_mobile', 'font_size', 'logo_max_width', 'logo_max_height', 'cta_min_width', 'cta_min_height', 'cta_padding_x', 'cta_padding_y', 'cta_gap', 'border_radius', 'z_index' ] as $key ) {
            $clean[ $key ] = absint( $raw[ $key ] ?? $defaults[ $key ] );
        }

        $clean['cta_align']    = in_array( $raw['cta_align'] ?? '', [ 'flex-start', 'center', 'flex-end', 'stretch' ] ) ? $raw['cta_align'] : 'center';
        $clean['font_weight']  = in_array( $raw['font_weight'] ?? '', [ '300','400','500','600','700' ] ) ? $raw['font_weight'] : $defaults['font_weight'];
        $clean['font_family']  = sanitize_text_field( $raw['font_family']  ?? $defaults['font_family'] );
        $clean['box_shadow']   = sanitize_text_field( $raw['box_shadow']   ?? $defaults['box_shadow'] );
        $clean['sticky']       = in_array( $raw['sticky'] ?? '', [ 'relative', 'sticky', 'fixed' ] ) ? $raw['sticky'] : 'relative';
        $clean['nav_menu']     = sanitize_text_field( $raw['nav_menu']     ?? '' );
        $clean['custom_css']   = wp_strip_all_tags( $raw['custom_css'] ?? '' );

        return $clean;
    }

    /* ── ENQUEUE COLOUR PICKER ── */
    public function enqueue_admin_assets( $hook ) {
        if ( 'appearance_page_vb-header-settings' !== $hook ) return;

        wp_enqueue_style(  'wp-color-picker' );
        wp_enqueue_script( 'wp-color-picker' );
        wp_enqueue_script(
            'vbh-admin',
            VB_HEADER_URL . 'admin/vb-header-admin.js',
            [ 'wp-color-picker' ],
            VB_HEADER_VERSION,
            true
        );
        wp_enqueue_style(
            'vbh-admin-style',
            VB_HEADER_URL . 'admin/vb-header-admin.css',
            [],
            VB_HEADER_VERSION
        );
    }

    /* ── RENDER PAGE ── */
    public function render_page() {
        if ( ! current_user_can( 'manage_options' ) ) return;

        $opts     = get_option( VB_HEADER_SETTINGS, [] );
        $defaults = vb_header_defaults();
        $o        = wp_parse_args( $opts, $defaults );

        /* Available menus */
        $menus = get_terms( [ 'taxonomy' => 'nav_menu', 'hide_empty' => false ] );
        ?>
        <div class="wrap vbh-admin-wrap">

            <div class="vbh-admin-header">
                <div class="vbh-admin-logo">
                    <span class="vbh-admin-badge">VB</span>
                    <div>
                        <h1><?php _e( 'VB Responsive Header', 'vb-responsive-header' ); ?></h1>
                        <p><?php _e( 'by Victor Busayo · v' . VB_HEADER_VERSION, 'vb-responsive-header' ); ?></p>
                    </div>
                </div>
                <div class="vbh-admin-shortcode-copy">
                    <span><?php _e( 'Shortcode:', 'vb-responsive-header' ); ?></span>
                    <code>[vb_header]</code>
                </div>
            </div>

            <?php settings_errors( 'vb_header_group' ); ?>

            <form method="post" action="options.php">
                <?php settings_fields( 'vb_header_group' ); ?>

                <div class="vbh-admin-grid">

                    <!-- ══ COLOURS ══ -->
                    <div class="vbh-card">
                        <h2 class="vbh-card-title">🎨 <?php _e( 'Colours', 'vb-responsive-header' ); ?></h2>

                        <?php $this->color_row( 'bg_color',         __( 'Header background',       'vb-responsive-header' ), $o ); ?>
                        <?php $this->color_row( 'text_color',       __( 'Nav link colour',          'vb-responsive-header' ), $o ); ?>
                        <?php $this->color_row( 'link_hover_color', __( 'Nav link hover colour',    'vb-responsive-header' ), $o ); ?>
                        <?php $this->color_row( 'mobile_menu_bg',   __( 'Mobile menu background',   'vb-responsive-header' ), $o ); ?>
                        <?php $this->color_row( 'hamburger_color',  __( 'Hamburger icon colour',    'vb-responsive-header' ), $o ); ?>

                        <div class="vbh-field-row">
                            <label for="border_color"><?php _e( 'Border / shadow colour (rgba ok)', 'vb-responsive-header' ); ?></label>
                            <input type="text" id="border_color" name="<?php echo VB_HEADER_SETTINGS; ?>[border_color]"
                                   value="<?php echo esc_attr( $o['border_color'] ); ?>" class="regular-text" />
                        </div>
                    </div>

                    <!-- ══ LAYOUT & SIZE ══ -->
                    <div class="vbh-card">
                        <h2 class="vbh-card-title">📐 <?php _e( 'Layout & Size', 'vb-responsive-header' ); ?></h2>

                        <?php $this->num_row( 'height_desktop', __( 'Header height — desktop (px)', 'vb-responsive-header' ), $o, 40, 200 ); ?>
                        <?php $this->num_row( 'height_mobile',  __( 'Header height — mobile (px)',  'vb-responsive-header' ), $o, 40, 160 ); ?>

                        <div class="vbh-field-row vbh-field-row--highlight">
                            <label for="breakpoint">
                                <?php _e( '📱 Nav-collapse breakpoint (px)', 'vb-responsive-header' ); ?>
                                <span class="vbh-field-hint"><?php _e( 'Below this width the hamburger menu appears and desktop nav hides. <strong>Set to 1024</strong> to cover iPad / tablets. Common values: <code>768</code> (phone-only), <code>1024</code> (iPad + tablet), <code>1280</code> (small laptops).', 'vb-responsive-header' ); ?></span>
                            </label>
                            <div class="vbh-breakpoint-input">
                                <input type="number" id="breakpoint" name="<?php echo VB_HEADER_SETTINGS; ?>[breakpoint]"
                                       value="<?php echo esc_attr( $o['breakpoint'] ); ?>"
                                       min="480" max="1600" class="small-text" />
                                <span class="vbh-bp-preview" id="vbh-bp-preview">
                                    <?php
                                    $bp = intval( $o['breakpoint'] );
                                    if ( $bp >= 1280 )      echo '💻 Covers phones + tablets + small laptops';
                                    elseif ( $bp >= 1024 )  echo '📱 Covers phones + tablets / iPad';
                                    elseif ( $bp >= 768 )   echo '📱 Covers phones only';
                                    else                    echo '📱 Custom';
                                    ?>
                                </span>
                            </div>
                        </div>

                        <div class="vbh-field-row">
                            <label for="breakpoint_mobile">
                                <?php _e( 'Mobile extra-small breakpoint (px)', 'vb-responsive-header' ); ?>
                                <span class="vbh-field-hint"><?php _e( 'Optional: triggers extra padding/spacing tweaks for very small phones. Must be less than the nav-collapse breakpoint above. Default: <code>768</code>.', 'vb-responsive-header' ); ?></span>
                            </label>
                            <input type="number" id="breakpoint_mobile" name="<?php echo VB_HEADER_SETTINGS; ?>[breakpoint_mobile]"
                                   value="<?php echo esc_attr( $o['breakpoint_mobile'] ); ?>"
                                   min="320" max="1200" class="small-text" />
                        </div>
                        <?php $this->num_row( 'logo_max_width', __( 'Logo max-width (px)',           'vb-responsive-header' ), $o, 60, 400 ); ?>
                        <?php $this->num_row( 'logo_max_height','Logo max-height (px)',               $o, 20, 120 ); ?>
                        <?php $this->num_row( 'border_radius',  __( 'Header border-radius (px)',     'vb-responsive-header' ), $o, 0, 40 ); ?>
                        <?php $this->num_row( 'z_index',        __( 'z-index',                       'vb-responsive-header' ), $o, 1, 99999 ); ?>

                        <div class="vbh-field-row">
                            <label for="box_shadow"><?php _e( 'Box shadow (CSS value)', 'vb-responsive-header' ); ?></label>
                            <input type="text" id="box_shadow" name="<?php echo VB_HEADER_SETTINGS; ?>[box_shadow]"
                                   value="<?php echo esc_attr( $o['box_shadow'] ); ?>" class="regular-text" />
                        </div>

                        <div class="vbh-field-row">
                            <label for="sticky"><?php _e( 'Header position', 'vb-responsive-header' ); ?></label>
                            <select id="sticky" name="<?php echo VB_HEADER_SETTINGS; ?>[sticky]">
                                <?php foreach ( [ 'relative' => 'Normal (relative)', 'sticky' => 'Sticky (stays on scroll)', 'fixed' => 'Fixed (always visible)' ] as $val => $label ) : ?>
                                    <option value="<?php echo esc_attr( $val ); ?>" <?php selected( $o['sticky'], $val ); ?>><?php echo esc_html( $label ); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- ══ TYPOGRAPHY ══ -->
                    <div class="vbh-card">
                        <h2 class="vbh-card-title">🔤 <?php _e( 'Typography', 'vb-responsive-header' ); ?></h2>

                        <?php $this->num_row( 'font_size', __( 'Nav font size (px)', 'vb-responsive-header' ), $o, 10, 28 ); ?>

                        <div class="vbh-field-row">
                            <label for="font_weight"><?php _e( 'Font weight', 'vb-responsive-header' ); ?></label>
                            <select id="font_weight" name="<?php echo VB_HEADER_SETTINGS; ?>[font_weight]">
                                <?php foreach ( [ '300' => '300 — Light', '400' => '400 — Regular', '500' => '500 — Medium', '600' => '600 — SemiBold', '700' => '700 — Bold' ] as $val => $label ) : ?>
                                    <option value="<?php echo esc_attr( $val ); ?>" <?php selected( $o['font_weight'], $val ); ?>><?php echo esc_html( $label ); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="vbh-field-row">
                            <label for="font_family"><?php _e( 'Font family (CSS value, e.g. "Poppins, sans-serif")', 'vb-responsive-header' ); ?></label>
                            <input type="text" id="font_family" name="<?php echo VB_HEADER_SETTINGS; ?>[font_family]"
                                   value="<?php echo esc_attr( $o['font_family'] ); ?>" class="regular-text"
                                   placeholder="inherit" />
                        </div>
                    </div>

                    <!-- ══ CTA / BUTTON CONTAINER ══ -->
                    <div class="vbh-card">
                        <h2 class="vbh-card-title">🔲 <?php _e( 'CTA / Button Container', 'vb-responsive-header' ); ?></h2>
                        <p class="description" style="margin-bottom:12px;"><?php _e( 'Control the size and spacing of the right-hand button area. Increase <strong>Min-width</strong> and <strong>Min-height</strong> if your button widget appears too small or shrinks.', 'vb-responsive-header' ); ?></p>

                        <?php $this->num_row( 'cta_min_width',  __( 'Min-width (px) — 0 = auto',   'vb-responsive-header' ), $o, 0, 800 ); ?>
                        <?php $this->num_row( 'cta_min_height', __( 'Min-height (px) — 0 = auto',  'vb-responsive-header' ), $o, 0, 300 ); ?>
                        <?php $this->num_row( 'cta_padding_x',  __( 'Horizontal padding / px',     'vb-responsive-header' ), $o, 0, 100 ); ?>
                        <?php $this->num_row( 'cta_padding_y',  __( 'Vertical padding / px',       'vb-responsive-header' ), $o, 0, 60  ); ?>
                        <?php $this->num_row( 'cta_gap',        __( 'Gap between buttons (px)',     'vb-responsive-header' ), $o, 0, 60  ); ?>

                        <div class="vbh-field-row">
                            <label for="cta_align"><?php _e( 'Vertical alignment inside container', 'vb-responsive-header' ); ?></label>
                            <select id="cta_align" name="<?php echo VB_HEADER_SETTINGS; ?>[cta_align]">
                                <?php foreach ( [
                                    'center'     => 'Centre (default)',
                                    'flex-start' => 'Top',
                                    'flex-end'   => 'Bottom',
                                    'stretch'    => 'Stretch to fill height',
                                ] as $val => $label ) : ?>
                                    <option value="<?php echo esc_attr( $val ); ?>" <?php selected( $o['cta_align'], $val ); ?>><?php echo esc_html( $label ); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <p class="description" style="margin-top:10px; padding:10px; background:#fff8e7; border-left:3px solid #e8a000; border-radius:4px; font-size:12px;">
                            💡 <strong><?php _e( 'Tip for multiple buttons (like Register + Login):', 'vb-responsive-header' ); ?></strong>
                            <?php _e( 'Set Min-width to at least <code>260</code> and Gap to <code>10</code>. The container uses flexbox, so both buttons will sit side-by-side automatically.', 'vb-responsive-header' ); ?>
                        </p>
                    </div>

                    <!-- ══ NAVIGATION MENU ══ -->
                    <div class="vbh-card">
                        <h2 class="vbh-card-title">🗂️ <?php _e( 'Navigation Menu', 'vb-responsive-header' ); ?></h2>
                        <p class="description"><?php _e( 'Choose which WordPress menu to display in the header. Create menus under <strong>Appearance → Menus</strong>.', 'vb-responsive-header' ); ?></p>
                        <br/>
                        <div class="vbh-field-row">
                            <label for="nav_menu"><?php _e( 'Select menu', 'vb-responsive-header' ); ?></label>
                            <select id="nav_menu" name="<?php echo VB_HEADER_SETTINGS; ?>[nav_menu]">
                                <option value=""><?php _e( '— Select a menu —', 'vb-responsive-header' ); ?></option>
                                <?php foreach ( $menus as $menu ) : ?>
                                    <option value="<?php echo esc_attr( $menu->slug ); ?>" <?php selected( $o['nav_menu'], $menu->slug ); ?>>
                                        <?php echo esc_html( $menu->name ); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <!-- ══ CUSTOM CSS ══ -->
                    <div class="vbh-card vbh-card-full">
                        <h2 class="vbh-card-title">💻 <?php _e( 'Custom CSS', 'vb-responsive-header' ); ?></h2>
                        <p class="description"><?php _e( 'Add your own CSS overrides here. Use <code>.vbh-header</code> as the root selector. Changes apply instantly on save.', 'vb-responsive-header' ); ?></p>
                        <br/>
                        <textarea id="custom_css" name="<?php echo VB_HEADER_SETTINGS; ?>[custom_css]"
                                  rows="10" class="large-text code"
                                  placeholder="/* Example */&#10;.vbh-nav-list a { letter-spacing: 0.05em; }"><?php echo esc_textarea( $o['custom_css'] ); ?></textarea>
                    </div>

                    <!-- ══ WIDGET AREAS HELP ══ -->
                    <div class="vbh-card vbh-card-full vbh-card-info">
                        <h2 class="vbh-card-title">📦 <?php _e( 'Widget Areas', 'vb-responsive-header' ); ?></h2>
                        <div class="vbh-widget-guide">
                            <div class="vbh-widget-col">
                                <h3><?php _e( 'Logo Area', 'vb-responsive-header' ); ?></h3>
                                <p><?php _e( 'Go to <strong>Appearance → Widgets</strong> and drag a widget into <strong>"VB Header — Logo Area"</strong>.', 'vb-responsive-header' ); ?></p>
                                <ul>
                                    <li><?php _e( '✅ Image widget (recommended)', 'vb-responsive-header' ); ?></li>
                                    <li><?php _e( '✅ Custom HTML with &lt;img&gt; tag', 'vb-responsive-header' ); ?></li>
                                    <li><?php _e( '✅ Site Logo block (if theme supports it)', 'vb-responsive-header' ); ?></li>
                                    <li><?php _e( '✅ Any shortcode e.g. [site-logo]', 'vb-responsive-header' ); ?></li>
                                </ul>
                                <a href="<?php echo admin_url( 'widgets.php' ); ?>" class="button button-primary"><?php _e( 'Go to Widgets →', 'vb-responsive-header' ); ?></a>
                            </div>
                            <div class="vbh-widget-col">
                                <h3><?php _e( 'CTA / Button Area', 'vb-responsive-header' ); ?></h3>
                                <p><?php _e( 'Drag a widget into <strong>"VB Header — CTA / Button Area"</strong>. On mobile, this button appears inside the hamburger menu.', 'vb-responsive-header' ); ?></p>
                                <ul>
                                    <li><?php _e( '✅ Custom HTML with a styled &lt;a&gt; button', 'vb-responsive-header' ); ?></li>
                                    <li><?php _e( '✅ Shortcode widget e.g. [my_button]', 'vb-responsive-header' ); ?></li>
                                    <li><?php _e( '✅ Elementor Button shortcode', 'vb-responsive-header' ); ?></li>
                                    <li><?php _e( '✅ WooCommerce cart or login button', 'vb-responsive-header' ); ?></li>
                                </ul>
                                <a href="<?php echo admin_url( 'widgets.php' ); ?>" class="button button-primary"><?php _e( 'Go to Widgets →', 'vb-responsive-header' ); ?></a>
                            </div>
                        </div>
                    </div>

                </div><!-- .vbh-admin-grid -->

                <div class="vbh-admin-actions">
                    <?php submit_button( __( 'Save All Settings', 'vb-responsive-header' ), 'primary large', 'submit', false ); ?>
                    <a href="<?php echo wp_nonce_url( add_query_arg( 'vbh_reset', '1', admin_url( 'themes.php?page=vb-header-settings' ) ), 'vbh_reset' ); ?>"
                       class="button button-secondary large"
                       onclick="return confirm('<?php esc_attr_e( 'Reset all settings to defaults?', 'vb-responsive-header' ); ?>')"><?php _e( 'Reset to Defaults', 'vb-responsive-header' ); ?></a>
                </div>

            </form>
        </div><!-- .vbh-admin-wrap -->
        <?php
    }

    /* ── HELPERS ── */
    private function color_row( $key, $label, $opts ) {
        $name = VB_HEADER_SETTINGS . '[' . $key . ']';
        echo '<div class="vbh-field-row">';
        echo '<label for="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label>';
        echo '<input type="text" id="' . esc_attr( $key ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $opts[ $key ] ) . '" class="vbh-color-picker" data-default-color="' . esc_attr( $opts[ $key ] ) . '" />';
        echo '</div>';
    }

    private function num_row( $key, $label, $opts, $min = 0, $max = 9999 ) {
        $name = VB_HEADER_SETTINGS . '[' . $key . ']';
        echo '<div class="vbh-field-row">';
        echo '<label for="' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label>';
        echo '<input type="number" id="' . esc_attr( $key ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( $opts[ $key ] ) . '" min="' . $min . '" max="' . $max . '" class="small-text" />';
        echo '</div>';
    }
}

/* Reset handler */
add_action( 'admin_init', function() {
    if ( isset( $_GET['vbh_reset'] ) && check_admin_referer( 'vbh_reset' ) && current_user_can( 'manage_options' ) ) {
        update_option( VB_HEADER_SETTINGS, vb_header_defaults() );
        wp_redirect( admin_url( 'themes.php?page=vb-header-settings&settings-updated=true' ) );
        exit;
    }
} );

new VB_Header_Admin();
