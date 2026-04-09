<?php
/**
 * Email Handler Class
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

class Cynet_Registration_Email_Handler {
    
    /**
     * Send admin notification email
     */
    public static function send_admin_notification($data, $registration_id) {
        $admin_email = get_option('cynet_registration_email', 'info@cyneteastafrica.com');
        $send_admin = get_option('cynet_registration_send_admin_email', '1');
        
        if ($send_admin !== '1') {
            return false;
        }
        
        $subject = 'New Course Registration - ' . $data['firstName'] . ' ' . $data['lastName'];
        if (!empty($data['courseName'])) {
            $subject .= ' (' . $data['courseName'] . ')';
        }
        
        $message = self::get_admin_email_template($data, $registration_id);
        
        $headers = array(
            'Content-Type: text/html; charset=UTF-8',
            'From: ' . get_bloginfo('name') . ' <' . get_option('admin_email') . '>',
        );
        
        return wp_mail($admin_email, $subject, $message, $headers);
    }
    
    /**
     * Send user confirmation email
     */
    public static function send_user_confirmation($data) {
        $send_user = get_option('cynet_registration_send_user_email', '1');
        
        if ($send_user !== '1') {
            return false;
        }
        
        $subject = 'Thank you for your registration - ' . get_bloginfo('name');
        $message = self::get_user_email_template($data);
        
        $headers = array(
            'Content-Type: text/html; charset=UTF-8',
            'From: ' . get_bloginfo('name') . ' <' . get_option('admin_email') . '>',
        );
        
        return wp_mail($data['email'], $subject, $message, $headers);
    }
    
    /**
     * Get admin email template
     */
    private static function get_admin_email_template($data, $registration_id) {
        $site_name = get_bloginfo('name');
        $site_url = home_url();
        $admin_url = admin_url('admin.php?page=cynet-registration&action=view&id=' . $registration_id);
        
        ob_start();
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <style>
                body {
                    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
                    line-height: 1.6;
                    color: #333;
                    margin: 0;
                    padding: 0;
                    background-color: #f4f4f4;
                }
                .container {
                    max-width: 600px;
                    margin: 20px auto;
                    background: white;
                    border-radius: 8px;
                    overflow: hidden;
                    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                }
                .header {
                    background: linear-gradient(135deg, rgba(0, 163, 211, 1) 0%, rgba(140, 195, 19, 1) 100%);
                    color: white;
                    padding: 30px 20px;
                    text-align: center;
                }
                .header h1 {
                    margin: 0;
                    font-size: 24px;
                }
                .content {
                    padding: 30px 20px;
                }
                .info-table {
                    width: 100%;
                    border-collapse: collapse;
                    margin: 20px 0;
                }
                .info-table th {
                    background-color: #f8f9fa;
                    text-align: left;
                    padding: 12px;
                    border-bottom: 2px solid #e0e0e0;
                    font-weight: 600;
                    width: 40%;
                }
                .info-table td {
                    padding: 12px;
                    border-bottom: 1px solid #e0e0e0;
                }
                .button {
                    display: inline-block;
                    padding: 12px 30px;
                    background: linear-gradient(135deg, rgba(0, 163, 211, 1) 0%, rgba(140, 195, 19, 1) 100%);
                    color: white;
                    text-decoration: none;
                    border-radius: 6px;
                    margin: 20px 0;
                }
                .footer {
                    background-color: #f8f9fa;
                    padding: 20px;
                    text-align: center;
                    font-size: 12px;
                    color: #666;
                }
                .course-highlight {
                    background: #f0f8ff;
                    padding: 15px;
                    border-left: 4px solid #00a3d3;
                    margin: 15px 0;
                }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>🎓 New Course Registration!</h1>
                </div>
                <div class="content">
                    <p>Hello Admin,</p>
                    <p>A new client has registered for a training course. Here are the details:</p>
                    
                    <?php if (!empty($data['courseName'])): ?>
                    <div class="course-highlight">
                        <strong style="color: #00a3d3; font-size: 16px;">Course: <?php echo esc_html($data['courseName']); ?></strong>
                        <?php if (!empty($data['courseCategory'])): ?>
                        <br><span style="color: #666;">Category: <?php echo esc_html($data['courseCategory']); ?></span>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                    
                    <table class="info-table">
                        <tr>
                            <th>Full Name:</th>
                            <td><?php echo esc_html($data['firstName'] . ' ' . $data['lastName']); ?></td>
                        </tr>
                        <tr>
                            <th>Email:</th>
                            <td><a href="mailto:<?php echo esc_attr($data['email']); ?>"><?php echo esc_html($data['email']); ?></a></td>
                        </tr>
                        <tr>
                            <th>Phone:</th>
                            <td><?php echo esc_html($data['phone']); ?></td>
                        </tr>
                        <?php if (!empty($data['organization'])): ?>
                        <tr>
                            <th>Organization:</th>
                            <td><?php echo esc_html($data['organization']); ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if (!empty($data['jobTitle'])): ?>
                        <tr>
                            <th>Job Title:</th>
                            <td><?php echo esc_html($data['jobTitle']); ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if (!empty($data['trainingMode'])): ?>
                        <tr>
                            <th>Training Mode:</th>
                            <td><?php echo esc_html($data['trainingMode']); ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if (!empty($data['preferredDate'])): ?>
                        <tr>
                            <th>Preferred Date:</th>
                            <td><?php echo esc_html($data['preferredDate']); ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if (!empty($data['participants'])): ?>
                        <tr>
                            <th>Number of Participants:</th>
                            <td><?php echo esc_html($data['participants']); ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if (!empty($data['message'])): ?>
                        <tr>
                            <th>Message:</th>
                            <td><?php echo nl2br(esc_html($data['message'])); ?></td>
                        </tr>
                        <?php endif; ?>
                        <tr>
                            <th>Registration Date:</th>
                            <td><?php echo date('F j, Y g:i A'); ?></td>
                        </tr>
                        <tr>
                            <th>IP Address:</th>
                            <td><?php echo esc_html(Cynet_Registration_Database::get_client_ip()); ?></td>
                        </tr>
                    </table>
                    
                    <p style="text-align: center;">
                        <a href="<?php echo esc_url($admin_url); ?>" class="button">View Full Details</a>
                    </p>
                    
                    <p style="color: #666; font-size: 14px; margin-top: 30px;">
                        <strong>Action Required:</strong> Please follow up with this client as soon as possible.
                    </p>
                </div>
                <div class="footer">
                    <p>&copy; <?php echo date('Y'); ?> <?php echo esc_html($site_name); ?>. All rights reserved.</p>
                    <p><a href="<?php echo esc_url($site_url); ?>" style="color: #00a3d3;"><?php echo esc_html($site_url); ?></a></p>
                </div>
            </div>
        </body>
        </html>
        <?php
        return ob_get_clean();
    }
    
    /**
     * Get user email template
     */
    private static function get_user_email_template($data) {
        $site_name = get_bloginfo('name');
        $site_url = home_url();
        $contact_email = get_option('cynet_registration_email', 'info@cyneteastafrica.com');
        
        ob_start();
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <style>
                body {
                    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
                    line-height: 1.6;
                    color: #333;
                    margin: 0;
                    padding: 0;
                    background-color: #f4f4f4;
                }
                .container {
                    max-width: 600px;
                    margin: 20px auto;
                    background: white;
                    border-radius: 8px;
                    overflow: hidden;
                    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                }
                .header {
                    background: linear-gradient(135deg, rgba(0, 163, 211, 1) 0%, rgba(140, 195, 19, 1) 100%);
                    color: white;
                    padding: 40px 20px;
                    text-align: center;
                }
                .header h1 {
                    margin: 0;
                    font-size: 28px;
                }
                .content {
                    padding: 40px 30px;
                }
                .welcome-box {
                    background-color: #f8f9fa;
                    padding: 20px;
                    border-radius: 8px;
                    margin: 20px 0;
                }
                .course-box {
                    background: #f0f8ff;
                    padding: 20px;
                    border-left: 4px solid #00a3d3;
                    margin: 20px 0;
                }
                .footer {
                    background-color: #f8f9fa;
                    padding: 20px;
                    text-align: center;
                    font-size: 12px;
                    color: #666;
                }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>Thank You for Registering! 🎉</h1>
                </div>
                <div class="content">
                    <p style="font-size: 18px;">Dear <?php echo esc_html($data['firstName']); ?>,</p>
                    
                    <p>Thank you for your interest in our training programs! We have received your registration and our team will review it shortly.</p>
                    
                    <?php if (!empty($data['courseName'])): ?>
                    <div class="course-box">
                        <p style="margin: 0;"><strong style="color: #00a3d3; font-size: 16px;">Course Registered:</strong></p>
                        <p style="margin: 10px 0 0 0; font-size: 15px;">
                            <?php echo esc_html($data['courseName']); ?>
                        </p>
                    </div>
                    <?php endif; ?>
                    
                    <div class="welcome-box">
                        <p style="margin: 0;"><strong>Your Registration Details:</strong></p>
                        <p style="margin: 10px 0 0 0;">
                            <strong>Name:</strong> <?php echo esc_html($data['firstName'] . ' ' . $data['lastName']); ?><br>
                            <strong>Email:</strong> <?php echo esc_html($data['email']); ?><br>
                            <strong>Phone:</strong> <?php echo esc_html($data['phone']); ?>
                            <?php if (!empty($data['organization'])): ?>
                            <br><strong>Organization:</strong> <?php echo esc_html($data['organization']); ?>
                            <?php endif; ?>
                        </p>
                    </div>
                    
                    <p><strong>What happens next?</strong></p>
                    <ul style="line-height: 1.8;">
                        <li>Our training coordinator will review your registration</li>
                        <li>You'll receive an email within 24-48 hours with course details</li>
                        <li>We'll provide you with payment options and schedules</li>
                        <li>You'll get access to course materials upon confirmation</li>
                    </ul>
                    
                    <p style="margin-top: 30px;">
                        If you have any questions or need immediate assistance, please don't hesitate to contact us:
                    </p>
                    
                    <p style="text-align: center; background: #f8f9fa; padding: 15px; border-radius: 6px;">
                        📧 Email: <a href="mailto:<?php echo esc_attr($contact_email); ?>" style="color: #00a3d3; font-weight: 600;"><?php echo esc_html($contact_email); ?></a><br>
                        🌐 Website: <a href="<?php echo esc_url($site_url); ?>" style="color: #00a3d3; font-weight: 600;"><?php echo esc_html($site_url); ?></a>
                    </p>
                    
                    <p style="margin-top: 30px;">
                        We're excited to have you join us!
                    </p>
                    
                    <p style="margin-top: 20px;">
                        Best regards,<br>
                        <strong>The <?php echo esc_html($site_name); ?> Team</strong>
                    </p>
                </div>
                <div class="footer">
                    <p>&copy; <?php echo date('Y'); ?> <?php echo esc_html($site_name); ?>. All rights reserved.</p>
                    <p><a href="<?php echo esc_url($site_url); ?>" style="color: #00a3d3;"><?php echo esc_html($site_url); ?></a></p>
                </div>
            </div>
        </body>
        </html>
        <?php
        return ob_get_clean();
    }
}
