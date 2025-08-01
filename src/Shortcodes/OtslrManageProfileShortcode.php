<?php
namespace OtslrForms\Shortcodes;

class OtslrManageProfileShortcode extends OtslrShortcodes {
    public function set_sc_settings() {
        $this->sc_settings = [
            'name' => 'otslr_manage_profile',
            'css_handle' => 'otslr-manage-profile',
            'handle' => 'otslr-manage-profile',
            'capability' => 'edit_user',
            'permission_callback' => 'is_user_logged_in',
        ];
    }

    public function render_shortcode($atts, $content = null) {
        $atts = shortcode_atts([
            'justify' => 'flex-start',
        ], $atts);

        if($this->sc_settings['css_handle']) {
            wp_enqueue_style($this->sc_settings['css_handle']);
        }

        if($this->sc_settings['handle']) {
            wp_enqueue_script($this->sc_settings['handle']);
        }

        $user_id        = get_current_user_id();
        $user_info      = get_userdata($user_id);

        $first_name     = get_user_meta($user_id, 'first_name', true);
        $last_name      = get_user_meta($user_id, 'last_name', true);
        $email          = $user_info->user_email;
        
        ob_start();
        include OTSLR_FORMS_PLUGIN . 'templates/otslr-manage-profile.php';
        return ob_get_clean();
    }
}