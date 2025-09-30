<?php
/**
 * Corporate Businessmen Theme Customizer Helper Functions
 *
 * @package Corporate Businessmen
 */

/**
* Render callback for site title
* 
* @return void
*/
function corporate_businessmen_site_title_callback() {
    bloginfo( 'name' );
}

/**
* Render callback for site description
* 
* @return void
*/
function corporate_businessmen_site_description_callback() {
    bloginfo( 'description' );
}

/**
 * Check if the single post no sidebar is enabled or not
 */
function corporate_businessmen_single_post_no_sidebar_enable( $control ) {
	if ( $control->manager->get_setting( 'corporate_businessmen_blog_single_sidebar_layout' )->value() == "no" ) {
		return true;
	} else {
		return false;
	}
}

/**
 * Check if the single post no sidebar is enabled & full width disabled
 */
function corporate_businessmen_single_post_no_sidebar_enable_full_width_disable( $control ) {
	if ( $control->manager->get_setting( 'corporate_businessmen_blog_single_sidebar_layout' )->value() == "no" && $control->manager->get_setting( 'corporate_businessmen_enable_single_post_full_width' )->value() == false  ) {
		return true;
	} else {
		return false;
	}
}

/**
 * Check if the menu sidebar is enabled or not
 */
function corporate_businessmen_menu_sidebar_enable( $control ) {
	if ( $control->manager->get_setting( 'corporate_businessmen_enable_menu_left_sidebar' )->value() == true ) {
		return true;
	} else {
		return false;
	}
}

/**
 * Check if the category archive settigns is enabled or not
 */
function corporate_businessmen_cat_archive_enable( $control ) {
	if ( $control->manager->get_setting( 'corporate_businessmen_enable_cat_archive_settings' )->value() == true ) {
		return true;
	} else {
		return false;
	}
}

/**
 * Check if the normal header is selected
 */
function corporate_businessmen_select_header_styles_callback( $control ) {
	if ( $control->manager->get_setting( 'corporate_businessmen_select_header_styles' )->value() == "style1" ) {
		return true;
	} else {
		return false;
	}
}

/**
 * Check if the page title disabled or not
 */
function corporate_businessmen_page_title_enable( $control ) {
	if ( $control->manager->get_setting( 'corporate_businessmen_enable_page_title' )->value() == true) {
		return true;
	} else {
		return false;
	}
}

/**
 * Check if the color radio enabled or not in page title section
 */
function corporate_businessmen_page_title_color_enable( $control ) {
	if ( $control->manager->get_setting( 'corporate_businessmen_page_bg_radio' )->value() == 'color' && $control->manager->get_setting( 'corporate_businessmen_enable_page_title' )->value() == true) {
		return true;
	} else {
		return false;
	}
}

/**
 * Check if the image radio enabled or not in page title section
 */
function corporate_businessmen_page_title_image_enable( $control ) {
	if ( $control->manager->get_setting( 'corporate_businessmen_page_bg_radio' )->value() == 'image' && $control->manager->get_setting( 'corporate_businessmen_enable_page_title' )->value() == true) {
		return true;
	} else {
		return false;
	}
}

/**
 * Check if the footer copyrights links enabled or not
 */
function corporate_businessmen_footer_copyrights_links_enable( $control ) {
	if ( $control->manager->get_setting( 'corporate_businessmen_footer_enable_footer_links' )->value() == true) {
		return true;
	} else {
		return false;
	}
}
