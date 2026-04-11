<?php
/**
 * Plugin Name: Training Course Registration
 * Plugin URI: https://bluestroninstitute.com
 * Description: A lightweight, SEO-friendly registration system that captures user data, stores it in the database, and sends email notifications.
 * Version: 1.0.0
 * Author: Bluestron Institute
 * Author URI: https://bluestroninstitute.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: training-course-registration
 * Domain Path: /languages
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('TCR_VERSION', '1.0.0');
define('TCR_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('TCR_PLUGIN_URL', plugin_dir_url(__FILE__));
define('TCR_PLUGIN_BASENAME', plugin_basename(__FILE__));

/**
 * Main Plugin Class
 */
class Training_Course_Registration {

    private static $instance = null;

    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct() {
        $this->load_dependencies();
        $this->define_hooks();
    }

    private function load_dependencies() {
        require_once TCR_PLUGIN_DIR . 'includes/class-database.php';
        require_once TCR_PLUGIN_DIR . 'includes/class-ajax-handler.php';
        require_once TCR_PLUGIN_DIR . 'includes/class-email-handler.php';
        require_once TCR_PLUGIN_DIR . 'includes/class-admin.php';
        require_once TCR_PLUGIN_DIR . 'includes/class-shortcode.php';
        require_once TCR_PLUGIN_DIR . 'includes/class-learnpress-integration.php';
        require_once TCR_PLUGIN_DIR . 'includes/class-seo-optimization.php';
    }

    private function define_hooks() {
        register_activation_hook(__FILE__, array('TCR_Database', 'activate'));
        register_deactivation_hook(__FILE__, array('TCR_Database', 'deactivate'));

        add_action('plugins_loaded', array($this, 'init_components'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_assets'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
        add_filter('plugin_action_links_' . TCR_PLUGIN_BASENAME, array($this, 'add_settings_link'));
    }

    public function init_components() {
        new TCR_Ajax_Handler();
        new TCR_Admin();
        new TCR_Shortcode();
    }

    public function enqueue_frontend_assets() {
        wp_enqueue_style(
            'tcr-style',
            TCR_PLUGIN_URL . 'assets/css/frontend.css',
            array(),
            TCR_VERSION
        );

        wp_enqueue_script(
            'tcr-script',
            TCR_PLUGIN_URL . 'assets/js/frontend.js',
            array('jquery'),
            TCR_VERSION,
            true
        );

        wp_localize_script('tcr-script', 'tcrReg', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce'    => wp_create_nonce('tcr_registration_nonce'),
            'messages' => array(
                'success'    => __('Registration successful! Check your email for confirmation.', 'training-course-registration'),
                'error'      => __('An error occurred. Please try again.', 'training-course-registration'),
                'validation' => __('Please fill in all required fields.', 'training-course-registration'),
            )
        ));
    }

    public function enqueue_admin_assets($hook) {
        if (strpos($hook, 'tcr-registration') === false) {
            return;
        }

        wp_enqueue_style(
            'tcr-admin-style',
            TCR_PLUGIN_URL . 'assets/css/admin.css',
            array(),
            TCR_VERSION
        );

        wp_enqueue_script(
            'tcr-admin-script',
            TCR_PLUGIN_URL . 'assets/js/admin.js',
            array('jquery'),
            TCR_VERSION,
            true
        );
    }

    public function add_settings_link($links) {
        $settings_link = '<a href="admin.php?page=tcr-registration">' . __('Settings', 'training-course-registration') . '</a>';
        array_unshift($links, $settings_link);
        return $links;
    }
}

function tcr_init() {
    return Training_Course_Registration::get_instance();
}

tcr_init();
