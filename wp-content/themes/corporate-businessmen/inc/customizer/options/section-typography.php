<?php
/**
 * Theme Customizer Controls
 *
 * @package Corporate Businessmen
 */

if ( ! function_exists( 'corporate_businessmen_customizer_typography_setting_register' ) ) :
function corporate_businessmen_customizer_typography_setting_register( $wp_customize ) {

    // Add Typography Panel for Body and Heading
    $wp_customize->add_panel(
        'corporate_businessmen_typography_settings_panel',
        array(
            'priority'      => 30,
            'capability'    => 'edit_theme_options',
            'title'         => esc_html__( 'Typography Settings', 'corporate-businessmen' ),
        )
    );

    // Section Body Typography
    $wp_customize->add_section(
        'corporate_businessmen_body_typography_settings',
        array(
            'priority'      => 25,
            'capability'    => 'edit_theme_options',
            'title'         => esc_html__( 'Body', 'corporate-businessmen' ),
            'panel'         => 'corporate_businessmen_typography_settings_panel',
        )
    );

    // Body Font Family Setting
    $wp_customize->add_setting(
        'corporate_businessmen_body_font_family',
        array(
            'default'           => 'Outfit, sans-serif', // Default font
            'sanitize_callback' => 'corporate_businessmen_sanitize_font_family', // Custom sanitize function
        )
    );

    $wp_customize->add_control( new Corporate_Businessmen_Font_Select_Control(
    $wp_customize,
    'corporate_businessmen_body_font_family',
    array(
        'label'   => esc_html__( 'Body Font Family', 'corporate-businessmen' ),
        'section' => 'corporate_businessmen_body_typography_settings',
        'choices' => corporate_businessmen_get_google_fonts(),
    )
    ));


    // Section Heading Typography
    $wp_customize->add_section(
        'corporate_businessmen_heading_typography_settings',
        array(
            'priority'      => 25,
            'capability'    => 'edit_theme_options',
            'title'         => esc_html__( 'Heading', 'corporate-businessmen' ),
            'panel'         => 'corporate_businessmen_typography_settings_panel',
        )
    );

    // Heading Font Family Setting
    $wp_customize->add_setting(
        'corporate_businessmen_heading_font_family',
        array(
            'default'           => 'Outfit, sans-serif', // Default font
            'sanitize_callback' => 'corporate_businessmen_sanitize_font_family', // Custom sanitize function
        )
    );

    $wp_customize->add_control( new Corporate_Businessmen_Font_Select_Control(
    $wp_customize,'corporate_businessmen_heading_font_family',
    array(
        'label'   => esc_html__( 'Heading Font Family', 'corporate-businessmen' ),
        'section' => 'corporate_businessmen_heading_typography_settings',
        'choices' => corporate_businessmen_get_google_fonts(),
    )
    ));
}
endif;

add_action( 'customize_register', 'corporate_businessmen_customizer_typography_setting_register' );

// Function to fetch Google Fonts
function corporate_businessmen_get_google_fonts() {
    // Add Google Fonts to be available for selection
    return array(
        'Outfit, sans-serif' => 'Outfit',
        'Amatic SC, sans-serif' => 'Amatic SC',
        'Raleway, sans-serif' => 'Raleway',
        'Arial, sans-serif'   => 'Arial',
        'Georgia, serif'      => 'Georgia',
        'Verdana, sans-serif' => 'Verdana',
        'Times New Roman, serif' => 'Times New Roman',
        'Roboto, sans-serif'  => 'Roboto',
        'Open Sans, sans-serif' => 'Open Sans',
        'Lora, serif'         => 'Lora',
        'Merriweather, serif' => 'Merriweather',
        'Montserrat, sans-serif' => 'Montserrat',
        // Add more Google fonts as needed
    );
}

// Sanitize Google Fonts input
function corporate_businessmen_sanitize_font_family( $value ) {
    $corporate_businessmen_allowed_fonts = array('Outfit, sans-serif','Amatic SC, sans-serif','Raleway, sans-serif','Arial, sans-serif', 'Georgia, serif', 'Verdana, sans-serif','Times New Roman, serif', 'Roboto, sans-serif', 'Open Sans, sans-serif','Lora, serif', 'Merriweather, serif', 'Montserrat, sans-serif',
        // Add more allowed fonts to this array
    );

    if ( in_array( $value, $corporate_businessmen_allowed_fonts ) ) {
        return $value;
    } else {
        return 'Outfit, sans-serif'; // Default fallback font
    }
}

function corporate_businessmen_sanitize_title( $value ) {
    return sanitize_text_field( $value );
}
