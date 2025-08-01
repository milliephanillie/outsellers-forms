<?php
namespace OtslrForms\Routes;

use OtslrForms\Controllers\OtslrSubscriptionsCtrl;
use OtslrForms\Controllers\OtslrUserSubscriptionsCtrl;
use OtslrForms\Includes\OtslrAuth0;

class OtslrPhoneRoute extends OtslrRoutes {
    const DUMMY_EMAIL = '@partnerforcare.com';

    const DEFAULT_INCLUDE_AUTH0 = false;

    const USER_ID_PREFIX = 'wp|';

    const MEMBERS = '/wp-json/mp/v1/members';

    const FREE_SUBSCRIPTION_POST_TITLE = 'Free Subscription';


    protected $routes = [
        'create-member' => [
            'methods' => 'POST',
            'callback' => 'create_member_with_phone',
            'path' => '/create-member-phone',
            'permission_callback' => '__return_true',
        ],
        'update-user' => [
            'methods' => 'POST',
            'callback' => 'update_user',
            'path' => '/update-user',
            'permission_callback' => '__return_true'
        ],
        'update-subscription' => [
            'methods' => 'POST',
            'callback' => 'update_subscription',
            'path' => '/update-subscription',
            'permission_callback' => '__return_true'
        ],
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

    public function get_free_membership() {
        $post_title = self::FREE_SUBSCRIPTION_POST_TITLE;

        $membership = new \WP_Query([
            'post_type' => 'memberpressproduct',
            'posts_per_page' => 1,
            'title' => $post_title
        ]);

        return $membership->posts[0]->ID ?? null;
    }


    public function create_member_with_phone(\WP_REST_Request $request) {
        $params = $request->get_params();
        $post_id = $params['post_id'] ?? null;
        $with_password = $params['with_password'] ?? false;
        $do_login = $params['do_login'] ?? true;
        $send_password_reset = $params['send_password_reset'] ?? true;
        $data = $params['data'] ?? null;
        $use_phone_pass = null;
        $phone = null;
        $user_meta = null;
        $first_name = $params['first_name'] ?? 'support';
        

        
        if($data) {
            $use_phone_pass = $data['use_phone_pass'] ?? null;
            $phone = $data['phone'] ?? null;

            if (!preg_match('/^\d{10,15}$/', $phone)) {
                return new \WP_Error('invalid_phone', 'Invalid phone format', ['status' => 400]);
            }

            $user_name = $first_name.$phone;

            if ( $use_phone_pass && empty( $phone ) ) {
                return new \WP_Error('missing_phone', 'Phone number is required when using phone as password.', ['status' => 400]);
            }

            $user_meta = $data['otslr_user_meta'] ?? null;
            $email = 'support+'.$phone.self::DUMMY_EMAIL; 
        }

        //lets make sure we have a phone if the use_phone_pass is true, delelet this comment after

        $user = get_user_by('email', $email);
        $subscr_data = [];
            
        if($user) {
            $user = new \MeprUser($user->ID);
            $user_subscription = new OtslrUserSubscriptionsCtrl($user);
            $subscr_data['last_subscripton_id'] = $user_subscription->get_user_last_subscription_id();
            $subscription = new \MeprSubscription($subscr_data['last_subscripton_id']);
            $product = new \MeprProduct($subscription->product_id);

            $subscr_data['product_title'] = $product->post_title;
            $subscr_data['price'] = $product->price;
        }

        if(!$post_id || 'memberpressproduct' === get_post_type($post_id)) {
            $membership_id = $this->get_free_membership();
        }


        $api_key = get_option('mpdt_api_key', '');

        if(!$api_key) {
            return new \WP_Error('api_key_missing', 'API key is missing', ['status' => 400]);
        }

        $url = $this->get_site_url() . self::MEMBERS;

        //lets refactor the following to account for phone password
        $maybe_password = wp_generate_password(12, true, true);
        if ($use_phone_pass && $phone) {
            $digits_only = preg_replace('/\D+/', '', $phone); // Strip non-digits
            $password = substr($digits_only, -10); // Use last 10 digits as password
        } else {
            $password = $params['password'] ?? $maybe_password;
        }


        $response = wp_remote_post($url, [
            'body' => json_encode([
                'email' => $email,
                'username' => $email,
                'first_name' => $first_name,
                'last_name' => '',
                'send_welcome_email' => false,
                'password' => $password,
                'transaction' => [
                    'membership' => $membership_id,
                    'amount' => '0.00',
                    'total' => '0.00',
                    'tax_amount' => '0.00',
                    'tax_rate' => '0.000',  
                    'trans_num'   => 'mp-txn-' . uniqid(),
                    'status'      => 'complete',
                    'gateway'     => 'free',
                    'created_at'  => gmdate( 'c' ),
                    'expires_at'  => '0000-00-00 00:00:00'
                ]
            ]),
            'headers' => [
                'Content-Type' => 'application/json',
                'MEMBERPRESS-API-KEY' => $api_key,
            ]
        ]);

        if(is_wp_error($response)) {
            return new \WP_Error('api_error', $response->get_error_message(), ['status' => 500]);
        }

        $response_body = json_decode(wp_remote_retrieve_body($response), true);

        if($response_body && array_key_exists('code', $response_body) && 'mp_db_create_error' === $response_body['code']) {            
            return rest_ensure_response([
                'code' => 'member_exists',
                'message' => 'Error creating member. You may have already subscribed.',
                'rest_nonce' => wp_create_nonce('wp_rest'),
                'coupon_nonce' => wp_create_nonce('mepr_coupons'),
                'user_id' => $user && $user->ID ? $user->ID : null,
                'otslr_membership' => $subscr_data
            ]);
        }


        if($response_body && array_key_exists('id', $response_body)) {
            $user = new \MeprUser($response_body['id']);
            $wp_user = get_user_by('email', $email);

            if ($user_meta && $wp_user && is_array($user_meta)) {
                foreach ($user_meta as $key => $value) {
                    update_user_meta($wp_user->ID, $key, $value);
                }
            }

            if(!current_user_can('manage_options')) {
                if($user->ID) {
                    wp_set_current_user($user->ID);
                    wp_set_auth_cookie($user->ID);
    
                    if($do_login) {
                        do_action('wp_login', $email, $wp_user);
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

        $data = [
            'status' => 'success',
            'user_id' => $user->ID,
            'with_password' => $with_password,
            'message' => 'Member created successfully',
            'redirect' => $params['redirect_url'] ?? '',
            'rest_nonce' => wp_create_nonce('wp_rest'),
            'coupon_nonce' => wp_create_nonce('mepr_coupons'),
            'data' => $response_body,
            'otslr_membership' => [
                $subscr_data
            ],
        ];

        return rest_ensure_response($data);
    }


    public function update_user(\WP_REST_Request $request) {
        $params = $request->get_params();
        $user_id = $params['user_id'] ?? get_current_user_id();
        $first_name = $params['first_name'] ?? '';
        $last_name = $params['last_name'] ?? '';
        $email = $params['email'] ?? null;

        if(!$user_id) {
            return new \WP_Error('missing_user_id', 'User ID is missing', ['status' => 400]);
        }

        if(null !== $first_name) {
            $updated_first_name = wp_update_user([
                'ID' => $user_id,
                'first_name' => $first_name
            ]);
        }

        if(null !== $last_name) {
            $updated_last_name = wp_update_user([
                'ID' => $user_id,
                'last_name' => $last_name
            ]);
        }

        if(null === $email || false === filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return new \WP_Error('invalid_email', 'Invalid email address', ['status' => 400]);
        }

        $updated_email = wp_update_user([
            'ID' => $user_id,
            'user_email' => $email
        ]);

        $data = [
            "success" => true,
            "message" => "User updated successfully",
            "user_id" => $user_id,
            "data" => [
                "user_id" => $user_id,
                "first_name" => $params['first_name'] ?? $updated_first_name,
                "last_name" => $params['last_name'] ?? $updated_last_name,
                "email" => $params['email'] ?? $updated_email,
            ]
        ];

        return new \WP_REST_Response($data);
    }


    public function update_subscription(\WP_REST_Request $request) {
        $params = $request->get_params();
        $user_email = $params['user_email'] ?? null;
        $user_id = $params['user_id'] ?? null;
        $subscription_id = $params['subscription_id'] ?? null;
        $membership_id = $params['membership_id'] ?? null;
        $status = $params['status'] ?? null;
    
        $api_key = get_option('mpdt_api_key', '');

        if(!$params['user_id'] && $user_email)  {
            $user = get_user_by('email', $user_email);
            $user_id = $user->ID;
        }
    
        if (!$user_id || !$subscription_id || !$membership_id || !$status) {
            return rest_ensure_response(['error' => 'Missing required parameters'], 400);
        }
    
        $subscription = new \MeprSubscription($subscription_id);
        $created_at = $subscription->created_at;
        $subscr_id = $subscription->subscr_id;
    
        $mp_endpoint = 'wp-json/mp/v1/subscriptions/' . $subscription_id;
        $url = trailingslashit($this->get_site_url()) . $mp_endpoint;
    
        $data = [
            'subscr_id' => $subscr_id,
            'member' => $user_id,
            'membership' => $membership_id,
            'status' => $status,
            'created_at' => $created_at
        ];
    
        $request_args = [
            'body' => wp_json_encode($data),
            'headers' => [
                'Content-Type' => 'application/json',
                'MEMBERPRESS-API-KEY' => $api_key,
            ]
        ];
    
        $response = wp_remote_post($url, $request_args);
    
        if (is_wp_error($response)) {
            return rest_ensure_response(['error' => 'Request failed', 'details' => $response->get_error_message()], 500);
        }
    
        $response_body = wp_remote_retrieve_body($response);
        $decoded_response = json_decode($response_body, true);

        $response = [
            'success' => true,
            'message' => 'Your membership has been updated. Please wait while the page reloads.',
            'mp' => $decoded_response
        ];
    
        return rest_ensure_response($response);
    }
}