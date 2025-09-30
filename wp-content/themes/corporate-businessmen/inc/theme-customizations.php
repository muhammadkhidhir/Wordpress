<?php
// Enqueue theme styles and custom inline CSS
function corporate_businessmen_enqueue_styles() {
    wp_enqueue_style('corporate-businessmen-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'corporate_businessmen_enqueue_styles');

// custom header
    add_theme_support('custom-header', array(
            'width'                  => 1920, 
            'height'                 => 400,  
            'flex-height'            => true,
            'flex-width'             => true,
            'header-text'            => true, // Enable or disable header text
            'default-text-color'     => '000000', // Default header text color
            'wp-head-callback'       => 'corporate_businessmen_header_style',
        ) );

// custom-background
    add_theme_support( 'custom-background', array(
          'default-color' => 'ffffff',
        ));

// Style the header
function corporate_businessmen_header_style() {
    $corporate_businessmen_header_image = get_header_image();    
    $corporate_businessmen_header_text_color = get_header_textcolor();
   
     if (get_theme_support('custom-header', 'default-text-color') !== $corporate_businessmen_header_text_color || !empty($corporate_businessmen_header_image)) {
            ?>
        <style type="text/css" id="entr-header-css">
            <?php
            // Has a Custom Header been added?
            if (!empty($corporate_businessmen_header_image)) :
                ?>
                 #custom-header {
                    background-image: url(<?php header_image(); ?>);
                    background-repeat: no-repeat;
                    background-position: 50% 50%;
                    -webkit-background-size: cover;
                    -moz-background-size:    cover;
                    -o-background-size:      cover;
                    background-size:         cover;
                }
            <?php endif; ?> 
            <?php
                if ('blank' === $corporate_businessmen_header_text_color) :
                ?>
                    .site-title a,.site-description {
                        color: #<?php echo esc_attr( $corporate_businessmen_header_text_color ); ?>;
                    }
                <?php elseif ('' !== $corporate_businessmen_header_text_color) : ?>
                    .site-title a,.site-description {
                        color: #<?php echo esc_attr($corporate_businessmen_header_text_color); ?>;
                    }            
                <?php endif; ?>
        </style>
    <?php
        }
    }
// site-title-checkbox
// Remove "Display Site Title and Tagline" checkbox from Customizer
function corporate_businessmen_remove_header_text_display_checkbox( $wp_customize ) {
    $wp_customize->remove_control( 'display_header_text' ); // Removes the checkbox
}
add_action( 'customize_register', 'corporate_businessmen_remove_header_text_display_checkbox', 11 );

/**
* Custom logo
*/
function corporate_businessmen_logo_setup(){
    add_theme_support('custom-logo', array(
        'height' => 65,
        'width' => 350,
        'flex-height' => true,
        'flex-width' => true,
    ));
}
add_action('after_setup_theme', 'corporate_businessmen_logo_setup');


// logo-resizer
function corporate_businessmen_logo_dynamic_css() {
    $corporate_businessmen_logo_width = get_theme_mod( 'corporate_businessmen_logo_width', 150 );
    ?>
    <style type="text/css">
        .logo .custom-logo {
            max-width: <?php echo esc_attr( $corporate_businessmen_logo_width ); ?>px;
            height: auto;
        }
    </style>
    <?php
}
add_action( 'wp_head', 'corporate_businessmen_logo_dynamic_css' );

// buttons
function corporate_businessmen_custom_button_styles() {
    $corporate_businessmen_radius = get_theme_mod( 'corporate_businessmen_button_border_radius', '4px' );
    $corporate_businessmen_padding = get_theme_mod( 'corporate_businessmen_button_padding', '14px 40px' );
    ?>
    <style type="text/css">
        .btn,
        .button,
        button,
        input[type="submit"],
        .wp-block-button__link,#blog-section .read-more a,.read-more a {
            border-radius: <?php echo esc_attr($corporate_businessmen_radius); ?>;
            padding: <?php echo esc_attr($corporate_businessmen_padding); ?>;
        }
    </style>
    <?php
}
add_action( 'wp_head', 'corporate_businessmen_custom_button_styles' );

