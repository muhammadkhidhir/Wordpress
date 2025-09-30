<?php
/**
 * Custom template tags for this theme.
 *
 * Eventually, some of the functionality here could be replaced by core features.
 *
 * @package Corporate Businessmen
 */

if ( ! function_exists( 'corporate_businessmen_posted_on' ) ) :
/**
 * Prints HTML with meta information for the current post-date/time and author.
 */
function corporate_businessmen_posted_on() {
	$corporate_businessmen_time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';
	if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
		$corporate_businessmen_time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time>&nbsp;<span>Updated on</span> <time class="updated" datetime="%3$s">%4$s</time>';
	}

	$corporate_businessmen_time_string = sprintf( $corporate_businessmen_time_string,
		esc_attr( get_the_date( 'c' ) ),
		esc_attr( get_the_date() ),
		esc_attr( get_the_modified_date( 'c' ) ),
		esc_attr( get_the_modified_date() )
	);

	$corporate_businessmen_posted_on = sprintf(
	    esc_html_x( /* translators: %s: Post date with permalink */
	    	'Posted on %s', 'post date', 'corporate-businessmen' ),
	    '<a href="' . esc_url( get_permalink() ) . '" rel="bookmark">' . $corporate_businessmen_time_string . '</a>'
	);

	$corporate_businessmen_byline = sprintf(
	    esc_html_x( /* translators: %s: Post author name with a link */
	    	'by %s', 'post author', 'corporate-businessmen' ),
	    '<span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_attr( get_the_author() ) . '</a></span>'
	);

	echo '<span class="posted-on">' . $corporate_businessmen_posted_on . '</span><span class="byline"> ' . $corporate_businessmen_byline . '</span>'; // WPCS: XSS OK.

}
endif;

if ( ! function_exists( 'corporate_businessmen_entry_footer' ) ) :
/**
 * Prints HTML with meta information for the categories, tags and comments.
 */
function corporate_businessmen_entry_footer() {
	// Hide category and tag text for pages.
	if ( 'post' === get_post_type() ) {
	    /* translators: used between category list items, there is a space after the comma */
	    $category_separator = esc_html_x( ', ', 'category list separator', 'corporate-businessmen' );

	    $corporate_businessmen_categories_list = get_the_category_list( $category_separator );
	    if ( $corporate_businessmen_categories_list && corporate_businessmen_categorized_blog() ) {
	        printf(
	            '<span class="cat-links">' . esc_html__( /* translators: %1$s: Category list */
	            	'Posted in %1$s', 'corporate-businessmen' ) . '</span>',
	            $corporate_businessmen_categories_list
	        ); // WPCS: XSS OK.
	    }

	    $tag_separator = esc_html_x(/* translators: used between tag list items, there is a space after the comma */
	     ', ', 'tag list separator', 'corporate-businessmen' );

	    $corporate_businessmen_tags_list = get_the_tag_list( '', $tag_separator );
	    if ( $corporate_businessmen_tags_list ) {
	        printf(
	            '<span class="tags-links">' . __(/* translators: %1$s: Tag list */ 'Tagged %1$s', 'corporate-businessmen' ) . '</span>',
	            $corporate_businessmen_tags_list
	        ); // WPCS: XSS OK.
	    }
	}

	if ( ! is_single() && ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
		echo '<span class="comments-link">';
		/* translators: %s: post title */
		comments_popup_link( sprintf( wp_kses( __( 'Leave a Comment<span class="screen-reader-text"> on %s</span>', 'corporate-businessmen' ), array( 'span' => array( 'class' => array() ) ) ), get_the_title() ) );
		echo '</span>';
	}

	edit_post_link(
		sprintf(
			/* translators: %s: Name of current post */
			esc_html__( 'Edit %s', 'corporate-businessmen' ),
			the_title( '<span class="screen-reader-text">"', '"</span>', false )
		),
		'<span class="edit-link">',
		'</span>'
	);
}
endif;

/**
 * Returns true if a blog has more than 1 category.
 *
 * @return bool
 */
function corporate_businessmen_categorized_blog() {
	if ( false === ( $corporate_businessmen_all_the_cool_cats = get_transient( 'corporate_businessmen_categories' ) ) ) {
		// Create an array of all the categories that are attached to posts.
		$corporate_businessmen_all_the_cool_cats = get_categories( array(
			'fields'     => 'ids',
			'hide_empty' => 1,
			// We only need to know if there is more than one category.
			'number'     => 2,
		) );

		// Count the number of categories that are attached to the posts.
		$corporate_businessmen_all_the_cool_cats = count( $corporate_businessmen_all_the_cool_cats );

		set_transient( 'corporate_businessmen_categories', $corporate_businessmen_all_the_cool_cats );
	}

	if ( $corporate_businessmen_all_the_cool_cats > 1 ) {
		// This blog has more than 1 category so corporate_businessmen_categorized_blog should return true.
		return true;
	} else {
		// This blog has only 1 category so corporate_businessmen_categorized_blog should return false.
		return false;
	}
}

/**
 * Flush out the transients used in corporate_businessmen_categorized_blog.
 */
function corporate_businessmen_category_transient_flusher() {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	// Like, beat it. Dig?
	delete_transient( 'corporate_businessmen_categories' );
}
add_action( 'edit_category', 'corporate_businessmen_category_transient_flusher' );
add_action( 'save_post',     'corporate_businessmen_category_transient_flusher' );


if ( ! function_exists( 'corporate_businessmen_the_custom_logo' ) ) :
/**
 * Displays the optional custom logo.
 *
 * Does nothing if the custom logo is not available.
 *
 */
function corporate_businessmen_custom_logo() {
	if ( function_exists( 'the_custom_logo' ) ) {
		the_custom_logo();
	}
}
endif;