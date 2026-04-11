<?php
/**
 * AJAX Handler Class
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

class TCR_Ajax_Handler {
    
    public function __construct() {
        // AJAX actions for both logged in and non-logged in users
        add_action('wp_ajax_tcr_register_user', array($this, 'handle_registration'));
        add_action('wp_ajax_nopriv_tcr_register_user', array($this, 'handle_registration'));
        
        // Export action
        add_action('admin_post_tcr_export_registrations', array($this, 'export_registrations'));
    }
    
    /**
     * Handle registration AJAX request
     */
    public function handle_registration() {
        // Verify nonce
        if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'tcr_registration_nonce')) {
            wp_send_json_error(array(
                'message' => 'Security check failed. Please refresh the page and try again.',
            ), 403);
        }
        
        // Validate required fields
        $required_fields = array('firstName', 'lastName', 'email', 'phone');
        foreach ($required_fields as $field) {
            if (empty($_POST[$field])) {
                wp_send_json_error(array(
                    'message' => 'Please fill in all required fields.',
                    'field' => $field,
                ), 400);
            }
        }
        
        // Validate email format
        if (!is_email($_POST['email'])) {
            wp_send_json_error(array(
                'message' => 'Please enter a valid email address.',
                'field' => 'email',
            ), 400);
        }
        
        // Prepare data
        $registration_data = array(
            'firstName' => sanitize_text_field($_POST['firstName']),
            'lastName' => sanitize_text_field($_POST['lastName']),
            'email' => sanitize_email($_POST['email']),
            'phone' => sanitize_text_field($_POST['phone']),
            'organization' => isset($_POST['organization']) ? sanitize_text_field($_POST['organization']) : '',
            'jobTitle' => isset($_POST['jobTitle']) ? sanitize_text_field($_POST['jobTitle']) : '',
            'courseName' => isset($_POST['courseName']) ? sanitize_text_field($_POST['courseName']) : '',
            'courseCategory' => isset($_POST['courseCategory']) ? sanitize_text_field($_POST['courseCategory']) : '',
            'trainingMode' => isset($_POST['trainingMode']) ? sanitize_text_field($_POST['trainingMode']) : '',
            'preferredDate' => isset($_POST['preferredDate']) ? sanitize_text_field($_POST['preferredDate']) : '',
            'participants' => isset($_POST['participants']) ? intval($_POST['participants']) : 1,
            'message' => isset($_POST['message']) ? sanitize_textarea_field($_POST['message']) : '',
            'startDate' => isset($_POST['startDate']) ? sanitize_text_field($_POST['startDate']) : '',
            'endDate'   => isset($_POST['endDate'])   ? sanitize_text_field($_POST['endDate'])   : '',
        );
        
        // Insert into database
        $result = TCR_Database::insert_registration($registration_data);
        
        if (!$result['success']) {
            wp_send_json_error(array(
                'message' => 'Registration failed. Please try again later.',
                'error' => $result['error'],
            ), 500);
        }
        
        // Send admin notification email
        $admin_email_sent = TCR_Email_Handler::send_admin_notification(
            $registration_data,
            $result['id']
        );
        
        // Send user confirmation email
        $user_email_sent = TCR_Email_Handler::send_user_confirmation(
            $registration_data
        );
        
        // Log email sending status
        if (!$admin_email_sent) {
            error_log('TCR: Failed to send admin notification email');
        }
        
        if (!$user_email_sent) {
            error_log('TCR: Failed to send user confirmation email');
        }
        
        // Success response
        wp_send_json_success(array(
            'message' => get_option(
                'tcr_success_message',
                'Thank you for your registration! We will contact you soon with more details.'
            ),
            'registration_id' => $result['id'],
            'email_sent' => $user_email_sent,
        ));
    }
    
    /**
     * Export registrations to CSV
     */
    public function export_registrations() {
        // Check user permissions
        if (!current_user_can('manage_options')) {
            wp_die('You do not have permission to access this page.');
        }
        
        // Check nonce
        if (!isset($_GET['_wpnonce']) || !wp_verify_nonce($_GET['_wpnonce'], 'tcr_export_registrations')) {
            wp_die('Security check failed.');
        }
        
        // Get all registrations
        $registrations = TCR_Database::get_all_registrations(array(
            'per_page' => -1,
            'orderby' => 'created_at',
            'order' => 'DESC',
        ));
        
        // Set headers for CSV download
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=course-registrations-' . date('Y-m-d') . '.csv');
        
        // Create output stream
        $output = fopen('php://output', 'w');
        
        // Add UTF-8 BOM for Excel compatibility
        fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));
        
        // Add CSV headers
        fputcsv($output, array(
            'ID',
            'First Name',
            'Last Name',
            'Email',
            'Phone',
            'Organization',
            'Job Title',
            'Course Name',
            'Course Category',
            'Training Mode',
            'Training Start Date',
            'Training End Date',
            'Participants',
            'Message',
            'Status',
            'IP Address',
            'Registration Date',
        ));
        
        // Add data rows
        foreach ($registrations as $registration) {
            fputcsv($output, array(
                $registration['id'],
                $registration['first_name'],
                $registration['last_name'],
                $registration['email'],
                $registration['phone'],
                $registration['organization'],
                $registration['job_title'],
                $registration['course_name'],
                $registration['course_category'],
                $registration['training_mode'],
                $registration['training_start_date'],
                ['training_end_date'],
                $registration['number_of_participants'],
                $registration['message'],
                ucfirst($registration['status']),
                $registration['ip_address'],
                $registration['created_at'],
            ));
        }
        
        fclose($output);
        exit;
    }
}
