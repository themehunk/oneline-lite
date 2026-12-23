<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class oneline_lite_theme_option{
function __construct(){
add_action( 'admin_enqueue_scripts', array($this,'admin_scripts'));
add_action('admin_menu', array($this,'menu_tab'));

    // AJAX.
    // Prefixed names: ThemeHunk plugins register "th_activeplugin" too, with their own nonce.
    add_action( 'wp_ajax_oneline_lite_activate_plugin', array( $this, 'th_activeplugin' ) );
    add_action( 'wp_ajax_oneline_lite_default_home', array( $this, 'default_home' ) );
}
function menu_tab() {
    $menu_title = esc_html__('Oneline Lite Options', 'oneline-lite');
    add_theme_page( esc_html__( 'Oneline Lite', 'oneline-lite' ), $menu_title, 'edit_theme_options', 'thunk_started',array($this,'tab_page'));

}


/**
* Enqueue scripts for admin page only: Theme info page
*/
function admin_scripts( $hook ) {
if ($hook === 'appearance_page_thunk_started'  ) {
wp_enqueue_style( 'thunk-started-css', get_template_directory_uri() . '/inc/th-option/assets/css/started.css', array(), ONELINE_LITE_VERSION );
wp_enqueue_script('oneline-lite-admin-load', get_template_directory_uri() . '/inc/th-option/assets/js/th-options.js',array( 'jquery', 'updates' ), ONELINE_LITE_VERSION, true );

$data = apply_filters(
                    'th_option_localize_vars',
                    array(
                        'oneClickDemo' =>esc_url( admin_url( 'themes.php?page=themehunk-site-library' )),
                        // ✅ Add these
                        'ajaxurl' => admin_url( 'admin-ajax.php' ),
                        'nonce'   => wp_create_nonce( 'oneline_lite_options' ),
                        'i18n'    => array(
                            'installing' => __( 'Installing Plugin', 'oneline-lite' ),
                            'activating' => __( 'Activating', 'oneline-lite' ),
                            'activated'  => __( 'Activated', 'oneline-lite' ),
                            'failed'     => __( 'Failed. Please try again.', 'oneline-lite' ),
                            'homeSetup'  => __( 'Home Page Setup', 'oneline-lite' ),
                            'homeDone'   => __( 'Home Page Activated', 'oneline-lite' ),
                        ),
                        )
                );
    wp_localize_script( 'oneline-lite-admin-load', 'THAdmin', $data); 


}
}
function tab_constant(){
    $theme_data = wp_get_theme();
    $tab_array = array();
    $tab_array['header'] = array('theme_brand' => __('ThemeHunk','oneline-lite'),
    'theme_brand_url' => esc_url($theme_data->get( 'AuthorURI' )),
    /* translators: %s: theme name. */
    'welcome'=>sprintf(esc_html__('Welcome To %s Theme', 'oneline-lite'), esc_html($theme_data->get( 'Name' )) ),
    
    /* translators: %s: theme name. */
    'welcome_desc' => sprintf(esc_html__('%s is a versatile one page responsive theme for creating beautiful websites.','oneline-lite'),esc_html( $theme_data->get( 'Name' ) )),
    /* translators: %s: version number. */
    'v'=> esc_html( sprintf( __( 'Version %s', 'oneline-lite' ), $theme_data->get( 'Version' ) ) )
    );
    return $tab_array;
}


function tab_page() {
    $text_array = $this->tab_constant();
    $theme_header =$text_array['header'];
    include __DIR__ . '/tab-html.php'; 
}


// Home Page Setup

/**
 * Get the published page that uses the home page template.
 *
 * @return int Page ID or 0.
 */
function get_home_page_id() {
    $front = (int) get_option( 'page_on_front' );
    if ( $front && 'home-template.php' === get_page_template_slug( $front ) ) {
        return $front;
    }
    $pages = get_pages( array(
        'meta_key'   => '_wp_page_template',
        'meta_value' => 'home-template.php',
        'number'     => 1,
    ) );
    return $pages ? (int) $pages[0]->ID : 0;
}

/**
 * AJAX: create the home page if needed and set it as the front page.
 */
function default_home() {
    check_ajax_referer( 'oneline_lite_options', 'nonce' );
    if ( ! current_user_can( 'manage_options' ) || ! current_user_can( 'publish_pages' ) ) {
        wp_send_json_error( null, 403 );
    }

    $post_id = $this->get_home_page_id();
    if ( ! $post_id ) {
        $post_id = wp_insert_post( array(
            'post_type'      => 'page',
            'post_title'     => __( 'Home Page', 'oneline-lite' ),
            'post_content'   => '',
            'post_status'    => 'publish',
            'comment_status' => 'closed',
            'ping_status'    => 'closed',
            'page_template'  => 'home-template.php',
        ), true );
    }
    if ( is_wp_error( $post_id ) ) {
        wp_send_json_error( array( 'message' => $post_id->get_error_message() ) );
    }
    update_option( 'page_on_front', $post_id );
    update_option( 'show_on_front', 'page' );
    wp_send_json_success();
}

function _check_homepage_setup() {
    return 'page' === get_option( 'show_on_front' ) && 'home-template.php' === get_page_template_slug( (int) get_option( 'page_on_front' ) );
}
     /*
          * Plugin install
          * Active plugin
          * Setup Homepage
          */
        public function th_activeplugin() {
            check_ajax_referer( 'oneline_lite_options', 'nonce' );

            $plugin = isset( $_POST['init'] ) ? plugin_basename( sanitize_text_field( wp_unslash( $_POST['init'] ) ) ) : '';
            if ( ! $plugin || 0 !== validate_file( $plugin ) ) {
                wp_send_json_error( array( 'message' => __( 'No plugin specified', 'oneline-lite' ) ) );
            }
            if ( ! current_user_can( 'activate_plugin', $plugin ) ) {
                wp_send_json_error( array( 'message' => __( 'You are not allowed to activate this plugin.', 'oneline-lite' ) ), 403 );
            }

            $activate = activate_plugin( $plugin );
            if ( is_wp_error( $activate ) ) {
                wp_send_json_error( array( 'message' => $activate->get_error_message() ) );
            }
            wp_send_json_success( array( 'message' => __( 'Plugin Successfully Activated', 'oneline-lite' ) ) );
        }

function plugin_install_button($plugin){
            $button = '<div class="rcp theme_link th-row">';
            $button .= ' <div class="th-column"><img src="'.esc_url( $plugin['thumb'] ).'" alt="" loading="lazy" /> </div>';
            $button .= '<div class="th-column">';

            $button .= '<div class="title-plugin">
            <h4>'.esc_html( $plugin['plugin_name'] ). ' </h4><a target="_blank" class="plugin-detail thickbox1 open-plugin-details-modal1" href="'.esc_url( $plugin['detail_link'] ).'">'.esc_html__( 'View Details', 'oneline-lite' ).'</a>
            </div>';
             $button .='<button type="button"'. disabled( $plugin['button_txt'], esc_html__( 'Activated', 'oneline-lite' ), false ) .' data-init="'.esc_attr($plugin['plugin_init']).'" data-slug="'.esc_attr( $plugin['slug'] ).'" class="actbtn button '.esc_attr( $plugin['button_class'] ).'">'.esc_html($plugin['button_txt']).'</button>';
            $button .= '</div></div>';

            echo $button;
}




/**
 * Include Welcome page content
 */
 public  function plugin_install($rplugins = 'recommend-plugins'){

    $recommend_plugins = get_theme_support( $rplugins );

       if ( is_array( $recommend_plugins ) && isset( $recommend_plugins[0] ) ){
        $pluginArr =array();
        foreach($recommend_plugins[0] as $slug=>$plugin){

            $plugin_init = $plugin['active_filename'];
            $status = file_exists( WP_PLUGIN_DIR . '/' . $plugin_init );

            $button_class = 'install-now button '.$slug;

             if ( is_plugin_active( $plugin_init ) ) {
                   $button_class = 'button disabled '.$slug;
                   $button_txt = esc_html__( 'Activated', 'oneline-lite' );
                }

            if ( ! is_plugin_active( $plugin_init ) ){
                    $button_txt = esc_html__( 'Install Now', 'oneline-lite' );
                    if ( $status ) {
                        $button_class = 'activate-now button-primary '.$slug;
                        $button_txt = esc_html__( 'Activate Now', 'oneline-lite' );
                    }
                }

                    $pluginArr['plugin_name'] =  $plugin['name'];
                    $pluginArr['slug']= $slug;
                    $pluginArr['thumb']= "https://ps.w.org/". $slug."/assets/".$plugin['img'];
                    $pluginArr['plugin_init']= $plugin_init;
                    $pluginArr['detail_link']= 'https://themehunk.com/plugins/';
                    $pluginArr['button_txt']= $button_txt;
                    $pluginArr['button_class']= $button_class;

                   $this->plugin_install_button($pluginArr);
        }
    } // plugin check
}

	
} // class end
$oneline_lite_theme_option = new oneline_lite_theme_option();
