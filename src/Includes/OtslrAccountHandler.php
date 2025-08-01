<?php
namespace OtslrForms\Includes;

use OtslrForms\Includes\OtslrLogger;

class OtslrAccountHandler {
    public static function boot() {
        add_action('mepr_account_nav_content', [self::class, 'render_patient_content'], 10, 2);
        add_action('wp_enqueue_scripts', [self::class, 'enqueue_styles']);
        add_action('gform_after_submission_1', [self::class, 'add_sub_account_from_entry'], 10, 2);
        add_filter( 'gform_field_value_patient_name', [self::class, 'prepopulate_patient_name'] );
    }

    public static function render_patient_content($action, $attr) {
        if ($action === 'patients') {
            include OTSLR_FORMS_PLUGIN . 'partnerforcare/otslr-templates/all-patients.php';
        }

        if ($action === 'add-patient') {
            include OTSLR_FORMS_PLUGIN . 'partnerforcare/otslr-templates/add-patient.php';
        }

        if ($action === 'edit-patient') {
            include OTSLR_FORMS_PLUGIN . 'partnerforcare/otslr-templates/edit-patient.php';
        }
    }

    public static function enqueue_styles() {
        $queried_object = get_queried_object();

        wp_register_style(
            'mepr-otslr-account',
            OTSLR_FORMS_PLUGIN_URL . 'partnerforcare/styles/account.css',
            [],
            time(),
            'all'
        );

        if (is_a($queried_object, 'WP_Post') && \MeprUser::is_account_page($queried_object)) {
            wp_enqueue_style('mepr-otslr-account');
        }
    }

    public static function add_sub_account_from_entry($entry, $form) {
        $patient_name = rgar($entry, '1');
        if (!$patient_name) return;

        $corp_user_id = get_current_user_id();
        $ca = new \MPCA_Corporate_Account($corp_user_id);

        if (!$ca || is_wp_error($ca->validate())) {
            OtslrLogger::custom_write("current user id");
            OtslrLogger::custom_write($corp_user_id);
            OtslrLogger::custom_write("in the errorz");
            OtslrLogger::custom_write($corp_account_id);
            OtslrLogger::custom_write($ca);
            OtslrLogger::custom_write($ca->validate());
            return;
        }

        global $wpdb;
        $next_user_id = (int) $wpdb->get_var("
            SELECT AUTO_INCREMENT 
            FROM INFORMATION_SCHEMA.TABLES 
            WHERE TABLE_NAME = '{$wpdb->users}' 
            AND TABLE_SCHEMA = DATABASE()
        ");

        // Get nested caregivers
        $nested_field_id = 4;
        $nested_form_id = 2;
        $search_criteria = [
            'field_filters' => [
                ['key' => 'gpnf_entry_parent', 'value' => $entry['id']],
                ['key' => 'gpnf_entry_nested_form_field', 'value' => $nested_field_id],
            ]
        ];

        $child_entries = \GFAPI::get_entries($nested_form_id, $search_criteria);
        if (is_wp_error($child_entries)) {
            OtslrLogger::custom_write("Error fetching child entries: " . $child_entries->get_error_message());
            return;
        }

        $caregivers = [];

        foreach ($child_entries as $child_entry) {
            $caregiver_data = [
                'caregiver_name'     => rgar($child_entry, 3),
                'caregiver_relation' => rgar($child_entry, 4),
                'devices'            => rgar($child_entry, 6),
                'phone'              => rgar($child_entry, 7),
            ];
            if (!empty(array_filter($caregiver_data))) {
                $caregivers[] = $caregiver_data;
            }
        }

        if (empty($caregivers)) {
            OtslrLogger::custom_write("No valid caregiver entries found.");
            return;
        }

        $slugged_name = sanitize_title($patient_name);
        $sub_account_email = "support+{$corp_user_id}_{$next_user_id}_{$slugged_name}@partnerforcare.com";
        $username = "sub_user_{$corp_user_id}_{$next_user_id}";
        $random_pass = wp_generate_password(16, true, true);

        $user_data = [
            'user_login' => $username,
            'user_pass'  => $random_pass,
            'user_email' => $sub_account_email,
            'first_name' => $patient_name,
            'role'       => 'subscriber',
        ];

        $sub_account_user_id = wp_insert_user($user_data);

        if (is_wp_error($sub_account_user_id)) {
            OtslrLogger::custom_write("User creation failed: " . $sub_account_user_id->get_error_message());
            return;
        }

        // Save caregivers meta
        add_user_meta($sub_account_user_id, 'caregivers', $caregivers, true);

        // Add sub account to corporate account
        $transaction = $ca->add_sub_account_user($sub_account_user_id);

        if (is_wp_error($transaction)) {
            OtslrLogger::custom_write("Sub-account transaction failed: " . $transaction->get_error_message());
        } else {
            OtslrLogger::custom_write([
                'status' => 'success',
                'sub_account_user_id' => $sub_account_user_id,
                'transaction_id' => $transaction->id ?? null,
                'caregivers' => $caregivers,
            ]);
        }
    }

    public static function prepopulate_patient_name( $patient_name ) {
        $patient_name = '';
        $sub_account_id = $_REQUEST['account'] ?? null;

        if($sub_account_id) {
            $patient = get_user_by('id', $sub_account_id );
            $patient_name = $patient->first_name;
        }

        return $patient_name;
    }
}
