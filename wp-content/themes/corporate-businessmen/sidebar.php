<?php
/**
 * The sidebar containing the main widget area.
 *
 * @package Corporate Businessmen
 */


?>

<aside id="secondary" class="widget-area" role="complementary">
	<?php dynamic_sidebar( 'primary-sidebar' ); ?>
</aside><!-- #secondary -->

<?php if ( ! is_active_sidebar( 'primary-sidebar' ) ) { ?>

	<aside id="secondary" class="widget-area" role="complementary">
		<!-- Search -->
		<aside id="search-3" class="widget widget_search">
			<h2 class="widget-title"><?php esc_html_e('Search Here', 'corporate-businessmen'); ?></h2>
			<?php get_search_form(); ?>
		</aside>
		<!-- Categories -->
		<aside id="categories" class="widget widget_categories" role="complementary" aria-label="<?php esc_attr_e( 'secondsidebar', 'corporate-businessmen' ); ?>">
		    <h2 class="widget-title"><?php esc_html_e('Categories', 'corporate-businessmen'); ?></h2>
		    <ul>
		        <?php
		        $args = array(
		            'title_li' => '',
		        );
		        wp_list_categories($args);
		        ?>
		    </ul>
		</aside>
		<!-- Archive -->
		<aside id="archive" class="widget widget_archive" role="complementary" aria-label="<?php esc_attr_e( 'secondsidebar', 'corporate-businessmen' ); ?>">
		    <h2 class="widget-title"><?php esc_html_e('Archive List', 'corporate-businessmen'); ?></h2>
		    <ul>
		        <?php wp_get_archives('type=monthly'); ?>
		    </ul>
		</aside>
		<!-- Tag Sidebar -->
		<aside id="tag-sidebar" class="widget widget_tag_cloud" role="complementary" aria-label="<?php esc_attr_e( 'thirdsidebar', 'corporate-businessmen' ); ?>">
		    <h2 class="widget-title"><?php esc_html_e('Popular Tags', 'corporate-businessmen'); ?></h2>
		    <div class="tagcloud">
		        <?php
		        $corporate_businessmen_tags = get_tags(array(
		            'orderby' => 'count',
		            'order'   => 'DESC',
		            'number'  => 20, // You can change the number of tags displayed
		        ));

		        if ($corporate_businessmen_tags) {
		            foreach ($corporate_businessmen_tags as $corporate_businessmen_tag) {
		                $corporate_businessmen_tag_link = get_tag_link($corporate_businessmen_tag->term_id);
		                $corporate_businessmen_tag_name = $corporate_businessmen_tag->name;
		                $corporate_businessmen_tag_count = $corporate_businessmen_tag->count;
		                echo '<a href="' . esc_url($corporate_businessmen_tag_link) . '" class="tag-link" title="' . esc_attr($corporate_businessmen_tag_name) . ' (' . $corporate_businessmen_tag_count . ' posts)">' . esc_html($corporate_businessmen_tag_name) . '</a> ';
		            }
		        } else {
		            echo '<p>' . esc_html__('No tags found.', 'corporate-businessmen') . '</p>';
		        }
		        ?>
		    </div>
		</aside>	
	</aside>

<?php } ?>
