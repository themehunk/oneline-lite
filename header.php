<?php
/**
 * The header for our theme.
 *
 * @package Oneline Lite
 */

$oneline_lite_layout  = get_theme_mod( 'header_layout' );
$oneline_lite_classes = array_filter(
	array(
		'header',
		get_theme_mod( 'oneline-lite_sticky_header_disable' ) ? 'header-fixed' : '',
		'center' === $oneline_lite_layout ? 'col-center' : '',
		'split' === $oneline_lite_layout ? 'col-center split' : '',
		get_theme_mod( 'hdr_toggle_active' ) ? 'header-hide' : '',
		get_theme_mod( 'hdr_bg_trnsparent_active' ) ? 'hdr-transparent' : '',
		get_theme_mod( 'last_menu_btn' ) ? 'last-btn' : '',
	)
);
$oneline_lite_title_tag   = oneline_lite_site_title_is_h1() ? 'h1' : 'p';
$oneline_lite_description = get_bloginfo( 'description', 'display' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<link rel="profile" href="https://gmpg.org/xfn/11" />
	<?php if ( is_singular() && pings_open() ) { ?>
	<link rel="pingback" href="<?php echo esc_url( get_bloginfo( 'pingback_url' ) ); ?>">
	<?php } ?>
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'index' ); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'oneline-lite' ); ?></a>
<?php if ( get_theme_mod( 'oneline_lite_loader_enable', '1' ) && ! is_customize_preview() ) : ?>
<div class="overlayloader" aria-hidden="true">
	<div class="loader"></div>
</div>
<noscript><style>.overlayloader{display:none}</style></noscript>
<?php endif; ?>
<div id="header" class="<?php echo esc_attr( implode( ' ', $oneline_lite_classes ) ); ?>" role="banner">
	<div class="container clearfix">
		<div id="logo">
			<?php oneline_lite_the_custom_logo(); ?>
			<?php if ( get_theme_mod( 'title_disable', 'enable' ) ) : ?>
				<<?php echo esc_attr( $oneline_lite_title_tag ); ?> class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></<?php echo esc_attr( $oneline_lite_title_tag ); ?>>
				<?php if ( $oneline_lite_description || is_customize_preview() ) : ?>
				<p class="site-description"><?php echo esc_html( $oneline_lite_description ); ?></p>
				<?php endif; ?>
			<?php elseif ( is_page_template( 'home-template.php' ) ) : ?>
				<h1 class="screen-reader-text"><?php bloginfo( 'name' ); ?></h1>
			<?php endif; ?>
		</div>
		<div id="main-menu-wrapper">
			<a href="#" id="pull" class="toggle-mobile-menu" role="button" aria-expanded="false" aria-controls="menu" aria-label="<?php esc_attr_e( 'Menu', 'oneline-lite' ); ?>"></a>
			<nav class="navigation clearfix mobile-menu-wrapper" aria-label="<?php esc_attr_e( 'Main Menu', 'oneline-lite' ); ?>">
				<?php
				if ( is_page_template( 'home-template.php' ) ) {
					oneline_lite_nav_menu();
				} else {
					oneline_lite_front_nav_menu();
				}
				?>
			</nav>
		</div>
	</div>
</div>
<div class="clearfix"></div>
