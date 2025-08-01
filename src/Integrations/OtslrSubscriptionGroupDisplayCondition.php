<?php
namespace OtslrForms\Integrations;

use OtslrForms\Shortcodes\OtslrMembershipShortcode;
use OtslrForms\Controllers\OtslrSubscriptionsCtrl;

use Elementor\Controls_Manager;
use ElementorPro\Modules\DisplayConditions\Classes\Comparator_Provider;
use ElementorPro\Modules\DisplayConditions\Classes\Comparators_Checker;
use ElementorPro\Modules\DisplayConditions\Conditions\Base\Condition_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class OtslrSubscriptionGroupDisplayCondition extends Condition_Base {
    const CONDITION_KEY = 'otslr_subscription_group';

	const GROUP_KEY = 'user';

    public function get_name() {
		return 'otslr_subscription_group';
	}

    public function get_label() {
		return esc_html__( 'Subscription Group', 'elementor-pro' );
	}

    public function get_group() {
		return 'user';
	}

    public function get_options() {
		$groups = $this->get_available_groups();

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
			'options' => $groups,
			'multiple' => false,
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
        $group = $subscription->group();
        $group_id = (int) $group->ID;

		$comparison_value = (int) $args[self::CONDITION_KEY][0];

		return Comparators_Checker::check_equality($args['comparator'], $group_id, $comparison_value);
	}

	private function get_available_groups(): array {
		$groups = new \WP_Query([
            'post_type' => 'memberpressgroup',
            'posts_per_page' => -1,
            'post_status' => 'publish',
        ]);

        if(count($groups->posts)) {
            $groups = array_reduce($groups->posts, function($carry, $group) {
                $carry[$group->ID] = $group->post_title;
                return $carry;
            }, []);
        }

		return $groups;
	}
}
