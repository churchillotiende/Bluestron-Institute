<?php
/**
 * Plugin Name: Training Course Registration Manager
 * Plugin URI: https://bluestroninstitute.com
 * Description: A comprehensive registration system that captures user data, stores it in the database, and sends email notifications.
 * Version: 1.0.0
 * Author: Cynet East Africa
 * Author URI: https://cyneteastafrica.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: cynet-registration
 * Domain Path: /languages
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('CYNET_REG_VERSION', '1.0.0');
define('CYNET_REG_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('CYNET_REG_PLUGIN_URL', plugin_dir_url(__FILE__));
define('CYNET_REG_PLUGIN_BASENAME', plugin_basename(__FILE__));

/**
 * Main Plugin Class
 */
class Cynet_Registration_Manager {
    
    private static $instance = null;
    
    /**
     * Get singleton instance
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * Constructor
     */
    private function __construct() {
        $this->load_dependencies();
        $this->define_hooks();
    }
    
    /**
     * Load required dependencies
     */
    private function load_dependencies() {
        require_once CYNET_REG_PLUGIN_DIR . 'includes/class-database.php';
        require_once CYNET_REG_PLUGIN_DIR . 'includes/class-ajax-handler.php';
        require_once CYNET_REG_PLUGIN_DIR . 'includes/class-email-handler.php';
        require_once CYNET_REG_PLUGIN_DIR . 'includes/class-admin.php';
        require_once CYNET_REG_PLUGIN_DIR . 'includes/class-shortcode.php';
        require_once CYNET_REG_PLUGIN_DIR . 'includes/class-learnpress-integration.php';
        require_once CYNET_REG_PLUGIN_DIR . 'includes/class-seo-optimization.php';
    }
    
    /**
     * Define WordPress hooks
     */
    private function define_hooks() {
        // Activation and deactivation hooks
        register_activation_hook(__FILE__, array('Cynet_Registration_Database', 'activate'));
        register_deactivation_hook(__FILE__, array('Cynet_Registration_Database', 'deactivate'));
        
        // Initialize components
        add_action('plugins_loaded', array($this, 'init_components'));
        
        // Enqueue scripts and styles
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_assets'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
        
        // Add settings link
        add_filter('plugin_action_links_' . CYNET_REG_PLUGIN_BASENAME, array($this, 'add_settings_link'));
    }
    
    /**
     * Initialize plugin components
     */
    public function init_components() {
        new Cynet_Registration_Ajax_Handler();
        new Cynet_Registration_Admin();
        new Cynet_Registration_Shortcode();
    }
    
    /**
     * Enqueue frontend assets
     */
    public function enqueue_frontend_assets() {
        wp_enqueue_style(
            'cynet-registration-style',
            CYNET_REG_PLUGIN_URL . 'assets/css/frontend.css',
            array(),
            CYNET_REG_VERSION
        );
        
        wp_enqueue_script(
            'cynet-registration-script',
            CYNET_REG_PLUGIN_URL . 'assets/js/frontend.js',
            array('jquery'),
            CYNET_REG_VERSION,
            true
        );
        
        wp_localize_script('cynet-registration-script', 'cynetReg', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('cynet_registration_nonce'),
            'messages' => array(
                'success' => __('Registration successful! Check your email for confirmation.', 'cynet-registration'),
                'error' => __('An error occurred. Please try again.', 'cynet-registration'),
                'validation' => __('Please fill in all required fields.', 'cynet-registration'),
            )
        ));
    }
    
    /**
     * Enqueue admin assets
     */
    public function enqueue_admin_assets($hook) {
        if (strpos($hook, 'cynet-registration') === false) {
            return;
        }
        
        wp_enqueue_style(
            'cynet-registration-admin-style',
            CYNET_REG_PLUGIN_URL . 'assets/css/admin.css',
            array(),
            CYNET_REG_VERSION
        );
        
        wp_enqueue_script(
            'cynet-registration-admin-script',
            CYNET_REG_PLUGIN_URL . 'assets/js/admin.js',
            array('jquery'),
            CYNET_REG_VERSION,
            true
        );
    }
    
    /**
     * Add settings link to plugins page
     */
    public function add_settings_link($links) {
        $settings_link = '<a href="admin.php?page=cynet-registration">' . __('Settings', 'cynet-registration') . '</a>';
        array_unshift($links, $settings_link);
        return $links;
    }
}

/**
 * Initialize the plugin
 */
function cynet_registration_init() {
    return Cynet_Registration_Manager::get_instance();
}

// Start the plugin
cynet_registration_init();
