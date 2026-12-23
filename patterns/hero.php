<?php
/**
 * Title: Hero with button
 * Slug: oneline-lite/hero
 * Categories: oneline-lite, banner
 * Keywords: hero, banner, cover
 */
?>
<!-- wp:cover {"url":"<?php echo esc_url( get_template_directory_uri() ); ?>/images/slider.jpeg","dimRatio":60,"overlayColor":"oneline-dark","minHeight":520,"align":"full"} -->
<div class="wp-block-cover alignfull" style="min-height:520px"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_template_directory_uri() ); ?>/images/slider.jpeg" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-oneline-dark-background-color has-background-dim-60 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:heading {"textAlign":"center","textColor":"oneline-white"} -->
<h2 class="wp-block-heading has-text-align-center has-oneline-white-color has-text-color"><?php esc_html_e( 'Every Client Deserves an Innovative Product', 'oneline-lite' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","textColor":"oneline-white"} -->
<p class="has-text-align-center has-oneline-white-color has-text-color"><?php esc_html_e( 'Use this text to tell visitors what you offer and why it matters.', 'oneline-lite' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"oneline-accent","textColor":"oneline-dark","className":"is-style-squared"} -->
<div class="wp-block-button is-style-squared"><a class="wp-block-button__link has-oneline-dark-color has-oneline-accent-background-color has-text-color has-background wp-element-button"><?php esc_html_e( 'Get it now', 'oneline-lite' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:cover -->
