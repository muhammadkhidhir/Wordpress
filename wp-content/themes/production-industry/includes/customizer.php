<?php

if ( class_exists("Kirki")){

	Kirki::add_config('theme_config_id', array(
		'capability'   =>  'edit_theme_options',
		'option_type'  =>  'theme_mod',
	));


	Kirki::add_field( 'theme_config_id', [
		'label'       => esc_html__( 'Logo Size','production-industry' ),
		'section'     => 'title_tagline',
		'priority'    => 9,
		'type'        => 'range',
		'settings'    => 'logo_size',
		'choices' => [
			'step'             => 5,
			'min'              => 0,
			'max'              => 100,
			'aria-valuemin'    => 0,
			'aria-valuemax'    => 100,
			'aria-valuenow'    => 50,
			'aria-orientation' => 'horizontal',
		],
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_enable_logo_text',
		'section'     => 'title_tagline',
		'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Enable / Disable Site Title and Tagline', 'production-industry' ) . '</h3>',
		'priority'    => 10,
	] );

  	Kirki::add_field( 'theme_config_id', [
		'type'        => 'switch',
		'settings'    => 'production_industry_display_header_title',
		'label'       => esc_html__( 'Site Title Enable / Disable Button', 'production-industry' ),
		'section'     => 'title_tagline',
		'default'     => '1',
		'priority'    => 10,
		'choices'     => [
			'on'  => esc_html__( 'Enable', 'production-industry' ),
			'off' => esc_html__( 'Disable', 'production-industry' ),
		],
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'switch',
		'settings'    => 'production_industry_display_header_text',
		'label'       => esc_html__( 'Tagline Enable / Disable Button', 'production-industry' ),
		'section'     => 'title_tagline',
		'default'     => '0',
		'priority'    => 10,
		'choices'     => [
			'on'  => esc_html__( 'Enable', 'production-industry' ),
			'off' => esc_html__( 'Disable', 'production-industry' ),
		],
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_site_tittle_font_heading',
		'section'     => 'title_tagline',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Site Title Font Size', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', array(
		'settings'    => 'production_industry_site_tittle_font_size',
		'type'        => 'number',
		'section'     => 'title_tagline',
		'transport' => 'auto',
		'output' => array(
			array(
				'element'  => array('.logo a'),
				'property' => 'font-size',
				'suffix' => 'px'
			),
		),
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_site_tagline_font_heading',
		'section'     => 'title_tagline',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Site Tagline Font Size', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', array(
		'settings'    => 'production_industry_site_tagline_font_size',
		'type'        => 'number',
		'section'     => 'title_tagline',
		'transport' => 'auto',
		'output' => array(
			array(
				'element'  => array('.logo span'),
				'property' => 'font-size',
				'suffix' => 'px'
			),
		),
	) );


	// Theme color

	Kirki::add_section( 'production_industry_theme_color_setting', array(
		'title'    => __( 'Color Option', 'production-industry' ),
		'priority' => 10,
	) );

	Kirki::add_field( 'theme_config_id', array(
		'settings'    => 'production_industry_first_theme_color',
		'label'       => __( 'Theme First color', 'production-industry'),
		'description'    => esc_html__( 'To customize the colors of the homepage, use the Elementor editor', 'production-industry' ),
		'section'     => 'production_industry_theme_color_setting',
		'type'        => 'color',
		'default'     => '#FFC527',
	) );

	Kirki::add_field( 'theme_config_id', array(
		'settings'    => 'production_industry_second_theme_color',
		'label'       => __( 'Theme Second color', 'production-industry'),
		'description'    => esc_html__( 'To customize the colors of the homepage, use the Elementor editor', 'production-industry' ),
		'section'     => 'production_industry_theme_color_setting',
		'type'        => 'color',
		'default'     => '#2A2F35',
	) );

	// TYPOGRAPHY SETTINGS

	Kirki::add_panel( 'production_industry_typography_panel', array(
		'priority' => 10,
		'title'    => __( 'Typography', 'production-industry' ),
	) );

	//Heading 1 Section

	Kirki::add_section( 'production_industry_h1_typography_setting', array(
		'title'    => __( 'Heading 1', 'production-industry' ),
		'panel'    => 'production_industry_typography_panel',
		'priority' => 0,
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_h1_typography_heading',
		'section'     => 'production_industry_h1_typography_setting',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Heading 1 Typography', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', array(
		'type'  =>  'typography',
		'settings'  => 'production_industry_h1_typography_font',
		'section'   =>  'production_industry_h1_typography_setting',
		'default'   =>  [
			'font-family'   =>  "'Overpass', sans-serif",
			'variant'       =>  '400',
			'font-size'       => '',
			'line-height'   =>  '',
			'letter-spacing'    =>  '',
			'text-transform'    =>  '',
		],
		'transport'     =>  'auto',
		'output'        =>  [
			[
				'element'   =>  array('.header-image-box h1'),
				'suffix' => '!important'
			],
		],
	) );

	//Heading 2 Section

	Kirki::add_section( 'production_industry_h2_typography_setting', array(
		'title'    => __( 'Heading 2', 'production-industry' ),
		'panel'    => 'production_industry_typography_panel',
		'priority' => 0,
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_h2_typography_heading',
		'section'     => 'production_industry_h2_typography_setting',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Heading 2 Typography', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', array(
		'type'  =>  'typography',
		'settings'  => 'production_industry_h2_typography_font',
		'section'   =>  'production_industry_h2_typography_setting',
		'default'   =>  [
			'font-family'   =>  "'Overpass', sans-serif",
			'font-size'       => '',
			'variant'       =>  '700',
			'line-height'   =>  '',
			'letter-spacing'    =>  '',
			'text-transform'    =>  '',
		],
		'transport'     =>  'auto',
		'output'        =>  [
			[
				'element'   =>  'h2'
			],
		],
	) );

	//Heading 3 Section

	Kirki::add_section( 'production_industry_h3_typography_setting', array(
		'title'    => __( 'Heading 3', 'production-industry' ),
		'panel'    => 'production_industry_typography_panel',
		'priority' => 0,
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_h3_typography_heading',
		'section'     => 'production_industry_h3_typography_setting',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Heading 3 Typography', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', array(
		'type'  =>  'typography',
		'settings'  => 'production_industry_h3_typography_font',
		'section'   =>  'production_industry_h3_typography_setting',
		'default'   =>  [
			'font-family'   =>  "'Overpass', sans-serif",
			'variant'       =>  '700',
			'font-size'       => '',
			'line-height'   =>  '',
			'letter-spacing'    =>  '',
			'text-transform'    =>  '',
		],
		'transport'     =>  'auto',
		'output'        =>  [
			[
				'element'   =>  'h3',
				'suffix' => '!important'
			],
		],
	) );

	//Heading 4 Section

	Kirki::add_section( 'production_industry_h4_typography_setting', array(
		'title'    => __( 'Heading 4', 'production-industry' ),
		'panel'    => 'production_industry_typography_panel',
		'priority' => 0,
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_h4_typography_heading',
		'section'     => 'production_industry_h4_typography_setting',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Heading 4 Typography', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', array(
		'type'  =>  'typography',
		'settings'  => 'production_industry_h4_typography_font',
		'section'   =>  'production_industry_h4_typography_setting',
		'default'   =>  [
			'font-family'   =>  "'Overpass', sans-serif",
			'variant'       =>  '700',
			'font-size'       => '',
			'line-height'   =>  '',
			'letter-spacing'    =>  '',
			'text-transform'    =>  '',
		],
		'transport'     =>  'auto',
		'output'        =>  [
			[
				'element'   =>  'h4',
				'suffix' => '!important'
			],
		],
	) );

	//Heading 5 Section

	Kirki::add_section( 'production_industry_h5_typography_setting', array(
		'title'    => __( 'Heading 5', 'production-industry' ),
		'panel'    => 'production_industry_typography_panel',
		'priority' => 0,
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_h5_typography_heading',
		'section'     => 'production_industry_h5_typography_setting',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Heading 5 Typography', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', array(
		'type'  =>  'typography',
		'settings'  => 'production_industry_h5_typography_font',
		'section'   =>  'production_industry_h5_typography_setting',
		'default'   =>  [
			'font-family'   =>  "'Overpass', sans-serif",
			'variant'       =>  '700',
			'font-size'       => '',
			'line-height'   =>  '',
			'letter-spacing'    =>  '',
			'text-transform'    =>  '',
		],
		'transport'     =>  'auto',
		'output'        =>  [
			[
				'element'   =>  'h5',
				'suffix' => '!important'
			],
		],
	) );

	//Heading 6 Section

	Kirki::add_section( 'production_industry_h6_typography_setting', array(
		'title'    => __( 'Heading 6', 'production-industry' ),
		'panel'    => 'production_industry_typography_panel',
		'priority' => 0,
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_h6_typography_heading',
		'section'     => 'production_industry_h6_typography_setting',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Heading 6 Typography', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', array(
		'type'  =>  'typography',
		'settings'  => 'production_industry_h6_typography_font',
		'section'   =>  'production_industry_h6_typography_setting',
		'default'   =>  [
			'font-family'   =>  "'Overpass', sans-serif",
			'variant'       =>  '700',
			'font-size'       => '',
			'line-height'   =>  '',
			'letter-spacing'    =>  '',
			'text-transform'    =>  '',
		],
		'transport'     =>  'auto',
		'output'        =>  [
			[
				'element'   =>  'h6',
				'suffix' => '!important'
			],
		],
	) );

	//body Typography

	Kirki::add_section( 'production_industry_body_typography_setting', array(
		'title'    => __( 'Content Typography', 'production-industry' ),
		'panel'    => 'production_industry_typography_panel',
		'priority' => 0,
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_body_typography_heading',
		'section'     => 'production_industry_body_typography_setting',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Content  Typography', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', array(
		'type'  =>  'typography',
		'settings'  => 'production_industry_body_typography_font',
		'section'   =>  'production_industry_body_typography_setting',
		'default'   =>  [
			'font-family'   =>  "'Overpass', sans-serif",
			'variant'       =>  '',
		],
		'transport'     =>  'auto',
		'output'        =>  [
			[
				'element'   => 'body',
				'suffix' => '!important'
			],
		],
	) );

	//Theme Options Panel

	Kirki::add_panel( 'production_industry_theme_options_panel', array(
		'priority' => 10,
		'title'    => __( 'Theme Options', 'production-industry' ),
	) );

	// HEADER SECTION

	Kirki::add_section( 'production_industry_section_header',array(
		'title' => esc_html__( 'Header Settings', 'production-industry' ),
		'description'    => esc_html__( 'Here you can add header information.', 'production-industry' ),
		'panel' => 'production_industry_theme_options_panel',
		'tabs'  => [
			'header' => [
				'label' => esc_html__( 'Header', 'production-industry' ),
			],
			'menu'  => [
				'label' => esc_html__( 'Menu', 'production-industry' ),
			],
		],
		'priority'       => 160,
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'switch',
		'tab'      => 'header',
		'settings'    => 'production_industry_sticky_header',
		'label'       => esc_html__( 'Enable/Disable Sticky Header', 'production-industry' ),
		'section'     => 'production_industry_section_header',
		'default'     => 0,
		'priority'    => 10,
		'choices'     => [
			'on'  => esc_html__( 'Enable', 'production-industry' ),
			'off' => esc_html__( 'Disable', 'production-industry' ),
		],
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'tab'      => 'menu',
		'settings'    => 'production_industry_menu_size_heading',
		'section'     => 'production_industry_section_header',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Menu Font Size(px)', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', array(
		'settings'    => 'production_industry_menu_size',
		'tab'      => 'menu',
		'label'       => __( 'Enter a value in pixels. Example:20px', 'production-industry' ),
		'type'        => 'text',
		'section'     => 'production_industry_section_header',
		'transport' => 'auto',
		'output' => array(
			array(
				'element'  => array( '#main-menu a', '#main-menu ul li a', '#main-menu li a'),
				'property' => 'font-size',
			),
		),
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'tab'      => 'menu',
		'settings'    => 'production_industry_menu_text_transform_heading',
		'section'     => 'production_industry_section_header',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Menu Text Transform', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', array(
		'type'        => 'select',
		'tab'      => 'menu',
		'settings'    => 'production_industry_menu_text_transform',
		'section'     => 'production_industry_section_header',
		'default'     => 'capitalize',
		'choices'     => [
			'none' => esc_html__( 'Normal', 'production-industry' ),
			'uppercase' => esc_html__( 'Uppercase', 'production-industry' ),
			'lowercase' => esc_html__( 'Lowercase', 'production-industry' ),
			'capitalize' => esc_html__( 'Capitalize', 'production-industry' ),
		],
		'output' => array(
			array(
				'element'  => array( '#main-menu a', '#main-menu ul li a', '#main-menu li a'),
				'property' => ' text-transform',
			),
		),
	));


	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'tab'      => 'header',
		'settings'    => 'production_industry_header_advertisement_text_heading',
		'section'     => 'production_industry_section_header',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Advertisement Text', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'     => 'text',
		'tab'      => 'header',
		'settings' => 'production_industry_header_advertisement_text',
		'section'  => 'production_industry_section_header',
		'default'  => '',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'tab'      => 'header',
		'settings'    => 'production_industry_header_faq_heading',
		'section'     => 'production_industry_section_header',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'FAQ', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'     => 'text',
		'tab'      => 'header',
		'label'    =>  esc_html__( 'FAQ Text', 'production-industry' ),
		'settings' => 'production_industry_header_faq_text',
		'section'  => 'production_industry_section_header',
		'default'  => '',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'     => 'text',
		'tab'      => 'header',
		'label'    =>  esc_html__( 'FAQ Url', 'production-industry' ),
		'settings' => 'production_industry_header_faq_url',
		'section'  => 'production_industry_section_header',
		'default'  => '',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'tab'      => 'header',
		'settings'    => 'production_industry_header_terms_heading',
		'section'     => 'production_industry_section_header',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Terms', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'     => 'text',
		'tab'      => 'header',
		'label'    =>  esc_html__( 'Terms Text', 'production-industry' ),
		'settings' => 'production_industry_header_terms_text',
		'section'  => 'production_industry_section_header',
		'default'  => '',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'     => 'text',
		'tab'      => 'header',
		'label'    =>  esc_html__( 'Terms Url', 'production-industry' ),
		'settings' => 'production_industry_header_terms_url',
		'section'  => 'production_industry_section_header',
		'default'  => '',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'tab'      => 'header',
		'settings'    => 'production_industry_header_phone_number_heading',
		'section'     => 'production_industry_section_header',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Phone Number', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'     => 'text',
		'tab'      => 'header',
		'label'    =>  esc_html__( 'Text', 'production-industry' ),
		'settings' => 'production_industry_header_phone_number_text',
		'section'  => 'production_industry_section_header',
		'default'  => '',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'     => 'text',
		'tab'      => 'header',
		'label'    =>  esc_html__( 'Number', 'production-industry' ),
		'settings' => 'production_industry_header_phone_number',
		'section'  => 'production_industry_section_header',
		'default'  => '',
		'sanitize_callback' => 'production_industry_sanitize_phone_number',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'tab'      => 'header',
		'settings'    => 'production_industry_enable_time_heading',
		'section'     => 'production_industry_section_header',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Working Time', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'     => 'text',
		'tab'      => 'header',
		'label'    =>  esc_html__( 'Text', 'production-industry' ),
		'settings' => 'production_industry_header_time_text',
		'section'  => 'production_industry_section_header',
		'default'  => '',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'     => 'text',
		'tab'      => 'header',
		'label'    =>  esc_html__( 'Time', 'production-industry' ),
		'settings' => 'production_industry_header_time',
		'section'  => 'production_industry_section_header',
		'default'  => '',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'switch',
		'tab'      => 'header',
		'settings'    => 'production_industry_search_enable',
		'label'       => esc_html__( 'Enable/Disable Search', 'production-industry' ),
		'section'     => 'production_industry_section_header',
		'default'     => 'on',
		'priority'    => 10,
		'choices'     => [
			'on'  => esc_html__( 'Enable', 'production-industry' ),
			'off' => esc_html__( 'Disable', 'production-industry' ),
		],
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'tab'      => 'header',
		'settings'    => 'production_industry_enable_button_heading',
		'section'     => 'production_industry_section_header',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Buy Now Button', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'     => 'text',
		'tab'      => 'header',
		'label'    => esc_html__( 'Button Text', 'production-industry' ),
		'settings' => 'production_industry_header_button_text',
		'section'  => 'production_industry_section_header',
		'default'  => '',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'     => 'url',
		'tab'      => 'header',
		'label'    =>  esc_html__( 'Button Link', 'production-industry' ),
		'settings' => 'production_industry_header_button_url',
		'section'  => 'production_industry_section_header',
		'default'  => '',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'tab'      => 'header',
		'settings'    => 'production_industry_enable_socail_link',
		'priority'       => 11,
		'section'     => 'production_industry_section_header',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Social Media Link', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'repeater',
		'tab'      => 'header',
		'section'     => 'production_industry_section_header',
		'priority'       => 11,
		'row_label' => [
			'type'  => 'field',
			'value' => esc_html__( 'Social Icon', 'production-industry' ),
			'field' => 'link_text',
		],
		'button_label' => esc_html__('Add New Social Icon', 'production-industry' ),
		'settings'     => 'production_industry_social_links_settings',
		'default'      => '',
		'fields' 	   => [
			'link_text' => [
				'type'        => 'text',
				'label'       => esc_html__( 'Icon', 'production-industry' ),
				'description' => esc_html__( 'Add the fontawesome class ex: "fab fa-facebook-f".', 'production-industry' ). ' <a href="https://fontawesome.com/v6/search?o=r&m=free" target="_blank"><strong>' . esc_html__( 'View All', 'production-industry' ) . ' </strong></a>',
				'default'     => '',
			],
			'link_url' => [
				'type'        => 'url',
				'label'       => esc_html__( 'Social Link', 'production-industry' ),
				'description' => esc_html__( 'Add the social icon url here.', 'production-industry' ),
				'default'     => '',
			],
		],
		'choices' => [
			'limit' => 20
		],
	] );

	// Header Sidebar

	Kirki::add_section( 'production_industry_header_sidebar_section', array(
		'title'          => esc_html__( 'Header Sidebar', 'production-industry' ),
		'panel'    => 'production_industry_theme_options_panel',
		'priority'       => 160,
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_sidebar_enable_button_heading',
		'section'     => 'production_industry_header_sidebar_section',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Advertisment Text', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'     => 'text',
		'label'    => esc_html__( 'Text', 'production-industry' ),
		'settings' => 'production_industry_sidebar_header_text',
		'section'  => 'production_industry_header_sidebar_section',
		'default'  => '',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_sidebar_header_email_address_heading',
		'section'     => 'production_industry_header_sidebar_section',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Add Email', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'     => 'text',
		'label'    =>  esc_html__( 'Email Address', 'production-industry' ),
		'settings' => 'production_industry_sidebar_header_email_address',
		'section'  => 'production_industry_header_sidebar_section',
		'default'  => '',
		'sanitize_callback' => 'sanitize_email',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_sidebar_enable_location_heading',
		'section'     => 'production_industry_header_sidebar_section',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Add Location', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'     => 'text',
		'label'    =>  esc_html__( 'Text', 'production-industry' ),
		'settings' => 'production_industry_sidebar_header_location_text',
		'section'  => 'production_industry_header_sidebar_section',
		'default'  => '',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'     => 'url',
		'label'    =>  esc_html__( 'Location Address Link', 'production-industry' ),
		'settings' => 'production_industry_sidebar_header_location',
		'section'  => 'production_industry_header_sidebar_section',
		'default'  => '',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_sidebar_header_phone_number_heading',
		'section'     => 'production_industry_header_sidebar_section',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Add Phone Number', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'     => 'text',
		'label'    =>  esc_html__( 'Phone Number', 'production-industry' ),
		'settings' => 'production_industry_sidebar_header_phone_number',
		'section'  => 'production_industry_header_sidebar_section',
		'default'  => '',
		'sanitize_callback' => 'production_industry_sanitize_phone_number',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_sidebar_enable_socail_link',
		'priority'       => 11,
		'section'     => 'production_industry_header_sidebar_section',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Social Media Link', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'repeater',
		'section'     => 'production_industry_header_sidebar_section',
		'priority'       => 11,
		'row_label' => [
			'type'  => 'field',
			'value' => esc_html__( 'Social Icon', 'production-industry' ),
			'field' => 'link_text',
		],
		'button_label' => esc_html__('Add New Social Icon', 'production-industry' ),
		'settings'     => 'production_industry_sidebar_social_links_settings',
		'default'      => '',
		'fields' 	   => [
			'link_text' => [
				'type'        => 'text',
				'label'       => esc_html__( 'Icon', 'production-industry' ),
				'description' => esc_html__( 'Add the fontawesome class ex: "fab fa-facebook-f".', 'production-industry' ). ' <a href="https://fontawesome.com/v6/search?ic=brands" target="_blank"><strong>' . esc_html__( 'View All', 'production-industry' ) . ' </strong></a>',
				'default'     => '',
			],
			'link_url' => [
				'type'        => 'url',
				'label'       => esc_html__( 'Social Link', 'production-industry' ),
				'description' => esc_html__( 'Add the social icon url here.', 'production-industry' ),
				'default'     => '',
			],
		],
		'choices' => [
			'limit' => 20
		],
	] );

	// WOOCOMMERCE SETTINGS

	Kirki::add_section( 'production_industry_woocommerce_settings', array(
		'title'          => esc_html__( 'Woocommerce Settings', 'production-industry' ),
		'description'    => esc_html__( 'Woocommerce Settings of themes', 'production-industry' ),
		'panel'    => 'woocommerce',
		'priority'       => 160,
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'settings'    => 'production_industry_shop_page_sidebar',
		'label'       => esc_html__( 'Enable/Disable Shop Page Sidebar', 'production-industry' ),
		'section'     => 'production_industry_woocommerce_settings',
		'default'     => 'false',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', array(
		'type'        => 'select',
		'label'       => esc_html__( 'Shop Page Layouts', 'production-industry' ),
		'settings'    => 'production_industry_shop_page_layout',
		'section'     => 'production_industry_woocommerce_settings',
		'default'     => 'Right Sidebar',
		'choices'     => [
			'Right Sidebar' => esc_html__( 'Right Sidebar', 'production-industry' ),
			'Left Sidebar' => esc_html__( 'Left Sidebar', 'production-industry' ),
		],
		'active_callback'  => [
			[
				'setting'  => 'production_industry_shop_page_sidebar',
				'operator' => '===',
				'value'    => true,
			],
		]
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'select',
		'label'       => esc_html__( 'Products Per Row', 'production-industry' ),
		'settings'    => 'production_industry_products_per_row',
		'section'     => 'production_industry_woocommerce_settings',
		'default'     => '4',
		'priority'    => 10,
		'choices'     => [
			'2' => '2',
			'3' => '3',
			'4' => '4',
		],
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'number',
		'label'       => esc_html__( 'Products Per Page', 'production-industry' ),
		'settings'    => 'production_industry_products_per_page',
		'section'     => 'production_industry_woocommerce_settings',
		'default'     => '8',
		'priority'    => 10,
		'choices'  => [
					'min'  => 0,
					'max'  => 50,
					'step' => 1,
				],
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'settings'    => 'production_industry_single_product_sidebar',
		'label'       => esc_html__( 'Enable / Disable Single Product Sidebar', 'production-industry' ),
		'section'     => 'production_industry_woocommerce_settings',
		'default'     => 'true',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', array(
		'type'        => 'select',
		'label'       => esc_html__( 'Single Product Layout', 'production-industry' ),
		'settings'    => 'production_industry_single_product_sidebar_layout',
		'section'     => 'production_industry_woocommerce_settings',
		'default'     => 'Right Sidebar',
		'choices'     => [
			'Right Sidebar' => esc_html__( 'Right Sidebar', 'production-industry' ),
			'Left Sidebar' => esc_html__( 'Left Sidebar', 'production-industry' ),
		],
		'active_callback'  => [
			[
				'setting'  => 'production_industry_single_product_sidebar',
				'operator' => '===',
				'value'    => true,
			],
		]
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_products_button_border_radius_heading',
		'section'     => 'production_industry_woocommerce_settings',
		'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Products Button Border Radius', 'production-industry' ) . '</h3>',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'slider',
		'settings'    => 'production_industry_products_button_border_radius',
		'section'     => 'production_industry_woocommerce_settings',
		'default'     => '1',
		'priority'    => 10,
		'choices'  => [
					'min'  => 1,
					'max'  => 50,
					'step' => 1,
				],
		'output' => array(
			array(
				'element'  => array('.woocommerce ul.products li.product .button',' a.checkout-button.button.alt.wc-forward','.woocommerce #respond input#submit', '.woocommerce a.button', '.woocommerce button.button','.woocommerce input.button','.woocommerce #respond input#submit.alt','.woocommerce button.button.alt','.woocommerce input.button.alt'),
				'property' => 'border-radius',
				'units' => 'px',
			),
		),
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_sale_badge_position_heading',
		'section'     => 'production_industry_woocommerce_settings',
		'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Sale Badge Position', 'production-industry' ) . '</h3>',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', array(
		'type'        => 'select',
		'settings'    => 'production_industry_sale_badge_position',
		'section'     => 'production_industry_woocommerce_settings',
		'default'     => 'right',
		'choices'     => [
			'right' => esc_html__( 'Right', 'production-industry' ),
			'left' => esc_html__( 'Left', 'production-industry' ),
		],
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_products_sale_font_size_heading',
		'section'     => 'production_industry_woocommerce_settings',
		'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Sale Font Size', 'production-industry' ) . '</h3>',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'text',
		'settings'    => 'production_industry_products_sale_font_size',
		'section'     => 'production_industry_woocommerce_settings',
		'priority'    => 10,
		'output' => array(
			array(
				'element'  => array('.woocommerce span.onsale','.woocommerce ul.products li.product .onsale'),
				'property' => 'font-size',
				'units' => 'px',
			),
		),
	] );
	
	//ADDITIONAL SETTINGS

	Kirki::add_section( 'production_industry_additional_setting', array(
		'title'          => esc_html__( 'Additional Settings', 'production-industry' ),
		'description'    => esc_html__( 'Additional Settings of themes', 'production-industry' ),
		'panel'    => 'production_industry_theme_options_panel',
		'priority'       => 10,
		'tabs'  => [
			'general' => [
				'label' => esc_html__( 'General', 'production-industry' ),
			],
			'header-image'  => [
				'label' => esc_html__( 'Header Image', 'production-industry' ),
			],
		],
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'settings'    => 'production_industry_preloader_hide',
		'label'       => esc_html__( 'Here you can enable or disable your preloader.', 'production-industry' ),
		'section'     => 'production_industry_additional_setting',
		'default'     => false,
		'priority'    => 10,
		'tab'      => 'general',
	] );
 
	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'settings'    => 'production_industry_scroll_enable_setting',
		'label'       => esc_html__( 'Here you can enable or disable your scroller.', 'production-industry' ),
		'section'     => 'production_industry_additional_setting',
		'default'     => true ,
		'priority'    => 10,
		'tab'      => 'general',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'tab'      => 'general',
		'settings'    => 'production_industry_scroll_alignment_heading',
		'section'     => 'production_industry_additional_setting',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Scroll To Top Position', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', array(
		'type'        => 'radio-buttonset',
		'tab'      => 'general',
		'settings'    => 'production_industry_scroll_alignment',
		'section'     => 'production_industry_additional_setting',
		'default'     => 'right',
		'choices'     => [
			'left' => esc_html__( 'left', 'production-industry' ),
			'center' => esc_html__( 'center', 'production-industry' ),
			'right' => esc_html__( 'right', 'production-industry' ),
		]
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'tab'      => 'general',
		'settings'    => 'production_industry_scroller_border_radius_heading',
		'section'     => 'production_industry_additional_setting',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Scroll To Top Border Radius', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', array(
		'type'        => 'slider',
		'tab'      => 'general',
		'settings'    => 'production_industry_scroller_border_radius',
		'section'     => 'production_industry_additional_setting',
		'default'     => '50',
		'choices'     => [
			'min'  => 0,
			'max'  => 50,
			'step' => 1,
		],
		'output' => array(
			array(
				'element'  => '.scroll-up a',
				'property' => 'border-radius',
				'units' => 'px',
			),
		),
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'tab'      => 'general',
		'settings'    => 'production_industry_cursor_outline_heading',
		'section'     => 'production_industry_additional_setting',
			'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Dot Cursor', 'production-industry' ) . '</h3>',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'tab'      => 'general',
		'settings'    => 'production_industry_cursor_outline',
		'label'       => esc_html__( 'Enable or Disable Dot Cursor', 'production-industry' ),
		'section'     => 'production_industry_additional_setting',
		'default'     => false,
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'tab'      => 'general',
		'settings'    => 'production_industry_progress_bar_heading',
		'section'     => 'production_industry_additional_setting',
			'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Progress Bar', 'production-industry' ) . '</h3>',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'tab'      => 'general',
		'settings'    => 'production_industry_progress_bar',
		'label'       => esc_html__( 'Enable or Disable Progress Bar', 'production-industry' ),
		'section'     => 'production_industry_additional_setting',
		'default'     => false,
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'tab'      => 'general',
		'settings'    => 'production_industry_progress_bar_position_heading',
		'section'     => 'production_industry_additional_setting',
			'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Progress Bar Position', 'production-industry' ) . '</h3>',
		'priority'    => 10,
		'active_callback'  => [
			[
				'setting'  => 'production_industry_progress_bar',
				'operator' => '===',
				'value'    => true,
			],
		]
	] );

	Kirki::add_field( 'theme_config_id', array(
		'type'        => 'select',
		'tab'      => 'general',
		'settings'    => 'production_industry_progress_bar_position',
		'section'     => 'production_industry_additional_setting',
		'default'     => 'top',
		'choices'     => [
			'top' => esc_html__( 'Top', 'production-industry' ),
			'bottom' => esc_html__( 'Bottom', 'production-industry' ),
		],
		'active_callback'  => [
			[
				'setting'  => 'production_industry_progress_bar',
				'operator' => '===',
				'value'    => true,
			],
		]
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'tab'      => 'general',
		'settings'    => 'production_industry_progress_bar_color_heading',
		'section'     => 'production_industry_additional_setting',
			'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Progress Bar Color', 'production-industry' ) . '</h3>',
		'priority'    => 10,
		'active_callback'  => [
			[
				'setting'  => 'production_industry_progress_bar',
				'operator' => '===',
				'value'    => true,
			],
		]
	] );

	Kirki::add_field( 'theme_config_id', array(
		'settings'    => 'production_industry_progress_bar_color',
		'tab'      => 'general',
		'label'       => __( 'Color', 'production-industry' ),
		'type'        => 'color',
		'section'     => 'production_industry_additional_setting',
		'transport' => 'auto',
		'default'     => '#FFC527',
		'choices'     => [
			'alpha' => true,
		],
		'output' => array(
			array(
				'element'  => '#elemento-progress-bar',
				'property' => 'background-color',
			),
		),
		'active_callback'  => [
			[
				'setting'  => 'production_industry_progress_bar',
				'operator' => '===',
				'value'    => true,
			],
		]
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'tab'      => 'general',
		'settings'    => 'production_industry_single_page_layout_heading',
		'section'     => 'production_industry_additional_setting',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Single Page Layout', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', array(
		'type'        => 'select',
		'tab'      => 'general',
		'settings'    => 'production_industry_single_page_layout',
		'section'     => 'production_industry_additional_setting',
		'default'     => 'One Column',
		'choices'     => [
			'Left Sidebar' => esc_html__( 'Left Sidebar', 'production-industry' ),
			'Right Sidebar' => esc_html__( 'Right Sidebar', 'production-industry' ),
			'One Column' => esc_html__( 'One Column', 'production-industry' ),
		],
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'tab'      => 'header-image',
		'settings'    => 'production_industry_header_background_attachment_heading',
		'section'     => 'production_industry_additional_setting',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Header Image Attachment', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', array(
		'type'        => 'select',
		'tab'      => 'header-image',
		'settings'    => 'production_industry_header_background_attachment',
		'section'     => 'production_industry_additional_setting',
		'default'     => 'scroll',
		'choices'     => [
			'scroll' => esc_html__( 'Scroll', 'production-industry' ),
			'fixed' => esc_html__( 'Fixed', 'production-industry' ),
		],
		'output' => array(
			array(
				'element'  => '.header-image-box',
				'property' => 'background-attachment',
			),
		),
	 ) );

	 Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'tab'      => 'header-image',
		'settings'    => 'production_industry_header_image_height_heading',
		'section'     => 'production_industry_additional_setting',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Header Image height', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', array(
		'settings'    => 'production_industry_header_image_height',
		'label'       => __( 'Image Height', 'production-industry' ),
		'description'    => esc_html__( 'Enter a value in pixels. Example:500px', 'production-industry' ),
		'type'        => 'text',
		'tab'      => 'header-image',
		'default'    => [
			'desktop' => '500px',
			'tablet'  => '350px',
			'mobile'  => '200px',
		],
		'responsive' => true,
		'section'     => 'production_industry_additional_setting',
		'transport' => 'auto',
		'output' => array(
			array(
				'element'  => array('.header-image-box'),
				'property' => 'height',
				'media_query' => [
					'desktop' => '@media (min-width: 1024px)',
					'tablet'  => '@media (min-width: 768px) and (max-width: 1023px)',
					'mobile'  => '@media (max-width: 767px)',
				],
			),
		),
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'tab'      => 'header-image',
		'settings'    => 'production_industry_header_overlay_heading',
		'section'     => 'production_industry_additional_setting',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Header Image Overlay', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', array(
		'settings'    => 'production_industry_header_overlay_setting',
		'tab'      => 'header-image',
		'label'       => __( 'Overlay Color', 'production-industry' ),
		'type'        => 'color',
		'section'     => 'production_industry_additional_setting',
		'transport' => 'auto',
		'default'     => '#141414a3',
		'choices'     => [
			'alpha' => true,
		],
		'output' => array(
			array(
				'element'  => '.header-image-box:before',
				'property' => 'background',
			),
		),
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'tab'      => 'header-image',
		'settings'    => 'production_industry_header_page_title',
		'label'       => esc_html__( 'Enable / Disable Header Image Page Title.', 'production-industry' ),
		'section'     => 'production_industry_additional_setting',
		'default'     => '1',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'tab'      => 'header-image',
		'settings'    => 'production_industry_header_breadcrumb',
		'label'       => esc_html__( 'Enable / Disable Header Image Breadcrumb.', 'production-industry' ),
		'section'     => 'production_industry_additional_setting',
		'default'     => '1',
		'priority'    => 10,
	] );

	// POST SECTION

	Kirki::add_section( 'production_industry_blog_post', array(
		'title'          => esc_html__( 'Post Settings', 'production-industry' ),
		'description'    => esc_html__( 'Here you can add post information.', 'production-industry' ),
		'panel'    => 'production_industry_theme_options_panel',
		'tabs'  => [
			'blog-post' => [
				'label' => esc_html__( 'Blog Post', 'production-industry' ),
			],
			'single-post'  => [
				'label' => esc_html__( 'Single Post', 'production-industry' ),
			],
		],
		'priority'       => 160,
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'tab'      => 'blog-post',
		'settings'    => 'production_industry_enable_post_animation_heading',
		'section'     => 'production_industry_blog_post',
			'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Animation', 'production-industry' ) . '</h3>',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'tab'      => 'blog-post',
		'settings'    => 'production_industry_enable_post_animation',
		'label'       => esc_html__( 'Enable or Disable Blog Post Animation', 'production-industry' ),
		'section'     => 'production_industry_blog_post',
		'default'     => true,
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'tab'      => 'blog-post',
		'settings'    => 'production_industry_post_layout_heading',
		'section'     => 'production_industry_blog_post',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Blog Layout', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', array(
		'type'        => 'select',
		'tab'      => 'blog-post',
		'settings'    => 'production_industry_post_layout',
		'section'     => 'production_industry_blog_post',
		'default'     => 'Right Sidebar',
		'choices'     => [
			'Left Sidebar' => esc_html__( 'Left Sidebar', 'production-industry' ),
			'Right Sidebar' => esc_html__( 'Right Sidebar', 'production-industry' ),
			'One Column' => esc_html__( 'One Column', 'production-industry' ),
			'Three Columns' => esc_html__( 'Three Columns', 'production-industry' ),
			'Four Columns' => esc_html__( 'Four Columns', 'production-industry' ),
		],
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'tab'      => 'blog-post',
		'settings'    => 'production_industry_date_hide',
		'label'       => esc_html__( 'Enable / Disable Post Date', 'production-industry' ),
		'section'     => 'production_industry_blog_post',
		'default'     => '1',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'tab'      => 'blog-post',
		'settings'    => 'production_industry_author_hide',
		'label'       => esc_html__( 'Enable / Disable Post Author', 'production-industry' ),
		'section'     => 'production_industry_blog_post',
		'default'     => '1',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'tab'      => 'blog-post',
		'settings'    => 'production_industry_comment_hide',
		'label'       => esc_html__( 'Enable / Disable Post Comment', 'production-industry' ),
		'section'     => 'production_industry_blog_post',
		'default'     => '1',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'tab'      => 'blog-post',
		'settings'    => 'production_industry_blog_post_featured_image',
		'label'       => esc_html__( 'Enable / Disable Post Image', 'production-industry' ),
		'section'     => 'production_industry_blog_post',
		'default'     => '1',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'tab'      => 'blog-post',
		'settings'    => 'production_industry_length_setting_heading',
		'section'     => 'production_industry_blog_post',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Blog Post Content Limit', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'number',
		'tab'      => 'blog-post',
		'settings'    => 'production_industry_length_setting',
		'section'     => 'production_industry_blog_post',
		'default'     => '15',
		'priority'    => 10,
		'choices'  => [
					'min'  => -10,
					'max'  => 40,
		 			'step' => 1,
				],
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'tab'      => 'single-post',
		'settings'    => 'production_industry_single_post_date_hide',
		'label'       => esc_html__( 'Enable / Disable Single Post Date', 'production-industry' ),
		'section'     => 'production_industry_blog_post',
		'default'     => '1',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'tab'      => 'single-post',
		'settings'    => 'production_industry_single_post_author_hide',
		'label'       => esc_html__( 'Enable / Disable Single Post Author', 'production-industry' ),
		'section'     => 'production_industry_blog_post',
		'default'     => '1',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'tab'      => 'single-post',
		'settings'    => 'production_industry_single_post_comment_hide',
		'label'       => esc_html__( 'Enable / Disable Single Post Comment', 'production-industry' ),
		'section'     => 'production_industry_blog_post',
		'default'     => '1',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'tab'      => 'single-post',
		'label'       => esc_html__( 'Enable / Disable Single Post Tag', 'production-industry' ),
		'settings'    => 'production_industry_single_post_tag',
		'section'     => 'production_industry_blog_post',
		'default'     => '1',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'tab'      => 'single-post',
		'label'       => esc_html__( 'Enable / Disable Single Post Category', 'production-industry' ),
		'settings'    => 'production_industry_single_post_category',
		'section'     => 'production_industry_blog_post',
		'default'     => '1',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'tab'      => 'single-post',
		'settings'    => 'production_industry_single_post_featured_image',
		'label'       => esc_html__( 'Enable / Disable Single Post Image', 'production-industry' ),
		'section'     => 'production_industry_blog_post',
		'default'     => '1',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'tab'      => 'single-post',
		'settings'    => 'production_industry_single_post_radius',
		'section'     => 'production_industry_blog_post',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Single Post Image Border Radius(px)', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', array(
		'settings'    => 'production_industry_single_post_border_radius',
		'label'       => __( 'Enter a value in pixels. Example:15px', 'production-industry' ),
		'type'        => 'text',
		'tab'      => 'single-post',
		'section'     => 'production_industry_blog_post',
		'transport' => 'auto',
		'output' => array(
			array(
				'element'  => array('.post-img img'),
				'property' => 'border-radius',
			),
		),
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'tab'      => 'single-post',
		'settings'    => 'production_industry_show_related_post_heading',
		'section'     => 'production_industry_blog_post',
			'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Related post', 'production-industry' ) . '</h3>',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'tab'      => 'single-post',
		'settings'    => 'production_industry_show_related_post',
		'label'       => esc_html__( 'Enable or Disable Related post', 'production-industry' ),
		'section'     => 'production_industry_blog_post',
		'default'     => true,
		'priority'    => 10,
	] );

	// No Results Page Settings

	Kirki::add_section( 'production_industry_no_result_section', array(
		'title'          => esc_html__( '404 & No Results Page Settings', 'production-industry' ),
		'panel'    => 'production_industry_theme_options_panel',
		'priority'       => 160,
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_page_not_found_title_heading',
		'section'     => 'production_industry_no_result_section',
		'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( '404 Page Title', 'production-industry' ) . '</h3>',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'     => 'text',
		'settings' => 'production_industry_page_not_found_title',
		'section'  => 'production_industry_no_result_section',
		'default'  => esc_html__('404 Error!', 'production-industry'),
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_page_not_found_text_heading',
		'section'     => 'production_industry_no_result_section',
		'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( '404 Page Text', 'production-industry' ) . '</h3>',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'     => 'text',
		'settings' => 'production_industry_page_not_found_text',
		'section'  => 'production_industry_no_result_section',
		'default'  => esc_html__('The page you are looking for may have been moved, deleted, or possibly never existed.', 'production-industry'),
	] );

	Kirki::add_field( 'theme_config_id', array(
		'type'     => 'custom',
		'settings' => 'production_industry_page_not_found_line_break',
		'section'  => 'production_industry_no_result_section',
		'default'  => '<hr>',
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_no_results_title_heading',
		'section'     => 'production_industry_no_result_section',
		'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'No Results Title', 'production-industry' ) . '</h3>',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'     => 'text',
		'settings' => 'production_industry_no_results_title',
		'section'  => 'production_industry_no_result_section',
		'default'  => esc_html__('Nothing Found', 'production-industry'),
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_no_results_content_heading',
		'section'     => 'production_industry_no_result_section',
		'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'No Results Content', 'production-industry' ) . '</h3>',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'     => 'text',
		'settings' => 'production_industry_no_results_content',
		'section'  => 'production_industry_no_result_section',
		'default'  => esc_html__('Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'production-industry'),
	] );
	
	// FOOTER SECTION

	Kirki::add_section( 'production_industry_footer_section', array(
        'title'          => esc_html__( 'Footer Settings', 'production-industry' ),
        'description'    => esc_html__( 'Here you can change copyright text', 'production-industry' ),
        'panel'    => 'production_industry_theme_options_panel',
		'priority'       => 160,
    ) );

    Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_show_footer_widget_heading',
		'section'     => 'production_industry_footer_section',
			'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Enable / Disable', 'production-industry' ) . '</h3>',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'settings'    => 'production_industry_show_footer_widget',
		'label'       => esc_html__( 'Footer Widget', 'production-industry' ),
		'section'     => 'production_industry_footer_section',
		'default'     => '1',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'settings'    => 'production_industry_show_footer_copyright',
		'label'       => esc_html__( 'Footer Copyright', 'production-industry' ),
		'section'     => 'production_industry_footer_section',
		'default'     => '1',
		'priority'    => 10,
	] );

    Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_footer_text_heading',
		'section'     => 'production_industry_footer_section',
			'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Footer Copyright Text', 'production-industry' ) . '</h3>',
		'priority'    => 10,
	] );

    Kirki::add_field( 'theme_config_id', [
		'type'     => 'text',
		'settings' => 'production_industry_footer_text',
		'section'  => 'production_industry_footer_section',
		'default'  => '',
		'priority' => 10,
	] );

    Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_footer_enable_heading',
		'section'     => 'production_industry_footer_section',
			'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Enable / Disable Footer Link', 'production-industry' ) . '</h3>',
		'priority'    => 10,
	] );

    Kirki::add_field( 'theme_config_id', [
		'type'        => 'switch',
		'settings'    => 'production_industry_copyright_enable',
		'label'       => esc_html__( 'Section Enable / Disable', 'production-industry' ),
		'section'     => 'production_industry_footer_section',
		'default'     => '1',
		'priority'    => 10,
		'choices'     => [
			'on'  => esc_html__( 'Enable', 'production-industry' ),
			'off' => esc_html__( 'Disable', 'production-industry' ),
		],
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_footer_background_widget_heading',
		'section'     => 'production_industry_footer_section',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Footer Widget Background', 'production-industry' ) . '</h3>',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id',
	[
		'settings'    => 'production_industry_footer_background_widget',
		'type'        => 'background',
		'section'     => 'production_industry_footer_section',
		'default'     => [
			'background-color'      => 'rgba(23,20,20,1)',
			'background-image'      => '',
			'background-repeat'     => 'no-repeat',
			'background-position'   => 'center center',
			'background-size'       => 'cover',
			'background-attachment' => 'scroll',
		],
		'transport'   => 'auto',
		'output'      => [
			[
				'element' => '.footer-widget',
			],
		],
	]);

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_footer_widget_alignment_heading',
		'section'     => 'production_industry_footer_section',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Footer Widget Alignment', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', array(
		'type'        => 'select',
		'settings'    => 'production_industry_footer_widget_alignment',
		'section'     => 'production_industry_footer_section',
		'default'     =>[
			'desktop' => 'left',
			'tablet'  => 'left',
			'mobile'  => 'center',
		],
		'responsive' => true,
		'label'       => __( 'Widget Alignment', 'production-industry' ),
		'transport' => 'auto',
		'choices'     => [
			'center' => esc_html__( 'center', 'production-industry' ),
			'right' => esc_html__( 'right', 'production-industry' ),
			'left' => esc_html__( 'left', 'production-industry' ),
		],
		'output' => array(
			array(
				'element'  => '.footer-area',
				'property' => 'text-align',
				'media_query' => [
					'desktop' => '@media (min-width: 1024px)',
					'tablet'  => '@media (min-width: 768px) and (max-width: 1023px)',
					'mobile'  => '@media (max-width: 767px)',
				],
			),
		),
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_footer_copright_color_heading',
		'section'     => 'production_industry_footer_section',
			'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Copyright Background Color', 'production-industry' ) . '</h3>',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', array(
		'settings'    => 'production_industry_footer_copright_color',
		'type'        => 'color',
		'label'       => __( 'Background Color', 'production-industry' ),
		'section'     => 'production_industry_footer_section',
		'transport' => 'auto',
		'default'     => '#FFC527',
		'choices'     => [
			'alpha' => true,
		],
		'output' => array(
			array(
				'element'  => '.footer-copyright',
				'property' => 'background',
			),
		),
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_footer_copright_text_color_heading',
		'section'     => 'production_industry_footer_section',
			'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Copyright Text Color', 'production-industry' ) . '</h3>',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', array(
		'settings'    => 'production_industry_footer_copright_text_color',
		'type'        => 'color',
		'label'       => __( 'Text Color', 'production-industry' ),
		'section'     => 'production_industry_footer_section',
		'transport' => 'auto',
		'default'     => '#000',
		'choices'     => [
			'alpha' => true,
		],
		'output' => array(
			array(
				'element'  => array( '.footer-copyright a', '.footer-copyright p'),
				'property' => 'color',
			),
		),
	) );

	// Footer Social Icons Section

	Kirki::add_section( 'production_industry_footer_social_media_section', array(
		'title'          => esc_html__( 'Footer Social Icons', 'production-industry' ),
		'panel'    => 'production_industry_theme_options_panel',
		'priority'       => 160,
	) );

    Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_footer_social_icon_hide_heading',
		'section'     => 'production_industry_footer_social_media_section',
			'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Enable or Disable your Footer Social Icon', 'production-industry' ) . '</h3>',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'toggle',
		'settings'    => 'production_industry_footer_social_icon_hide',
		'label'       => esc_html__( 'Enable or Disable Social Icon.', 'production-industry' ),
		'section'     => 'production_industry_footer_social_media_section',
		'default'     => false,
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'settings'    => 'production_industry_enable_footer_socail_link_align_heading',
		'section'     => 'production_industry_footer_social_media_section',
			'default'         => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Footer Social Media Text Align', 'production-industry' ) . '</h3>',
		'priority'    => 10,
	] );

	Kirki::add_field( 'theme_config_id', array(
		'settings'    => 'production_industry_enable_footer_socail_link_align',
		'type'        => 'select',
		'priority'    => 10,
		'label'       => __( 'Text Align', 'production-industry' ),
		'section'     => 'production_industry_footer_social_media_section',
		'default'     => 'left',
		'choices'     => [
			'center' => esc_html__( 'center', 'production-industry' ),
			'right' => esc_html__( 'right', 'production-industry' ),
			'left' => esc_html__( 'left', 'production-industry' ),
		],
		'output' => array(
			array(
				'element'  => array( '.footer-links'),
				'property' => 'text-align',
			),
		),
	) );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'custom',
		'priority'    => 10,
		'settings'    => 'production_industry_enable_footer_socail_link',
		'section'     => 'production_industry_footer_social_media_section',
		'default'     => '<h3 style="color: #2271b1; padding:10px; background:#fff; margin:0; border-left: solid 5px #2271b1; ">' . __( 'Footer Social Media Link', 'production-industry' ) . '</h3>',
	] );

	Kirki::add_field( 'theme_config_id', [
		'type'        => 'repeater',
		'priority'    => 10,
		'section'     => 'production_industry_footer_social_media_section',
		'row_label' => [
			'type'  => 'field',
			'value' => esc_html__( 'Footer Social Icons', 'production-industry' ),
			'field' => 'link_text',
		],
		'button_label' => esc_html__('Add New Social Icon', 'production-industry' ),
		'settings'     => 'production_industry_social_links_settings_footer',
		'default'      => '',
		'fields' 	   => [
			'link_text' => [
				'type'        => 'text',
				'label'       => esc_html__( 'Icon', 'production-industry' ),
				'description' => esc_html__( 'Add the fontawesome class ex: "fab fa-facebook-f".', 'production-industry' ). ' <a href="https://fontawesome.com/v6/search?ic=brands" target="_blank"><strong>' . esc_html__( 'View All', 'production-industry' ) . ' </strong></a>',
				'default'     => '',
			],
			'link_url' => [
				'type'        => 'url',
				'label'       => esc_html__( 'Social Link', 'production-industry' ),
				'description' => esc_html__( 'Add the social icon url here.', 'production-industry' ),
				'default'     => '',
			],
		],
		'choices' => [
			'limit' => 20
		],
	] );

	load_template( trailingslashit( get_template_directory() ) . '/includes/logo/logo-resizer.php' );
}
