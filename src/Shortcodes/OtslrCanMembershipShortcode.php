<?php
namespace OtslrForms\Shortcodes;

class OtslrCanMembershipShortcode extends OtslrShortcodes {
    const SHORTCODE_NAME = 'Membership';
    const NO_ACTIVE_TITLE = 'No active membership';

    /**
     * 
     * Mepr objects
     */
    private $product = null;
    private $subscription = null;
    private $transaction = null;
    private $user = null;

    /**
     * 
     * 
     * Scenarios
     */
    private static $canceled_but_active_str = 'canceled-but-active';
    private static $canceled_and_expired_str = 'canceled-and-expired';
    private static $active_str = 'active';
    private static $lapsed_str = 'lapsed';
    private static $expired_str = 'expired';
    private static $suspended_str = 'suspended';
    private static $no_subscription_str = 'no-subscription';
    // MemberPress spells "cancelled" two different ways within their plugin (with 'l' and with 'll' at the end of the word)
    private static $mp_canceled_str = 'cancelled';

    private $scenario;

    protected function set_sc_settings() {
        $this->sc_settings = [
            'name' => 'otslr_can_current_membership', 
            'css_handle' => 'otslr-can-membership-shortcode',
            'handle' => 'otslr-membership-shared',
            'capability' => 'edit_user',
            'permission_callback' => 'is_user_logged_in',
        ];
    }

    public function __construct(\MeprProduct $product = null, \MeprSubscription $subscription, \MeprTransaction $transaction = null) {
        parent::__construct(); 

        $this->product = $product ? $product : $this->subscription_product();
        $this->subscription = $subscription ?? null;
        $this->transaction = $transaction ? $transaction : $this->subscription_latest_txn();
        $this->user = new \MeprUser(get_current_user_id());
    }

    public function render_shortcode($atts, $content = null) {
        if($this->sc_settings['handle']) {
            if (!wp_script_is($this->sc_settings['handle'], 'enqueued')) {
                wp_enqueue_script($this->sc_settings['handle']);
            }
        }

        if($this->sc_settings['css_handle']) {
            wp_enqueue_style($this->sc_settings['css_handle']);
        }

        if(!$this->user->ID) {
            return '<p>You must be logged in to view this content</p>';
        }

        /**
         * Variables are used in the template file
         * 
         * 
         
         */
        $user_id = $this->user->ID;
        $subscription = $this->subscription;
        $subscription_group = $this->subscription_product()->group();
        $subscription_group_id = $subscription_group ? $subscription_group->ID : null;
        $prd = $this->product;
        $is_sub_account = $this->subscription_is_sub_account();
        
        ob_start();
        include OTSLR_FORMS_PLUGIN . 'templates/otslr-can-current-membership-shortcode.php';
        return ob_get_clean();
    }

    public function get_scenario() {
        $status = $this->subscripiton_status();
        $txn = $this->subscription_latest_txn();
        $latest_txn_failed = $this->subscription_latest_txn_failed();
        $is_expired = $this->subscription_is_expired();
        $in_grace_period = $this->subscription_in_grace_period();
        $scenario = '';

        if (!$in_grace_period && $is_expired) {
            $scenario = self::$expired_str;
        }
        
        if (self::$active_str === $status && !$latest_txn_failed && !$is_expired) {
            $scenario = self::$active_str;
        }
        
        if (self::$mp_canceled_str === $status && !$is_expired) {
            $scenario = self::$canceled_but_active_str;
        }
        
        if (self::$mp_canceled_str === $status && $is_expired) {
            $scenario = self::$canceled_and_expired_str;
        }
        
        if (self::$active_str === $status && !$in_grace_period && $latest_txn_failed) {
            $scenario = self::$lapsed_str;
        }
        
        if (!$txn && !$in_grace_period) {
            $scenario = self::$lapsed_str;
        }
        
        if (self::$suspended_str === $status) {
            $scenario = self::$suspended_str;
        }
        
        if (!$this->subscription->id) {
            $scenario = self::$no_subscription_str;
        }
        
        return $scenario;
    }

    /**
     * 
     * Printing functions
     * 
     * 
     * 
     */

     public function print_status_tag() {
        $scenario = $this->get_scenario();

        if (strpos($scenario, 'canceled') !== false) {
            $string = 'Canceled';
        } elseif (self::$active_str === $scenario) {
            $string = 'Active';
        } elseif (self::$lapsed_str == $scenario) {
            $string = 'Lapsed';
        } elseif (self::$suspended_str === $scenario) {
            $string = 'Paused';
        } elseif (self::$no_subscription_str === $scenario) {
            $string = 'No Subscriptions';
        } elseif (self::$expired_str === $scenario) {
            $string = 'Expired';
        } else {
            $string = '';
        }
    
        return sprintf('<span class="status-tag %s">%s</span>', $scenario, $string);
    }

