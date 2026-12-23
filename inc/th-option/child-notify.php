<?php
/**
 * Child theme recommendation notice.
 *
 * @package Oneline Lite
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'ThemeHunk_Child_Notify' ) ) {

	/**
	 * Shows the notice until the user dismisses it.
	 */
	class ThemeHunk_Child_Notify {

		const META = 'oneline_lite_child_notice_dismissed';

		/**
		 * Register hooks.
		 */
		public function __construct() {
			add_action( 'admin_init', array( $this, 'dismiss' ) );
			add_action( 'admin_notices', array( $this, 'notify' ) );
		}

		/**
		 * Remember the dismissal for the current user.
		 */
		public function dismiss() {
			if ( isset( $_GET['oneline-lite-child-notice'] ) && check_admin_referer( 'oneline_lite_child_notice' ) ) {
				update_user_meta( get_current_user_id(), self::META, 1 );
				wp_safe_redirect( remove_query_arg( array( 'oneline-lite-child-notice', '_wpnonce' ) ) );
				exit;
			}
		}

		/**
		 * Print the notice, only where it is relevant and to users who can act on it.
		 */
		public function notify() {
			$screen = get_current_screen();
			// "thc_time" is the cookie that earlier versions stored on dismissal.
			if ( is_child_theme() || ! $screen || ! in_array( $screen->id, array( 'dashboard', 'themes' ), true )
				|| ! current_user_can( 'install_themes' ) || isset( $_COOKIE['thc_time'] )
				|| get_user_meta( get_current_user_id(), self::META, true ) ) {
				return;
			}
			$dismiss = wp_nonce_url( add_query_arg( 'oneline-lite-child-notice', 1 ), 'oneline_lite_child_notice' );
			?>
			<div class="notice notice-success child-theme-notice" style="position:relative;padding-right:38px">
				<p><?php esc_html_e( "Child theme inherit the style and functionality of parent theme, you can easily update the parent theme without losing its Customization. That's why we highly recommend you to use Child theme to make your site update proof.", 'oneline-lite' ); ?></p>
				<p><a href="<?php echo esc_url( 'https://themehunk.com/child-theme/#oneline-lite-child' ); ?>" class="button" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Get Child Theme Now', 'oneline-lite' ); ?></a></p>
				<a href="<?php echo esc_url( $dismiss ); ?>" class="notice-dismiss" style="text-decoration:none"><span class="screen-reader-text"><?php esc_html_e( 'Dismiss this notice', 'oneline-lite' ); ?></span></a>
			</div>
			<?php
		}
	}

	new ThemeHunk_Child_Notify();
}
