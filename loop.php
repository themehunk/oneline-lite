<!-- Start the Loop. -->
<?php
if (have_posts()) : while (have_posts()) : the_post(); ?>
<!--Start post-->
<li id="post-<?php the_ID(); ?>" <?php post_class('post'); ?> >
	<div class="post-heading">
		<h2><a href="<?php the_permalink() ?>"><?php the_title(); ?></a></h2>
	</div>
	<?php if ( in_array( get_post_type(), array( 'post', 'attachment' ) ) ):?>
	<span class="post-date"><p><?php the_category(' / '); ?> <i class="fas fa-circle" aria-hidden="true"></i>
		<a href="<?php the_permalink(); ?>"><?php echo get_the_date(); ?></a>
	</p></span>
	<?php endif;?>
	<div class="post-img-wrapper">
		<div class="post-img">
			<?php if ((function_exists('has_post_thumbnail')) && (has_post_thumbnail())) { ?>
			<a href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'large' ); ?></a>
			<?php } ?>
		</div>
	</div>
	<div class="post-detail clear">
		<?php the_excerpt(); ?>
	</div>
	<span class="post-readmore">
		<a href="<?php the_permalink(); ?>"><?php esc_html_e( 'READ MORE', 'oneline-lite' ); ?><span class="screen-reader-text">: <?php the_title(); ?></span></a>
	</span>
	<?php if ( in_array( get_post_type(), array( 'post', 'attachment' ) ) ):?>
	<div class="post-meta">
		<span class="post-comment"><a href="<?php comments_link(); ?>" ><?php comments_number(__('No Comments', 'oneline-lite'), __('One Comment', 'oneline-lite'),  __('% Comments', 'oneline-lite') ); ?></a></span>
		<span class="post-author">
			<?php the_author_posts_link(); ?>
		</span>
	</div>
    <?php endif; ?>
	<div class="post-bottom-strip">
		<?php oneline_lite_social_share(); ?>
	</div>
</li>
<?php endwhile;
?>
<li class="oneline-pagination"><?php oneline_lite_pagination(); ?></li>
<?php else: ?>
<li class="post">
	<p>
		<?php _e('sorry no post matched your criteria!', 'oneline-lite'); ?>
	</p>
</li>
<?php endif; ?>
<!--End post-->
