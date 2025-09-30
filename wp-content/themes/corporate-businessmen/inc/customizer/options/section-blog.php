<?php
/**
 * Theme Customizer Controls
 *
 * @package Corporate Businessmen
 */

if ( ! function_exists( 'corporate_businessmen_customizer_blog_register' ) ) :
function corporate_businessmen_customizer_blog_register( $wp_customize ) {
	
	$wp_customize->add_panel(
        'corporate_businessmen_blog_settings_panel',
        array (
            'priority'      => 30,
            'capability'    => 'edit_theme_options',
            'title'         => esc_html__( 'Blog Settings', 'corporate-businessmen' ),
        )
    );

	// Section Posts
    $wp_customize->add_section(
        'corporate_businessmen_posts_settings',
        array (
            'priority'      => 25,
            'capability'    => 'edit_theme_options',
            'title'         => esc_html__( 'Posts', 'corporate-businessmen' ),
            'panel'          => 'corporate_businessmen_blog_settings_panel',
        )
    ); 

	// Title label
	$wp_customize->add_setting( 
		'corporate_businessmen_label_post_meta_show', 
		array(
		    'sanitize_callback' => 'corporate_businessmen_sanitize_title',
		) 
	);

	$wp_customize->add_control( 
		new Corporate_Businessmen_Title_Info_Control( $wp_customize, 'corporate_businessmen_label_post_meta_show', 
		array(
		    'label'       => esc_html__( 'Posts Meta', 'corporate-businessmen' ),
		    'section'     => 'corporate_businessmen_posts_settings',
		    'type'        => 'corporate-businessmen-title',
		    'settings'    => 'corporate_businessmen_label_post_meta_show',
		) 
	));

	// Add an option to enable the date
	$wp_customize->add_setting( 
		'corporate_businessmen_enable_posts_meta_date', 
		array(
		    'default'           => true,
		    'type'              => 'theme_mod',
		    'sanitize_callback' => 'corporate_businessmen_sanitize_checkbox',
		) 
	);

	$wp_customize->add_control( 
		new Corporate_Businessmen_Toggle_Control( $wp_customize, 'corporate_businessmen_enable_posts_meta_date', 
		array(
		    'label'       => esc_html__( 'Show Date', 'corporate-businessmen' ),
		    'section'     => 'corporate_businessmen_posts_settings',
		    'type'        => 'corporate-businessmen-toggle',
		    'settings'    => 'corporate_businessmen_enable_posts_meta_date',
		) 
	));

	// Add an option to enable the author
	$wp_customize->add_setting( 
		'corporate_businessmen_enable_posts_meta_author', 
		array(
		    'default'           => true,
		    'type'              => 'theme_mod',
		    'sanitize_callback' => 'corporate_businessmen_sanitize_checkbox',
		) 
	);

	$wp_customize->add_control( 
		new Corporate_Businessmen_Toggle_Control( $wp_customize, 'corporate_businessmen_enable_posts_meta_author', 
		array(
		    'label'       => esc_html__( 'Show Author', 'corporate-businessmen' ),
		    'section'     => 'corporate_businessmen_posts_settings',
		    'type'        => 'corporate-businessmen-toggle',
		    'settings'    => 'corporate_businessmen_enable_posts_meta_author',
		) 
	));

	// Add an option to enable the comments
	$wp_customize->add_setting( 
		'corporate_businessmen_enable_posts_meta_comments', 
		array(
		    'default'           => true,
		    'type'              => 'theme_mod',
		    'sanitize_callback' => 'corporate_businessmen_sanitize_checkbox',
		) 
	);

	$wp_customize->add_control( 
		new Corporate_Businessmen_Toggle_Control( $wp_customize, 'corporate_businessmen_enable_posts_meta_comments', 
		array(
		    'label'       => esc_html__( 'Show Comments', 'corporate-businessmen' ),
		    'section'     => 'corporate_businessmen_posts_settings',
		    'type'        => 'corporate-businessmen-toggle',
		    'settings'    => 'corporate_businessmen_enable_posts_meta_comments',
		) 
	));

	// Title label
	$wp_customize->add_setting( 
		'corporate_businessmen_label_sidebar_layout', 
		array(
		    'sanitize_callback' => 'corporate_businessmen_sanitize_title',
		) 
	);

	$wp_customize->add_control( 
		new Corporate_Businessmen_Title_Info_Control( $wp_customize, 'corporate_businessmen_label_sidebar_layout', 
		array(
		    'label'       => esc_html__( 'Sidebar', 'corporate-businessmen' ),
		    'section'     => 'corporate_businessmen_posts_settings',
		    'type'        => 'corporate-businessmen-title',
		    'settings'    => 'corporate_businessmen_label_sidebar_layout',
		) 
	));

	// Sidebar layout
    $wp_customize->add_setting(
        'corporate_businessmen_blog_sidebar_layout',
        array(
            'default'			=> 'right',
            'type'				=> 'theme_mod',
            'capability'		=> 'edit_theme_options',
            'sanitize_callback'	=> 'corporate_businessmen_sanitize_select'
        )
    );
    $wp_customize->add_control(
        new Corporate_Businessmen_Radio_Image_Control( $wp_customize,'corporate_businessmen_blog_sidebar_layout',
            array(
                'settings'		=> 'corporate_businessmen_blog_sidebar_layout',
                'section'		=> 'corporate_businessmen_posts_settings',
                'label'			=> esc_html__( 'Sidebar Layout', 'corporate-businessmen' ),
                'choices'		=> array(
                    'right'	        => CORPORATE_BUSINESSMEN_DIR_URI . '/inc/customizer/assets/images/cr.png',
                    'left' 	        => CORPORATE_BUSINESSMEN_DIR_URI . '/inc/customizer/assets/images/cl.png',
                    'three_colm'	        => CORPORATE_BUSINESSMEN_DIR_URI . '/inc/customizer/assets/images/c3.png',
                    'four_colm'	        => CORPORATE_BUSINESSMEN_DIR_URI . '/inc/customizer/assets/images/c4.png',
                    'grid_layout'	        => CORPORATE_BUSINESSMEN_DIR_URI . '/inc/customizer/assets/images/c5.png',
                    'grid_left_sidebar'	        => CORPORATE_BUSINESSMEN_DIR_URI . '/inc/customizer/assets/images/c6.png',
                    'grid_right_sidebar'	        => CORPORATE_BUSINESSMEN_DIR_URI . '/inc/customizer/assets/images/c7.png',
                    'no' 	        => CORPORATE_BUSINESSMEN_DIR_URI . '/inc/customizer/assets/images/cn.png',
                )
            )
        )
    );

    // Title label
	$wp_customize->add_setting( 
		'corporate_businessmen_label_blog_excerpt', 
		array(
		    'sanitize_callback' => 'corporate_businessmen_sanitize_title',
		) 
	);

	$wp_customize->add_control( 
		new Corporate_Businessmen_Title_Info_Control( $wp_customize, 'corporate_businessmen_label_blog_excerpt', 
		array(
		    'label'       => esc_html__( 'Post Excerpt', 'corporate-businessmen' ),
		    'section'     => 'corporate_businessmen_posts_settings',
		    'type'        => 'corporate-businessmen-title',
		    'settings'    => 'corporate_businessmen_label_blog_excerpt',
		) 
	));

	// add post excerpt textbox
    $wp_customize->add_setting(
        'corporate_businessmen_posts_excerpt_length',
        array(
            'type' => 'theme_mod',
            'default'           => 30,
            'sanitize_callback' => 'corporate_businessmen_sanitize_number',
        )
    );

    $wp_customize->add_control(
        'corporate_businessmen_posts_excerpt_length',
        array(
            'settings'      => 'corporate_businessmen_posts_excerpt_length',
            'section'       => 'corporate_businessmen_posts_settings',
            'type'          => 'number',
            'label'         => esc_html__( 'Post Excerpt Length', 'corporate-businessmen' ),
        )
    );

    // add readmore textbox
    $wp_customize->add_setting(
        'corporate_businessmen_posts_readmore_text',
        array(
            'type' => 'theme_mod',
            'default'           => esc_html__( 'READ MORE', 'corporate-businessmen' ),
            'sanitize_callback' => 'corporate_businessmen_sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'corporate_businessmen_posts_readmore_text',
        array(
            'settings'      => 'corporate_businessmen_posts_readmore_text',
            'section'       => 'corporate_businessmen_posts_settings',
            'type'          => 'textbox',
            'label'         => esc_html__( 'Read More Text', 'corporate-businessmen' ),
        )
    );

    //=========================================================================

	// Section Single Post
    $wp_customize->add_section(
        'corporate_businessmen_single_post_settings',
        array (
            'priority'      => 25,
            'capability'    => 'edit_theme_options',
            'title'         => esc_html__( 'Single Post', 'corporate-businessmen' ),
            'panel'          => 'corporate_businessmen_blog_settings_panel',
        )
    ); 


    // Title label
	$wp_customize->add_setting( 
		'corporate_businessmen_label_single_post_category_show', 
		array(
		    'sanitize_callback' => 'corporate_businessmen_sanitize_title',
		) 
	);

	$wp_customize->add_control( 
		new Corporate_Businessmen_Title_Info_Control( $wp_customize, 'corporate_businessmen_label_single_post_category_show', 
		array(
		    'label'       => esc_html__( 'Post Category', 'corporate-businessmen' ),
		    'section'     => 'corporate_businessmen_single_post_settings',
		    'type'        => 'corporate-businessmen-title',
		    'settings'    => 'corporate_businessmen_label_single_post_category_show',
		) 
	));

	// Add an option to enable the category
	$wp_customize->add_setting( 
		'corporate_businessmen_enable_single_post_cat', 
		array(
		    'default'           => true,
		    'type'              => 'theme_mod',
		    'sanitize_callback' => 'corporate_businessmen_sanitize_checkbox',
		) 
	);

	$wp_customize->add_control( 
		new Corporate_Businessmen_Toggle_Control( $wp_customize, 'corporate_businessmen_enable_single_post_cat', 
		array(
		    'label'       => esc_html__( 'Show Category', 'corporate-businessmen' ),
		    'section'     => 'corporate_businessmen_single_post_settings',
		    'type'        => 'corporate-businessmen-toggle',
		    'settings'    => 'corporate_businessmen_enable_single_post_cat',
		) 
	));

	// add category textbox
    $wp_customize->add_setting(
        'corporate_businessmen_single_post_category_text',
        array(
            'type' => 'theme_mod',
            'default'           => esc_html__( 'Category:', 'corporate-businessmen' ),
            'sanitize_callback' => 'corporate_businessmen_sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'corporate_businessmen_single_post_category_text',
        array(
            'settings'      => 'corporate_businessmen_single_post_category_text',
            'section'       => 'corporate_businessmen_single_post_settings',
            'type'          => 'textbox',
            'label'         => esc_html__( 'Category Text', 'corporate-businessmen' ),
        )
    );

	// Title label
	$wp_customize->add_setting( 
		'corporate_businessmen_label_single_post_tag_show', 
		array(
		    'sanitize_callback' => 'corporate_businessmen_sanitize_title',
		) 
	);

	$wp_customize->add_control( 
		new Corporate_Businessmen_Title_Info_Control( $wp_customize, 'corporate_businessmen_label_single_post_tag_show', 
		array(
		    'label'       => esc_html__( 'Post Tags', 'corporate-businessmen' ),
		    'section'     => 'corporate_businessmen_single_post_settings',
		    'type'        => 'corporate-businessmen-title',
		    'settings'    => 'corporate_businessmen_label_single_post_tag_show',
		) 
	));

	// Add an option to enable the tags
	$wp_customize->add_setting( 
		'corporate_businessmen_enable_single_post_tags', 
		array(
		    'default'           => true,
		    'type'              => 'theme_mod',
		    'sanitize_callback' => 'corporate_businessmen_sanitize_checkbox',
		) 
	);

	$wp_customize->add_control( 
		new Corporate_Businessmen_Toggle_Control( $wp_customize, 'corporate_businessmen_enable_single_post_tags', 
		array(
		    'label'       => esc_html__( 'Show Tags', 'corporate-businessmen' ),
		    'section'     => 'corporate_businessmen_single_post_settings',
		    'type'        => 'corporate-businessmen-toggle',
		    'settings'    => 'corporate_businessmen_enable_single_post_tags',
		) 
	));

	// Title label
	$wp_customize->add_setting( 
		'corporate_businessmen_label_single_pos_meta_show', 
		array(
		    'sanitize_callback' => 'corporate_businessmen_sanitize_title',
		) 
	);

	$wp_customize->add_control( 
		new Corporate_Businessmen_Title_Info_Control( $wp_customize, 'corporate_businessmen_label_single_pos_meta_show', 
		array(
		    'label'       => esc_html__( 'Post Meta', 'corporate-businessmen' ),
		    'section'     => 'corporate_businessmen_single_post_settings',
		    'type'        => 'corporate-businessmen-title',
		    'settings'    => 'corporate_businessmen_label_single_pos_meta_show',
		) 
	));

	// Add an option to enable the date
	$wp_customize->add_setting( 
		'corporate_businessmen_enable_single_post_meta_date', 
		array(
		    'default'           => true,
		    'type'              => 'theme_mod',
		    'sanitize_callback' => 'corporate_businessmen_sanitize_checkbox',
		) 
	);

	$wp_customize->add_control( 
		new Corporate_Businessmen_Toggle_Control( $wp_customize, 'corporate_businessmen_enable_single_post_meta_date', 
		array(
		    'label'       => esc_html__( 'Show Date', 'corporate-businessmen' ),
		    'section'     => 'corporate_businessmen_single_post_settings',
		    'type'        => 'corporate-businessmen-toggle',
		    'settings'    => 'corporate_businessmen_enable_single_post_meta_date',
		) 
	));

	// Add an option to enable the author
	$wp_customize->add_setting( 
		'corporate_businessmen_enable_single_post_meta_author', 
		array(
		    'default'           => true,
		    'type'              => 'theme_mod',
		    'sanitize_callback' => 'corporate_businessmen_sanitize_checkbox',
		) 
	);

	$wp_customize->add_control( 
		new Corporate_Businessmen_Toggle_Control( $wp_customize, 'corporate_businessmen_enable_single_post_meta_author', 
		array(
		    'label'       => esc_html__( 'Show Author', 'corporate-businessmen' ),
		    'section'     => 'corporate_businessmen_single_post_settings',
		    'type'        => 'corporate-businessmen-toggle',
		    'settings'    => 'corporate_businessmen_enable_single_post_meta_author',
		) 
	));

	// Add an option to enable the comments
	$wp_customize->add_setting( 
		'corporate_businessmen_enable_single_post_meta_comments', 
		array(
		    'default'           => true,
		    'type'              => 'theme_mod',
		    'sanitize_callback' => 'corporate_businessmen_sanitize_checkbox',
		) 
	);

	$wp_customize->add_control( 
		new Corporate_Businessmen_Toggle_Control( $wp_customize, 'corporate_businessmen_enable_single_post_meta_comments', 
		array(
		    'label'       => esc_html__( 'Show Comments', 'corporate-businessmen' ),
		    'section'     => 'corporate_businessmen_single_post_settings',
		    'type'        => 'corporate-businessmen-toggle',
		    'settings'    => 'corporate_businessmen_enable_single_post_meta_comments',
		) 
	));

	// Title label
	$wp_customize->add_setting( 
		'corporate_businessmen_label_single_pos_nav_show', 
		array(
		    'sanitize_callback' => 'corporate_businessmen_sanitize_title',
		) 
	);

	$wp_customize->add_control( 
		new Corporate_Businessmen_Title_Info_Control( $wp_customize, 'corporate_businessmen_label_single_pos_nav_show', 
		array(
		    'label'       => esc_html__( 'Post Navigation', 'corporate-businessmen' ),
		    'section'     => 'corporate_businessmen_single_post_settings',
		    'type'        => 'corporate-businessmen-title',
		    'settings'    => 'corporate_businessmen_label_single_pos_nav_show',
		) 
	));

    // add next article textbox
    $wp_customize->add_setting(
        'corporate_businessmen_single_post_next_article_text',
        array(
            'type' => 'theme_mod',
            'default'           => esc_html__( 'Next Article', 'corporate-businessmen' ),
            'sanitize_callback' => 'corporate_businessmen_sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'corporate_businessmen_single_post_next_article_text',
        array(
            'settings'      => 'corporate_businessmen_single_post_next_article_text',
            'section'       => 'corporate_businessmen_single_post_settings',
            'type'          => 'textbox',
            'label'         => esc_html__( 'Next Article Text', 'corporate-businessmen' ),
            'description'         => esc_html__( 'You can change the text displayed in the single post navigation', 'corporate-businessmen' ),
        )
    );

    // add previous article textbox
    $wp_customize->add_setting(
        'corporate_businessmen_single_post_previous_article_text',
        array(
            'type' => 'theme_mod',
            'default'           => esc_html__( 'Previous Article', 'corporate-businessmen' ),
            'sanitize_callback' => 'corporate_businessmen_sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'corporate_businessmen_single_post_previous_article_text',
        array(
            'settings'      => 'corporate_businessmen_single_post_previous_article_text',
            'section'       => 'corporate_businessmen_single_post_settings',
            'type'          => 'textbox',
            'label'         => esc_html__( 'Previous Article Text', 'corporate-businessmen' ),
            'description'         => esc_html__( 'You can change the text displayed in the single post navigation', 'corporate-businessmen' ),
        )
    );
    
	// Title label
	$wp_customize->add_setting( 
		'corporate_businessmen_label_single_sidebar_layout', 
		array(
		    'sanitize_callback' => 'corporate_businessmen_sanitize_title',
		) 
	);

	$wp_customize->add_control( 
		new Corporate_Businessmen_Title_Info_Control( $wp_customize, 'corporate_businessmen_label_single_sidebar_layout', 
		array(
		    'label'       => esc_html__( 'Sidebar', 'corporate-businessmen' ),
		    'section'     => 'corporate_businessmen_single_post_settings',
		    'type'        => 'corporate-businessmen-title',
		    'settings'    => 'corporate_businessmen_label_single_sidebar_layout',
		) 
	));

	// Sidebar layout
    $wp_customize->add_setting(
        'corporate_businessmen_blog_single_sidebar_layout',
        array(
            'default'			=> 'no',
            'type'				=> 'theme_mod',
            'capability'		=> 'edit_theme_options',
            'sanitize_callback'	=> 'corporate_businessmen_sanitize_select'
        )
    );
    $wp_customize->add_control(
        new Corporate_Businessmen_Radio_Image_Control( $wp_customize,'corporate_businessmen_blog_single_sidebar_layout',
            array(
                'settings'		=> 'corporate_businessmen_blog_single_sidebar_layout',
                'section'		=> 'corporate_businessmen_single_post_settings',
                'label'			=> esc_html__( 'Sidebar Layout', 'corporate-businessmen' ),
                'choices'		=> array(
                    'right'	        => CORPORATE_BUSINESSMEN_DIR_URI . '/inc/customizer/assets/images/cr.png',
                    'left' 	        => CORPORATE_BUSINESSMEN_DIR_URI . '/inc/customizer/assets/images/cl.png',
                    'no' 	        => CORPORATE_BUSINESSMEN_DIR_URI . '/inc/customizer/assets/images/cn.png',
                )
            )
        )
    );
}
endif;

add_action( 'customize_register', 'corporate_businessmen_customizer_blog_register' );