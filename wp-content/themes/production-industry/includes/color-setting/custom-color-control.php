<?php

  $production_industry_theme_custom_setting_css = '';

    // Global Color
    $production_industry_first_theme_color = get_theme_mod('production_industry_first_theme_color', '#FFC527');
    $production_industry_second_theme_color = get_theme_mod('production_industry_second_theme_color', '#2A2F35');

    $production_industry_theme_custom_setting_css .=':root {';
        $production_industry_theme_custom_setting_css .='--primary-theme-color: '.esc_attr($production_industry_first_theme_color ).'!important;';
        $production_industry_theme_custom_setting_css .='--secondary-theme-color: '.esc_attr($production_industry_second_theme_color ).'!important;';
    $production_industry_theme_custom_setting_css .='}';

	// Scroll to top alignment
	$production_industry_scroll_alignment = get_theme_mod('production_industry_scroll_alignment', 'right');

    if($production_industry_scroll_alignment == 'right'){
        $production_industry_theme_custom_setting_css .='.scroll-up{';
            $production_industry_theme_custom_setting_css .='right: 30px;!important;';
			$production_industry_theme_custom_setting_css .='left: auto;!important;';
        $production_industry_theme_custom_setting_css .='}';
    }else if($production_industry_scroll_alignment == 'center'){
        $production_industry_theme_custom_setting_css .='.scroll-up{';
            $production_industry_theme_custom_setting_css .='left: calc(50% - 10px) !important;';
        $production_industry_theme_custom_setting_css .='}';
    }else if($production_industry_scroll_alignment == 'left'){
        $production_industry_theme_custom_setting_css .='.scroll-up{';
            $production_industry_theme_custom_setting_css .='left: 30px;!important;';
			$production_industry_theme_custom_setting_css .='right: auto;!important;';
        $production_industry_theme_custom_setting_css .='}';
    }

    // Woocommerce Sale Position
    $production_industry_sale_badge_position = get_theme_mod( 'production_industry_sale_badge_position','right');
    if($production_industry_sale_badge_position == 'left'){
        $production_industry_theme_custom_setting_css .='.woocommerce ul.products li.product .onsale{';
            $production_industry_theme_custom_setting_css .='left: 10px; right: auto;';
        $production_industry_theme_custom_setting_css .='}';
    }else if($production_industry_sale_badge_position == 'right'){
        $production_industry_theme_custom_setting_css .='.woocommerce ul.products li.product .onsale{';
            $production_industry_theme_custom_setting_css .='left: auto; right: 10px;';
        $production_industry_theme_custom_setting_css .='}';
    }