    public function print_membership_string() {
        $scenario = $this->get_scenario();
        $price = number_format((float)$this->subscription_price(), 2, '.', ',');
        $next_billing_at = $this->subscription_next_billing_at() ?? '';
        $expires_at = $this->subscription_expires_at() ? \MeprAppHelper::format_date($this->subscription_expires_at()) : '';

        switch ($scenario) {
            case self::$active_str:
                if(!$next_billing_at) {
                    $string = sprintf('<p>Your membership is active</p>');
                    break;
                }

                $string = sprintf('<p>Your next bill is for <strong>$%s</strong> on <strong>%s</strong></p>', $price, $next_billing_at);
                break;
            case self::$canceled_but_active_str:
                $string = sprintf('<p>Your membership has been canceled but is still active until <strong>%s</strong></p>', $expires_at);
                break;
            case self::$canceled_and_expired_str:
                $string = sprintf('<p>Your membership has been canceled and expired on <strong>%s</strong></p>', $expires_at);
                break;
            case self::$lapsed_str:
                $string = sprintf('<p>There may have been a problem with your latest payment. Please check with your bank or update your card. If you have any further problems, pleae contact support.</p>');
                break;
            case self::$expired_str:
                $string = sprintf('<p>Your membership has expired on <strong>%s</strong></p>', $expires_at);
                break;
            default:
                $string = '';
                break;
        }        
       
        return $string;
    }

