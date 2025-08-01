<?php
namespace OtslrForms\Controllers;

/**
 * Wrapper for MeprUser and MeprSubscription classes to get the last subscription data of a user
 * 
 * 
 */

class OtslrUserSubscriptionsCtrl {
    private $user;

    public function __construct(\MeprUser $user) {
        $this->user = $user ?? new \MeprUser(get_current_user_id());
    }

        // $table['results'] = looks like the following.....
        //     
        // (
        //     [sub_type] => subscription
        //     [id] => 209
        //     [expires_at] =>
        //     [subscr_id] => sub_1QAtbdA4lzHnVonUZc9Lhdcg
        //     [user_id] => 10392
        //     [product_id] => 38937
        //     [status] => cancelled
        //     [created_at] => 2024-10-17 13:19:09
        //     [active] => <span class="mepr-inactive">No</span>
        // )

    public function get_user_subscriptions() {
        $perpage = \MeprHooks::apply_filters('mepr_subscriptions_per_page', 10);
        $curr_page = 1;

        if($this->user && $this->user->user_login) {
            $sub_cols = array('id','user_id','product_id','subscr_id','status','created_at','expires_at','active');

            $table = \MeprSubscription::account_subscr_table(
                'created_at', 'DESC',
                $curr_page, '', 'any', $perpage, false,
                array(
                    'member' => $this->user->user_login,
                    'statuses' => array(
                        \MeprSubscription::$active_str,
                        \MeprSubscription::$suspended_str,
                        \MeprSubscription::$cancelled_str
                    )
                ),
                $sub_cols
            );

            return $table['results'] ?? null;
        }

        return null;
    }

    public function get_user_last_subscription() {
        $subscriptions = $this->get_user_subscriptions();

        if($subscriptions) {
            return $subscriptions[0];
        }

        return null;
    }

    public function get_user_last_subscription_id() {
        $subscription = $this->get_user_last_subscription();

        if($subscription && $subscription->id) {
            return $subscription->id;
        }

        return null;
    }
}