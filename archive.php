<?php
/**
 * The template for displaying archive pages.
 *
 * @package ThemeHunk
 * @subpackage Oneline Lite
 * @since Oneline Lite 1.0
 */
get_header();

oneline_lite_page_banner(
	array(
		'title' => get_the_archive_title(),
		'class' => '',
		'wrap'  => 'archive-title',
		'image' => oneline_lite_page_thumb(),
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
