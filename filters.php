<?php

global $outsellers_gf_form_id;
$outsellers_gf_form_id = 1;

add_filter('gform_field_content', 'otslr_custom_radio_html', 10, 5);
function otslr_custom_radio_html($content, $field, $value, $lead_id, $form_id) {
    global $outsellers_gf_form_id;

    if (is_admin()) {
        return $content;
    }

    if ($form_id == $outsellers_gf_form_id && $field->type == 'radio') {
        $custom_html = '<div class="otslr-radios" style="align-items: center;margin-bottom: 0 !important; padding: 10px 0;">';
        $custom_html .= '<div class="otslr-radio-label"><h5>' . esc_html($field->label) . '</h5></div>'; // Add field label
		
		$custom_html .= '<div class="otslr-radio-fields">';

        foreach ($field->choices as $i => $choice) {
            $index = $i + 1;

            $g_choice    = "gchoice_{$form_id}_{$field->id}_{$index}";
            $choice_id   = "choice_{$form_id}_{$field->id}_{$index}";
            $label_id    = "label_{$form_id}_{$field->id}_{$index}";
            $input_name  = "input_{$field->id}";
            $input_value = esc_attr($choice['value']);
            $input_label = esc_html($choice['text']);

            $checked = $value == $choice['value'] ? 'checked' : '';

            $custom_html .= "
                <div class='otslr-radio-wrapper radio-wrapper'>
                    <div class='gchoice {$g_choice}' style='align-items: center;margin-bottom: 0 !important;'>
                        <input type='radio' class='gfield-choice-input' name='{$input_name}' id='{$choice_id}' value='{$input_value}' {$checked}>
                        <label id='{$label_id}' for='{$choice_id}' class='custom-radio'>{$input_label}</label>
                    </div>
                </div>
            ";
        }

		$custom_html .= '</div>';
        $custom_html .= '</div>';
        return $custom_html;
    }

    return $content;
}

/**
 * 
 * 		'text'     => 'otslr-text-wrapper',
 *		 'date'     => 'otslr-date-wrapper',
 *		 'textarea' => 'otslr-paragraph-wrapper',
 *		 'name'     => 'otslr-name-wrapper',
 */
add_filter( 'gform_field_content', 'custom_input_field_wrapper', 10, 5 );
function custom_input_field_wrapper( $content, $field, $value, $lead_id, $form_id ) {
	global $outsellers_gf_form_id;

	if ( is_admin() ) {
		return $content;
	}

	if ( $form_id != $outsellers_gf_form_id ) {
		return $content;
	}

	$field_type  = $field->type;
	$input_id    = "input_{$form_id}_{$field->id}";
	$input_name  = "input_{$field->id}";
	$input_value = esc_attr( $value );
	$placeholder = esc_attr( $field->label );

	$wrapper_classes = [
		'text'     => 'otslr-text-wrapper',
		'date'     => 'otslr-date-wrapper',
		'textarea' => 'otslr-paragraph-wrapper',
		'name'     => 'otslr-name-wrapper',
		'email'    => 'otslr-email-wrapper',
		'phone'    => 'otslr-phone-wrapper',
	];

	if ( array_key_exists( $field_type, $wrapper_classes ) ) {
		$wrapper_class = $wrapper_classes[ $field_type ];

		if ( $field_type === 'date' ) {
			$input_html = "<input type='date' name='{$input_name}' id='{$input_id}' value='{$input_value}' placeholder='{$placeholder}' class='gform-date-picker gfield-choice-input custom-date-field'>";
			return "<div class='{$wrapper_class}'><div>{$input_html}</div></div>";
		}

		if ( $field_type === 'textarea' ) {
			$input_html = "<textarea name='{$input_name}' id='{$input_id}' class='gform-textarea gfield-choice-input custom-textarea' placeholder='{$placeholder}'>{$input_value}</textarea>";
			return "<div class='{$wrapper_class}'><div>{$input_html}</div></div>";
		}

		if ( $field_type === 'name' ) {
			preg_match('/(<legend.*<\/legend>)/isU', $content, $legend_match);
			$legend = $legend_match[1] ?? '';
			$fields = str_replace($legend, '', $content);

			return "<div class='{$wrapper_class}'>
						<div>
							<div class='otslr-legend'>{$legend}</div>
							<div class='otslr-name-fields'>{$fields}</div>
						</div>
					</div>";
		}

		$type = ($field_type === 'email') ? 'email' : (($field_type === 'phone') ? 'tel' : 'text');

		if ( $field_type === 'email' ) {
			$field_label = esc_html( $field->label );
			$input_html = "<input type='email' name='{$input_name}' id='{$input_id}' value='{$input_value}' class='gform-text-input gfield-choice-input custom-text-field' placeholder='{$placeholder}'>";
			return "<div class='{$wrapper_class}'><div><div class='otslr-label'><span>{$field_label}</span></div><div>{$input_html}</div></div></div>";
		}

		if ( $field_type === 'phone' ) {
			$field_label = esc_html( $field->label );
			$input_html = "<input type='tel' name='{$input_name}' id='{$input_id}' value='{$input_value}' class='gform-text-input gfield-choice-input custom-text-field' placeholder='{$placeholder}'>";
			return "<div class='{$wrapper_class}'><div><div class='otslr-label'><span>{$field_label}</span></div><div>{$input_html}</div></div></div>";
		}

		$input_html = "<input type='{$type}' name='{$input_name}' id='{$input_id}' value='{$input_value}' class='gform-text-input gfield-choice-input custom-text-field' placeholder='{$placeholder}'>";
		return "<div class='{$wrapper_class}'><div>{$input_html}</div></div>";
	}

	return $content;
}


