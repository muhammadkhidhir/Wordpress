<?php
/**
 * Template part for displaying header menu
 *
 * @package Corporate Businessmen
 */

?>
<?php
    $corporate_businessmen_page_val= is_front_page() ? 'home':'page' ;

?>

<header id="<?php echo esc_attr($corporate_businessmen_page_val);?>-inner" class="elementer-menu-anchor theme-menu-wrapper full-width-menu style1 page" role="banner">
    <?php
        if(true===get_theme_mod('corporate_businessmen_enable_highlighted area',true) && is_front_page()){
            ?><a class="skip-link screen-reader-text" href="#content"><?php esc_html_e('skip to content','corporate-businessmen'); ?> </a> <?php
        }
        else{
        ?><a class="skip-link screen-reader-text" href="#main"><?php esc_html_e('skip to content','corporate-businessmen');?></a> <?php
    }
    ?>
    <div id="header-main" class="header-wrapper">
        <div id="topbar">
            <div class="container">
                <div class="row py-2 topbar">
                    <div class="col-xl-3 col-lg-3 p-0"></div>
                    <div class="col-xl-6 col-lg-6 col-md-8 col-12 text-center text-lg-end text-md-end align-self-center ri8-mail">
                        <?php $corporate_businessmen_topbar_address = get_theme_mod('corporate_businessmen_topbar_address', '775 Rolling Green Rd.' );
                                    if ( ! empty( $corporate_businessmen_topbar_address ) ) { ?>
                            <span class="tbr-adrs mb-0"><i class="bi bi-geo-alt-fill map-icon me-2"></i>
                                <?php echo esc_html( $corporate_businessmen_topbar_address ); ?></span>
                        <?php } ?>
                        <?php $corporate_businessmen_topbar_phone_no = get_theme_mod('corporate_businessmen_topbar_phone_no', '+088 235 235 427' );
                            if ( ! empty( $corporate_businessmen_topbar_phone_no ) ) { ?>
                            <span class="tbr-call-no mb-0 mb-lg-0"><i class="bi bi-telephone-fill mail-icon me-2"></i>
                                <?php echo esc_html( $corporate_businessmen_topbar_phone_no ); ?></span>
                        <?php } ?>
                    </div>
                    <div class="col-xl-3 col-lg-3 col-md-4 col-12 align-self-center text-center text-lg-start text-md-start ri8-soco">
                        <div class="follow-us my-2 my-lg-0">
                            <?php
                                $corporate_businessmen_social_media1_heading = get_theme_mod( 'corporate_businessmen_social_media1_heading', 'www.facebook.com' );
                                if ( ! empty( $corporate_businessmen_social_media1_heading ) ) { ?>
                                <a href="<?php echo esc_url( $corporate_businessmen_social_media1_heading ); ?>"><i class="bi bi-facebook me-3"></i></a>
                            <?php } ?>
                            <?php
                                $corporate_businessmen_social_media2_heading = get_theme_mod( 'corporate_businessmen_social_media2_heading', 'www.instagram.com' );
                                if ( ! empty( $corporate_businessmen_social_media2_heading ) ) { ?>
                                <a href="<?php echo esc_url( $corporate_businessmen_social_media2_heading ); ?>"><i class="bi bi-instagram me-3"></i></a>
                            <?php } ?>
                            <?php
                                $corporate_businessmen_social_media3_heading = get_theme_mod( 'corporate_businessmen_social_media3_heading', 'www.twitter.com' );
                                if ( ! empty( $corporate_businessmen_social_media3_heading ) ) { ?>
                                <a href="<?php echo esc_url( $corporate_businessmen_social_media3_heading ); ?>"><i class="bi bi-twitter-x me-3"></i></a>
                            <?php } ?>
                            <?php
                                $corporate_businessmen_social_media4_heading = get_theme_mod( 'corporate_businessmen_social_media4_heading', 'www.youtube.com' );
                                if ( ! empty( $corporate_businessmen_social_media4_heading ) ) { ?>
                                <a href="<?php echo esc_url( $corporate_businessmen_social_media4_heading ); ?>"><i class="bi bi-youtube me-3"></i></a>
                            <?php } ?>
                            <?php
                                $corporate_businessmen_social_media5_heading = get_theme_mod( 'corporate_businessmen_social_media5_heading', 'www.pinterest.com' );
                                if ( ! empty( $corporate_businessmen_social_media5_heading ) ) { ?>
                                <a href="<?php echo esc_url( $corporate_businessmen_social_media5_heading ); ?>"><i class="bi bi-pinterest me-3"></i></a>
                            <?php } ?>
                            <?php
                                $corporate_businessmen_social_media6_heading = get_theme_mod( 'corporate_businessmen_social_media6_heading', 'www.linkedin.com' );
                                if ( ! empty( $corporate_businessmen_social_media6_heading ) ) { ?>
                                <a href="<?php echo esc_url( $corporate_businessmen_social_media6_heading ); ?>"><i class="bi bi-linkedin me-3"></i></a>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="custom-header">
            <?php if ( display_header_text() ) : ?>
            <div id="content-header" class="header-menu">
                <div class="container">
                    <div class="row py-3">
                        <div class="col-xl-3 col-lg-3 col-md-3 col-7 align-self-center text-center text-lg-start text-md-start p-0">
                            <div class="ri8-logo">
                            <div class="logo <?php echo (has_custom_logo() ? 'has-logo' : 'no-logo'); ?>" itemscope itemtype="https://schema.org/Organization">
                                <?php 
                                    // Display custom logo if available
                                    if ( has_custom_logo() ) {
                                        corporate_businessmen_custom_logo();
                                    }

                                    // Display sticky header logo if enabled
                                    if ( get_theme_mod( 'corporate_businessmen_enable_logo_stickyheader', false ) ) {
                                        $corporate_businessmen_alt_logo = esc_url( get_theme_mod( 'corporate_businessmen_logo_stickyheader' ) );
                                        if ( ! empty( $corporate_businessmen_alt_logo ) ) {
                                            ?>
                                            <a id="logo-alt" class="logo-alt" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                                                <img src="<?php echo esc_url( $corporate_businessmen_alt_logo ); ?>" alt="<?php esc_attr_e( 'logo', 'corporate-businessmen' ); ?>">
                                            </a>
                                            <?php
                                        }
                                    }

                                    // Site title and tagline settings
                                    $corporate_businessmen_show_title   = get_theme_mod( 'corporate_businessmen_display_site_title', true );
                                    $corporate_businessmen_show_tagline = get_theme_mod( 'corporate_businessmen_display_site_tagline', true );
                                    $corporate_businessmen_header_class = $corporate_businessmen_show_title ? 'site-title' : 'screen-reader-text';

                                    // Display site title
                                    if ( $corporate_businessmen_show_title && get_bloginfo( 'name' ) ) {
                                        if ( is_front_page() ) {
                                            ?>
                                            <h1 class="<?php echo esc_attr( $corporate_businessmen_header_class ); ?>">
                                                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a>
                                            </h1>
                                            <?php
                                        } else {
                                            ?>
                                            <p class="<?php echo esc_attr( $corporate_businessmen_header_class ); ?>">
                                                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></a>
                                            </p>
                                            <?php
                                        }
                                    }

                                    // Display tagline
                                    if ( $corporate_businessmen_show_tagline ) {
                                        $corporate_businessmen_description = get_bloginfo( 'description', 'display' );
                                        if ( $corporate_businessmen_description || is_customize_preview() ) {
                                            ?>
                                            <p class="site-description"><?php echo esc_html( $corporate_businessmen_description ); ?></p>
                                            <?php
                                        }
                                    }
                                ?>
                            </div>
                            </div>
                        </div>
                        <div class="col-xl-5 col-lg-5 col-md-3 col-3 align-self-center">
                                   <div class="top-menu-wrapper">
                                        <div class="navigation_header">
                                            <div class="toggle-nav mobile-menu">
                                                <button onclick="corporate_businessmen_openNav()"><i class="bi bi-list"></i></button>
                                            </div>
                                            <div id="mySidenav" class="nav sidenav">
                                                <nav id="site-navigation" class="main-navigation navbar navbar-expand-xl" aria-label="<?php esc_attr_e( 'Top Menu', 'corporate-businessmen' ); ?>">
                                                    <?php {
                                                            wp_nav_menu(
                                                                array(
                                                                    'theme_location' => 'primary',
                                                                    'container_class' => 'navi clearfix navbar-nav' ,
                                                                    'menu_class'     => 'menu clearfix', 
                                                                    'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
                                                                    'fallback_cb' => 'wp_page_menu',
                                                                )
                                                            );
                                                        } ?>
                                                </nav>
                                                <a href="javascript:void(0)" class="closebtn mobile-menu" onclick="corporate_businessmen_closeNav()"><i class="bi bi-x"></i></a>
                                            </div>
                                        </div>
                                    </div> 
                        </div>
                        <div class="col-xl-2 col-lg-1 col-md-1 col-2 align-self-center  text-lg-end text-center text-md-end hdr-icns">
                            <?php if(get_theme_mod('corporate_businessmen_search_hide',false)=="1"){ ?>
                                <div class="search-container py-2">
                                    <button id="search-icon" class="search-icon">
                                        <i class="bi bi-search"></i>
                                    </button>
                                    <div id="search-form" class="search-form">
                                        <?php get_search_form(); ?>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                        <div class="col-xl-2 col-lg-3 col-md-5 col-12 align-self-center text-center text-lg-end text-md-end position-relative media-mar">
                            <?php
                                $corporate_businessmen_header_button_link = get_theme_mod( 'corporate_businessmen_header_button_link', '#' );
                                    if ( ! empty( $corporate_businessmen_header_button_link ) ) { ?>
                                    <a class="hdr-btn" href="<?php echo esc_url( $corporate_businessmen_header_button_link ); ?>"><?php echo esc_html('Get Consultant','corporate-businessmen'); ?></a>
                                    <i class="bi bi-chat-left-fill"></i>    
                            <?php } ?>
                        </div>
                    </div>
                </div>            
            </div>
         <?php endif; ?>
        </div>
    </div>    
</header>

<div class="clearfix"></div>
<div id="content" class="elementor-menu-anchor"></div>

<div class="content-wrap">