<?php
namespace OtslrForms\Routes;

use OtslrForms\Controllers\OtslrUserSubscriptionsCtrl;
use WP_REST_Request;
use WP_Error;
use MeprUser;
use MeprSubscription;
use MeprProduct;
use MeprTransaction;
use MPCA_Corporate_Account;
use MPCA_Sync_Transactions;
use MPCA_Event;

class OtslrSubSubscriptionRoute extends OtslrRoutes {
    protected $routes = [
        'create-member' => [
            'methods' => 'POST',
            'callback' => 'create_sub_member',
            'path' => '/create-sub-member',
            'permission_callback' => '__return_true',
        ],
    ];

    public function boot() {
        $this->register_routes();

        add_action('set_logged_in_cookie', [$this, 'update_cookie']);
    }

    public function update_cookie($logged_in_cookie) {
        if (is_user_logged_in()) {
            $_COOKIE[LOGGED_IN_COOKIE] = $logged_in_cookie;
        }
    }

    public function create_sub_member(WP_REST_Request $request) {
        $params = $request->get_params();
        $corp_user_id = $params['corp_user_id'] ?? null;
        $patient_name = sanitize_text_field($params['patient_name'] ?? '');

        if (!$corp_user_id || !$patient_name) {
            return new WP_Error('missing_params', 'Missing required parameters', ['status' => 400]);
        }

        $corp_user = get_user_by('id', $corp_user_id);
        if (!$corp_user) {
            return new WP_Error('invalid_corp_user', 'Corporate user not found', ['status' => 404]);
        }

        $corp_user = new MeprUser($corp_user_id);
        $user_subscription = new OtslrUserSubscriptionsCtrl($corp_user);
        $last_sub_id = $user_subscription->get_user_last_subscription_id();
        if (!$last_sub_id) {
            return new WP_Error('no_subscription', 'Corporate user has no active subscription', ['status' => 400]);
        }

        $subscription = new MeprSubscription($last_sub_id);
        $product = new MeprProduct($subscription->product_id);
        $subscr_data = [
            'last_subscription_id' => $last_sub_id,
            'product_id' => $subscription->product_id,
            'product_name' => $product->post_title,
        ];

        $next_user_id = $this->get_next_user_id();
        $slugged_name = sanitize_title_with_dashes($patient_name);
        $sub_account_email = "support+{$corp_user_id}_{$next_user_id}_{$slugged_name}@partnerforcare.com";

        $corp_account_id = get_user_meta($corp_user_id, 'mpca_corporate_account_id', true);
        $ca = new MPCA_Corporate_Account($corp_account_id);

        if (!$ca || is_wp_error($ca->validate())) {
            return new WP_Error('account_invalid', 'Corporate account is invalid or max users exceeded', ['status' => 403]);
        }

        // Create the WordPress user
        $username = "sub_user_{$corp_user_id}_{$next_user_id}";
        $random_pass = wp_generate_password(16, true, true);

        // Create the WordPress user
        $username = "sub_user_{$corp_user_id}_{$next_user_id}";
        $random_pass = wp_generate_password(16, true, true);

        $user_data = [
            'user_login' => $username,
            'user_pass' => $random_pass,
            'user_email' => $sub_account_email,
            'first_name' => $patient_name,
            'role' => 'subscriber',
        ];

        $sub_account_user_id = wp_insert_user($user_data);

        if (is_wp_error($sub_account_user_id)) {
            return new WP_Error('user_creation_failed', $sub_account_user_id->get_error_message(), ['status' => 500]);
        }

        // Link user to corporate account
        $transaction = $ca->add_sub_account_user($sub_account_user_id);

        if (is_wp_error($transaction)) {
            return new WP_Error('transaction_failed', $transaction->get_error_message(), ['status' => 500]);
        }

        $data = [
            'status' => 'success',
            'corp_user_id' => $corp_user_id,
            'sub_account_user_id' => $sub_account_user_id,
            'transaction_id' => $transaction->id ?? null,
            'message' => 'Sub account created successfully',
            'rest_nonce' => wp_create_nonce('wp_rest'),
            'otslr_membership' => $subscr_data,
        ];

        return rest_ensure_response($data);
    }

    public function get_next_user_id() {
        global $wpdb;

        return (int) $wpdb->get_var("
            SELECT AUTO_INCREMENT 
            FROM INFORMATION_SCHEMA.TABLES 
            WHERE TABLE_NAME = '{$wpdb->users}' 
            AND TABLE_SCHEMA = DATABASE()
        ");
    }
}
