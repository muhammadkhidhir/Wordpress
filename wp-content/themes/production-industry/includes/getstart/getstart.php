<?php
//about theme info
add_action( 'admin_menu', 'production_industry_gettingstarted' );
function production_industry_gettingstarted() {
	add_theme_page( esc_html__('Production Industry', 'production-industry'), esc_html__('Production Industry', 'production-industry'), 'edit_theme_options', 'production_industry_about', 'production_industry_mostrar_guide');
}

// Add a Custom CSS file to WP Admin Area
function production_industry_admin_theme_style() {
	wp_enqueue_style('production-industry-custom-admin-style', esc_url(get_template_directory_uri()) . '/includes/getstart/getstart.css');
	wp_enqueue_script('production-industry-tabs', esc_url(get_template_directory_uri()) . '/includes/getstart/js/tab.js');
	wp_enqueue_style( 'font-awesome-css', get_template_directory_uri().'/assets/css/fontawesome-all.css' );
}
add_action('admin_enqueue_scripts', 'production_industry_admin_theme_style');

// Changelog
if ( ! defined( 'PRODUCTION_INDUSTRY_CHANGELOG_URL' ) ) {
    define( 'PRODUCTION_INDUSTRY_CHANGELOG_URL', get_template_directory() . '/readme.txt' );
}

function production_industry_changelog_screen() {	
	global $wp_filesystem;
	$production_industry_changelog_file = apply_filters( 'production_industry_changelog_file', PRODUCTION_INDUSTRY_CHANGELOG_URL );
	if ( $production_industry_changelog_file && is_readable( $production_industry_changelog_file ) ) {
		WP_Filesystem();
		$production_industry_changelog = $wp_filesystem->get_contents( $production_industry_changelog_file );
		$production_industry_changelog_list = production_industry_parse_changelog( $production_industry_changelog );
		echo wp_kses_post( $production_industry_changelog_list );
	}
}

function production_industry_parse_changelog( $production_industry_content ) {
	$production_industry_content = explode ( '== ', $production_industry_content );
	$production_industry_changelog_isolated = '';
	foreach ( $production_industry_content as $key => $production_industry_value ) {
		if (strpos( $production_industry_value, 'Changelog ==') === 0) {
	    	$production_industry_changelog_isolated = str_replace( 'Changelog ==', '', $production_industry_value );
	    }
	}
	$production_industry_changelog_array = explode( '= ', $production_industry_changelog_isolated );
	unset( $production_industry_changelog_array[0] );
	$production_industry_changelog = '<div class="changelog">';
	foreach ( $production_industry_changelog_array as $production_industry_value) {
		$production_industry_value = preg_replace( '/\n+/', '</span><span>', $production_industry_value );
		$production_industry_value = '<div class="block"><span class="heading">= ' . $production_industry_value . '</span></div><hr>';
		$production_industry_changelog .= str_replace( '<span></span>', '', $production_industry_value );
	}
	$production_industry_changelog .= '</div>';
	return wp_kses_post( $production_industry_changelog );
}

