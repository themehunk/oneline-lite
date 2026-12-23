<?php
if ( ! isset( $content_width ) ) {
  $content_width = 1170;
}

if ( ! defined( 'ONELINE_LITE_VERSION' ) ) {
	define( 'ONELINE_LITE_VERSION', wp_get_theme( get_template() )->get( 'Version' ) );
}

function oneline_lite_setup() {
	load_theme_textdomain( 'oneline-lite', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'customize-selective-refresh-widgets' );

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 60,
			'width'       => 225,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support( 'post-thumbnails' );
	add_image_size( 'oneline-lite-custom-blog', 275, 184, true );
	add_image_size( 'oneline-lite-recent-post', 90, 90, true );
	add_image_size( 'oneline-releted-post-thumb', 244, 164, true );

	// WooCommerce.
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	// Block editor.
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'custom-spacing' );
	add_theme_support( 'custom-line-height' );
	add_theme_support( 'custom-units' );
	add_theme_support( 'link-color' );
	add_theme_support( 'border' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'css/custom-editor-style.css' );
	add_theme_support( 'editor-color-palette', oneline_lite_color_palette() );
	add_theme_support(
		'editor-font-sizes',
		array(
			array(
				'name' => __( 'Small', 'oneline-lite' ),
				'slug' => 'small',
				'size' => 13,
			),
			array(
				'name' => __( 'Normal', 'oneline-lite' ),
				'slug' => 'normal',
				'size' => 15,
			),
			array(
				'name' => __( 'Large', 'oneline-lite' ),
				'slug' => 'large',
				'size' => 24,
			),
			array(
				'name' => __( 'Huge', 'oneline-lite' ),
				'slug' => 'huge',
				'size' => 40,
			),
		)
	);

	add_theme_support(
		'custom-header',
		array(
			'width'       => 1600,
			'height'      => 450,
			'flex-height' => true,
			'flex-width'  => true,
			'uploads'     => true,
			'header-text' => false,
		)
	);
	add_theme_support( 'custom-background', array( 'default-color' => 'f7f7f7' ) );

	// Recommend plugins
        add_theme_support( 'recommend-plugins', array(

            'themehunk-customizer' => array(
                'name' => esc_html__( 'Themehunk Customizer (Highly Recommended)', 'oneline-lite' ),
                 'img' => 'icon-128x128.png',
                'active_filename' => 'themehunk-customizer/themehunk-customizer.php',
            ),
            'th-store-one' => array(
            'name' => esc_html__( 'TH Store One', 'oneline-lite' ),
            'img' => 'icon-128x128.png',
            'active_filename' => 'th-store-one/th-store-one.php',
            ),
            'vayu-blocks' => array(
                'name' => esc_html__( 'Vayu blocks For Gutenberg', 'oneline-lite' ),
                'img' => 'icon-128x128.png',
                'active_filename' => 'vayu-blocks/vayu-blocks.php',
                ),
            'th-advance-product-search' => array(
            'name' => esc_html__( 'TH Advance Product Search', 'oneline-lite' ),
            'img' => 'icon-128x128.gif',
            'active_filename' => 'th-advance-product-search/th-advance-product-search.php',
            ),
            'th-all-in-one-woo-cart' => array(
              'name' => esc_html__( 'TH Add to Cart', 'oneline-lite' ),
               'img' => 'icon-128x128.gif',
              'active_filename' => 'th-all-in-one-woo-cart/th-all-in-one-woo-cart.php',
          ),
            'th-product-compare' => array(
              'name' => esc_html__( 'TH Product Compare', 'oneline-lite' ),
               'img' => 'icon-128x128.gif',
              'active_filename' => 'th-product-compare/th-product-compare.php',
          ),
            'lead-form-builder' => array(
                'name' => esc_html__( 'Lead Form Builder', 'oneline-lite' ),
                 'img' => 'icon-128x128.gif',
                'active_filename' => 'lead-form-builder/lead-form-builder.php',
            ),

            'th-variation-swatches' => array(
              'name' => esc_html__( 'TH Variation Swatches', 'oneline-lite' ),
               'img' => 'icon-128x128.gif',
              'active_filename' => 'th-variation-swatches/th-variation-swatches.php',
          ),
            'wp-popup-builder' => array(
                'name' => esc_html__( 'WP Popup Builder – Popup Forms & Newsletter', 'oneline-lite' ),
                 'img' => 'icon-128x128.png',
                'active_filename' => 'wp-popup-builder/wp-popup-builder.php',
            )
        ) );

        // Import Data Content plugins
        add_theme_support( 'import-demo-content', array(

             'themehunk-customizer' => array(
                'name' => esc_html__( 'Themehunk Customizer (Highly Recommended)', 'oneline-lite' ),
                 'img' => 'icon-128x128.png',
                'active_filename' => 'themehunk-customizer/themehunk-customizer.php',
            ),

        ));



        // Useful plugins
        add_theme_support( 'useful-plugins', array(
             'themehunk-megamenu-plus' => array(
                'name' => esc_html__( 'Megamenu plugin from Themehunk.', 'oneline-lite' ),
                'active_filename' => 'themehunk-megamenu-plus/themehunk-megamenu.php',
            ),
        ) );



}
add_action( 'after_setup_theme', 'oneline_lite_setup' );