function corporate_businessmen_customize_fonts() {
    $corporate_businessmen_body_font = get_theme_mod('corporate_businessmen_body_font_family', 'Outfit, sans-serif');
    $corporate_businessmen_heading_font = get_theme_mod('corporate_businessmen_heading_font_family', 'Outfit, sans-serif');

    // Extract Google font names (e.g., Roboto from "Roboto, sans-serif")
    $corporate_businessmen_body_font_name = trim(explode(',', $corporate_businessmen_body_font)[0]);
    $corporate_businessmen_heading_font_name = trim(explode(',', $corporate_businessmen_heading_font)[0]);

    // Generate Google Fonts URL
    $corporate_businessmen_google_font_url = 'https://fonts.googleapis.com/css2?family=' . urlencode($corporate_businessmen_body_font_name) . '&family=' . urlencode($corporate_businessmen_heading_font_name) . '&display=swap';

    // Enqueue fonts
    wp_enqueue_style('corporate-businessmen-fonts', $corporate_businessmen_google_font_url, array(), null);

    // Custom inline style for font application
    $corporate_businessmen_font_custom_css = "
        body, p, span, label, div {
            font-family: {$corporate_businessmen_body_font};
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: {$corporate_businessmen_heading_font};
        }
    ";
    wp_add_inline_style('corporate-businessmen-fonts', $corporate_businessmen_font_custom_css);
}
add_action('wp_enqueue_scripts', 'corporate_businessmen_customize_fonts');

// page title box
function corporate_businessmen_page_title_dynamic_styles() {
    $bg_type = get_theme_mod('corporate_businessmen_page_bg_radio', '');
    $bg_color = get_theme_mod('corporate_businessmen_page_bg_color', '');
    $bg_image = get_theme_mod('corporate_businessmen_page_bg_image', '');

    $corporate_businessmen_dynamic_css = '';

    if ($bg_type === 'image' && !empty($bg_image)) {
        $corporate_businessmen_dynamic_css .= '.page-title {';
        $corporate_businessmen_dynamic_css .= 'background-image: url("' . esc_url($bg_image) . '");';
        $corporate_businessmen_dynamic_css .= 'background-size: cover;';
        $corporate_businessmen_dynamic_css .= 'background-position: center;';
        $corporate_businessmen_dynamic_css .= '}';
    } elseif ($bg_type === 'color' && !empty($bg_color)) {
        $corporate_businessmen_dynamic_css .= '.page-title {';
        $corporate_businessmen_dynamic_css .= 'background-color: ' . esc_attr($bg_color) . ';';
        $corporate_businessmen_dynamic_css .= '}';
    }

    if (!empty($corporate_businessmen_dynamic_css)) {
        echo '<style type="text/css">' . $corporate_businessmen_dynamic_css . '</style>';
    }
}
add_action('wp_head', 'corporate_businessmen_page_title_dynamic_styles', 20);

/*---------------------------Global Color-------------------*/

function corporate_businessmen_global_color() {

    $corporate_businessmen_css  = '';
    $corporate_businessmen_alpha = get_theme_mod( 'corporate_businessmen_global_color1' );

    $corporate_businessmen_root_vars = '';
    if ( $corporate_businessmen_alpha ) {
        $corporate_businessmen_root_vars .= '--alpha-color: ' . esc_attr( $corporate_businessmen_alpha ) . ' !important;';
    }

    if ( $corporate_businessmen_root_vars !== '' ) {
        $corporate_businessmen_css .= ':root {' . $corporate_businessmen_root_vars . '}';
    }

    if ( $corporate_businessmen_css !== '' ) {
        // Replace these handles with your theme's main & WooCommerce stylesheet handles.
        wp_add_inline_style( 'corporate-businessmen-style', $corporate_businessmen_css );
        wp_add_inline_style( 'corporate-businessmen-woocommerce-css', $corporate_businessmen_css );
    }
}
add_action( 'wp_enqueue_scripts', 'corporate_businessmen_global_color', 20 );
