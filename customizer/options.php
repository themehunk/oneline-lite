<?php
/**
 * Layout and style options: Customizer controls, front-end CSS, live preview
 * and matching editor styles.
 *
 * @package Oneline Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Colours offered in the block editor. The first one follows the theme colour.
 *
 * @return array[]
 */
function oneline_lite_color_palette() {
	return array(
		array(
			'name'  => __( 'Theme Color', 'oneline-lite' ),
			'slug'  => 'oneline-accent',
			'color' => oneline_lite_accent_color(),
		),
		array(
			'name'  => __( 'Dark', 'oneline-lite' ),
			'slug'  => 'oneline-dark',
			'color' => '#1f1f1f',
		),
		array(
			'name'  => __( 'Gray', 'oneline-lite' ),
			'slug'  => 'oneline-gray',
			'color' => '#6b6b6b',
		),
		array(
			'name'  => __( 'Light', 'oneline-lite' ),
			'slug'  => 'oneline-light',
			'color' => '#f7f7f7',
		),
		array(
			'name'  => __( 'White', 'oneline-lite' ),
			'slug'  => 'oneline-white',
			'color' => '#ffffff',
		),
	);
}

/**
 * Theme colour shared with the ThemeHunk Customizer plugin.
 *
 * @return string Hex colour.
 */
function oneline_lite_accent_color() {
	$color = sanitize_hex_color( get_theme_mod( 'theme_color', '#D4B068' ) );
	return $color ? $color : '#D4B068';
}

/**
 * Font choices. Only fonts bundled with the theme or installed on the device.
 *
 * @return array[] Label and font stack by slug.
 */
function oneline_lite_font_choices() {
	return array(
		''           => array( __( 'Theme default', 'oneline-lite' ), '' ),
		'roboto'     => array( 'Roboto', '"Roboto-Regular",sans-serif' ),
		'montserrat' => array( 'Montserrat', '"Montserrat-Regular",sans-serif' ),
		'system'     => array( __( 'System sans-serif', 'oneline-lite' ), '-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif' ),
		'serif'      => array( __( 'Serif', 'oneline-lite' ), 'Georgia,"Times New Roman",serif' ),
	);
}

/**
 * Definition of the style options. An empty value keeps the theme default, so
 * existing sites look the same until an option is set.
 *
 * "css" is printed with %s replaced by the value. "editor" is true when the same
 * rule is valid inside the block editor, or a separate rule for the editor.
 *
 * @return array[]
 */
