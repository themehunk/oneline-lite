<?php
/**
 * The main template file, used for the blog and as the last fallback.
 *
 * @package ThemeHunk
 * @subpackage Oneline Lite
 * @since Oneline Lite 1.0
 */
get_header();

$oneline_lite_blog_page = is_home() && ! is_front_page() ? (int) get_option( 'page_for_posts' ) : 0;
oneline_lite_page_banner(
	array(
		'title'   => $oneline_lite_blog_page ? get_the_title( $oneline_lite_blog_page ) : __( 'Blog', 'oneline-lite' ),
		'top_svg' => true,
	)
);
?>
<div id="page" class="<?php oneline_lite_page_class(); ?>">
<div class="content-wrapper">
<div class="content" id="content" role="main" tabindex="-1">
<div class="page-content blog-content">
	<div id="main">
	<?php if ( have_posts() ) : ?>
		<ul class="load_post standard-layout">
			<?php get_template_part( 'loop', 'blog' ); ?>
		</ul>
	<?php else : ?>
		<?php get_template_part( 'content', 'none' ); ?>
	<?php endif; ?>
	</div>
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
