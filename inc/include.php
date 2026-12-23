<?php
/**
 * Load all theme modules.
 *
 * @package Oneline Lite
 */

$oneline_lite_dir = trailingslashit( get_template_directory() );

require_once $oneline_lite_dir . 'inc/widget.php';
require_once $oneline_lite_dir . 'inc/breadcrumb.php';
require_once $oneline_lite_dir . 'inc/static-function.php';
require_once $oneline_lite_dir . 'inc/blocks.php';
require_once $oneline_lite_dir . 'customizer/customizer.php';
require_once $oneline_lite_dir . 'customizer/options.php';
require_once $oneline_lite_dir . 'customizer/pro-button/class-customize.php';

if ( is_admin() ) {
	require_once $oneline_lite_dir . 'inc/th-option/th-option.php';
	require_once $oneline_lite_dir . 'inc/th-option/child-notify.php';
	require_once $oneline_lite_dir . 'inc/th-option/plugin-notice.php';
}
