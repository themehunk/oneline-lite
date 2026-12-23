<?php
/**
 * The template for displaying WooCommerce pages.
 *
 * @package ThemeHunk
 * @subpackage Oneline Lite
 * @since Oneline Lite 1.0
 */
get_header();

oneline_lite_page_banner(
	array(
		'title'      => woocommerce_page_title( false ),
		// The product name is the main heading of single product pages.
		'tag'        => is_product() || oneline_lite_site_title_is_h1() ? 'h2' : 'h1',
		'image'      => oneline_lite_shop_banner_image(),
		'top_svg'    => true,
		'breadcrumb' => 'woocommerce_breadcrumb',
	)
);
?>
<div id="page" class="<?php oneline_lite_page_class(); ?>">
<div class="content-wrapper">
<div class="content" id="content" role="main" tabindex="-1">
<div class="page-content">
	<div class="page-description">
		<?php woocommerce_content(); ?>
	</div>
</div>
</div>
</div>
<?php if ( 'no-sidebar' !== oneline_lite_get_layout() ) { ?>
<div class="sidebar-wrapper">
	<aside class="sidebar">
	<?php if ( is_active_sidebar( 'th-woo-widget-area' ) ) : ?>
		<div class="widget">
			<?php dynamic_sidebar( 'th-woo-widget-area' ); ?>
		</div>
	<?php endif; ?>
	</aside>
</div>
<?php } ?>
</div><!-- #page -->
<div class="clear"></div>
<?php
get_footer();
