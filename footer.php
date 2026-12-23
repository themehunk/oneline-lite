<?php
/**
 * The template for displaying the footer.
 *
 * @package Oneline Lite
 */

?>
<div role="contentinfo">
<div class="footer-wrapper"><!-- Footer wrapper start -->
<?php
if ( is_active_sidebar( 'first-footer-widget-area' ) || is_active_sidebar( 'second-footer-widget-area' ) || is_active_sidebar( 'third-footer-widget-area' ) ) {
	echo oneline_lite_svg_enable(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG.
	get_sidebar( 'footer' );
}
?>
</div>
<div class="foot-copyright">
<?php echo oneline_lite_svg_enable(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?>
<div class="footer-content">
<span class="text-footer">
<?php if ( '' !== (string) get_theme_mod( 'copyright_textbox', '' ) ) : ?>
	<?php echo esc_html( get_theme_mod( 'copyright_textbox' ) ); ?>
<?php else : ?>
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
	<a href="https://themehunk.com/">
	<?php
	/* translators: %s: theme author. */
	printf( esc_html__( 'Powered by %s', 'oneline-lite' ), 'ThemeHunk' );
	?>
	</a>
<?php endif; ?>
</span>
<div class="social-ft">
<?php oneline_lite_social_links(); ?>
</div>
</div>
</div>
</div>
<?php if ( ! get_theme_mod( 'oneline-lite_backtotop_disable' ) ) { ?>
<a href="#" id="scroll" title="<?php esc_attr_e( 'Scroll to Top', 'oneline-lite' ); ?>" aria-label="<?php esc_attr_e( 'Scroll to Top', 'oneline-lite' ); ?>"><span></span></a>
<?php } ?>
<?php wp_footer(); ?>
</body>
</html>
