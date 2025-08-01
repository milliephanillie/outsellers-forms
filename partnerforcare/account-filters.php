<?php

add_action('mepr_account_nav_content', 'otslr_patient_content', 10, 2);

function otslr_patient_content($action, $attr) {
    if('patients' == $action) {
        include OTSLR_FORMS_PLUGIN . 'memberpress/otslr-templates/otslr-add-patient.php';
    }

    if('add-patient' == $action) {
    }
}

add_action('wp_enqueue_scripts', 'enqueue_account_styles');
function enqueue_account_styles() {
    global $post;

    $mepr_options = \MeprOptions::fetch();
    wp_register_style(
        'mepr-otslr-account',
        OTSLR_FORMS_PLUGIN_URL . 'memberpress/styles/account.css',
        [],
        time(), 
        'all'
    );



    if (\MeprUser::is_account_page($post)) {
        wp_enqueue_style('mepr-otslr-account');
    }
}


add_action('gform_after_submission', 'set_post_content', 10, 2);
function set_post_content($entry, $form) {
    $patient_name = rgar($entry, '3');

    if (!$patient_name) {
        return;
    }

    $data['patient'] = $patient_name;

    global $wpdb;
    $next_user_id = (int) $wpdb->get_var("
        SELECT AUTO_INCREMENT 
        FROM INFORMATION_SCHEMA.TABLES 
        WHERE TABLE_NAME = '{$wpdb->users}' 
        AND TABLE_SCHEMA = DATABASE()
    ");

    $nested_field_id = 4;
    $nested_form_id = 2;

    $search_criteria = [
        'field_filters' => [
            [
                'key' => 'gpnf_entry_parent',
                'value' => $entry['id'],
            ],
            [
                'key' => 'gpnf_entry_nested_form_field',
                'value' => $nested_field_id,
            ],
        ]
    ];

    $paging = [ 'offset' => 0, 'page_size' => 50 ];
    $child_entries = \GFAPI::get_entries($nested_form_id, $search_criteria, null, $paging);

    if (is_wp_error($child_entries)) {
        OtslrLogger::custom_write("Error fetching child entries: " . $child_entries->get_error_message());
        
        return;
    }

    foreach ($child_entries as $child_entry) {
        $data['caregivers'][] = [
            'caregiver_name'     => rgar($child_entry, 3),
            'caregiver_relation' => rgar($child_entry, 4),
            'devices'            => rgar($child_entry, 6),
            'phone'              => rgar($child_entry, 7),
        ];
    }

    if (!empty($data)) {
        OtslrLogger::custom_write("Sending child data:");
        OtslrLogger::custom_write($data);
    } else {
        OtslrLogger::custom_write("Child entry ID {$child_entry['id']} has no useful data.");
    }

    $corp_user_id = get_current_user_id();
    $corp_account_id = get_user_meta($corp_user_id, 'mpca_corporate_account_id', true);
    $ca = new MPCA_Corporate_Account($corp_account_id);

    if (!$ca || is_wp_error($ca->validate())) {
        return;
    }

    // Continue logic if needed...
}

add_filter( 'gform_field_value_patient_name', 'my_custom_population_function' );
function my_custom_population_function( $patient_name ) {
    $patient_name = '';
    $sub_account_id = $_REQUEST['account'] ?? null;

    if($sub_account_id) {
        $patient = get_user_by('id', $sub_account_id );
        $patient_name = $patient->first_name;
    }

    return $patient_name;
}
