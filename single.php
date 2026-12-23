<?php
/**
 * The template for displaying all single posts and attachments.
 *
 * @package ThemeHunk
 * @subpackage Oneline Lite
 * @since Oneline Lite 1.0
 */
get_header();

oneline_lite_page_banner(
	array(
		'title'      => get_the_title(),
		'image'      => oneline_lite_page_thumb(),
		'breadcrumb' => 'oneline_lite_breadcrumb',
	)
);
?>
<div id="page" class="<?php oneline_lite_page_class(); ?>">
<div class="content-wrapper">
<div class="content" id="content" role="main" tabindex="-1">
<div class="single-post-content">
	<div class="single-post">
		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'content' );
			the_tags();
			oneline_lite_get_related_sigle_post();
			// Load the comment template if comments are open or we have at least one comment.
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
		endwhile;
		?>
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
