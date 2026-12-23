<!-- RIBBON SECTION START -->
<?php
if(!oneline_lite_checkbox_filter('ribbon','section_on_off')) :
if( shortcode_exists( 'themehunk-customizer-oneline-lite' ) ) {
$heading = get_theme_mod('ribbon_heading','');
$ribbon_button_text = get_theme_mod('ribbon_button_text','');
$ribbon_image = get_theme_mod( 'ribbon_bg_image' );
?>
<div class="ribbon-wrapper<?php echo oneline_lite_parallax_enabled() ? ' parallax-lite' : ''; ?>">
<section id="ribbon" <?php oneline_lite_parallax_data(); ?><?php echo $ribbon_image ? ' style="background: url(\'' . esc_url( $ribbon_image ) . '\')"' : ''; ?>>
            <div class="container">
                <div class="ribon-box ">
                    <div class="ribbon-content wow thunk-fadeInLeft" data-wow-delay="0s">
                        <?php if($heading!=''){ ?>
                        <h3 class="main-heading"><?php echo esc_html($heading); ?></h3>
                        <?php } else { ?>
                        <h3 class="main-heading">
                        <?php 
                             echo do_shortcode("[themehunk-customizer-oneline-lite did='5']");
                        ?>
                        </h3>
                        <?php } ?>
                    </div>
                       <?php if($ribbon_button_text!=''){ ?>
                        <div class="ribbon-button wow thunk-fadeInLeft" data-wow-delay="0s">
                         <a class="button header-button left-button" href="<?php echo esc_url(get_theme_mod('ribbon_button_link','#')); ?>"><?php echo esc_html($ribbon_button_text); ?></a>
                         </div>
                    <?php } else { ?>
                      <div class="ribbon-button wow thunk-fadeInLeft" data-wow-delay="0s">
                        <a class="button header-button left-button" href="#"><?php _e('Start here','oneline-lite'); ?></a>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </section>
</div>
<?php } ?>
<?php endif ;?>
