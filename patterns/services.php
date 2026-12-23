<?php
/**
 * Title: Services in three columns
 * Slug: oneline-lite/services
 * Categories: oneline-lite, services
 * Keywords: services, features, columns
 */

$oneline_lite_services = array(
	__( 'Ideas and Concepts', 'oneline-lite' ),
	__( 'Designs and Interfaces', 'oneline-lite' ),
	__( 'Easy to Use', 'oneline-lite' ),
);
?>
<!-- wp:heading {"textAlign":"center","className":"is-style-oneline-underline"} -->
<h2 class="wp-block-heading has-text-align-center is-style-oneline-underline"><?php esc_html_e( 'Services', 'oneline-lite' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:columns -->
<div class="wp-block-columns"><?php foreach ( $oneline_lite_services as $oneline_lite_service ) : ?><!-- wp:column {"className":"is-style-oneline-card"} -->
<div class="wp-block-column is-style-oneline-card"><!-- wp:heading {"textAlign":"center","level":3,"fontSize":"large"} -->
<h3 class="wp-block-heading has-text-align-center has-large-font-size"><?php echo esc_html( $oneline_lite_service ); ?></h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><?php esc_html_e( 'Describe this service in one or two short sentences.', 'oneline-lite' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --><?php endforeach; ?></div>
<!-- /wp:columns -->
