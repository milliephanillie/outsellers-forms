<?php
namespace OtslrForms\Integrations;

use OtslrForms\Controllers\OtslrSubscriptionsCtrl;
use ElementorPro\Modules\ThemeBuilder\Conditions\Condition_Base;

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}
class OtslrMemberDisplayCondition extends Condition_Base {

    public static function get_type() {
        return 'singular';
    }

    /**
     * Get condition priority.
     *
     * @return int The priority of the condition within the type.
     */
    public static function get_priority() {
        return 100; 
    }

    public function get_name() {
        return 'memberpress_product';
    }

    public function get_label() {
        return __( 'MemberPress Product', 'plugin-name' );
    }

    public function check( $args ) {
        // if ( ! class_exists( 'MeprProduct' ) ) {
        //     return false;
        // }
    
        // $group_id = $this->get_settings( 'group_id' );
    
        // if ( ! $group_id ) {
        //     return false;
        // }
    
        // $user_id = get_current_user_id();
        // if ( ! $user_id ) {
        //     return false;
        // }
    
        // $group_products = get_posts([
        //     'post_type' => 'memberpressproduct',
        //     'posts_per_page' => -1,
        //     'meta_query' => [
        //         [
        //             'key' => '_mepr_group_id',
        //             'value' => $group_id,
        //             'compare' => '='
        //         ]
        //     ]
        // ]);
    
        // foreach ($group_products as $product) {
        //     if (OtslrSubscriptionsCtrl::member_has_active_subscription_by_product($product->ID)) {
        //         return true;
        //     }
        // }
    
        return true;
    }

    protected function _register_controls() {
        $this->add_control(
            'group_id',
            self::get_control_options()
        );

        $this->end_controls_section();
    }

    public static function get_control_options() {
        $groups = [];
        $group_posts = get_posts([
            'post_type' => 'memberpressgroup',
            'posts_per_page' => -1,
        ]);

        foreach ($group_posts as $group) {
            $groups[$group->ID] = $group->post_title;
        }

        return [
            'section' => 'settings',
            'label' => __('Select Product Group', 'plugin-name'),
            'type' => \Elementor\Controls_Manager::SELECT,
            'options' => $groups,
        ];
    }
}
