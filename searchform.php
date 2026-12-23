<?php
/**
 * Search form.
 *
 * @package Oneline Lite
 */

?>
<form role="search" method="get" id="searchform" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<div>
		<input type="text" aria-label="<?php echo esc_attr_x( 'Search', 'placeholder', 'oneline-lite' ); ?>" placeholder="<?php echo esc_attr_x( 'Search', 'placeholder', 'oneline-lite' ); ?>" name="s" id="s" value="<?php echo get_search_query(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by core. ?>"/>
		<input type="submit" value="<?php echo esc_attr_x( 'Search', 'text', 'oneline-lite' ); ?>" />
	</div>
</form>
