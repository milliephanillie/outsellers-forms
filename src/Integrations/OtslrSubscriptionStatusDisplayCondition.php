<?php
namespace OtslrForms\Integrations;

use OtslrForms\Shortcodes\OtslrMembershipShortcode;
use OtslrForms\Controllers\OtslrSubscriptionsCtrl;

use Elementor\Controls_Manager;
use ElementorPro\Modules\DisplayConditions\Classes\Comparators_Checker;
use ElementorPro\Modules\DisplayConditions\Conditions\Base\Condition_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class OtslrSubscriptionStatusDisplayCondition extends Condition_Base {
    const CONDITION_KEY = 'otslr_subscription_status';

	const GROUP_KEY = 'user';

    public function get_name() {
		return 'otslr_subscription_status';
	}

    public function get_label() {
		return esc_html__( 'Subscription Status', 'elementor-pro' );
	}

    public function get_group() {
		return 'user';
	}

    public function get_operators() {
		return [
			Comparator_Provider::COMPARATOR_IS,
			Comparator_Provider::COMPARATOR_IS_NOT,
		];
	}

    public function get_options() {
		$statuses = $this->get_available_statuses();

		$comparators = Comparator_Provider::get_comparators(
			[
				Comparator_Provider::COMPARATOR_IS,
				Comparator_Provider::COMPARATOR_IS_NOT,
			]
		);

		$this->add_control( 'comparator', [
			'type' => Controls_Manager::SELECT,
			'options' => $comparators,
			'default' => Comparator_Provider::COMPARATOR_IS,
		] );


		$this->add_control( self::CONDITION_KEY, [
			'type' => Controls_Manager::SELECT2,
			'options' => $statuses,
			'multiple' => true,
			'required' => true,
			'default' => [],
		] );
	}

    public function check( $args ) : bool {
        $user = wp_get_current_user();
        if ( ! $user ) {
            return false;
        }

        $user = new \MeprUser( $user->ID );
        $subscription_id = OtslrSubscriptionsCtrl::get_last_subscription_id();
        $subscription = new \MeprSubscription( $subscription_id );

        $otslrMembershipShortcode = new OtslrMembershipShortcode(null, $subscription, null);
        $scenario = $otslrMembershipShortcode->get_scenario();

		return Comparators_Checker::check_string_contains( $args['comparator'], $scenario, $args[self::CONDITION_KEY] );
	}

	private function get_available_statuses(): array {
		return [
            'canceled-but-active' => 'Canceled But Active',
            'canceled-and-expired' => 'Canceled And Expired',
            'active' => 'Active',
            'lapsed' => 'Lapsed',
            'expired' => 'Expired',
            'suspended' => 'Suspended',
        ];
	}
}