    public function print_resume_button($expired) {
        //very quick fix for now.... ugggh need to not do this but have to right now;
        return '';

        $id = $expired ? 'otslr-resume-membership-with-transaction' : 'otslr-resume-membership';
        
        if('otslr-resume-membership-with-transaction' === $id) {
            return sprintf(
            '<a id="'.$id.'" href="#" class="otslr-positive-action">
                <span class="loader--inner-element"></span>
                Resume Membership
            </a>');
        }

        return sprintf(
        '<a id="'.$id.'" href="#" class="otslr-positive-action">
            <span class="loader--inner-element"></span>
            Resume Membership
        </a>');
    }

    public function print_renewel_button() {
        $renewal_link = $this->user->renewal_link($this->transaction->id);

        if(!$renewal_link) {
            return '';
        }

        return sprintf(
        '<a id="otslr-renew-subscription" href="'.$renewal_link.'" class="loader-default--primary loader-default">
            <span class="loader--inner-element"></span>
            Renew Membership
        </a>');
    }

    public function print_card_plan_buttons() {
        $scenario = $this->get_scenario();
        $pm = $this->subscription_pm();
        $prd = $this->product;
        $url = $this->get_update_card_url();

        $html = '';

        if($pm && ('active' === $scenario || 'lapsed' === $scenario)) {
            $html .= sprintf('
            <a id="otslr-update-card" href="%s" class="card-plan loader-default--primary loader-default">
                <span class="loader--inner-element"></span>
                Update Card
            </a>', $url);
        }
                    
        if($prd->group()) {
            $html .= sprintf('
            <a id="otslr-change-plan-button"  href="#" class="card-plan loader-default--primary loader-default">
                <span class="loader--inner-element"></span>
                Change Plan
            </a>');
        }
        
        return $html;
    }

    public function print_join_button() {
        $url = site_url('/join');

        return sprintf(
        '<a href="%s" class="join loader-default--primary loader-default">
            Join
        </a>', $url);
    }

    public function print_cancellation_button() {
        return sprintf(
        '<a id="otslr-cancel-subscription" href="#" class="otslr-negative-action">
            <span class="loader--inner-element"></span>
            Cancel Membership
        </a>');
    }

    public function print_actions() {
        $scenario = $this->get_scenario();

        $html_group_cancel_renew = '';
        $html_group_card_plan = '<div class="current-membership--action-group card-plan">';
        if($this->subscription->id) {
            $html_group_cancel_renew = '<div class="current-membership--action-group cancel-renew">';
            if (self::$active_str === $scenario) {
                $html_group_card_plan .= $this->print_card_plan_buttons();
                $html_group_cancel_renew .= $this->print_cancellation_button();
            }
            
            if (self::$canceled_but_active_str === $scenario || self::$canceled_and_expired_str === $scenario) {
                $html_group_card_plan .= $this->print_card_plan_buttons();

                $expired_class = self::$canceled_but_active_str === $scenario ? false : true;

                $renewal_or_resume = $this->print_renewel_button();
                if('' === $renewal_or_resume) {
                    $renewal_or_resume = $this->print_resume_button($expired_class);
                }

                $html_group_card_plan .= $renewal_or_resume;
            }
            
            if (self::$expired_str === $scenario) {
                $html_group_card_plan .= $this->print_card_plan_buttons();

                $renewal_or_resume = $this->print_renewel_button();
                if('' === $renewal_or_resume) {
                    $renewal_or_resume = $this->print_resume_button(true);
                }

                $html_group_card_plan .= $renewal_or_resume;
                
            }
            
            if (self::$lapsed_str === $scenario || self::$suspended_str === $scenario) {
                $html_group_card_plan .= $this->print_card_plan_buttons();
                $html_group_cancel_renew .= '';
            }
            

            $html_group_cancel_renew .= "</div>";
        } else {
            $html_group_card_plan .= $this->print_join_button();
        }

        $html_group_card_plan .= "</div>";

        $html = $html_group_card_plan . $html_group_cancel_renew;

        return $html;
    }

    public function subscription_is_sub_account() {
        if(class_exists('MPCA_Corporate_Account')) {
            $user_id = get_current_user_id();

            $corporate_account_ids = get_user_meta($user_id, 'mpca_corporate_account_id', false);
            $corporate_account = \MPCA_Corporate_Account::get_one($corporate_account_ids[0]);
        
            if ($corporate_account && isset($corporate_account->obj_id)) {
                $subcription = new \MeprSubscription($corporate_account->obj_id);
                $sub_user_id = $subscription->user_id;

                if($sub_user_id !== $user_id) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * 
     * Getters (wrappers for memberpress for testing purposes)
     */

    public function subscription_pm() {
        return $this->subscription ? $this->subscription->payment_method() : null;
    }

    public function subscription_expires_at() {
        return $this->subscription ? $this->subscription->expires_at : null;
    }

    public function subscription_next_billing_at() {
        if($this->subscription) {
            $next_billing_at = $this->subscription->next_billing_at;
        }

        return $this->subscription && $next_billing_at ? \MeprAppHelper::format_date($next_billing_at) : null;
    }

    public function subscription_level() {
        $level = get_the_terms($this->subscription_product()->ID, 'membership-levels');

        if(isset($level[0])) {
            return $level[0]->name;
        }

        return '';
    }

    public function subscription_interval() {
        $product_id = $this->subscription_product()->ID;

        if($this->subscription_is_sub_account()) {
            return '';
        }
    
        if ($product_id) {
            $product_period = (int) get_post_meta($product_id, '_mepr_product_period', true);
            $product_period_type = get_post_meta($product_id, '_mepr_product_period_type', true);
    
            if ('months' === $product_period_type && 0 === $product_period % 12) {
                $years = $product_period / 12;
    
                if (1 == $years) {
                    return 'per year';
                } else {
                    return "every {$years} years";
                }
            } else {
                if (1 == $product_period) {
                    $singular_period_type = rtrim($product_period_type, 's');

                    return "per {$singular_period_type}";
                } else {
                    return "per {$product_period} {$product_period_type}";
                }
            }
        }
    
        return ''; 
    }

    public function subscription_price_string($decimal = 2) {
        $currency_string = '$';

        if($this->subscription_is_sub_account()) {
            return "<span class='otslr-free-account'>Free</span>";
        }

        $price = number_format((float)$this->subscription_price(), $decimal, '.', ',');

        if($price) {
            return $currency_string . $price;
        }

        return '';
    }

    public function subscription_price() {
        return $this->subscription ? $this->subscription->price : null;
    }

    public function subscripiton_status() {
        return $this->subscription ? $this->subscription->status : null;
    }

    public function subscription_is_expired() {
        return $this->subscription ? $this->subscription->is_expired() : null;
    }

    public function subscription_in_grace_period() {
        return $this->subscription ? $this->subscription->in_grace_period() : null;
    }

    public function subscription_product() {
        return $this->subscription ? $this->subscription->product() : null;
    }

    public function subscription_latest_txn_failed() {
        return $this->subscription ? $this->subscription->latest_txn_failed() : null;
    }

    public function subscription_latest_txn() {
        return $this->subscription && $this->subscription->latest_txn() ? $this->subscription->latest_txn() : null;
    }

    public function get_update_card_url() {
        return $this->subscription->id ? site_url('/otslr-membership/?action=update&sub=' . $this->subscription->id) : null;
    }

    public function print_tag() {
        $scenario = $this->get_scenario();
        return sprintf('<span class="status-tag %s">%s</span>', $scenario, $this->scenario);
    }

    public function print_title($product_title = null) {
        $prd = $this->subscription->product();
        $group_id = $this->subscription->group()->ID;

        if($group_id) {
            $current_membership_header = get_post_meta($group_id, 'current_membership_header', true);

            if(!empty($current_membership_header)) {
                return sprintf('<h3>%s</h3>', $current_membership_header);;
            }
        }

        if($prd && $prd->post_title && null === $product_title) {
            $product_title = $prd->post_title;
        }

        $title = $product_title ? $product_title : self::NO_ACTIVE_TITLE;

        return sprintf('<h3>%s</h3>', $title);
    }
}