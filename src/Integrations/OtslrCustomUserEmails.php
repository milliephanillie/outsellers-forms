<?php
namespace OtslrForms\Integrations;


class OtslrCustomUserEmails {
    public function __construct() {
        // Hook into user registration
        add_action('user_register', [$this, 'send_memberpress_email'], 10, 1);

        // Disable default WordPress welcome email
        add_filter('wp_new_user_notification_email', '__return_false');
        add_filter('allow_password_reset', [$this, 'allow_password_reset'], 9999999999999, 2);

                // Allow password resets (default: true)
        add_filter('allow_password_reset', function($allow, $user) {
            return true; // Always allow password resets
        }, PHP_INT_MAX, 2);

        // Notify moderator of a comment awaiting approval (default: true)
        add_filter('notify_moderator', function($notify) {
            return true; // Default behavior, notify moderator
        }, PHP_INT_MAX);

        // Send password change notification to user (default: true)
        add_filter('send_password_change_email', function($send) {
            return true; // Default behavior, notify user of password change
        }, PHP_INT_MAX);

        // Send email address change notification to user (default: true)
        add_filter('send_email_change_email', function($send) {
            return true; // Default behavior, notify user of email change
        }, PHP_INT_MAX);

        // Send new user notification to admin (default: true)
        add_filter('send_new_user_notification_to_admin', function($send) {
            return true; // Default behavior, notify admin of new user registration
        }, PHP_INT_MAX);

        // Send password change notification to admin (default: true)
        add_filter('password_change_notification', function($send) {
            return true; // Default behavior, notify admin of password change
        }, PHP_INT_MAX);

        // Send email for automatic WordPress core updates (default: true)
        add_filter('auto_core_update_send_email', function($send, $type, $core_update, $result) {
            return true; // Default behavior, send core update email
        }, PHP_INT_MAX, 4);

        // Send email for automatic plugin updates (default: true)
        add_filter('auto_plugin_update_send_email', function($send, $type, $plugin_update, $result) {
            return true; // Default behavior, send plugin update email
        }, PHP_INT_MAX, 4);

        // Send email for automatic theme updates (default: true)
        add_filter('auto_theme_update_send_email', function($send, $type, $theme_update, $result) {
            return true; // Default behavior, send theme update email
        }, PHP_INT_MAX, 4);

    }

    public function allow_password_reset($allow, $user) {
        // Always allow password reset
        return true;
    }

    public function send_memberpress_email($user_id) {
        // Load MemberPress options
        $mepr_options = \MeprOptions::fetch();

        // Load user and create a new transaction
        $member = new \MeprUser($user_id);
        $transaction = new \MeprTransaction();

        // Set transaction data for welcome email
        $transaction->user_id = $user_id;
        $transaction->total = 0; // Set to 0 for free memberships or adjust as necessary
        $transaction->send_welcome = true;

        try {
            // Send the MemberPress-specific welcome email
            \MeprUtils::send_signup_notices($transaction);

            // Optionally log success
            error_log("MemberPress welcome email sent successfully to User ID: {$user_id}");
        } catch (\Exception $e) {
            // Log any errors
            error_log("Error sending MemberPress welcome email to User ID: {$user_id} - {$e->getMessage()}");
        }
    }
}