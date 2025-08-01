<?php
namespace OtslrForms\Shortcodes;

class OtslrMembersDirectoryShortcode extends OtslrShortcodes {
    protected function set_sc_settings() {
        $this->sc_settings = [
            'name' => 'otslr_members_directory', 
            'css_handle' => 'otslr-members-directory-shortcode',
            'handle' => 'otslr-members-directory-shortcode',
        ];
    }

    public function render_shortcode($atts = [], $content = null) {
        if ($this->sc_settings['handle']) {
            wp_enqueue_script($this->sc_settings['handle']);
        }

        if ($this->sc_settings['css_handle']) {
            wp_enqueue_style($this->sc_settings['css_handle']);
        }
    
        $html = '<div class="members-directory-shortcode members-directory-wrapper">';
        $members = $this->get_items();
    
        if (!empty($members)) {
            $html .= '<div class="members-directory__inner">';

            foreach ($members as $member) {
                $user_info = get_userdata($member->ID);
                $user_id = $member->ID;
                $user_email = $user_info->user_email;
                $display_name = $member->display_name;
                $profile_picture = $member->profile_picture;
                $primary_focus = get_user_meta($user_id, 'primary_focus', true);
                $affiliated_institution = get_user_meta($user_id, 'affiliated_institution', true);
                $province_or_territory = get_user_meta($user_id, 'province_or_territory', true);
    
                // Include the member template
                ob_start();
                include $members_template;
                $html .= ob_get_clean();
            }
            $html .= '</div>';
        } else {
            $html .= '<p>No members found.</p>';
        }
    
        $html .= '</div><!-- members-directory-wrapper -->';
    
        ob_start();
        echo $html;
        return ob_get_clean();
    }

    public function user_corp_accounts($user_id = null) {
        if (empty($user_id)) {
            return null;
        }
    
        global $wpdb;
    
        $sql = $wpdb->prepare(
            "SELECT * FROM {$wpdb->prefix}mepr_corporate_accounts WHERE user_id = %d",
            $user_id
        );
    
        $results = $wpdb->get_results($sql, ARRAY_A);
    
        return $results;
    }
    
    
    public function get_items() {
        $log_file = WP_CONTENT_DIR . '/otslr-logs.log';
    
        // Generate SQL query
        $sql = $this->generate_sql();
    
        global $wpdb;
        $results = $wpdb->get_results($sql, ARRAY_A);

        error_log("[RESULTS]: " . print_r($results, true) . "\n", 3, $log_file);
    
        $members = array_map(function($row) use ($log_file) {
            $user = new \WP_User($row['ID']);
            $mepr_user = new \MeprUser($row['ID']); 
    
            if ($mepr_user) {
                $active_subs = $mepr_user->active_product_subscriptions('ids', true);
                $last_subscription_id = $active_subs[0] ?? null; // Ensure it handles empty arrays gracefully!

                if(!$last_subscription_id) {
                   error_log("[User Before user loop]: " . print_r($user->data, true) . "\n", 3, $log_file);
                   error_log("[last_subscription_id]: " . print_r($last_subscription_id, true) . "\n", 3, $log_file);
                   error_log("[last_subscription_id]: " . print_r($last_subscription_id, true) . "\n", 3, $log_file);
                    return null;
                }
    
               error_log("[User Loop]: " . print_r($user->data, true) . "\n", 3, $log_file);
    
                if (class_exists('MPCA_Corporate_Account')) {
                    error_log("[MPCA_Corporate_Account]: " . print_r($corporate_accounts, true) . "\n", 3, $log_file);
                    $corporate_account_ids = get_user_meta($row['ID'], 'mpca_corporate_account_id', false);
                    $corporate_accounts = \MPCA_Corporate_Account::get_all();
                    error_log("[Corporate_Account_IDs]: " . print_r($corporate_account_ids, true) . "\n", 3, $log_file);
                    error_log("[Corporate_Accounts]: " . print_r($corporate_accounts, true) . "\n", 3, $log_file);
                    $corps = $this->user_corp_accounts($user->ID);
                    error_log("[Corps]: " . print_r($corps, true) . "\n", 3, $log_file);
    
                    if ($corps && isset($corps[0]['obj_id'])) {
                        $subscription = new \MeprSubscription($corps[0]['obj_id']);
    
                        if ($subscription && $subscription->user_id == $corps[0]['user_id']) {
                            return null; 
                        }
                    }
    
                   error_log("[Corporate Accounts]: " . print_r($corporate_accounts, true) . "\n", 3, $log_file);
    
                    if ($corporate_accounts && isset($corporate_accounts->obj_id)) {
                        $subscription = new \MeprSubscription($corporate_accounts->obj_id);
    
                        $shortcode = new OtslrCanMembershipAltShortcode(null, $subscription, null);
                        $is_sub_account = $shortcode->subscription_is_sub_account();
    
                        if (!$is_sub_account) {
                            return null; // Skip this user
                        }
                    }
                }
            }
       
            return $user;
        }, $results);
    
        $members = array_filter($members);
    
        return $members;
    }

    public function generate_sql($meta_queries = []) {
        $log_file = WP_CONTENT_DIR . '/otslr-logs.log';
    
        error_log("\n[User meta_queries]: " . print_r($meta_queries, true) . "\n", 3, $log_file);
        $sql = "SELECT 
                    u.ID as ID,
                    u.user_login,
                    u.user_email,
                    u.display_name,
                    s.status as subscription_status
                FROM 
                    wp_users u
                JOIN 
                    wp_mepr_subscriptions s ON u.ID = s.user_id
                WHERE 
                    s.status = 'active'";
    
        if (!empty($meta_queries)) {
            foreach ($meta_queries as $meta_query) {
                if (isset($meta_query['key'], $meta_query['value'], $meta_query['compare'])) {
                    $key = esc_sql($meta_query['key']);
                    $value = esc_sql($meta_query['value']);
                    $compare = strtoupper(esc_sql($meta_query['compare']));
    
                    // Handle serialized array or string values
                    $sql .= " AND EXISTS (
                                SELECT 1 
                                FROM wp_usermeta um 
                                WHERE um.user_id = u.ID 
                                  AND um.meta_key = '{$key}' 
                                  AND (
                                      -- Check if the value matches as a string
                                      um.meta_value {$compare} '{$value}'
                                      -- Check if the value matches in a serialized array
                                      OR um.meta_value LIKE '%\"" . esc_sql($value) . "\"%'
                                  )
                              )";
                }
            }
        }
    
        return $sql;
    } 
    
    function get_mpca_sub_accounts($corp_user_id) {
        global $wpdb;

        $corp_id = $wpdb->get_var( $wpdb->prepare(
            "SELECT id FROM {$wpdb->prefix}mepr_corporate_accounts WHERE user_id = %d",
            $corp_user_id
        ) );

        if (!$corp_id) {
            return [];
        }

        $sub_account_ids = $wpdb->get_col( $wpdb->prepare(
            "SELECT u.ID
            FROM {$wpdb->prefix}users u
            INNER JOIN {$wpdb->prefix}usermeta um ON um.user_id = u.ID
            WHERE um.meta_key = 'mpca_corporate_account_id'
            AND um.meta_value = %d
            ORDER BY u.user_registered DESC",
            $corp_id
        ) );

        return array_map('get_userdata', $sub_account_ids);
    }
}