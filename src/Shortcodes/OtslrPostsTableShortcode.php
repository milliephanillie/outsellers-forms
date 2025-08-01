<?php
namespace OtslrForms\Shortcodes;

use OtslrForms\Shortcodes\OtslrShortcodes;
use OtslrForms\Shortcodes\OtslrMembersDirectoryShortcode;

class OtslrPostsTableShortcode extends OtslrShortcodes {
	public $option_name = 'otlsr_posts_table';

    public function set_sc_settings() {
        $this->sc_settings = [
            'name' => 'otlsr_posts_table',
			'handle' => 'otslr-posts-table',
			'css_handle' => 'otslr-posts-table',
        ];
    }

    public function render_shortcode($atts, $content = null) {
		$user = wp_get_current_user();
		$sub_id = null;
	
		$atts = shortcode_atts([
			'class'         => '',
			'page_id'    => get_the_ID(),
			'view_quote'    => false,
			'nav'           => true,
		], $atts, $this->sc_settings['name']);
	
		$page_id = $atts['page_id'];
	
		if (!empty($this->sc_settings['handle'])) {
			wp_enqueue_script($this->sc_settings['handle']);
		}
	
		if (!empty($this->sc_settings['css_handle'])) {
			wp_enqueue_style($this->sc_settings['css_handle']);
		}
	
		ob_start();
	
		echo '<div class="otslr-single-product__table otslr-product-stock-list" id="otslr-product-stock-list">';
		echo '<div class="otslr-single-product__table otslr-show-desktop ' . esc_attr($atts['class']) . '">';
	
		$this->sub_accounts_callback($sub_id);

		echo '</div>';
		echo '</div>';
	
		if ($atts['nav']) {
			$class = $atts['view_quote'] ? 'otslr-between' : 'otslr-end';
			echo '<div class="otslr-spacer no-border"></div>';
			echo '<div class="otslr-single-product__actions '.$class.'">';
			
			if ($atts['view_quote']) {
				echo '<div class="otslr-single-product__actions otslr-between">';
				echo '<button class="otslr-button-primary">View Quote</button>';
				echo '</div>';
			}
		
			echo '<div class="otslr-single-product__actions otslr-start otslr-hide-mobile">';
			echo '<button style="color: black !important;" id="otslr-prev" class="otslr-prev otslr-button-primary">&lt;</button>';
			echo '<button style="color: black !important; margin-left: 5px;" id="otslr-next" class="otslr-next otslr-button-primary">&gt;</button>';
			echo '</div>';
			echo '</div>';
		}
	
		return ob_get_clean();
	}
	

    /*
     * The table output
     *
     *
     *
     */

	 public function sub_accounts_callback($sub_id = null) {
		$cols = "
			<div class='thumb column-thumb center-cell'><div class='otslr-table-header'>S.No.</div></div>
			<div class='otslr-frozen center-cell'><div class='otslr-table-header'>Patient</div></div>
			<div class='center-cell'><div class='otslr-table-header'>Status of<br /> Patients</div></div>
			<div class='center-cell'><div class='otslr-table-header'>Caregiver</div></div>
			<div class='center-cell'><div class='otslr-table-header'>Relation</div></div>
			<div class='center-cell'><div class='otslr-table-header'>No. of<br />Devices</div></div>
			<div class='center-cell'><div class='otslr-table-header'>Phone<br /> Number</div></div> 
			<div class='center-cell'><div class='otslr-table-header'>Another cell</div></div>
			<div class='center-cell'><div class='otslr-table-header'>Another cell</div></div>
			<div class='center-cell'><div class='otslr-table-header'>Remove</div></div> 
		";
		
		$col_headers = [];
	
		if(count($col_headers)) {
			foreach ($col_headers as $header) {
				$pretty_label = ucwords(str_replace(['-', '_'], ' ', $header));
			
				$cols .= "<div class='attr-cell center-cell'><div class='otslr-table-header'>" . esc_html($pretty_label) . "</div></div>";
			}
		}
		
		echo "
		<div class='pscaff-table pscaff-table--rounded widefat' cellpadding='0' cellspacing='0'>
			<div class='otslr-thead'>
				<div class='header-row'>
					" . $cols . "
				</div>
			</div>
		";
	
		$this->render_table_body(1, 20, $members);
	
		echo "</div>";
	}

    public function render_table_body($page = 1, $per_page = 20, $attribute_keys = []) {
		$members = (new OtslrMembersDirectoryShortcode)->get_mpca_sub_accounts(get_current_user_id());

		echo '<div id="sqmgmt-product-stock-list">';

		if ($members) {
			foreach ($members as $index => $member) {
				if (!empty($member->ID)) {
					$user_info = get_userdata($member->ID);
					$user_id = $member->ID;

					$data = [
						'user_info' => $user_info,
						'user_id' => $user_id,
						'user_email' => $user_info->user_email ?? '',
						'display_name' => $user_info->display_name ?? '',
						'profile_picture' => get_avatar_url($user_id),
						'status' => rand(0, 1) ? 'active' : 'expired',
					];

					$this->add_text_inputs($data, $user_id, $this->option_name, $index + 1);
				}
			}
		} else {
			echo '<div><div>No patients found.</div></div>';
		}

		echo '</div>';
	}

	public function add_text_inputs($data, $member_id, $option_name, $serial_no = 1) {
		if (!$data || !$member_id) return;

		$caregivers = get_user_meta($member_id, 'caregivers', true);

		$caregivers_html = '';
		$relations_html  = '';
		$phones_html     = '';
		$devices_html    = '';

		foreach ($caregivers as $caregiver) {
			$caregivers_html .= '<div>' . esc_html($caregiver['caregiver_name'] ?? 'N/A') . '</div>';
			$relations_html  .= '<div>' . esc_html($caregiver['caregiver_relation'] ?? 'N/A') . '</div>';
			$phones_html     .= '<div>' . esc_html($caregiver['phone'] ?? 'N/A') . '</div>';
			$devices_html    .= '<div>' . esc_html($caregiver['devices'] ?? 'N/A') . '</div>';
		}

		$edit_url = site_url() . '/account?action=edit-patient&account=' . esc_attr($data['user_id']);

		echo '
		<div class="otslr-table-row" data-user-id="' . esc_attr($data['user_id']) . '">
			<div class="thumb column-thumb center-cell">' . esc_html($serial_no) . '<a href="' . $edit_url . '">edit</a></div>
			<div class="otslr-frozen center-cell">' . esc_html($data['display_name']) . '</div>
			<div class="center-cell"><span class="otslr-'.esc_attr($data['status']).'">' . esc_html($data['status']) . '</span></div>
			<div class="otslr-has-inner-cells center-cell">' . $caregivers_html . '</div>
			<div class="otslr-has-inner-cells center-cell">' . $relations_html . '</div>
			<div class="otslr-has-inner-cells center-cell">' . $devices_html . '</div>
			<div class="otslr-has-inner-cells center-cell">' . $phones_html . '</div>
			<div class="center-cell">Example</div>
			<div class="center-cell">Example</div>
			<div class="center-cell">Example</div>
		</div>';
	}
}