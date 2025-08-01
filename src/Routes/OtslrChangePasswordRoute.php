<?php
namespace OtslrForms\Routes;

class OtslrChangePasswordRoute extends OtslrRoutes {
    const LOGFILE = 'Otslrauth0.log';
    const USER_ID_PREFIX = 'wp|';

    const AUTH_0_CONNECTION = 'Email-Password-v2';

    const CLIENT_ID = 'NXQ5r3MXV6ho1X5pXlhYqFwCXyboyv5R';

    const CLIENT_SECRET = '6_mW8AawnKIh5tIsSSJV61_nIVYR-u6u5LcApOHQf_3FNEfwwelYbHJ_8ub6nORT';

   
    const CUSTOM_DOMAIN = 'https://login.philiparudy.com';


    const AUDIENCE = 'https://dev-ugdcx23zwg6v2c2p.us.auth0.com/api/v2/';

    const CHANGE_PWD_ENDPOINT = '/dbconnections/change_password';

    private $auth0_management_api_token = null;

    protected $routes = [
      'change-password' => [
          'methods' => 'POST',
          'callback' => 'change_password',
          'path' => '/change-password',
      ],
      'change-password-in-auth0' => [
          'methods' => 'POST',
          'callback' => 'change_password_in_auth0_rest',
          'path' => '/change-password-in-auth0-rest',
      ]
    ];
  

    public function boot() {
        $this->register_routes();

        add_action( 'set_logged_in_cookie', [$this, 'update_cookie'] );
    }

    public function update_cookie($logged_in_cookie) {
      if (is_user_logged_in()) {
          $_COOKIE[LOGGED_IN_COOKIE] = $logged_in_cookie;
      }
    }

    public function change_password(\WP_REST_Request $request) {
      $params = $request->get_params();
      $do_check_current_password = false;
      $register_user = $params['register_user'] ?? null;
      $user = null;

      if(!isset($params['user_id']) && !isset($params['email'])) {
        return new \WP_Error('missing_params', 'Missing User ID or email.', ['status' => 400]);
      }

      if(true === $do_check_current_password && !isset($params['current_password'])) {
        return new \WP_Error('missing_params', 'Missing password.', ['status' => 400]);
      }

      if(!isset($params['new_password'])) {
        return new \WP_Error('missing_params', 'Missing new password.', ['status' => 400]);
      }

      if(strlen($params['new_password']) < 8) {
        return new \WP_Error('password_too_short', 'Password must be at least 8 characters long.', ['status' => 400]);
      }


      if(isset($params['email'])) {
        $user = get_user_by('email', $params['email']);   
      } elseif(null === $register_user) {
        $user = get_user_by('ID', $params['user_id']);
      }
      

      if(!$user && null === $register_user) {
        return new \WP_Error('user_not_found', 'User not found', ['status' => 400]);
      }

      if(!$user && $register_user) {
            $maybe_password = wp_generate_password(12, true, true);
            $password = $params['new_password'] ?? $maybe_password;

            $userdata = [
                'user_login' => $username,
                'user_pass' => $password,
                'user_email' => $params['email'],
                'role' => 'subscriber', // Adjust as necessary for your application
                'user_registered' => current_time('mysql'),
            ];
        
            $user_id = wp_insert_user($userdata);

            if(!$user_id) {
                return new \WP_Error('api_error', 'Failed to create user.', ['status' => 500]);
            }

            $wp_user = get_user_by('email', $params['email']);

            if(!current_user_can('manage_options')) {
                if($user->ID) {
                    wp_set_current_user($user->ID);
                    wp_set_auth_cookie($user->ID);

                    if($do_login) {
                        do_action('wp_login', $params['email'], $wp_user);
                    }
                    
                    $user_login = $wp_user->user_login;
                    
                    if(false === $with_password) {
                        $user->send_password_notification('welcome');
                    } elseif(true === $send_password_reset) {
                        $user->send_password_notification('reset');
                    }
                }
            }  
      }


      if(true === $do_check_current_password && !wp_check_password($params['current_password'], $user->data->user_pass, $user->ID)) {
        return new \WP_Error('invalid_password', 'Invalid password', ['status' => 400]);
      }

      wp_set_password($params['new_password'], $user->ID);

     // $otslrAuth0 = new \OtslrForms\Includes\OtslrAuth0();
     // $decoded_response = $otslrAuth0->change_password_in_auth0($user->user_email, $params['new_password']);

      error_log(print_r($decoded_response, true), 3, WP_CONTENT_DIR . '/Otslrauth0.log');

      wp_clear_auth_cookie();        
      wp_set_current_user($user->ID); 
      wp_set_auth_cookie($user->ID);  

      return rest_ensure_response([
        'success' => true,
        'message' => 'Password changed successfully',
        'rest_nonce' => wp_create_nonce('wp_rest'),
        'user_id' => $user->ID,
        'user_email' => $user->user_email,
        'email' => $params['email'],
        'new_password' => $params['new_password'],
        'coupon_nonce' => wp_create_nonce('mepr_coupons'),
        //'auth0_response' => $decoded_response
      ]);
    }

}