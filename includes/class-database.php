<?php
/**
 * Database Handler Class
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

class TCR_Database {
    
    private static $table_name = 'tcrs';
    
    /**
     * Plugin activation - create database table
     */
    public static function activate() {
        global $wpdb;
        
        $table_name = $wpdb->prefix . self::$table_name;
        $charset_collate = $wpdb->get_charset_collate();
        
        $sql = "CREATE TABLE IF NOT EXISTS $table_name (
            id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            first_name varchar(100) NOT NULL,
            last_name varchar(100) NOT NULL,
            email varchar(100) NOT NULL,
            phone varchar(20) NOT NULL,
            organization varchar(200) DEFAULT NULL,
            job_title varchar(100) DEFAULT NULL,
            course_name varchar(255) DEFAULT NULL,
            course_category varchar(100) DEFAULT NULL,
            training_mode varchar(50) DEFAULT NULL,
            training_start_date varchar(100) DEFAULT NULL,
            training_end_date varchar(100) DEFAULT NULL,
            number_of_participants int(11) DEFAULT 1,
            message text DEFAULT NULL,
            ip_address varchar(45) DEFAULT NULL,
            user_agent text DEFAULT NULL,
            status varchar(20) DEFAULT 'pending',
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY email (email),
            KEY course_name (course_name),
            KEY status (status),
            KEY created_at (created_at)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
        
        // Set plugin version
        add_option('tcr_version', TCR_VERSION);
        
        // Set default options
        self::set_default_options();
    }
    
    /**
     * Plugin deactivation
     */
    public static function deactivate() {
        // Clear scheduled events if any
        wp_clear_scheduled_hook('tcr_daily_cleanup');
    }
    
    /**
     * Set default plugin options
     */
    private static function set_default_options() {
        $defaults = array(
            'tcr_email' => 'info@bluestroninstitute.com',
            'tcr_email_subject' => 'New Course Registration - {name}',
            'tcr_send_admin_email' => '1',
            'tcr_send_user_email' => '1',
            'tcr_success_message' => 'Thank you for your registration! We will contact you soon with more details about the course.',
        );
        
        foreach ($defaults as $key => $value) {
            if (get_option($key) === false) {
                add_option($key, $value);
            }
        }
    }
    
    /**
     * Get table name with prefix
     */
    public static function get_table_name() {
        global $wpdb;
        return $wpdb->prefix . self::$table_name;
    }
    
    /**
     * Insert new registration
     */
    public static function insert_registration($data) {
        global $wpdb;
        
        $table_name = self::get_table_name();
        
        // Prepare data for insertion
        $insert_data = array(
            'first_name' => sanitize_text_field($data['firstName']),
            'last_name' => sanitize_text_field($data['lastName']),
            'email' => sanitize_email($data['email']),
            'phone' => sanitize_text_field($data['phone']),
            'organization' => isset($data['organization']) ? sanitize_text_field($data['organization']) : '',
            'job_title' => isset($data['jobTitle']) ? sanitize_text_field($data['jobTitle']) : '',
            'course_name' => isset($data['courseName']) ? sanitize_text_field($data['courseName']) : '',
            'course_category' => isset($data['courseCategory']) ? sanitize_text_field($data['courseCategory']) : '',
            'training_mode' => isset($data['trainingMode']) ? sanitize_text_field($data['trainingMode']) : '',
            'training_start_date' => isset($data['startDate']) ? sanitize_text_field($data['startDate']) : '',
            'training_end_date'   => isset($data['endDate'])   ? sanitize_text_field($data['endDate'])   : '',
            'number_of_participants' => isset($data['participants']) ? intval($data['participants']) : 1,
            'message' => isset($data['message']) ? sanitize_textarea_field($data['message']) : '',
            'ip_address' => self::get_client_ip(),
            'user_agent' => isset($_SERVER['HTTP_USER_AGENT']) ? sanitize_text_field($_SERVER['HTTP_USER_AGENT']) : '',
            'status' => 'pending',
        );
        
        $result = $wpdb->insert(
            $table_name,
            $insert_data,
            array('%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%s', '%s', '%s', '%s')
        );
        
        if ($result) {
            return array(
                'success' => true,
                'id' => $wpdb->insert_id,
            );
        }
        
        return array(
            'success' => false,
            'error' => $wpdb->last_error,
        );
    }
    
    /**
     * Get registration by ID
     */
    public static function get_registration($id) {
        global $wpdb;
        $table_name = self::get_table_name();
        
        return $wpdb->get_row(
            $wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $id),
            ARRAY_A
        );
    }
    
    /**
     * Get registration by email
     */
    public static function get_registration_by_email($email) {
        global $wpdb;
        $table_name = self::get_table_name();
        
        return $wpdb->get_row(
            $wpdb->prepare("SELECT * FROM $table_name WHERE email = %s", $email),
            ARRAY_A
        );
    }
    
    /**
     * Check if email exists
     */
    public static function email_exists($email) {
        global $wpdb;
        $table_name = self::get_table_name();
        
        $count = $wpdb->get_var(
            $wpdb->prepare("SELECT COUNT(*) FROM $table_name WHERE email = %s", $email)
        );
        
        return $count > 0;
    }
    
    /**
     * Get statistics
     */
    public static function get_statistics() {
        global $wpdb;
        $table_name = self::get_table_name();
        
        $stats = array();
        
        // Total registrations
        $stats['total'] = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
        
        // Pending registrations
        $stats['pending'] = $wpdb->get_var(
            $wpdb->prepare("SELECT COUNT(*) FROM $table_name WHERE status = %s", 'pending')
        );
        
        // Active registrations
        $stats['active'] = $wpdb->get_var(
            $wpdb->prepare("SELECT COUNT(*) FROM $table_name WHERE status = %s", 'active')
        );
        
        // Contacted
        $stats['contacted'] = $wpdb->get_var(
            $wpdb->prepare("SELECT COUNT(*) FROM $table_name WHERE status = %s", 'contacted')
        );
        
        // Today's registrations
        $stats['today'] = $wpdb->get_var(
            "SELECT COUNT(*) FROM $table_name WHERE DATE(created_at) = CURDATE()"
        );
        
        // This week's registrations
        $stats['this_week'] = $wpdb->get_var(
            "SELECT COUNT(*) FROM $table_name WHERE YEARWEEK(created_at) = YEARWEEK(NOW())"
        );
        
        // This month's registrations
        $stats['this_month'] = $wpdb->get_var(
            "SELECT COUNT(*) FROM $table_name WHERE YEAR(created_at) = YEAR(NOW()) AND MONTH(created_at) = MONTH(NOW())"
        );
        
        return $stats;
    }
    
    /**
     * Update registration status
     */
    public static function update_status($id, $status) {
        global $wpdb;
        $table_name = self::get_table_name();
        
        return $wpdb->update(
            $table_name,
            array('status' => $status),
            array('id' => $id),
            array('%s'),
            array('%d')
        );
    }
    
    /**
     * Get all registrations with pagination
     */
    public static function get_all_registrations($args = array()) {
        global $wpdb;
        $table_name = self::get_table_name();
        
        $defaults = array(
            'per_page' => 20,
            'page' => 1,
            'orderby' => 'created_at',
            'order' => 'DESC',
            'status' => '',
            'search' => '',
            'course' => '',
        );
        
        $args = wp_parse_args($args, $defaults);
        
        $where = "1=1";
        $where_args = array();
        
        if (!empty($args['status'])) {
            $where .= " AND status = %s";
            $where_args[] = $args['status'];
        }
        
        if (!empty($args['course'])) {
            $where .= " AND course_name LIKE %s";
            $where_args[] = '%' . $wpdb->esc_like($args['course']) . '%';
        }
        
        if (!empty($args['search'])) {
            $where .= " AND (first_name LIKE %s OR last_name LIKE %s OR email LIKE %s OR phone LIKE %s OR organization LIKE %s OR course_name LIKE %s)";
            $search_term = '%' . $wpdb->esc_like($args['search']) . '%';
            $where_args[] = $search_term;
            $where_args[] = $search_term;
            $where_args[] = $search_term;
            $where_args[] = $search_term;
            $where_args[] = $search_term;
            $where_args[] = $search_term;
        }
        
        $offset = ($args['page'] - 1) * $args['per_page'];
        
        $sql = "SELECT * FROM $table_name WHERE $where ORDER BY {$args['orderby']} {$args['order']} LIMIT %d OFFSET %d";
        $where_args[] = $args['per_page'];
        $where_args[] = $offset;
        
        if (!empty($where_args)) {
            $sql = $wpdb->prepare($sql, $where_args);
        }
        
        return $wpdb->get_results($sql, ARRAY_A);
    }
    
    /**
     * Get total count of registrations
     */
    public static function get_total_count($status = '', $search = '') {
        global $wpdb;
        $table_name = self::get_table_name();
        
        $where = "1=1";
        $where_args = array();
        
        if (!empty($status)) {
            $where .= " AND status = %s";
            $where_args[] = $status;
        }
        
        if (!empty($search)) {
            $where .= " AND (first_name LIKE %s OR last_name LIKE %s OR email LIKE %s OR phone LIKE %s OR organization LIKE %s OR course_name LIKE %s)";
            $search_term = '%' . $wpdb->esc_like($search) . '%';
            $where_args[] = $search_term;
            $where_args[] = $search_term;
            $where_args[] = $search_term;
            $where_args[] = $search_term;
            $where_args[] = $search_term;
            $where_args[] = $search_term;
        }
        
        $sql = "SELECT COUNT(*) FROM $table_name WHERE $where";
        
        if (!empty($where_args)) {
            $sql = $wpdb->prepare($sql, $where_args);
        }
        
        return $wpdb->get_var($sql);
    }
    
    /**
     * Delete registration
     */
    public static function delete_registration($id) {
        global $wpdb;
        $table_name = self::get_table_name();
        
        return $wpdb->delete(
            $table_name,
            array('id' => $id),
            array('%d')
        );
    }
    
    /**
     * Get client IP address
     */
    public static function get_client_ip() {
        $ip_keys = array(
            'HTTP_CLIENT_IP',
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_FORWARDED',
            'HTTP_X_CLUSTER_CLIENT_IP',
            'HTTP_FORWARDED_FOR',
            'HTTP_FORWARDED',
            'REMOTE_ADDR'
        );
        
        foreach ($ip_keys as $key) {
            if (array_key_exists($key, $_SERVER) === true) {
                foreach (explode(',', $_SERVER[$key]) as $ip) {
                    $ip = trim($ip);
                    if (filter_var($ip, FILTER_VALIDATE_IP) !== false) {
                        return $ip;
                    }
                }
            }
        }
        
        return 'UNKNOWN';
    }
}
