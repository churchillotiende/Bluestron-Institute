<?php
/**
 * Admin Panel Class
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

class Cynet_Registration_Admin {
    
    public function __construct() {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_init', array($this, 'register_settings'));
        add_action('admin_post_cynet_delete_registration', array($this, 'delete_registration'));
        add_action('admin_post_cynet_update_status', array($this, 'update_status'));
    }
    
    /**
     * Add admin menu pages
     */
    public function add_admin_menu() {
        add_menu_page(
            'Cynet Registrations',
            'Registrations',
            'manage_options',
            'cynet-registration',
            array($this, 'render_registrations_page'),
            'dashicons-groups',
            30
        );
        
        add_submenu_page(
            'cynet-registration',
            'All Registrations',
            'All Registrations',
            'manage_options',
            'cynet-registration',
            array($this, 'render_registrations_page')
        );
        
        add_submenu_page(
            'cynet-registration',
            'Settings',
            'Settings',
            'manage_options',
            'cynet-registration-settings',
            array($this, 'render_settings_page')
        );
    }
    
    /**
     * Register plugin settings
     */
    public function register_settings() {
        register_setting('cynet_registration_settings', 'cynet_registration_email');
        register_setting('cynet_registration_settings', 'cynet_registration_email_subject');
        register_setting('cynet_registration_settings', 'cynet_registration_send_admin_email');
        register_setting('cynet_registration_settings', 'cynet_registration_send_user_email');
        register_setting('cynet_registration_settings', 'cynet_registration_success_message');
    }
    
    /**
     * Render registrations page
     */
    public function render_registrations_page() {
        // Handle different actions
        $action = isset($_GET['action']) ? sanitize_text_field($_GET['action']) : 'list';
        
        switch ($action) {
            case 'view':
                $this->render_view_registration();
                break;
            default:
                $this->render_list_registrations();
                break;
        }
    }
    
    /**
     * Render list of registrations
     */
    private function render_list_registrations() {
        // Get pagination parameters
        $per_page = 20;
        $current_page = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
        $status_filter = isset($_GET['status']) ? sanitize_text_field($_GET['status']) : '';
        $search = isset($_GET['s']) ? sanitize_text_field($_GET['s']) : '';
        
        // Get registrations
        $registrations = Cynet_Registration_Database::get_all_registrations(array(
            'per_page' => $per_page,
            'page' => $current_page,
            'status' => $status_filter,
            'search' => $search,
        ));
        
        // Get total count for pagination
        $total_items = Cynet_Registration_Database::get_total_count($status_filter, $search);
        $total_pages = ceil($total_items / $per_page);
        
        // Get statistics
        $stats = Cynet_Registration_Database::get_statistics();
        
        ?>
        <div class="wrap">
            <h1 class="wp-heading-inline">Registrations</h1>
            <a href="<?php echo wp_nonce_url(admin_url('admin-post.php?action=cynet_export_registrations'), 'cynet_export_registrations'); ?>" class="page-title-action">Export CSV</a>
            <hr class="wp-header-end">
            
            <!-- Statistics Cards -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin: 20px 0;">
                <div style="background: linear-gradient(135deg, rgba(0, 163, 211, 1) 0%, rgba(140, 195, 19, 1) 100%); padding: 20px; border-radius: 8px; color: white;">
                    <h3 style="margin: 0 0 10px; font-size: 14px; opacity: 0.9;">Total Registrations</h3>
                    <p style="margin: 0; font-size: 32px; font-weight: bold;"><?php echo number_format($stats['total']); ?></p>
                </div>
                <div style="background: #FF9800; padding: 20px; border-radius: 8px; color: white;">
                    <h3 style="margin: 0 0 10px; font-size: 14px; opacity: 0.9;">Pending</h3>
                    <p style="margin: 0; font-size: 32px; font-weight: bold;"><?php echo number_format($stats['pending']); ?></p>
                </div>
                <div style="background: #2196F3; padding: 20px; border-radius: 8px; color: white;">
                    <h3 style="margin: 0 0 10px; font-size: 14px; opacity: 0.9;">Contacted</h3>
                    <p style="margin: 0; font-size: 32px; font-weight: bold;"><?php echo number_format($stats['contacted']); ?></p>
                </div>
                <div style="background: #9C27B0; padding: 20px; border-radius: 8px; color: white;">
                    <h3 style="margin: 0 0 10px; font-size: 14px; opacity: 0.9;">Today</h3>
                    <p style="margin: 0; font-size: 32px; font-weight: bold;"><?php echo number_format($stats['today']); ?></p>
                </div>
            </div>
            
            <!-- Filters -->
            <div class="tablenav top">
                <div class="alignleft actions">
                    <select name="status" onchange="window.location.href='<?php echo admin_url('admin.php?page=cynet-registration'); ?>&status=' + this.value">
                        <option value="">All Statuses</option>
                        <option value="pending" <?php selected($status_filter, 'pending'); ?>>Pending</option>
                        <option value="active" <?php selected($status_filter, 'active'); ?>>Active</option>
                    </select>
                </div>
                <div class="alignright">
                    <form method="get" style="display: inline;">
                        <input type="hidden" name="page" value="cynet-registration">
                        <input type="search" name="s" value="<?php echo esc_attr($search); ?>" placeholder="Search...">
                        <input type="submit" class="button" value="Search">
                    </form>
                </div>
            </div>
            
            <!-- Registrations Table -->
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th width="50">ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Course</th>
                        <th>Organization</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th width="120">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($registrations)): ?>
                        <tr>
                            <td colspan="9" style="text-align: center; padding: 40px;">
                                <p style="font-size: 16px; color: #666;">No registrations found.</p>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($registrations as $registration): ?>
                            <tr>
                                <td><?php echo esc_html($registration['id']); ?></td>
                                <td>
                                    <strong>
                                        <a href="<?php echo admin_url('admin.php?page=cynet-registration&action=view&id=' . $registration['id']); ?>">
                                            <?php echo esc_html($registration['first_name'] . ' ' . $registration['last_name']); ?>
                                        </a>
                                    </strong>
                                </td>
                                <td>
                                    <a href="mailto:<?php echo esc_attr($registration['email']); ?>">
                                        <?php echo esc_html($registration['email']); ?>
                                    </a>
                                </td>
                                <td><?php echo esc_html($registration['phone']); ?></td>
                                <td>
                                    <?php if (!empty($registration['course_name'])): ?>
                                        <strong><?php echo esc_html($registration['course_name']); ?></strong>
                                    <?php else: ?>
                                        <span style="color: #999;">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo esc_html($registration['organization'] ?: '-'); ?></td>
                                <td>
                                    <?php
                                    $status_colors = array(
                                        'pending' => '#FF9800',
                                        'contacted' => '#2196F3',
                                        'active' => '#4CAF50',
                                        'completed' => '#9C27B0',
                                        'cancelled' => '#f44336',
                                    );
                                    $color = isset($status_colors[$registration['status']]) ? $status_colors[$registration['status']] : '#999';
                                    ?>
                                    <span style="background: <?php echo $color; ?>; color: white; padding: 4px 10px; border-radius: 4px; font-size: 11px; font-weight: 600; text-transform: uppercase;">
                                        <?php echo esc_html($registration['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo esc_html(date('M j, Y', strtotime($registration['created_at']))); ?></td>
                                <td>
                                    <a href="<?php echo admin_url('admin.php?page=cynet-registration&action=view&id=' . $registration['id']); ?>" class="button button-small">View</a>
                                    <a href="<?php echo wp_nonce_url(admin_url('admin-post.php?action=cynet_delete_registration&id=' . $registration['id']), 'delete_registration_' . $registration['id']); ?>" 
                                       class="button button-small" 
                                       onclick="return confirm('Are you sure you want to delete this registration?');">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <div class="tablenav bottom">
                    <div class="tablenav-pages">
                        <span class="displaying-num"><?php echo number_format($total_items); ?> items</span>
                        <span class="pagination-links">
                            <?php
                            $base_url = admin_url('admin.php?page=cynet-registration');
                            if ($status_filter) $base_url .= '&status=' . $status_filter;
                            if ($search) $base_url .= '&s=' . urlencode($search);
                            
                            if ($current_page > 1):
                                echo '<a class="button" href="' . $base_url . '&paged=' . ($current_page - 1) . '">‹ Previous</a> ';
                            endif;
                            
                            echo '<span class="paging-input">Page <span class="current-page">' . $current_page . '</span> of <span class="total-pages">' . $total_pages . '</span></span> ';
                            
                            if ($current_page < $total_pages):
                                echo '<a class="button" href="' . $base_url . '&paged=' . ($current_page + 1) . '">Next ›</a>';
                            endif;
                            ?>
                        </span>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }
    
    /**
     * Render single registration view
     */
    private function render_view_registration() {
        if (!isset($_GET['id'])) {
            wp_die('Invalid registration ID.');
        }
        
        $id = intval($_GET['id']);
        $registration = Cynet_Registration_Database::get_registration($id);
        
        if (!$registration) {
            wp_die('Registration not found.');
        }
        
        ?>
        <div class="wrap">
            <h1>Registration Details</h1>
            <a href="<?php echo admin_url('admin.php?page=cynet-registration'); ?>" class="page-title-action">← Back to List</a>
            
            <div style="background: white; padding: 30px; margin-top: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                <table class="form-table">
                    <tr>
                        <th>Registration ID:</th>
                        <td><strong><?php echo esc_html($registration['id']); ?></strong></td>
                    </tr>
                    <tr>
                        <th>First Name:</th>
                        <td><?php echo esc_html($registration['first_name']); ?></td>
                    </tr>
                    <tr>
                        <th>Last Name:</th>
                        <td><?php echo esc_html($registration['last_name']); ?></td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td><a href="mailto:<?php echo esc_attr($registration['email']); ?>"><?php echo esc_html($registration['email']); ?></a></td>
                    </tr>
                    <tr>
                        <th>Phone:</th>
                        <td><?php echo esc_html($registration['phone']); ?></td>
                    </tr>
                    <?php if (!empty($registration['organization'])): ?>
                    <tr>
                        <th>Organization:</th>
                        <td><?php echo esc_html($registration['organization']); ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if (!empty($registration['job_title'])): ?>
                    <tr>
                        <th>Job Title:</th>
                        <td><?php echo esc_html($registration['job_title']); ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if (!empty($registration['course_name'])): ?>
                    <tr>
                        <th>Course Name:</th>
                        <td><strong style="color: #00a3d3;"><?php echo esc_html($registration['course_name']); ?></strong></td>
                    </tr>
                    <?php endif; ?>
                    <?php if (!empty($registration['course_category'])): ?>
                    <tr>
                        <th>Course Category:</th>
                        <td><?php echo esc_html($registration['course_category']); ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if (!empty($registration['training_mode'])): ?>
                    <tr>
                        <th>Training Mode:</th>
                        <td><?php echo esc_html($registration['training_mode']); ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if (!empty($registration['preferred_date'])): ?>
                    <tr>
                        <th>Preferred Date:</th>
                        <td><?php echo esc_html($registration['preferred_date']); ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if (!empty($registration['number_of_participants'])): ?>
                    <tr>
                        <th>Number of Participants:</th>
                        <td><?php echo esc_html($registration['number_of_participants']); ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if (!empty($registration['message'])): ?>
                    <tr>
                        <th>Message:</th>
                        <td><?php echo nl2br(esc_html($registration['message'])); ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr>
                        <th>Status:</th>
                        <td>
                            <form method="post" action="<?php echo admin_url('admin-post.php'); ?>" style="display: inline;">
                                <input type="hidden" name="action" value="cynet_update_status">
                                <input type="hidden" name="id" value="<?php echo $registration['id']; ?>">
                                <?php wp_nonce_field('update_status_' . $registration['id']); ?>
                                <select name="status" onchange="this.form.submit()">
                                    <option value="pending" <?php selected($registration['status'], 'pending'); ?>>Pending</option>
                                    <option value="contacted" <?php selected($registration['status'], 'contacted'); ?>>Contacted</option>
                                    <option value="active" <?php selected($registration['status'], 'active'); ?>>Active/Enrolled</option>
                                    <option value="completed" <?php selected($registration['status'], 'completed'); ?>>Completed</option>
                                    <option value="cancelled" <?php selected($registration['status'], 'cancelled'); ?>>Cancelled</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                    <tr>
                        <th>IP Address:</th>
                        <td><?php echo esc_html($registration['ip_address']); ?></td>
                    </tr>
                    <tr>
                        <th>User Agent:</th>
                        <td style="word-break: break-all;"><?php echo esc_html($registration['user_agent']); ?></td>
                    </tr>
                    <tr>
                        <th>Registration Date:</th>
                        <td><?php echo esc_html(date('F j, Y g:i A', strtotime($registration['created_at']))); ?></td>
                    </tr>
                    <tr>
                        <th>Last Updated:</th>
                        <td><?php echo esc_html(date('F j, Y g:i A', strtotime($registration['updated_at']))); ?></td>
                    </tr>
                </table>
                
                <p style="margin-top: 30px;">
                    <a href="<?php echo wp_nonce_url(admin_url('admin-post.php?action=cynet_delete_registration&id=' . $registration['id']), 'delete_registration_' . $registration['id']); ?>" 
                       class="button button-secondary" 
                       onclick="return confirm('Are you sure you want to delete this registration?');">Delete Registration</a>
                </p>
            </div>
        </div>
        <?php
    }
    
    /**
     * Render settings page
     */
    public function render_settings_page() {
        if (isset($_GET['settings-updated'])) {
            add_settings_error('cynet_registration_messages', 'cynet_registration_message', 'Settings saved successfully.', 'updated');
        }
        
        settings_errors('cynet_registration_messages');
        ?>
        <div class="wrap">
            <h1>Registration Settings</h1>
            
            <form method="post" action="options.php">
                <?php
                settings_fields('cynet_registration_settings');
                ?>
                
                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="cynet_registration_email">Admin Email Address</label>
                        </th>
                        <td>
                            <input type="email" 
                                   name="cynet_registration_email" 
                                   id="cynet_registration_email" 
                                   value="<?php echo esc_attr(get_option('cynet_registration_email', 'info@cyneteastafrica.com')); ?>" 
                                   class="regular-text">
                            <p class="description">Email address to receive registration notifications.</p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="cynet_registration_email_subject">Admin Email Subject</label>
                        </th>
                        <td>
                            <input type="text" 
                                   name="cynet_registration_email_subject" 
                                   id="cynet_registration_email_subject" 
                                   value="<?php echo esc_attr(get_option('cynet_registration_email_subject', 'New Registration - {name}')); ?>" 
                                   class="regular-text">
                            <p class="description">Available variables: {name}, {first_name}, {last_name}, {email}, {phone}, {date}, {time}, {site_name}</p>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">Send Admin Email</th>
                        <td>
                            <label>
                                <input type="checkbox" 
                                       name="cynet_registration_send_admin_email" 
                                       value="1" 
                                       <?php checked(get_option('cynet_registration_send_admin_email', '1'), '1'); ?>>
                                Send email notification to admin on new registrations
                            </label>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">Send User Email</th>
                        <td>
                            <label>
                                <input type="checkbox" 
                                       name="cynet_registration_send_user_email" 
                                       value="1" 
                                       <?php checked(get_option('cynet_registration_send_user_email', '1'), '1'); ?>>
                                Send confirmation email to users
                            </label>
                        </td>
                    </tr>
                    
                    <tr>
                        <th scope="row">
                            <label for="cynet_registration_success_message">Success Message</label>
                        </th>
                        <td>
                            <textarea name="cynet_registration_success_message" 
                                      id="cynet_registration_success_message" 
                                      rows="3" 
                                      class="large-text"><?php echo esc_textarea(get_option('cynet_registration_success_message', 'Thank you for your registration! We will contact you soon with more details about the course.')); ?></textarea>
                            <p class="description">Message shown to users after successful registration.</p>
                        </td>
                    </tr>
                </table>
                
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
    
    /**
     * Handle registration deletion
     */
    public function delete_registration() {
        if (!current_user_can('manage_options')) {
            wp_die('You do not have permission to perform this action.');
        }
        
        if (!isset($_GET['id'])) {
            wp_die('Invalid registration ID.');
        }
        
        $id = intval($_GET['id']);
        
        if (!wp_verify_nonce($_GET['_wpnonce'], 'delete_registration_' . $id)) {
            wp_die('Security check failed.');
        }
        
        Cynet_Registration_Database::delete_registration($id);
        
        wp_redirect(admin_url('admin.php?page=cynet-registration&deleted=1'));
        exit;
    }
    
    /**
     * Handle status update
     */
    public function update_status() {
        if (!current_user_can('manage_options')) {
            wp_die('You do not have permission to perform this action.');
        }
        
        if (!isset($_POST['id']) || !isset($_POST['status'])) {
            wp_die('Invalid request.');
        }
        
        $id = intval($_POST['id']);
        
        if (!wp_verify_nonce($_POST['_wpnonce'], 'update_status_' . $id)) {
            wp_die('Security check failed.');
        }
        
        $status = sanitize_text_field($_POST['status']);
        Cynet_Registration_Database::update_status($id, $status);
        
        wp_redirect(admin_url('admin.php?page=cynet-registration&action=view&id=' . $id . '&updated=1'));
        exit;
    }
}
