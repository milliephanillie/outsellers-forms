<?php
namespace OtslrForms\Integrations;

use OtslrForms\Controllers\OtslrFormsSubscriptionsCtrl;

use Elementor\Controls_Manager;
use ElementorPro\Modules\DisplayConditions\Classes\Comparator_Provider;
use ElementorPro\Modules\DisplayConditions\Classes\Comparators_Checker;
use ElementorPro\Modules\DisplayConditions\Conditions\Base\Condition_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

class OtslrFormsSubscriptionDisplayCondition extends Condition_Base {
    const CONDITION_KEY = 'otslr_subscription';   

	const GROUP_KEY = 'user';

    public function get_name() {
		return 'otslr_subscription';
	}

    public function get_label() {
		return esc_html__( 'Subscription', 'elementor-pro' );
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
		$products = $this->get_available_memberpress_products();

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
			'options' => $products,
			'multiple' => true,
			'required' => true,
			'default' => [],
		] );
	}

    public function check( $args ) : bool {
		$last_subscripton_id = OtslrFormsSubscriptionsCtrl::get_last_subscription_id();
		$last_subscripton = new \MeprSubscription($last_subscripton_id);
		$last_product_id = $last_subscripton->product_id;

		$selected_products = $this->get_settings(self::CONDITION_KEY);

		if (in_array($last_product_id, $selected_products)) {
			return true;
		}

		return false;
	}

	private function get_available_memberpress_products(): array {
		$products = new \WP_Query([
            'post_type' => 'memberpressproduct',
            'posts_per_page' => -1,
            'post_status' => 'publish',
        ]);

        $products = array_reduce($products->posts, function($carry, $product) {
            $carry[$product->ID] = $product->post_title;
            return $carry;
        }, []);

		return $products;
	}
}