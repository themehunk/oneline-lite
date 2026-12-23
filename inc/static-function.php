<?php
 /**
 * Enable support for Post Thumbnails on posts and pages.
 *
 */
if ( ! function_exists( 'oneline_lite_the_custom_logo' ) ) :
/**
 * Displays the optional custom logo.
 *
 * Does nothing if the custom logo is not available.
 *
 */
function oneline_lite_the_custom_logo() {
    if ( function_exists( 'the_custom_logo' ) ) {
        the_custom_logo();
    }
}
endif;
/*
 * Custom header menu
*/

add_action( 'after_setup_theme', 'oneline_lite_register_theme_menu' );
function oneline_lite_register_theme_menu() {
  register_nav_menus( 
    array(
        'home-menu'     => __( 'Front Menu', 'oneline-lite' ),
        'frontpage-menu' => __( 'Main Menu', 'oneline-lite' ),
    ) );
}
    function oneline_lite_nav_menu(){
        wp_nav_menu( array('theme_location' => 'home-menu', 
        'container' => false, 
            'menu_class' => 'menu', 
            'menu_id'         => 'menu',
            'fallback_cb'     => 'oneline_lite_wp_page_menu'));
    }

    function oneline_lite_front_nav_menu(){
        wp_nav_menu( array('theme_location' => 'frontpage-menu', 
        'container' => false, 
            'menu_class' => 'menu', 
            'menu_id'         => 'menu',
            'fallback_cb'     => 'oneline_lite_wp_page_menu'));
    }

/**
 * Menu fallback: list pages with the same classes as a real menu, so that
 * drop-downs are styled and work.
 */
function oneline_lite_wp_page_menu() {
	$pages = wp_list_pages(
		array(
			'title_li' => '',
			'echo'     => false,
		)
	);
	$pages = str_replace(
		array( "class='children'", 'page_item_has_children' ),
		array( "class='children sub-menu'", 'page_item_has_children menu-item-has-children' ),
		(string) $pages
	);
	echo '<ul class="menu" id="menu">' . $pages . '</ul>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core markup.
}

/**
 * Display navigation to next/previous post when applicable.
 *
 * @since ThemeHunk 1.0
 */

if ( ! function_exists( 'oneline_lite_post_nav' ) ) :
function oneline_lite_post_nav() {
    // Don't print empty markup if there's nowhere to navigate.
    ?>

    <nav class="navigation post-navigation" role="navigation">
        <div class="nav-links">
           <?php
              the_post_navigation( array(
                'next_text' => '<span class="meta-nav">%title</span>',
                'prev_text' => '<span class="meta-nav">%title</span>',
              ) );
            ?>
        </div><!-- .nav-links -->
    </nav><!-- .navigation -->
    <?php
}
endif;

/**
 * Short excerpt with a read more link, used by the home page blog section.
 */
function oneline_lite_get_th_custom_excerpt() {
	$rdmore  = get_theme_mod( 'read_more_txt', __( 'Read More', 'oneline-lite' ) );
	$excerpt = preg_replace( '/\[.*?\]/', '', strip_shortcodes( get_the_content() ) );
	$excerpt = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( $excerpt ) ) );
	if ( mb_strlen( $excerpt ) > 80 ) {
		$excerpt = mb_substr( $excerpt, 0, 80 );
		// Cut at a word boundary; languages without spaces keep the full 80 characters.
		$space = strrpos( $excerpt, ' ' );
		if ( $space ) {
			$excerpt = substr( $excerpt, 0, $space );
		}
	}
	return '<p>' . esc_html( html_entity_decode( $excerpt, ENT_QUOTES, 'UTF-8' ) ) . '</p><span class="read-more"><a href="' . esc_url( get_permalink() ) . '" aria-label="' . esc_attr( $rdmore . ': ' . wp_strip_all_tags( get_the_title() ) ) . '">' . esc_html( $rdmore ) . '</a></span>';
}

/**
 * Related posts from the same categories.
 */
