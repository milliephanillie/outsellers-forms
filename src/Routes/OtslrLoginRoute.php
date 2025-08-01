<?php
namespace OtslrForms\Routes;

use OtslrForms\Routes\OtslrRoutes;

class OtslrLoginRoute extends OtslrRoutes {
    const AUTH_0_CONNECTION = 'Email-Password-v2';
    
    protected $routes = [
      'login' => [
          'methods' => 'POST',
          'callback' => 'login',
          'path' => '/login',
      ]
    ];

    public function boot() {
      $this->register_routes();

      add_action( 'set_logged_in_cookie', [$this, 'update_cookie'] );
    }

    // We can put this in OtslrRoutes
    public function update_cookie($logged_in_cookie) {
      if (is_user_logged_in()) {
          $_COOKIE[LOGGED_IN_COOKIE] = $logged_in_cookie;
      }
  }
    public function login(\WP_REST_Request $request) {
      $params = $request->get_params();

      if(!isset($params['email']) || !isset($params['password'])) {
        return new \WP_Error('missing_params', 'Missing email or password', ['status' => 400]);
      }

      $user = get_user_by('email', $params['email']); 

      $user = wp_signon([
          'user_login' => $user->user_login,
          'user_password' => $params['password'],
          'remember' => true
      ]);

      if(is_wp_error($user)) {
          return new \WP_Error('login_error', 'Invalid email or password', ['status' => 400]);
      }

      wp_clear_auth_cookie();        
      wp_set_current_user($user->ID); 
      wp_set_auth_cookie($user->ID);  

      add_action( 'set_logged_in_cookie', [$this, 'update_cookie'] );

      return rest_ensure_response([
          'success' => true,
          'message' => 'Login successful',
          'user' => $user,
          'user_id' => $user->ID,
          'user_email' => $user->user_email,
          'rest_nonce' => wp_create_nonce('wp_rest') , 
          'coupon_nonce' => wp_create_nonce('mepr_coupons'),
      ]);
    }

    public function create_user_in_auth_zero( $user_email, $password ) {
      $request_body = array(
          "email" => $user_email,
          "password" => $password,
          "connection" => AUTH_0_CONNECTION,
      );
      $request_arguments = array(
          'request_body' => json_encode( $request_body ),
      );

      return apply_filters( 'mo_caw_execute_external_api', MO_CREATE_USER_API, 'post', $request_arguments );
  }
}