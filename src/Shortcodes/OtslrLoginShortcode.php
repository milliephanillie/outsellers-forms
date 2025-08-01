<?php
namespace OtslrForms\Shortcodes;

class OtslrLoginShortcode extends OtslrShortcodes {
    public function set_sc_settings() {
        $this->sc_settings = [
            'name' => 'otslr_login',
            'handle' => 'otslr-login-shortcode'
        ];
    }

    public function __construct() {
        parent::__construct();
    }

    public function render_shortcode($atts, $content = null) {
        $user = wp_get_current_user();

        if($this->sc_settings['handle']) {
            wp_enqueue_script($this->sc_settings['handle']);
        }
        
        ob_start();

            include OTSLR_FORMS_PLUGIN . 'templates/otslr-login-shortcode.php';

        return ob_get_clean();
    }
}