<?php
/**
 * Plugin Name: OTSLR Forms
 * Description: Custom forms for WP/WooCommerce/Memberpress registration
 * Version: 1.0.0
 * Author: Philip Rudy
 * Author URI: https://www.philiparudy.com
 * License: GPL2
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: otslr-forms
 * Domain Path: /languages
 */

 if(!defined('ABSPATH')) {
     exit;
 }

 if(!defined('OTSLR_FORMS_PLUGIN_FILE')) {
     define('OTSLR_FORMS_PLUGIN_FILE', __FILE__);
 }

 if(!defined('OTSLR_FORMS_PLUGIN')) {
     define('OTSLR_FORMS_PLUGIN', plugin_dir_path(__FILE__));
 }  

 if(!defined('OTSLR_FORMS_PLUGIN_URL')) {
     define('OTSLR_FORMS_PLUGIN_URL', plugin_dir_url(__FILE__));
 }

 if(!defined('OTSLR_FORMS_ASSETS_VERSION')) {
     define('OTSLR_FORMS_ASSETS_VERSION', '1.0.1');
 }

require_once 'vendor/autoload.php';
require_once 'filters.php';

require_once 'vendor/autoload.php';

add_filter( 'gk/field-event/inputs', function ( $input ) {
	if ( isset( $input['id'] ) && $input['id'] === 5 ) {
		$input['wrapper_class'][] = 'gf_event_input_hidden';
	}
	return $input;
} );



add_action( 'gform_pre_submission_filter_5', function ( $form ) {
	$start_date_field = 'input_5_1'; 
	$end_date_field   = 'input_5_2'; 

	if ( ! empty( $_POST[ $start_date_field ] ) ) {
		$start_date = DateTime::createFromFormat( 'm/d/Y', $_POST[ $start_date_field ] ); // Adjust to your format

		if ( $start_date ) {
			// Add 30 minutes (or a day, or whatever you need)
			$end_date = clone $start_date;
			$end_date->modify('+30 minutes');

			// Set back into the POST so GF saves it
			$_POST[ $end_date_field ] = $end_date->format( 'm/d/Y' ); // Format to match your field config
		}
	}
} );


add_filter('mepr_view_paths', function($paths) {
    $custom_path = OTSLR_FORMS_PLUGIN . 'templates/memberpress';
    array_unshift($paths, $custom_path);

    return $paths;
});

add_action( 'init', function() {
	$request_uri = $_SERVER['REQUEST_URI'];

	// Match raw URL path and query string
	if ( strpos( $request_uri, '/register/hospice/' ) === 0 && isset($_GET['action'], $_GET['txn']) ) {
		if ( $_GET['action'] === 'checkout' && $_GET['txn'] === 'o' ) {
			header("Location: /add-patient", true, 301);
			exit;
		}
	}
});

use OtslrForms\Includes\OtslrAccountHandler;
OtslrAccountHandler::boot();

use OtslrForms\Routes\OtslrSubscriptionRoute;
$OtslrSubscriptionRoute = new OtslrSubscriptionRoute();
add_action('rest_api_init', [$OtslrSubscriptionRoute, 'boot']);

use OtslrForms\Routes\OtslrPhoneRoute;
$OtslrPhoneRoute = new OtslrPhoneRoute();
add_action('rest_api_init', [$OtslrPhoneRoute, 'boot']);

use OtslrForms\Routes\OtslrLoginRoute;
$otslrLoginRoutes = new OtslrLoginRoute();
add_action('rest_api_init', [$otslrLoginRoutes, 'boot']);

use OtslrForms\Routes\OtslrLoginPhoneRoute;
$OtslrLoginPhoneRoute = new OtslrLoginPhoneRoute();
add_action('rest_api_init', [$OtslrLoginPhoneRoute, 'boot']);

use OtslrForms\Routes\OtslrChangePasswordRoute;
$otslrChangePasswordRoute = new OtslrChangePasswordRoute();
add_action('rest_api_init', [$otslrChangePasswordRoute, 'boot']);


