<?php
/**
 * Shortcode Class
 */

if (!defined('ABSPATH')) {
    exit;
}

class TCR_Shortcode {

    public function __construct() {
        add_shortcode('tcr_registration', array($this, 'render_registration_form'));
        add_shortcode('tcr_button', array($this, 'render_button'));
    }

    /**
     * Render full registration widget (button + modal)
     * Usage: [tcr_registration title="Register Now" subtitle="Fill in your details" button_text="Register"]
     */
    public function render_registration_form($atts) {
        $atts = shortcode_atts(array(
            'title'       => 'Course Registration',
            'subtitle'    => 'Fill in your details and we will get back to you.',
            'button_text' => 'Register Now',
            'button_class' => '',
        ), $atts);

        ob_start();

        // Render trigger button
        echo '<button class="tcr-reg-trigger-btn ' . esc_attr($atts['button_class']) . '" onclick="openTcrModal()">'
            . esc_html($atts['button_text'])
            . '</button>';

        // Render modal (only once per page even if shortcode used multiple times)
        if (!defined('TCR_MODAL_RENDERED')) {
            define('TCR_MODAL_RENDERED', true);
            include TCR_PLUGIN_DIR . 'templates/registration-form.php';
        }

        return ob_get_clean();
    }

    /**
     * Render standalone button only (modal must already be on page via [tcr_registration])
     * Usage: [tcr_button text="Register Now"]
     */
    public function render_button($atts) {
        $atts = shortcode_atts(array(
            'text'  => 'Register',
            'class' => '',
        ), $atts);

        return '<button class="tcr-reg-trigger-btn ' . esc_attr($atts['class']) . '" onclick="openTcrModal()">'
            . esc_html($atts['text'])
            . '</button>';
    }
}
