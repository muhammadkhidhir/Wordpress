<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Production Industry
 */
?>

<footer class="footer-side">
  <?php if ( get_theme_mod( 'production_industry_show_footer_widget', true ) ) : ?>
    <div class="footer-widget">
      <div class="container">
        <?php
          // Check if any footer sidebar is active
          $production_industry_any_sidebar_active = false;
          for ( $production_industry_i = 1; $production_industry_i <= 4; $production_industry_i++ ) {
            if ( is_active_sidebar( "footer{$production_industry_i}-sidebar" ) ) {
              $production_industry_any_sidebar_active = true;
              break;
            }
          }
          // Count active for responsive column classes
          $production_industry_active_sidebars = 0;
          if ( $production_industry_any_sidebar_active ) {
            for ( $production_industry_i = 1; $production_industry_i <= 4; $production_industry_i++ ) {
              if ( is_active_sidebar( "footer{$production_industry_i}-sidebar" ) ) {
                $production_industry_active_sidebars++;
              }
            }
          }
          $production_industry_col_class = $production_industry_active_sidebars > 0 ? 'col-lg-' . (12 / $production_industry_active_sidebars) . ' col-md-6 col-sm-12' : 'col-lg-3 col-md-6 col-sm-12';
        ?>
        <div class="row pt-2">
          <?php for ( $production_industry_i = 1; $production_industry_i <= 4; $production_industry_i++ ) : ?>
            <div class="footer-area <?php echo esc_attr($production_industry_col_class); ?>">
              <?php if ( $production_industry_any_sidebar_active && is_active_sidebar("footer{$production_industry_i}-sidebar") ) : ?>
                <?php dynamic_sidebar("footer{$production_industry_i}-sidebar"); ?>
              <?php elseif ( ! $production_industry_any_sidebar_active ) : ?>
                  <?php if ( $production_industry_i === 1 ) : ?>
                    <aside role="complementary" aria-label="<?php echo esc_attr__( 'footer1', 'production-industry' ); ?>" id="Search" class="sidebar-widget">
                      <h4 class="title" ><?php esc_html_e( 'Search', 'production-industry' ); ?></h4>
                      <?php get_search_form(); ?>
                    </aside>

                  <?php elseif ( $production_industry_i === 2 ) : ?>
                      <aside role="complementary" aria-label="<?php echo esc_attr__( 'footer2', 'production-industry' ); ?>" id="archives" class="sidebar-widget">
                      <h4 class="title" ><?php esc_html_e( 'Archives', 'production-industry' ); ?></h4>
                      <ul>
                          <?php wp_get_archives( array( 'type' => 'monthly' ) ); ?>
                      </ul>
                      </aside>
                  <?php elseif ( $production_industry_i === 3 ) : ?>
                    <aside role="complementary" aria-label="<?php echo esc_attr__( 'footer3', 'production-industry' ); ?>" id="meta" class="sidebar-widget">
                      <h4 class="title"><?php esc_html_e( 'Meta', 'production-industry' ); ?></h4>
                      <ul>
                        <?php wp_register(); ?>
                        <li><?php wp_loginout(); ?></li>
                        <?php wp_meta(); ?>
                      </ul>
                    </aside>
                  <?php elseif ( $production_industry_i === 4 ) : ?>
                    <aside role="complementary" aria-label="<?php echo esc_attr__( 'footer4', 'production-industry' ); ?>" id="categories" class="sidebar-widget">
                      <h4 class="title" ><?php esc_html_e( 'Categories', 'production-industry' ); ?></h4>
                      <ul>
                          <?php wp_list_categories('title_li=');  ?>
                      </ul>
                    </aside>
                  <?php endif; ?>
              <?php endif; ?>
            </div>
          <?php endfor; ?>
        </div>
      </div>
    </div>
  <?php endif; ?>
  <?php if( get_theme_mod( 'production_industry_show_footer_copyright',true)) : ?>
    <div class="footer-copyright">
      <div class="container">
        <div class="row pt-2">
          <div class="col-lg-6 col-md-6 align-self-center">
            <p class="mb-0 py-3 text-center text-md-start">
              <?php
                if (!get_theme_mod('production_industry_footer_text') ) { ?>
                <a href="<?php echo esc_url(__('https://www.wpelemento.com/products/production-industry', 'production-industry' )); ?>" target="_blank">
                  <?php esc_html_e('Production Industry Theme','production-industry'); ?>
                </a>
                <?php } else {
                  echo esc_html(get_theme_mod('production_industry_footer_text'));
                }
              ?>
              <?php if ( get_theme_mod('production_industry_copyright_enable', true) == true ) : ?>
              <?php
                /* translators: %s: WP Elemento */
                printf( esc_html__( ' By %s', 'production-industry' ), 'WP Elemento' ); ?>
              <?php endif; ?>
            </p>
          </div>
          <div class="col-lg-6 col-md-6 align-self-center text-center text-md-end">
            <?php if ( get_theme_mod('production_industry_copyright_enable', true) == true ) : ?>
              <a href="<?php echo esc_url(__('https://wordpress.org','production-industry') ); ?>" rel="generator"><?php  /* translators: %s: WordPress */ printf( esc_html__( 'Proudly powered by %s', 'production-industry' ), 'WordPress' ); ?></a>
            <?php endif; ?>
          </div>
          <?php if(get_theme_mod('production_industry_footer_social_icon_hide', false )== true){ ?>
            <div class="row">
              <div class="col-12 align-self-center py-1">
                <div class="footer-links">
                  <?php $production_industry_settings_footer = get_theme_mod( 'production_industry_social_links_settings_footer' ); ?>
                  <?php if ( is_array($production_industry_settings_footer) || is_object($production_industry_settings_footer) ){ ?>
                    <?php foreach( $production_industry_settings_footer as $production_industry_setting_footer ) { ?>
                      <a href="<?php echo esc_url( $production_industry_setting_footer['link_url'] ); ?>" target="_blank">
                        <i class="<?php echo esc_attr( $production_industry_setting_footer['link_text'] ); ?> me-2"></i>
                      </a>
                    <?php } ?>
                  <?php } ?>
                </div>
              </div>
            </div>
          <?php } ?>
        </div>
      </div>
    </div>
  <?php endif; ?>
  <?php if ( get_theme_mod('production_industry_scroll_enable_setting', true)== true) : ?>
    <div class="scroll-up">
      <a href="#tobottom"><i class="fas fa-angle-double-up"></i></a>
    </div>
  <?php endif; ?>
  <?php if(get_theme_mod('production_industry_progress_bar', false )== true): ?>
    <div id="elemento-progress-bar" class="theme-progress-bar <?php if( get_theme_mod( 'production_industry_progress_bar_position','top') == 'top') { ?> top <?php } else { ?> bottom <?php } ?>"></div>
  <?php endif; ?>
  <?php if(get_theme_mod('production_industry_cursor_outline', false )== true): ?>
    <!-- Custom cursor -->
    <div class="cursor-point-outline"></div>
    <div class="cursor-point"></div>
    <!-- .Custom cursor -->
  <?php endif; ?>
</footer>

<?php wp_footer(); ?>

</body>
</html>