add_action('init', 'otslr_scripts');
function otslr_scripts() {
    $version = time();
    wp_register_script('otslr-helpers', OTSLR_FORMS_PLUGIN_URL . 'resources/assets/js/helpers.js', [], $version, true);
    wp_register_script('otslr-config', OTSLR_FORMS_PLUGIN_URL . 'resources/assets/js/config.js', [], $version, true);
    wp_register_script('otslr-state', OTSLR_FORMS_PLUGIN_URL . 'resources/assets/js/state.js', [], $version, true);
    wp_register_script('otslr-loader', OTSLR_FORMS_PLUGIN_URL . 'resources/assets/js/loader.js', [], $version, true);
    wp_register_script('otslr-login-static', OTSLR_FORMS_PLUGIN_URL . 'resources/assets/js/login-static.js', [], $version, true);
    wp_register_script('otslr-create-member-static', OTSLR_FORMS_PLUGIN_URL . 'resources/assets/js/create-member-static.js', [], $version, true);
    wp_register_script('otslr-index', OTSLR_FORMS_PLUGIN_URL . 'resources/assets/js/index.js', [], time(), true);
}

add_action('wp_enqueue_scripts', 'otslr_register_scripts', 11);
function otslr_register_scripts() {
    $version = OTSLR_FORMS_ASSETS_VERSION;
    $post_id = get_queried_object_id();

    wp_register_script('otslr-forms', OTSLR_FORMS_PLUGIN_URL . 'resources/assets/js/otslr-forms.js', [], $version, true);
    wp_enqueue_script('otslr-forms');
    wp_localize_script('otslr-forms', 'otslrForms', [
        'siteUrl' => site_url(),
        'iconsPath' => OTSLR_FORMS_PLUGIN_URL . 'resources/assets/images/icons/',
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'post_id' => $post_id,
        'postId' => $post_id,
        'restNonce' => wp_create_nonce('wp_rest'),
        'forgot_password_url' => site_url() . '/login-mepr/?action=forgot_password',
        'current_user_id' => get_current_user_id(),
        'current_user_email' => wp_get_current_user()->user_email,
        'current_user_login' => wp_get_current_user()->user_login,
    ]);
    
    wp_enqueue_script('otslr-helpers');
    wp_enqueue_script('otslr-config');
    wp_enqueue_script('otslr-state');
    wp_enqueue_script('otslr-loader');
    wp_enqueue_script('otslr-login-static');
    wp_enqueue_script('otslr-create-member-static');
    wp_enqueue_script('otslr-index');
}

/** Shortcodes */
use OtslrForms\Shortcodes\OtslrLoginShortcode;
use OtslrForms\Shortcodes\OtslrRegisterShortcode;
use OtslrForms\Shortcodes\OtslrLogoutLinkShortcode;
use OtslrForms\Shortcodes\OtslrEmailShortcode;
use OtslrForms\Shortcodes\OtslrCheckoutShortcode;
use OtslrForms\Shortcodes\OtslrPostsTableShortcode;

/** Templates */
use OtslrForms\Templates\OtslrTemplateMeta;

add_action('plugins_loaded', 'otslr_shortcodes');
function otslr_shortcodes() {
    /** Shortcodes */
    $otslrLoginShortcode = new OtslrLoginShortcode();
    $otslrRegisterShortcode = new OtslrRegisterShortcode();
    $otslrLogoutLink = new OtslrLogoutLinkShortcode();
    $OtslrEmailShortcode = new OtslrEmailShortcode();
    $OtslrCheckoutShortcode = new OtslrCheckoutShortcode();
    $OtslrPostsTableShortcode = new OtslrPostsTableShortcode();

    /** Templates */
    $OtslrTemplateMeta = new OtslrTemplateMeta();
}


add_action('wp_enqueue_scripts', 'otslr_register_styles');
function otslr_register_styles() {
    $version = OTSLR_FORMS_ASSETS_VERSION;

    wp_register_style('otslr-forms', OTSLR_FORMS_PLUGIN_URL . 'resources/assets/css/otslr-forms.css', [], $version, 'all');
    wp_enqueue_style('otslr-forms');
    wp_register_style('otslr-forms-modal', OTSLR_FORMS_PLUGIN_URL . 'resources/assets/css/otslr-forms-modal.css', [], $version, 'all');
    wp_enqueue_style('otslr-forms-modal');
    wp_enqueue_style( 'dashicons' ); 
    wp_register_style('otslr-forms-buttons', OTSLR_FORMS_PLUGIN_URL . 'resources/assets/css/otslr-forms-buttons.css', [], $version, 'all');
    wp_enqueue_style('otslr-forms-buttons');

    wp_register_style('otslr-gf', OTSLR_FORMS_PLUGIN_URL . 'resources/assets/css/otslr-gf.css', [], $version, 'all');
    wp_enqueue_style('otslr-gf');

    wp_enqueue_style( 'font-awesome-6', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', array(), '6.5.1' );
}

