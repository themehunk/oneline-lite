<?php
/**
 * The template for displaying all pages.
 *
 * @package ThemeHunk
 * @subpackage Oneline Lite
 * @since Oneline Lite 1.0
 */
get_header();

oneline_lite_page_banner(
	array(
		'title' => get_the_title(),
		'image' => oneline_lite_page_thumb(),
	)
);
?>
<div id="page" class="<?php oneline_lite_page_class(); ?>">
<div class="content-wrapper">
<div class="content" id="content" role="main" tabindex="-1">
<div class="page-content">
	<div class="page-description">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
			wp_link_pages(
				array(
					'before'      => '<div class="multipage-links"><span class="meta-nav">' . __( 'Pages:', 'oneline-lite' ) . '</span>',
					'after'       => '</div>',
					'link_before' => '<span class="active">',
					'link_after'  => '</span>',
				)
			);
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
