<?php
namespace OtslrForms\Shortcodes;

class OtslrRegisterShortcode extends OtslrShortcodes {
    public function set_sc_settings() {
        $this->sc_settings = [
            'name' => 'otslr_register',
            'handle' => 'otslr-register-shortcode',
            'css_handle' => 'otslr-register-shortcode'
        ];
    }

    public function __construct() {
        parent::__construct();

        add_action('template_redirect', [$this, 'redirect_logged_in_user']);
    }

    public function render_shortcode($atts, $content = null) {
        $user = wp_get_current_user();

        if($this->sc_settings['handle']) {
            wp_enqueue_script($this->sc_settings['handle']);

            $localized_object = [
                'price' => $price,
                'membership_id' => $membership_id,
                'gateway_id' => $gateway_id,
                'product_title' => $product_title,
                'coupon_code' => $coupon_code,
            ];  
            
            wp_localize_script($this->sc_settings['handle'], 'otslrFormsRegister', $localized_object);
        }

        if($this->sc_settings['css_handle']) {
            wp_enqueue_style($this->sc_settings['css_handle']);
        }
        
        ob_start();

            include OTSLR_FORMS_PLUGIN . 'templates/otslr-register-shortcode.php';

        return ob_get_clean();
    }


    public function redirect_logged_in_user() {
        // if (is_user_logged_in()) {
        //     wp_redirect(home_url());
        //     exit; // Ensure no further code is executed after the redirect
        // }
    }
    
}