function oneline_lite_style_options() {
	return array(
		'oneline_lite_container_width'  => array(
			'label'       => __( 'Container Width (px)', 'oneline-lite' ),
			'description' => __( 'Default: 1170', 'oneline-lite' ),
			'type'        => 'number',
			'min'         => 760,
			'max'         => 1800,
			'css'         => '.container,#page,#page.no-sidebar .content-wrapper{max-width:min(%spx,96%)}#page:not(.no-sidebar) .content-wrapper{max-width:none}',
		),
		'oneline_lite_banner_height'    => array(
			'label'       => __( 'Page Banner Height (px)', 'oneline-lite' ),
			'description' => __( 'Banner above inner pages. Default: 450', 'oneline-lite' ),
			'type'        => 'number',
			'min'         => 200,
			'max'         => 900,
			'css'         => '.page-title .demo-image{height:%spx}',
		),
		'oneline_lite_content_padding'  => array(
			'label'       => __( 'Content Side Padding (px)', 'oneline-lite' ),
			'description' => __( 'Default: 20', 'oneline-lite' ),
			'type'        => 'number',
			'min'         => 0,
			'max'         => 80,
			'css'         => '@media(min-width:768px){#page .page-content,#page .single-post-content{padding-left:%spx;padding-right:%spx}}',
		),
		'oneline_lite_body_font'        => array(
			'label'  => __( 'Body Font', 'oneline-lite' ),
			'type'   => 'font',
			'css'    => ':root{--oneline-body-font:%s}',
			'editor' => true,
		),
		'oneline_lite_heading_font'     => array(
			'label'  => __( 'Heading Font', 'oneline-lite' ),
			'type'   => 'font',
			'css'    => ':root{--oneline-heading-font:%s}',
			'editor' => true,
		),
		'oneline_lite_font_size'        => array(
			'label'       => __( 'Text Size (px)', 'oneline-lite' ),
			'description' => __( 'Default: 15', 'oneline-lite' ),
			'type'        => 'number',
			'min'         => 12,
			'max'         => 24,
			'css'         => 'body{font-size:%spx}',
			'editor'      => true,
		),
		'oneline_lite_font_size_mobile' => array(
			'label'       => __( 'Text Size on Mobile (px)', 'oneline-lite' ),
			'description' => __( 'Screens up to 767px. Default: same as desktop', 'oneline-lite' ),
			'type'        => 'number',
			'min'         => 12,
			'max'         => 24,
			'css'         => '@media(max-width:767px){body{font-size:%spx}}',
		),
		'oneline_lite_link_color'       => array(
			'label'  => __( 'Content Link Color', 'oneline-lite' ),
			'type'   => 'color',
			'css'    => '.post-detail p a,.post-detail li a,.page-description p a,.page-description li:not(.product) a:not(.button){color:%s}',
			'editor' => 'p a,li a{color:%s}',
		),
		'oneline_lite_button_radius'    => array(
			'label'  => __( 'Button Corner Radius (px)', 'oneline-lite' ),
			'type'   => 'number',
			'min'    => 0,
			'max'    => 50,
			'css'    => '.wp-block-button:not(.is-style-squared) .wp-block-button__link,span.post-readmore a,#respond input#submit,#ribbon .header-button,.woocommerce a.button,.woocommerce button.button,.woocommerce input.button,.woocommerce #respond input#submit,.wc-block-components-button{border-radius:%spx}',
			'editor' => true,
		),
	);
}

/**
 * Convert a stored value to a safe CSS value.
 *
 * @param array $option Option definition.
 * @param mixed $value  Stored value.
 * @return string Empty when unset or invalid.
 */
function oneline_lite_option_css_value( $option, $value ) {
	switch ( $option['type'] ) {
		case 'number':
			return oneline_lite_sanitize_range( $value, $option['min'], $option['max'] );
		case 'color':
			return (string) sanitize_hex_color( $value );
		case 'font':
			$fonts = oneline_lite_font_choices();
			return isset( $fonts[ $value ] ) ? $fonts[ $value ][1] : '';
	}
	return '';
}

/**
 * Clamp a number to a range. Empty and non-numeric values reset the option.
 *
 * @param mixed $value Value.
 * @param int   $min   Minimum.
 * @param int   $max   Maximum.
 * @return string
 */
function oneline_lite_sanitize_range( $value, $min, $max ) {
	return is_numeric( $value ) ? (string) min( $max, max( $min, (int) $value ) ) : '';
}

/**
 * Sanitize checkbox values to "1" or "", the format of existing theme mods.
 *
 * @param mixed $value Value.
 * @return string
 */
function oneline_lite_sanitize_checkbox( $value ) {
	return in_array( $value, array( true, 1, '1', 'on', 'true', 'enable' ), true ) ? '1' : '';
}

/**
 * Sanitize a select or radio against its choices.
 *
 * @param string               $value   Value.
 * @param WP_Customize_Setting $setting Setting.
 * @return string
 */
function oneline_lite_sanitize_choice( $value, $setting ) {
	$control = $setting->manager->get_control( $setting->id );
	return $control && array_key_exists( $value, $control->choices ) ? $value : $setting->default;
}

/**
 * CSS for all options that are set.
 *
 * @param bool $editor Only rules for the block editor.
 * @return string
 */