require_once( get_template_directory() . '/inc/include.php' );

/**
 * Whether the home page section libraries (slider, testimonials) are needed.
 *
 * @return bool
 */
function oneline_lite_needs_section_assets() {
	return (bool) apply_filters( 'oneline_lite_load_section_assets', is_page_template( 'home-template.php' ) );
}

/**
 * Whether scroll animation is needed: on the home page template and on
 * content that uses the "wow" class.
 *
 * @return bool
 */
function oneline_lite_needs_animation() {
	$needed = is_page_template( 'home-template.php' );
	if ( ! $needed && is_singular() ) {
		$post   = get_queried_object();
		$needed = $post instanceof WP_Post && preg_match( '/\bwow\b/', $post->post_content );
	}
	return ! get_theme_mod( 'oneline-lite_animation_disable' ) && apply_filters( 'oneline_lite_load_animation', $needed );
}

/**
 * Enqueue scripts and styles for the front end.
 */
function oneline_lite_scripts() {
	$uri    = get_template_directory_uri();
	$ver    = ONELINE_LITE_VERSION;
	$min    = ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ? '' : '.min';
	$footer = array(
		'in_footer' => true,
		'strategy'  => 'defer',
	);

	// Registered for child themes that depend on the handle; the theme does not use it.
	wp_register_script( 'classie', $uri . '/js/classie.js', array( 'jquery' ), $ver, $footer );

	if ( oneline_lite_needs_animation() ) {
		wp_enqueue_style( 'animate', $uri . '/css/animate' . $min . '.css', array(), $ver );
		wp_enqueue_script( 'wow', $uri . '/js/wow' . $min . '.js', array( 'jquery' ), $ver, $footer );
	}
	wp_enqueue_style( 'shopline-fontawesome', $uri . '/css/font-awesome/css/fontawesome-all' . $min . '.css', array(), $ver );
	wp_enqueue_style( 'shopline-fontawesome-old', $uri . '/css/font-awesome/css/font-awesome' . $min . '.css', array(), $ver );

	if ( oneline_lite_needs_section_assets() ) {
		wp_enqueue_style( 'bx-slider', $uri . '/css/bxslider.css', array(), $ver );
		wp_enqueue_script( 'jquery-flexslider', $uri . '/js/jquery.flexslider' . $min . '.js', array( 'jquery' ), $ver, $footer );
		wp_enqueue_script( 'jquery-bxslider', $uri . '/js/jquery.bxslider' . $min . '.js', array( 'jquery' ), $ver, $footer );
	}

	wp_enqueue_style( 'oneline-lite-style', get_stylesheet_uri(), array(), is_child_theme() ? wp_get_theme()->get( 'Version' ) : $ver );
	wp_add_inline_style( 'oneline-lite-style', oneline_lite_header() . oneline_lite_options_css() );

	if ( oneline_lite_parallax_enabled() ) {
		wp_enqueue_script( 'skrollr', $uri . '/js/skrollr' . $min . '.js', array( 'jquery' ), $ver, $footer );
	}
	wp_enqueue_script( 'oneline-lite-custom', $uri . '/js/custom.js', array( 'jquery' ), $ver, $footer );
	wp_localize_script(
		'oneline-lite-custom',
		'onelineLite',
		array(
			'expandMenu' => __( 'Toggle submenu', 'oneline-lite' ),
			'previous'   => __( 'Previous', 'oneline-lite' ),
			'next'       => __( 'Next', 'oneline-lite' ),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'oneline_lite_scripts' );

/**
 * Output the footer social links.
 */
function oneline_lite_social_links() {
	$networks = array(
		'social_link_facebook'  => array( __( 'Facebook', 'oneline-lite' ), 'fa-facebook' ),
		'social_link_youtube'   => array( __( 'YouTube', 'oneline-lite' ), 'fa-youtube' ),
		'social_link_instagram' => array( __( 'Instagram', 'oneline-lite' ), 'fa-instagram' ),
		'social_link_skype'     => array( __( 'Skype', 'oneline-lite' ), 'fa-skype' ),
		'social_link_linkedin'  => array( __( 'LinkedIn', 'oneline-lite' ), 'fa-linkedin' ),
		'social_link_pintrest'  => array( __( 'Pinterest', 'oneline-lite' ), 'fa-pinterest' ),
		'social_link_twitter'   => array( __( 'X (Twitter)', 'oneline-lite' ), 'fa-twitter' ),
	);
	$items = '';
	foreach ( $networks as $mod => $network ) {
		$url = get_theme_mod( $mod );
		if ( $url ) {
			$items .= sprintf(
				'<li><a target="_blank" rel="noopener noreferrer" href="%1$s" aria-label="%2$s"><i class="fa %3$s" aria-hidden="true"></i></a></li>',
				esc_url( $url, array( 'http', 'https', 'skype' ) ),
				esc_attr( $network[0] ),
				esc_attr( $network[1] )
			);
		}
	}
	if ( $items ) {
		echo '<ul>' . $items . '</ul>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above.
	}
}

if ( ! function_exists( 'wp_body_open' ) ) {
	/**
	 * Shim for wp_body_open, for WordPress versions older than 5.2.
	 */
	function wp_body_open() {
		do_action( 'wp_body_open' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound
	}
}

/**
 * Place the logo and site title in the middle of the menu for the split header.
 */
function oneline_lite_split_menu_script() {
	if ( 'split' !== get_theme_mod( 'header_layout' ) ) {
		return;
	}

	$logo_html = has_custom_logo() ? get_custom_logo() : '';
	if ( get_theme_mod( 'title_disable', 'enable' ) ) {
		$logo_html .= '<span class="site-title"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html( get_bloginfo( 'name' ) ) . '</a></span><p>' . esc_html( get_bloginfo( 'description' ) ) . '</p>';
	}
	if ( ! $logo_html ) {
		return;
	}
	$script = sprintf(
		'jQuery(function($){var $items=$("#menu > li");if($items.length){$items.eq(Math.min(Math.round($items.length/2),$items.length-1)).before(%s);}});',
		wp_json_encode( '<li class="logo-cent">' . $logo_html . '</li>', JSON_HEX_TAG | JSON_HEX_AMP )
	);
	wp_add_inline_script( 'oneline-lite-custom', $script, 'before' );
}
add_action( 'wp_enqueue_scripts', 'oneline_lite_split_menu_script', 20 );

// The page banner already prints the shop title as the main heading.
add_filter( 'woocommerce_show_page_title', '__return_false' );
