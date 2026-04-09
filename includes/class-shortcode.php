<?php
/**
 * Shortcode Class
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

class Cynet_Registration_Shortcode {
    
    public function __construct() {
        add_shortcode('cynet_registration', array($this, 'render_registration_form'));
        add_shortcode('cynet_registration_button', array($this, 'render_button'));
    }
    
    /**
     * Render registration form shortcode
     * Usage: [cynet_registration]
     */
    public function render_registration_form($atts) {
        $atts = shortcode_atts(array(
            'title' => 'Register',
        ), $atts);
        
        ob_start();
        include CYNET_REG_PLUGIN_DIR . 'templates/registration-form.php';
        return ob_get_clean();
    }
    
    /**
     * Render button that opens modal
     * Usage: [cynet_registration_button text="Register Now"]
     */
    public function render_button($atts) {
        $atts = shortcode_atts(array(
            'text' => 'Register',
            'class' => '',
        ), $atts);
        
        return '<button class="cynet-reg-trigger-btn ' . esc_attr($atts['class']) . '" onclick="openCynetModal()">' . esc_html($atts['text']) . '</button>';
    }
}
