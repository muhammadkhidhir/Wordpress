<?php
/**
 * Theme Customizer Controls
 *
 * @package Corporate Businessmen
 */

if ( ! function_exists( 'corporate_businessmen_customizer_page_register' ) ) :
function corporate_businessmen_customizer_page_register( $wp_customize ) {
 
 	$wp_customize->add_section(
        'corporate_businessmen_page_settings',
        array (
            'priority'      => 25,
            'capability'    => 'edit_theme_options',
            'title'         => esc_html__( 'Page Settings', 'corporate-businessmen' )
        )
    );

    // Info label
     $wp_customize->add_setting( 
        'corporate_businessmen_label_page_title_hide_settings', 
        array(
            'sanitize_callback' => 'corporate_businessmen_sanitize_title',
        ) 
    );

    $wp_customize->add_control( 
        new Corporate_Businessmen_Title_Info_Control( $wp_customize, 'corporate_businessmen_label_page_title_hide_settings', 
        array(
            'label'       => esc_html__( 'Hide Page Title', 'corporate-businessmen' ),
            'section'     => 'corporate_businessmen_page_settings',
            'type'        => 'corporate-businessmen-title',
            'settings'    => 'corporate_businessmen_label_page_title_hide_settings',
        ) 
    ));  

    // Hide page title section
    $wp_customize->add_setting(
        'corporate_businessmen_enable_page_title',
        array(
            'type' => 'theme_mod',
            'default'           => true,
            'sanitize_callback' => 'corporate_businessmen_sanitize_checkbox'
        )
    );

    $wp_customize->add_control(
        new Corporate_Businessmen_Toggle_Control( $wp_customize, 'corporate_businessmen_enable_page_title', 
        array(
            'settings'      => 'corporate_businessmen_enable_page_title',
            'section'       => 'corporate_businessmen_page_settings',
            'type'          => 'corporate-businessmen-toggle',
            'label'         => esc_html__( 'Show Page Title Section:', 'corporate-businessmen' ),
            'description'   => '',           
        )
    ));

    // Info label
    $wp_customize->add_setting( 
        'corporate_businessmen_label_page_title_bg_settings', 
        array(
            'sanitize_callback' => 'corporate_businessmen_sanitize_title',
        ) 
    );

    $wp_customize->add_control( 
        new Corporate_Businessmen_Title_Info_Control( $wp_customize, 'corporate_businessmen_label_page_title_bg_settings', 
        array(
            'label'       => esc_html__( 'Page Title Background', 'corporate-businessmen' ),
            'section'     => 'corporate_businessmen_page_settings',
            'type'        => 'title',
            'settings'    => 'corporate_businessmen_label_page_title_bg_settings',
            'active_callback' => 'corporate_businessmen_page_title_enable',
        ) 
    ));

    // Background selection
    $wp_customize->add_setting(
        'corporate_businessmen_page_bg_radio',
        array(
            'type' => 'theme_mod',
            'default'           => 'color',
            'sanitize_callback' => 'corporate_businessmen_sanitize_select'
        )
    );

    $wp_customize->add_control(
    	new Corporate_Businessmen_Text_Radio_Control( $wp_customize, 'corporate_businessmen_page_bg_radio',
        array(
            'settings'      => 'corporate_businessmen_page_bg_radio',
            'section'       => 'corporate_businessmen_page_settings',
            'type'          => 'radio',
            'label'         => esc_html__( 'Choose Page Title Background Color or Background Image:', 'corporate-businessmen' ),
            'description'   => esc_html__('This setting will change the background of the page title area.', 'corporate-businessmen'),
            'choices' => array(
                            'color' => esc_html__('Background Color','corporate-businessmen'),
                            'image' => esc_html__('Background Image','corporate-businessmen'),
                            ),
            'active_callback' => 'corporate_businessmen_page_title_enable',
        )
    ));

    // Background color
    $wp_customize->add_setting(
        'corporate_businessmen_page_bg_color',
        array(
            'type' => 'theme_mod',
            'default'           => '',
            'sanitize_callback' => 'sanitize_hex_color'
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Color_Control(
            $wp_customize,
            'corporate_businessmen_page_bg_color',
            array(
                'label'      => esc_html__( 'Select Background Color', 'corporate-businessmen' ),
                'description'   => esc_html__('This setting will add background color to the page title area if Background Color was selected above.', 'corporate-businessmen'),
                'section'    => 'corporate_businessmen_page_settings',
                'settings'   => 'corporate_businessmen_page_bg_color',
                'active_callback' => 'corporate_businessmen_page_title_color_enable',
            )
        )
    );

     // Background image
    $wp_customize->add_setting(
        'corporate_businessmen_page_bg_image',
        array(
            'type' => 'theme_mod',
            'sanitize_callback' => 'esc_url_raw'
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'corporate_businessmen_page_bg_image',
            array(
                'label'       => esc_html__( 'Upload Background Image', 'corporate-businessmen' ),
                'description' => esc_html__('This setting will add a background image to the page title area if Background Image was selected above.', 'corporate-businessmen'),
                'section'     => 'corporate_businessmen_page_settings',
                'settings'    => 'corporate_businessmen_page_bg_image',
                'active_callback' => 'corporate_businessmen_page_title_image_enable',
            )
        )
    );
    
}
endif;

add_action( 'customize_register', 'corporate_businessmen_customizer_page_register' );