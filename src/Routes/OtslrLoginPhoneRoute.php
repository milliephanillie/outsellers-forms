<?php
namespace OtslrForms\Routes;

use OtslrForms\Routes\OtslrRoutes;

class OtslrLoginPhoneRoute extends OtslrRoutes {
   
    protected $routes = [
      'login' => [
          'methods' => 'POST',
          'callback' => 'login_phone',
          'path' => '/login-phone',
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

  public function login_phone(\WP_REST_Request $request) {
      $params = $request->get_params();

      $phone = $params['phone'] ?? null;
      $first_name = $params['caregiver'] ?? null;

      if (!$phone) {
          return new \WP_Error('missing_params', 'Missing phone number', ['status' => 400]);
      }

      if (!$first_name) {
          return new \WP_Error('missing_name', 'Caregiver name is required', ['status' => 400]);
      }

      $digits_only = preg_replace('/\D+/', '', $phone);
      if (!preg_match('/^\d{10,15}$/', $digits_only)) {
          return new \WP_Error('invalid_phone', 'Invalid phone format', ['status' => 400]);
      }

      $email = 'support+' . $digits_only . '@partnerforcare.com';
      $password = substr($digits_only, -10);

      $user = get_user_by('email', $email);
      if (!$user) {
          return new \WP_Error('no_user', 'No user found for this phone number', ['status' => 404]);
      }

      $stored_first_name = get_user_meta($user->ID, 'first_name', true);
      if (!$stored_first_name || strtolower(trim($stored_first_name)) !== strtolower(trim($first_name))) {
          return new \WP_Error('name_mismatch', 'Caregiver name does not match our records', ['status' => 401]);
      }

      $signon = wp_signon([
          'user_login' => $user->user_login,
          'user_password' => $password,
          'remember' => true
      ]);

      if (is_wp_error($signon)) {
          return new \WP_Error('login_error', 'Login failed. Password may be incorrect.', ['status' => 401]);
      }

      wp_clear_auth_cookie();
      wp_set_current_user($signon->ID);
      wp_set_auth_cookie($signon->ID);

      add_action('set_logged_in_cookie', [$this, 'update_cookie']);

      return rest_ensure_response([
          'success' => true,
          'message' => 'Login successful',
          'user' => [
              'id' => $signon->ID,
              'email' => $signon->user_email,
              'username' => $signon->user_login,
          ],
          'rest_nonce' => wp_create_nonce('wp_rest'),
          'coupon_nonce' => wp_create_nonce('mepr_coupons'),
      ]);
  }


}