function oneline_lite_get_related_sigle_post() {
	$post_id = get_the_ID();
	$related = new WP_Query(
		array(
			'category__in'        => wp_get_post_categories( $post_id ),
			'post__not_in'        => array( $post_id ),
			'post_status'         => 'publish',
			'meta_key'            => '_thumbnail_id',
			'posts_per_page'      => 5,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	if ( $related->have_posts() ) {
		?>
		<h3 class="related-heading"><?php esc_html_e( 'You may also like this', 'oneline-lite' ); ?></h3>
		<ul class="sl-related-list">
		<?php
		while ( $related->have_posts() ) :
			$related->the_post();
			?>
			<li class="sl-related-thumbnail">
				<div class="sl-related-thumbnail-size">
					<a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'oneline-releted-post-thumb', array( 'class' => 'postimg listing-thumbnail' ) ); ?></a>
				</div>
				<h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
			</li>
		<?php endwhile; ?>
		</ul>
		<?php
	}
	wp_reset_postdata();
}

/**
 * Social share buttons from the ThemeHunk Customizer plugin, with accessible names.
 */
function oneline_lite_social_share() {
	if ( ! shortcode_exists( 'themehunk-customizer-social' ) ) {
		return;
	}
	$labels = array(
		'fb' => __( 'Share on Facebook', 'oneline-lite' ),
		'tw' => __( 'Share on X (Twitter)', 'oneline-lite' ),
		'wt' => __( 'Share on WhatsApp', 'oneline-lite' ),
		'ln' => __( 'Share on LinkedIn', 'oneline-lite' ),
	);
	$html = do_shortcode( '[themehunk-customizer-social]' );
	foreach ( $labels as $key => $label ) {
		$html = preg_replace( '/(<li class="post-social-social-' . $key . '"><a )(?![^>]*aria-label)/', '$1rel="noopener noreferrer" aria-label="' . esc_attr( $label ) . '" ', $html );
	}
	echo '<div class="post-social-icon"><div class="post-social-meta">' . $html . '</div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Shortcode output.
}

function oneline_lite_get_my_url() {
    if ( ! preg_match( '/<a\s[^>]*?href=[\'"](.+?)[\'"]/is', get_the_content(), $matches ) ){
        return false;
    }
    return esc_url_raw( $matches[1] );
}

//pagination

function oneline_lite_pagination() {
     the_posts_pagination( array(
    'mid_size' => 2
) ); 
}


/*Number of comment*/
function oneline_lite_comment_number(){ 
 echo '<a href="' . esc_url( get_comments_link() ) . '">' . wp_kses_post( get_comments_number_text( __( 'No Comment', 'oneline-lite' ), __( '1 Comment', 'oneline-lite' ), __( '% Comments', 'oneline-lite' ) ) ) . '</a>';
 }

if (!function_exists('oneline_lite_svg_enable')) {
    function oneline_lite_svg_enable(){
        $svg_disable= get_theme_mod('oneline-lite_svg_disable');
        if($svg_disable =='' || $svg_disable =='0'){
        $return = '<div class="svg-top-container">
            <svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" width="0" version="1.1" viewBox="0 0 100 100" preserveAspectRatio="none" class="oneline-svg">
            <path d="M0 100 L100 100 L100 2 L0 100 Z" stroke-width="0"></path>
          </svg>
        </div>';
        return $return;
        } else {
        return false;
        }
    }
}

if (!function_exists('oneline_lite_svg_bottom_enable')) {
    function oneline_lite_svg_bottom_enable(){
        $svg_btm_disable= get_theme_mod('oneline-lite_svg_disable');
        if($svg_btm_disable =='' || $svg_btm_disable =='0'){
            $return = '<div class="svg-bottom-container">
                <svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 100 100" preserveAspectRatio="none" class="oneline-svg">
                <path d="M0 0 L100 0 L100 2 L0 100 Z"></path>
            </svg>
        </div>';
        return $return;
         } else {
        return false;
         }
    }
}
if (!function_exists('oneline_lite_page_svg_top_enable')) {
    function oneline_lite_page_svg_top_enable(){
        $custom_background_color = get_theme_mod( 'background_color', 'f7f7f7' );
        $svg_top_disable= get_theme_mod('oneline-lite_svg_disable');
        if($svg_top_disable =='' || $svg_top_disable =='0'){
            $return = '<div style="fill:#'.esc_attr($custom_background_color).'" class="svg-bottom-container">
                <svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 100 100" preserveAspectRatio="none" class="oneline-svg">
                <path d="M0 0 L100 0 L100 2 L0 100 Z"></path>
            </svg>
        </div>';
        return $return;
         } else {
        return false;
         }
    }
}
if (!function_exists('oneline_lite_page_svg_bottom_enable')) {
    function oneline_lite_page_svg_bottom_enable(){
        $custom_background_color = get_theme_mod( 'background_color', 'f7f7f7' );    
        $svg_bottom_disable= get_theme_mod('oneline-lite_svg_disable');
        if($svg_bottom_disable =='' || $svg_bottom_disable =='0'){
            $return = '<div style="fill:#'.esc_attr($custom_background_color).'" class="svg-top-container">
            <svg aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg" version="1.1" viewBox="0 0 100 100" preserveAspectRatio="none" class="oneline-svg">
            <g transform="translate(0,-952.36218)"><path d="m 0,1052.3622 100,0 0,-2 L 952.36218,100 z"></path></g>
        </svg>
        </div>';
        return $return;
         } else {
        return false;
         }
    }
}

if ( ! function_exists( 'svg_active' ) ) {
	/**
	 * Class name for the slanted section dividers.
	 *
	 * @return string|false
	 */
	function svg_active() {
		return get_theme_mod( 'oneline-lite_svg_disable' ) ? false : 'svg_enable';
	}
}

/**
 * Whether the parallax effect is enabled.
 *
 * @return bool
 */
function oneline_lite_parallax_enabled() {
	return ! get_theme_mod( 'parallax_opt' );
}

/**
 * Print the parallax data attributes when the effect is enabled.
 */
function oneline_lite_parallax_data() {
	if ( oneline_lite_parallax_enabled() ) {
		echo 'data-center="background-position: 50% 0px" data-top-bottom="background-position: 50% -100px;"';
	}
}

/**
 * Whether the site title is the main heading: only on the front page, so inner
 * pages have a single h1 with their own title.
 *
 * @return bool
 */
function oneline_lite_site_title_is_h1() {
	return is_front_page() && get_theme_mod( 'title_disable', 'enable' );
}

/**
 * Print the page banner that sits below the header on inner pages.
 *
 * @param array $args {
 *     @type string $title      Banner title (HTML allowed for post titles).
 *     @type string $tag        Title tag, h1 or h2.
 *     @type string $class      Title class.
 *     @type string $wrap       Optional class of a wrapper around the title.
 *     @type string $image      Background image URL. Falls back to the header image.
 *     @type bool   $top_svg    Print the divider above the banner.
 *     @type string $page_class Extra class for the outer element.
 *     @type bool   $parallax   Use the parallax effect.
 *     @type callable $breadcrumb Prints a breadcrumb below the banner.
 * }
 */
function oneline_lite_page_banner( $args ) {
	$args     = wp_parse_args(
		$args,
		array(
			'title'      => '',
			'tag'        => oneline_lite_site_title_is_h1() ? 'h2' : 'h1',
			'class'      => 'title overtext',
			'wrap'       => '',
			'image'      => '',
			'top_svg'    => false,
			'page_class' => '',
			'parallax'   => true,
			'breadcrumb' => null,
		)
	);
	$parallax = $args['parallax'] && oneline_lite_parallax_enabled();
	$tag      = 'h2' === $args['tag'] ? 'h2' : 'h1';
	$classes  = array_filter( array( 'page-title', $args['page_class'], svg_active(), $parallax ? 'parallax-lite' : '' ) );
	?>
<div class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>" role="region" aria-label="<?php echo esc_attr( wp_strip_all_tags( $args['title'] ) ); ?>">
	<?php
	if ( $args['top_svg'] ) {
		echo oneline_lite_page_svg_top_enable(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG.
	}
	?>
<div class="demo-image" <?php $parallax && oneline_lite_parallax_data(); ?><?php echo $args['image'] ? ' style="background-image:url(\'' . esc_url( $args['image'] ) . '\')"' : ''; ?>>
	<div class="overlay-demo"></div>
	<div class="full-fs-caption">
		<div class="caption-container">
			<?php
			echo $args['wrap'] ? '<div class="' . esc_attr( $args['wrap'] ) . '">' : '';
			printf( '<%1$s class="%2$s">%3$s</%1$s>', esc_attr( $tag ), esc_attr( $args['class'] ), wp_kses_post( $args['title'] ) );
			echo $args['wrap'] ? '</div>' : '';
			?>
		</div>
	</div>
</div>
	<?php
	// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG.
	echo oneline_lite_page_svg_bottom_enable();
	if ( is_callable( $args['breadcrumb'] ) ) {
		call_user_func( $args['breadcrumb'] );
	}
	echo oneline_lite_page_svg_top_enable();
	// phpcs:enable
	?>
</div>
	<?php
}

/**
 * Print the class attribute value of the #page wrapper.
 */
function oneline_lite_page_class() {
	echo esc_attr( trim( 'clearfix ' . oneline_lite_get_layout() . ' ' . svg_active() ) );
}

function oneline_lite_postformate($default = 'standerd'){
                $find = ($default=='')?'standerd':$default;
 $formate = array('standerd'=>'fa fa-paper-plane-o', 'gallery'=>'fa fa-picture-o' , 'video' =>'fa fa-video-camera' , 'audio'=>'fa fa-music' , 'link' =>'fa fa-link','quote' => 'fa fa-quote-left' );

 return $formate[$find]; 
    
}

function oneline_lite_page_thumb(){
return wp_get_attachment_url(get_post_thumbnail_id());
}

function oneline_lite_header() {
	$image = get_header_image();
	return $image ? '.demo-image{background-image:url("' . esc_url( $image ) . '");}' : '';
}

// ----------------------------//
// layout choose function
//-----------------------------//
if ( ! function_exists( 'oneline_lite_get_layout' ) ) {
    function oneline_lite_get_layout( $default = 'right' ) {
    $layout = get_theme_mod( 'oneline-lite_layout', $default );
    return apply_filters( 'oneline-lite_get_layout', $layout, $default );
    }
}


function oneline_lite_checkbox_filter($search,$theme_mod,$default=false){
 $filter = get_theme_mod($theme_mod);
$value = (!empty($filter) && !empty($filter[0]))?in_array($search, $filter):$default;
return $value;
}

/**
 * Banner image of the shop page: the featured image of the page set as shop.
 *
 * @return string Image URL or an empty string.
 */
function oneline_lite_shop_banner_image() {
	if ( ! function_exists( 'is_shop' ) || ! is_shop() ) {
		return '';
	}
	return (string) get_the_post_thumbnail_url( wc_get_page_id( 'shop' ), 'full' );
}

/**
 * Inline style with the shop banner image. Kept for child themes.
 *
 * @return string
 */
function oneline_lite_shop_header_image() {
	$image = oneline_lite_shop_banner_image();
	return $image ? 'background-image:url(' . esc_url( $image ) . ')' : '';
}

/**
 * Add default product filters to an empty WooCommerce sidebar, once.
 *
 * Runs a single time, so a sidebar that the user empties on purpose stays empty,
 * and always creates new widget instances instead of overwriting existing ones.
 */
function oneline_lite_default_woo_widgets() {
	if ( ! class_exists( 'WooCommerce' ) || get_option( 'oneline_lite_woo_widgets_added' ) || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	update_option( 'oneline_lite_woo_widgets_added', 1 );

	$sidebars = wp_get_sidebars_widgets();
	if ( ! empty( $sidebars['th-woo-widget-area'] ) ) {
		return;
	}

	$widgets = array(
		'woocommerce_product_categories' => array(
			'title'        => __( 'Categories', 'oneline-lite' ),
			'hierarchical' => 1,
			'count'        => 1,
			'dropdown'     => 0,
		),
		'woocommerce_layered_nav_filters' => array( 'title' => __( 'Active Filters', 'oneline-lite' ) ),
		'woocommerce_rating_filter'       => array( 'title' => __( 'Average Rating', 'oneline-lite' ) ),
	);
	if ( taxonomy_exists( 'pa_color' ) ) {
		$widgets['woocommerce_layered_nav'] = array(
			'title'        => __( 'Filter by Color', 'oneline-lite' ),
			'attribute'    => 'color',
			'display_type' => 'list',
			'query_type'   => 'or',
		);
	}

	$sidebars['th-woo-widget-area'] = array();
	foreach ( $widgets as $id_base => $settings ) {
		$instances            = (array) get_option( 'widget_' . $id_base, array() );
		$numbers              = array_filter( array_keys( $instances ), 'is_int' );
		$number               = $numbers ? max( 1, max( $numbers ) + 1 ) : 1;
		$instances[ $number ] = $settings;
		$instances['_multiwidget'] = 1;
		update_option( 'widget_' . $id_base, $instances );
		$sidebars['th-woo-widget-area'][] = $id_base . '-' . $number;
	}
	wp_set_sidebars_widgets( $sidebars );
}
add_action( 'admin_init', 'oneline_lite_default_woo_widgets' );

/**
 * Accessible contrast for the menu on pages where the banner starts behind it.
 *
 * Skipped when the user picked a header background or menu colour.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function oneline_lite_body_class( $classes ) {
	$woo       = function_exists( 'is_woocommerce' ) && is_woocommerce();
	$template  = is_page() && get_page_template_slug();
	$on_banner = ! $woo && ! $template && ( is_singular() || is_archive() || is_search() || is_404() );
	if ( $on_banner && ! get_theme_mod( 'hd_bg_color' ) && ! get_theme_mod( 'hd_menu_color' ) ) {
		$classes[] = 'oneline-menu-on-banner';
	}
	return $classes;
}
add_filter( 'body_class', 'oneline_lite_body_class' );
