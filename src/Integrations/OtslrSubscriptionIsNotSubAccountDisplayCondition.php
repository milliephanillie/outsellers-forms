<?php
namespace OtslrForms\Integrations;

use ElementorPro\Modules\DisplayConditions\Conditions\Base\Condition_Base;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

class OtslrSubscriptionIsNotSubAccountDisplayCondition extends Condition_Base {
    const CONDITION_KEY = 'otslr_subscription_is_not_sub_account';

    const GROUP_KEY = 'user';

    public function get_name() {
        return 'otslr_subscription_is_not_sub_account';
    }

    public function get_label() {
        return esc_html__( 'Is Not Sub-Account', 'elementor-pro' );
    }

    public function get_group() {
        return self::GROUP_KEY;
    }

    public function get_options() {
        // No options needed for true/false
    }

    public function check( $args ) : bool {
        $user = wp_get_current_user();
        if ( ! $user || ! $user->ID ) {
            return false;
        }

        return ! $this->subscription_is_sub_account();
    }

    private function subscription_is_sub_account() : bool {
        if ( class_exists( 'MPCA_Corporate_Account' ) ) {
            $user_id = get_current_user_id();
            $corporate_account_ids = get_user_meta( $user_id, 'mpca_corporate_account_id', false );

            if ( ! empty( $corporate_account_ids ) ) {
                $corporate_account = \MPCA_Corporate_Account::get_one( $corporate_account_ids[0] );
                if ( $corporate_account && isset( $corporate_account->obj_id ) ) {
                    $subscription = new \MeprSubscription( $corporate_account->obj_id );
                    return $subscription->user_id !== $user_id;
                }
            }
        }

        return false;
    }
}