/**
 * Half Width Wrapper
 * 
 */
add_filter( 'gform_field_container', 'custom_wrap_half_width_fields', 10, 6 );
function custom_wrap_half_width_fields( $field_container, $field, $form, $css_class, $style, $field_content ) {
	global $outsellers_gf_form_id;
	if ( is_admin() ) {
		return $field_container;
	}

	static $half_field_index = 0;
	static $current_form_id = null;

	if ( $current_form_id !== $form['id'] ) {
		$half_field_index = 0;
		$current_form_id = $form['id'];
	}

	if ( strpos( $css_class, 'gfield--width-half' ) !== false ) {
		$open_row  = ( $half_field_index % 2 === 0 ) ? "<div class='otslr-gf-row'><div>" : '';
		$close_row = ( $half_field_index % 2 === 1 ) ? '</div></div>' : '';

		$half_field_index++;

		return $open_row .
			"<div class='{$css_class}' id='field_{$form['id']}_{$field->id}' {$style}>{$field_content}</div>" .
			$close_row;
	}

	return "<div class='{$css_class}' id='field_{$form['id']}_{$field->id}' {$style}>{$field_content}</div>";
}

add_filter( 'gform_phone_formats', 'australian_phone_format' );
function australian_phone_format( $phone_formats ) {
    $phone_formats['australia'] = array(
        'label'       => 'Australia',
        'mask'        => '9999 999 999',
        'regex'       => '/^(\(0[2-8]\)\s?\d{4}\s?\d{4}|0[2-8]\s?\d{4}\s?\d{4}|04\d{2}\s?\d{3}\s?\d{3})$/',
        'instruction' => 'Format: (07) 1234 5678 or 0412 345 678',
    );

    return $phone_formats;
}

/**
 * 
 * Address
 * 
 */
add_filter( 'gform_field_content', 'custom_address_field_wrapper', 10, 5 );
function custom_address_field_wrapper( $content, $field, $value, $lead_id, $form_id ) {
	global $outsellers_gf_form_id;
	if ( is_admin() ) {
		return $content;
	}

	if ( $form_id != $outsellers_gf_form_id ) {
		return $content;
	}
	
	if ( $field->type === 'address' ) {
		return "<div class='otslr-address-wrapper'><div>{$content}</div></div>";
	}

	return $content;
}

add_filter( 'gform_field_content', 'custom_consent_field_wrapper', 10, 5 );
function custom_consent_field_wrapper( $content, $field, $value, $lead_id, $form_id ) {
	global $outsellers_gf_form_id;

	if ( is_admin() || $form_id != $outsellers_gf_form_id ) {
		return $content;
	}

	if ( $field->type === 'consent' ) {
		$input_id   = "input_{$form_id}_{$field->id}";
		$input_name = "input_{$field->id}";
		$checked    = $value ? 'checked' : '';
		$field_label = esc_html( $field->label );
		$consent_text = isset( $field->checkboxLabel ) ? esc_html( $field->checkboxLabel ) : '';

		$html = "
			<div class='otslr-consent-wrapper'>
				<div>
					<div class='otslr-consent-label'><h4>{$field_label}</h4></div>
					<div class='otslr-consent-checkbox-text'>
						<input type='checkbox' id='{$input_id}' name='{$input_name}' {$checked} class='gform-consent-checkbox'>
						<label for='{$input_id}' class='otslr-consent-text'>{$consent_text}</label>
					</div>
				</div>
			</div>
		";

		return $html;
	}

	return $content;
}





