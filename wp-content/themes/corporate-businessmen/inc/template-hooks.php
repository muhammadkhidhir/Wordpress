<?php
/**
 * Custom template hooks for this theme.
 *
 * @package Corporate Businessmen
 */


/**
 * Before title meta hook
 */
if ( ! function_exists( 'corporate_businessmen_before_title' ) ) :
function corporate_businessmen_before_title() {
	do_action('corporate_businessmen_before_title');
}
endif;


/**
 * Before title content hook
 */
if ( ! function_exists( 'corporate_businessmen_before_title_content' ) ) :
	function corporate_businessmen_before_title_content() {
		do_action('corporate_businessmen_before_title_content');
	}
endif;


/**
 * After title content hook
 */
if ( ! function_exists( 'corporate_businessmen_after_title_content' ) ) :
	function corporate_businessmen_after_title_content() {
		do_action('corporate_businessmen_after_title_content');
	}
endif;


/**
 * After title meta hook
 */
if ( ! function_exists( 'corporate_businessmen_after_title' ) ) :
function corporate_businessmen_after_title() {
	do_action('corporate_businessmen_after_title');
}
endif;

/**
 * Single post content after meta hook
 */
if ( ! function_exists( 'corporate_businessmen_single_post_after_content' ) ) :
	function corporate_businessmen_single_post_after_content($postID) {
		do_action('corporate_businessmen_single_post_after_content',$postID);
	}
endif;