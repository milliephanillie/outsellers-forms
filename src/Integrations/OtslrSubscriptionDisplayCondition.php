<?php
namespace OtslrForms\Integrations;

use OtslrForms\Controllers\OtslrSubscriptionsCtrl;

use Elementor\Controls_Manager;
use ElementorPro\Modules\DisplayConditions\Classes\Comparator_Provider;
use ElementorPro\Modules\DisplayConditions\Classes\Comparators_Checker;
use ElementorPro\Modules\DisplayConditions\Conditions\Base\Condition_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class OtslrSubscriptionDisplayCondition extends Condition_Base {
    const CONDITION_KEY = 'memberpress_group_id';

    public function get_name() {
		return 'group_id';
	}

    public static function get_type() {
        return 'user';
    }

    public function get_label() {
		return esc_html__( 'Subscription', 'elementor-pro' );
	}

    public function get_group() {
		return 'user';
	}

    public function check( $args ) : bool {
		return true;
	}

    public function get_options() {
        $subscriptions = OtslrSubscriptionsCtrl::get_subscriptions();
		$this->add_control( 'comparator', [
			'type' => Controls_Manager::SELECT,
			'options' => $subscriptions,
			'default' => Comparator_Provider::COMPARATOR_IS_ONE_OF,
		] );

        $statuses = [
            'active' => 'Active',
            'expired' => 'Expired',
            'canceled' => 'Canceled',
            'paused' => 'Paused',
        ];

		$this->add_control( self::CONDITION_KEY, [
			'type' => Controls_Manager::SELECT2,
			'options' => $statuses,
			'multiple' => true,
			'required' => true,
			'default' => [],
		] );
	}
}