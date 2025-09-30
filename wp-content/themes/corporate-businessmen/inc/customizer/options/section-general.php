<?php
/**
 * Theme Customizer Controls
 *
 * @package Corporate Businessmen
 */

if ( ! function_exists( 'corporate_businessmen_customizer_general_setting_register' ) ) :
function corporate_businessmen_customizer_general_setting_register( $wp_customize ) {
 
 	$wp_customize->add_section(
        'corporate_businessmen_general_settings',
        array (
            'priority'      => 25,
            'capability'    => 'edit_theme_options',
            'title'         => esc_html__( 'General Settings', 'corporate-businessmen' )
        )
    );

 	// Add general Panel for preloader and scrolltop
    $wp_customize->add_panel(
        'corporate_businessmen_general_settings_panel',
        array(
            'priority'      => 30,
            'capability'    => 'edit_theme_options',
            'title'         => esc_html__( 'General Settings', 'corporate-businessmen' ),
        )
    );

    // Section preloader
    $wp_customize->add_section(
        'corporate_businessmen_prelodr_settings',
        array(
            'priority'      => 25,
            'capability'    => 'edit_theme_options',
            'title'         => esc_html__( 'Preloader', 'corporate-businessmen' ),
            'panel'         => 'corporate_businessmen_general_settings_panel',
        )
    );

    // Title label
	$wp_customize->add_setting( 
		'corporate_businessmen_preloader_settings', 
		array(
		    'sanitize_callback' => 'corporate_businessmen_sanitize_title',
		) 
	);

	$wp_customize->add_control( 
		new Corporate_Businessmen_Title_Info_Control( $wp_customize, 'corporate_businessmen_preloader_settings', 
		array(
		    'label'       => esc_html__( 'Preloader Settings', 'corporate-businessmen' ),
		    'section'     => 'corporate_businessmen_prelodr_settings',
		    'type'        => 'corporate-businessmen-title',
		    'settings'    => 'corporate_businessmen_preloader_settings',
		) 
	));

	// Add an option to enable the preloader
	$wp_customize->add_setting( 
		'corporate_businessmen_enable_preloader', 
		array(
		    'default'           => false,
		    'type'              => 'theme_mod',
		    'sanitize_callback' => 'corporate_businessmen_sanitize_checkbox',
		) 
	);

	$wp_customize->add_control( 
		new Corporate_Businessmen_Toggle_Control( $wp_customize, 'corporate_businessmen_enable_preloader', 
		array(
		    'label'       => esc_html__( 'Show Preloader', 'corporate-businessmen' ),
		    'section'     => 'corporate_businessmen_prelodr_settings',
		    'type'        => 'corporate-businessmen-toggle',
		    'settings'    => 'corporate_businessmen_enable_preloader',
		) 
	));

    $wp_customize->add_section(
        'corporate_businessmen_scrol_settings',
        array(
            'priority'      => 30,
            'capability'    => 'edit_theme_options',
            'title'         => esc_html__( 'Scroll Top', 'corporate-businessmen' ),
            'panel'         => 'corporate_businessmen_general_settings_panel',
        )
    );


	// Title label
	$wp_customize->add_setting( 
		'corporate_businessmen_scroll_top_settings', 
		array(
		    'sanitize_callback' => 'corporate_businessmen_sanitize_title',
		) 
	);

	$wp_customize->add_control( 
		new Corporate_Businessmen_Title_Info_Control( $wp_customize, 'corporate_businessmen_scroll_top_settings', 
		array(
		    'label'       => esc_html__( 'Scroll Top Settings', 'corporate-businessmen' ),
		    'section'     => 'corporate_businessmen_scrol_settings',
		    'type'        => 'corporate-businessmen-title',
		    'settings'    => 'corporate_businessmen_scroll_top_settings',
		) 
	));

	// Add an option to enable the scrolltop
	$wp_customize->add_setting( 
		'corporate_businessmen_enable_scrolltop', 
		array(
		    'default'           => true,
		    'type'              => 'theme_mod',
		    'sanitize_callback' => 'corporate_businessmen_sanitize_checkbox',
		) 
	);

	$wp_customize->add_control( 
		new Corporate_Businessmen_Toggle_Control( $wp_customize, 'corporate_businessmen_enable_scrolltop', 
		array(
		    'label'       => esc_html__( 'Show Scroll Top', 'corporate-businessmen' ),
		    'section'     => 'corporate_businessmen_scrol_settings',
		    'type'        => 'corporate-businessmen-toggle',
		    'settings'    => 'corporate_businessmen_enable_scrolltop',
		) 
	));

	 $wp_customize->add_section(
        'corporate_businessmen_button_settings',
        array(
            'priority'      => 25,
            'capability'    => 'edit_theme_options',
            'title'         => esc_html__( 'Buttons', 'corporate-businessmen' ),
            'panel'         => 'corporate_businessmen_general_settings_panel',
        )
    );

	 // Border Radius Setting
	$wp_customize->add_setting(
	    'corporate_businessmen_button_border_radius',
	    array(
	        'default'           => '50px',
	        'sanitize_callback' => 'sanitize_text_field',
	        'transport'         => 'refresh',
	    )
	);

	$wp_customize->add_control(
	    'corporate_businessmen_button_border_radius',
	    array(
	        'type'     => 'text',
	        'label'    => esc_html__( 'Button Border Radius (e.g. 4px, 50%)', 'corporate-businessmen' ),
	        'section'  => 'corporate_businessmen_button_settings',
	    )
	);

	// Button Padding Setting
	$wp_customize->add_setting(
	    'corporate_businessmen_button_padding',
	    array(
	        'default'           => '12px 40px',
	        'sanitize_callback' => 'sanitize_text_field',
	        'transport'         => 'refresh',
	    )
	);

	$wp_customize->add_control(
	    'corporate_businessmen_button_padding',
	    array(
	        'type'     => 'text',
	        'label'    => esc_html__( 'Button Padding (e.g. 10px 20px)', 'corporate-businessmen' ),
	        'section'  => 'corporate_businessmen_button_settings',
	    )
	);


}
endif;

add_action( 'customize_register', 'corporate_businessmen_customizer_general_setting_register' );