//guidline for about theme
function production_industry_mostrar_guide() { 
	//custom function about theme customizer
	$production_industry_return = add_query_arg( array()) ;
	$production_industry_theme = wp_get_theme( 'production-industry' );
	?>

    <div class="top-head">
		<div class="top-title">
			<h2><?php esc_html_e( 'Production Industry', 'production-industry' ); ?></h2>
		</div>
		<div class="top-right">
			<span class="version"><?php esc_html_e( 'Version', 'production-industry' ); ?>: <?php echo esc_html($production_industry_theme['Version']);?></span>
		</div>
    </div>

    <div class="inner-cont">
	    <div class="tab-sec">
	    	<div class="tab">
				<button class="tablinks" onclick="production_industry_open_tab(event, 'wpelemento_importer_editor')"><?php esc_html_e( 'Setup With Elementor', 'production-industry' ); ?></button>
				<button class="tablinks" onclick="production_industry_open_tab(event, 'setup_customizer')"><?php esc_html_e( 'Customizer Settings', 'production-industry' ); ?></button>
				<button class="tablinks" onclick="production_industry_open_tab(event, 'changelog_cont')"><?php esc_html_e( 'Changelog', 'production-industry' ); ?></button>
			</div>

			<div id="wpelemento_importer_editor" class="tabcontent open">
				<?php if(!class_exists('WPElemento_Importer_ThemeWhizzie')){
					$production_industry_plugin_ins = Production_Industry_Plugin_Activation_WPElemento_Importer::get_instance();
					$production_industry_actions = $production_industry_plugin_ins->production_industry_recommended_actions;
					?>
					<div class="production-industry-recommended-plugins ">
						<div class="production-industry-action-list">
							<?php if ($production_industry_actions): foreach ($production_industry_actions as $production_industry_key => $production_industry_actionValue): ?>
									<div class="production-industry-action" id="<?php echo esc_attr($production_industry_actionValue['id']);?>">
										<div class="action-inner plugin-activation-redirect">
											<h3 class="action-title"><?php echo esc_html($production_industry_actionValue['title']); ?></h3>
											<div class="action-desc"><?php echo esc_html($production_industry_actionValue['desc']); ?></div>
											<?php echo wp_kses_post($production_industry_actionValue['link']); ?>
										</div>
									</div>
								<?php endforeach;
							endif; ?>
						</div>
					</div>
				<?php }else{ ?>
					<div class="tab-outer-box">
						<h3><?php esc_html_e('Welcome to WPElemento Theme!', 'production-industry'); ?></h3>
						<p><?php esc_html_e('Click on the quick start button to import the demo.', 'production-industry'); ?></p>
						<div class="info-link">
							<a  href="<?php echo esc_url( admin_url('admin.php?page=wpelementoimporter-wizard') ); ?>"><?php esc_html_e('Quick Start', 'production-industry'); ?></a>
						</div>
					</div>
				<?php } ?>
			</div>

			<div id="setup_customizer" class="tabcontent">
				<div class="tab-outer-box">
				  	<div class="lite-theme-inner">
						<h3><?php esc_html_e('Theme Customizer', 'production-industry'); ?></h3>
						<p><?php esc_html_e('To begin customizing your website, start by clicking "Customizer".', 'production-industry'); ?></p>
						<div class="info-link">
							<a target="_blank" href="<?php echo esc_url( admin_url('customize.php') ); ?>"><?php esc_html_e('Customizer', 'production-industry'); ?></a>
						</div>
						<hr>
						<h3><?php esc_html_e('Help Docs', 'production-industry'); ?></h3>
						<p><?php esc_html_e('The complete procedure to configure and manage a WordPress Website from the beginning is shown in this documentation .', 'production-industry'); ?></p>
						<div class="info-link">
							<a href="<?php echo esc_url( PRODUCTION_INDUSTRY_FREE_THEME_DOC ); ?>" target="_blank"><?php esc_html_e('Documentation', 'production-industry'); ?></a>
						</div>
						<hr>
						<h3><?php esc_html_e('Need Support?', 'production-industry'); ?></h3>
						<p><?php esc_html_e('Our dedicated team is well prepared to help you out in case of queries and doubts regarding our theme.', 'production-industry'); ?></p>
						<div class="info-link">
							<a href="<?php echo esc_url( PRODUCTION_INDUSTRY_SUPPORT ); ?>" target="_blank"><?php esc_html_e('Support Forum', 'production-industry'); ?></a>
						</div>
						<hr>
						<h3><?php esc_html_e('Reviews & Testimonials', 'production-industry'); ?></h3>
						<p> <?php esc_html_e('All the features and aspects of this WordPress Theme are phenomenal. I\'d recommend this theme to all.', 'production-industry'); ?></p>
						<div class="info-link">
							<a href="<?php echo esc_url( PRODUCTION_INDUSTRY_REVIEW ); ?>" target="_blank"><?php esc_html_e('Review', 'production-industry'); ?></a>
						</div>
						<hr>
						<div class="link-customizer">
							<h3><?php esc_html_e( 'Link to customizer', 'production-industry' ); ?></h3>
							<div class="first-row">
								<div class="row-box">
									<div class="row-box1">
										<span class="dashicons dashicons-buddicons-buddypress-logo"></span><a href="<?php echo esc_url( admin_url('customize.php?autofocus[control]=custom_logo') ); ?>" target="_blank"><?php esc_html_e('Upload your logo','production-industry'); ?></a>
									</div>
									<div class="row-box2">
										<span class="dashicons dashicons-menu"></span><a href="<?php echo esc_url( admin_url('customize.php?autofocus[panel]=nav_menus') ); ?>" target="_blank"><?php esc_html_e('Menus','production-industry'); ?></a>
									</div>
								</div>
							
								<div class="row-box">
									<div class="row-box1">
										<span class="dashicons dashicons-align-center"></span><a href="<?php echo esc_url( admin_url('customize.php?autofocus[section]=header_image') ); ?>" target="_blank"><?php esc_html_e('Header Image','production-industry'); ?></a>
									</div>
									<div class="row-box2">
										<span class="dashicons dashicons-screenoptions"></span><a href="<?php echo esc_url( admin_url('customize.php?autofocus[panel]=widgets') ); ?>" target="_blank"><?php esc_html_e('Footer Widget','production-industry'); ?></a>
									</div>
								</div>
							</div>
						</div>
				  	</div>
				</div>
			</div>

			<div id="changelog_cont" class="tabcontent">
				<div class="tab-outer-box">
					<?php production_industry_changelog_screen(); ?>
				</div>
			</div>
		</div>

		<div class="inner-side-content">
			<h2><?php esc_html_e('Premium Theme', 'production-industry'); ?></h2>
			<div class="tab-outer-box">
				<img src="<?php echo esc_url(get_template_directory_uri()); ?>/screenshot.png" />
				<h3><?php esc_html_e('Production Industry Theme', 'production-industry'); ?></h3>
				<div class="iner-sidebar-pro-btn">
					<span class="premium-btn"><a href="<?php echo esc_url( PRODUCTION_INDUSTRY_BUY_NOW ); ?>" target="_blank"><?php esc_html_e('Buy Premium', 'production-industry'); ?></a>
					</span>
					<span class="demo-btn"><a href="<?php echo esc_url( PRODUCTION_INDUSTRY_LIVE_DEMO ); ?>" target="_blank"><?php esc_html_e('Live Demo', 'production-industry'); ?></a>
					</span>
					<span class="doc-btn"><a href="<?php echo esc_url( PRODUCTION_INDUSTRY_THEME_BUNDLE ); ?>" target="_blank"><?php esc_html_e('Theme Bundle', 'production-industry'); ?></a>
					</span>
				</div>
				<hr>
				<div class="premium-coupon">
					<div class="premium-features">
						<h3><?php esc_html_e('premium Features', 'production-industry'); ?></h3>
						<ul>
							<li><?php esc_html_e( 'Multilingual', 'production-industry' ); ?></li>
							<li><?php esc_html_e( 'Drag and drop features', 'production-industry' ); ?></li>
							<li><?php esc_html_e( 'Zero Coding Required', 'production-industry' ); ?></li>
							<li><?php esc_html_e( 'Mobile Friendly Layout', 'production-industry' ); ?></li>
							<li><?php esc_html_e( 'Responsive Layout', 'production-industry' ); ?></li>
							<li><?php esc_html_e( 'Unique Designs', 'production-industry' ); ?></li>
						</ul>
					</div>
					<div class="coupon-box">
						<h3><?php esc_html_e('Use Coupon Code', 'production-industry'); ?></h3>
						<a class="coupon-btn" href="<?php echo esc_url( PRODUCTION_INDUSTRY_BUY_NOW ); ?>" target="_blank"><?php esc_html_e('UPGRADE NOW', 'production-industry'); ?></a>
						<div class="coupon-container">
							<h3><?php esc_html_e( 'elemento20', 'production-industry' ); ?></h3>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

<?php } ?>