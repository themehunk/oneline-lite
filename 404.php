<?php
/**
 * The template for displaying 404 pages (not found).
 *
 * @package ThemeHunk
 * @subpackage Oneline Lite
 * @since Oneline Lite 1.0
 */
get_header();

oneline_lite_page_banner(
	array(
		'title'      => __( '404 Not Found !', 'oneline-lite' ),
		'wrap'       => 'archive-title',
		'page_class' => 'page_404',
		'parallax'   => false,
	)
);
?>
<div id="page" class="<?php oneline_lite_page_class(); ?>">
<div class="content-wrapper">
<div class="content" id="content" role="main" tabindex="-1">
<div class="page-content blog-content">
	<p><?php esc_html_e( 'It looks like nothing was found at this location. Maybe try a search?', 'oneline-lite' ); ?></p>
	<?php get_search_form(); ?>
</div>
</div>
</div>
<?php if ( 'no-sidebar' !== oneline_lite_get_layout() ) { ?>
<div class="sidebar-wrapper">
<?php get_sidebar(); ?>
</div>
<?php } ?>
</div><!-- #page -->
<div class="clear"></div>
<?php
get_footer();
