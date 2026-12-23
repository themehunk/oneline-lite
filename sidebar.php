<?php
/**
 * The template for displaying the sidebar.
 *
 * @package Oneline Lite
 */

if ( ! is_active_sidebar( 'primary-sidebar' ) && ! is_active_sidebar( 'secondary-sidebar' ) ) {
	return;
}
?>
<aside class="sidebar">
	<?php foreach ( array( 'primary-sidebar', 'secondary-sidebar' ) as $oneline_lite_sidebar ) : ?>
		<div class="widget">
			<?php
			if ( is_active_sidebar( $oneline_lite_sidebar ) ) {
				dynamic_sidebar( $oneline_lite_sidebar );
			}
			?>
		</div>
	<?php endforeach; ?>
</aside>
