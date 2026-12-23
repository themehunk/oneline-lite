<?php
/**
 * Block editor features: pattern category and block styles.
 *
 * Patterns are in the /patterns directory, which WordPress 6.0+ loads itself.
 *
 * @package Oneline Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the pattern category and block styles.
 */
function oneline_lite_register_block_features() {
	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category( 'oneline-lite', array( 'label' => __( 'Oneline Lite', 'oneline-lite' ) ) );
	}

	if ( ! function_exists( 'register_block_style' ) ) {
		return;
	}
	$styles = array(
		array( 'core/button', 'squared', __( 'Squared', 'oneline-lite' ) ),
		array( 'core/heading', 'oneline-underline', __( 'Accent Underline', 'oneline-lite' ) ),
		array( 'core/group', 'oneline-card', __( 'Card', 'oneline-lite' ) ),
		array( 'core/column', 'oneline-card', __( 'Card', 'oneline-lite' ) ),
		array( 'core/image', 'oneline-frame', __( 'Framed', 'oneline-lite' ) ),
	);
	foreach ( $styles as $style ) {
		register_block_style(
			$style[0],
			array(
				'name'  => $style[1],
				'label' => $style[2],
			)
		);
	}
}
add_action( 'init', 'oneline_lite_register_block_features' );