function oneline_lite_options_css( $editor = false ) {
	$css = ':root{--oneline-accent:' . oneline_lite_accent_color() . '}';
	foreach ( oneline_lite_style_options() as $id => $option ) {
		if ( $editor && empty( $option['editor'] ) ) {
			continue;
		}
		$value = oneline_lite_option_css_value( $option, get_theme_mod( $id, '' ) );
		if ( '' !== $value ) {
			$template = $editor && is_string( $option['editor'] ) ? $option['editor'] : $option['css'];
			$css     .= str_replace( '%s', $value, $template );
		}
	}
	return $css;
}

/**
 * Give the block editor the same option styles as the front end.
 *
 * @param array $settings Editor settings.
 * @return array
 */
function oneline_lite_editor_settings( $settings ) {
	$settings['styles'][] = array( 'css' => oneline_lite_options_css( true ) );
	return $settings;
}
add_filter( 'block_editor_settings_all', 'oneline_lite_editor_settings' );

/**
 * Register the options.
 *
 * Runs after the ThemeHunk Customizer plugin (priority 10), so settings that the
 * plugin already provides are not registered twice.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function oneline_lite_register_options( $wp_customize ) {
	if ( ! $wp_customize->get_panel( 'theme_optn' ) ) {
		$wp_customize->add_panel(
			'theme_optn',
			array(
				'title'    => __( 'Theme Option', 'oneline-lite' ),
				'priority' => 3,
			)
		);
	}

	$wp_customize->add_section(
		'oneline_lite_style',
		array(
			'title'       => __( 'Layout & Typography', 'oneline-lite' ),
			'description' => __( 'Leave a field empty to use the theme default.', 'oneline-lite' ),
			'priority'    => 2,
			'panel'       => 'theme_optn',
		)
	);

	foreach ( oneline_lite_style_options() as $id => $option ) {
		$control = array(
			'label'       => $option['label'],
			'description' => isset( $option['description'] ) ? $option['description'] : '',
			'section'     => 'oneline_lite_style',
		);
		if ( 'number' === $option['type'] ) {
			$control['type']        = 'number';
			$control['input_attrs'] = array(
				'min' => $option['min'],
				'max' => $option['max'],
			);
			$sanitize = function ( $value ) use ( $option ) {
				return oneline_lite_sanitize_range( $value, $option['min'], $option['max'] );
			};
		} elseif ( 'font' === $option['type'] ) {
			$control['type']    = 'select';
			$control['choices'] = wp_list_pluck( oneline_lite_font_choices(), 0 );
			$sanitize           = 'oneline_lite_sanitize_choice';
		} else {
			$sanitize = 'sanitize_hex_color';
		}

		$wp_customize->add_setting(
			$id,
			array(
				'default'           => '',
				'transport'         => 'postMessage',
				'sanitize_callback' => $sanitize,
			)
		);
		if ( 'color' === $option['type'] ) {
			$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, $control ) );
		} else {
			$wp_customize->add_control( $id, $control );
		}
	}

	// Settings the theme reads but only the plugin offered. Provide them without the plugin.
	if ( ! $wp_customize->get_section( 'global_set' ) ) {
		$wp_customize->add_section(
			'global_set',
			array(
				'title'    => __( 'Global Setting', 'oneline-lite' ),
				'priority' => 1,
				'panel'    => 'theme_optn',
			)
		);
	}
	$fallbacks = array(
		'oneline-lite_layout'                => array(
			'label'   => __( 'Page Layout', 'oneline-lite' ),
			'type'    => 'select',
			'default' => 'right',
			'choices' => array(
				'right'      => __( 'Right sidebar', 'oneline-lite' ),
				'left'       => __( 'Left sidebar', 'oneline-lite' ),
				'no-sidebar' => __( 'No sidebar', 'oneline-lite' ),
			),
		),
		'header_layout'                      => array(
			'label'   => __( 'Header Layout', 'oneline-lite' ),
			'type'    => 'select',
			'default' => 'default',
			'choices' => array(
				'default' => __( 'Default Menu', 'oneline-lite' ),
				'center'  => __( 'Center Menu', 'oneline-lite' ),
				'split'   => __( 'Split Menu', 'oneline-lite' ),
			),
		),
		'oneline-lite_sticky_header_disable' => array( 'label' => __( 'Disable Fixed Header?', 'oneline-lite' ) ),
		'oneline-lite_animation_disable'     => array( 'label' => __( 'Disable animation effect?', 'oneline-lite' ) ),
		'oneline-lite_backtotop_disable'     => array( 'label' => __( 'Hide back to top button?', 'oneline-lite' ) ),
		'oneline-lite_svg_disable'           => array( 'label' => __( 'Disable SVG effect?', 'oneline-lite' ) ),
		'parallax_opt'                       => array( 'label' => __( 'Disable Parallax effect?', 'oneline-lite' ) ),
		'copyright_textbox'                  => array(
			'label' => __( 'Copyright Text', 'oneline-lite' ),
			'type'  => 'text',
		),
	);
	foreach ( $fallbacks as $id => $args ) {
		if ( $wp_customize->get_setting( $id ) ) {
			continue;
		}
		$type     = isset( $args['type'] ) ? $args['type'] : 'checkbox';
		$sanitize = array(
			'checkbox' => 'oneline_lite_sanitize_checkbox',
			'select'   => 'oneline_lite_sanitize_choice',
			'text'     => 'sanitize_text_field',
		);
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => isset( $args['default'] ) ? $args['default'] : '',
				'sanitize_callback' => $sanitize[ $type ],
			)
		);
		$control = array(
			'label'   => $args['label'],
			'section' => 'global_set',
			'type'    => $type,
		);
		if ( isset( $args['choices'] ) ) {
			$control['choices'] = $args['choices'];
		}
		$wp_customize->add_control( $id, $control );
	}
	if ( ! $wp_customize->get_setting( 'theme_color' ) ) {
		$wp_customize->add_setting(
			'theme_color',
			array(
				'default'           => '#D4B068',
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				'theme_color',
				array(
					'label'   => __( 'Theme Color', 'oneline-lite' ),
					'section' => 'global_set',
				)
			)
		);
	}

	if ( isset( $wp_customize->selective_refresh ) ) {
		$wp_customize->selective_refresh->add_partial(
			'oneline_lite_social',
			array(
				'selector'        => '.social-ft',
				'settings'        => array( 'social_link_facebook', 'social_link_youtube', 'social_link_instagram', 'social_link_skype', 'social_link_linkedin', 'social_link_pintrest', 'social_link_twitter' ),
				'render_callback' => 'oneline_lite_social_links',
			)
		);
	}
}
add_action( 'customize_register', 'oneline_lite_register_options', 20 );

/**
 * Live preview: apply the same CSS templates in the browser.
 */
function oneline_lite_customize_preview_js() {
	$data = array();
	foreach ( oneline_lite_style_options() as $id => $option ) {
		$data[ $id ] = array( 'css' => $option['css'] );
		if ( 'font' === $option['type'] ) {
			$data[ $id ]['map'] = wp_list_pluck( oneline_lite_font_choices(), 1 );
		} elseif ( 'number' === $option['type'] ) {
			$data[ $id ]['min'] = $option['min'];
			$data[ $id ]['max'] = $option['max'];
		}
	}
	wp_enqueue_script( 'oneline-lite-customize-preview', get_template_directory_uri() . '/customizer/customize-preview.js', array( 'customize-preview' ), ONELINE_LITE_VERSION, true );
	wp_localize_script( 'oneline-lite-customize-preview', 'onelineLiteOptions', $data );
}
add_action( 'customize_preview_init', 'oneline_lite_customize_preview_js' );
