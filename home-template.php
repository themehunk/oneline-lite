<?php
/**
 * Template Name: Home Page Layout
 *
 * @package Oneline Lite
 */

get_header();
?>
<div id="content" role="main" tabindex="-1">
<?php
$oneline_lite_sections = array( 'section_slider', 'section_services', 'section_ribbon', 'section_team', 'section_testimonial', 'section_blog', 'section_woo', 'section_countactus' );
foreach ( (array) get_theme_mod( '_sorting', $oneline_lite_sections ) as $oneline_lite_section ) {
	get_template_part( 'template/' . sanitize_file_name( $oneline_lite_section ) );
}
?>
</div>
<?php
get_footer();
