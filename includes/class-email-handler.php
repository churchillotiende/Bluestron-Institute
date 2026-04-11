<?php
/**
 * Email Handler Class
 */

if (!defined('ABSPATH')) {
    exit;
}

class TCR_Email_Handler {

    public static function send_admin_notification($data, $registration_id) {
        $admin_email = get_option('tcr_email', 'info@bluestroninstitute.com');
        $send_admin  = get_option('tcr_send_admin_email', '1');
        if ($send_admin !== '1') return false;

        $subject = 'New Course Registration - ' . $data['firstName'] . ' ' . $data['lastName'];
        if (!empty($data['courseName'])) {
            $subject .= ' (' . $data['courseName'] . ')';
        }

        $headers = array(
            'Content-Type: text/html; charset=UTF-8',
            'From: ' . get_bloginfo('name') . ' <' . get_option('admin_email') . '>',
        );

        return wp_mail($admin_email, $subject, self::get_admin_email_template($data, $registration_id), $headers);
    }

    public static function send_user_confirmation($data) {
        $send_user = get_option('tcr_send_user_email', '1');
        if ($send_user !== '1') return false;

        $subject = 'Thank you for your registration - ' . get_bloginfo('name');
        $headers = array(
            'Content-Type: text/html; charset=UTF-8',
            'From: ' . get_bloginfo('name') . ' <' . get_option('admin_email') . '>',
        );

        return wp_mail($data['email'], $subject, self::get_user_email_template($data), $headers);
    }

    private static function get_admin_email_template($data, $registration_id) {
        $site_name = get_bloginfo('name');
        $site_url  = home_url();
        $admin_url = admin_url('admin.php?page=tcr&action=view&id=' . $registration_id);
        ob_start();
        ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background: #f4f4f4; }
        .container { max-width: 600px; margin: 20px auto; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 6px rgba(0,0,0,.08); }
        .header { background: linear-gradient(135deg, #1A1A6E 0%, #E8401C 100%); color: #fff; padding: 30px 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 24px; }
        .content { padding: 30px 20px; }
        .info-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .info-table th { background: #f8f9fa; text-align: left; padding: 12px; border-bottom: 2px solid #e0e0e0; font-weight: 600; width: 40%; color: #1A1A6E; }
        .info-table td { padding: 12px; border-bottom: 1px solid #e0e0e0; }
        .btn { display: inline-block; padding: 12px 30px; background: linear-gradient(135deg, #1A1A6E 0%, #E8401C 100%); color: #fff !important; text-decoration: none; border-radius: 6px; margin: 20px 0; font-weight: 600; }
        .footer { background: #f8f9fa; padding: 20px; text-align: center; font-size: 12px; color: #666; }
        .course-box { background: #f0f0ff; padding: 15px; border-left: 4px solid #1A1A6E; margin: 15px 0; border-radius: 0 6px 6px 0; }
    </style>
</head>
<body>
<div class="container">
    <div class="header"><h1>&#127891; New Course Registration!</h1></div>
    <div class="content">
        <p>Hello Admin,</p>
        <p>A new client has registered for a training course. Here are the details:</p>

        <?php if (!empty($data['courseName'])): ?>
        <div class="course-box">
            <strong style="color:#1A1A6E; font-size:16px;">Course: <?php echo esc_html($data['courseName']); ?></strong>
            <?php if (!empty($data['courseCategory'])): ?>
                <br><span style="color:#666;">Category: <?php echo esc_html($data['courseCategory']); ?></span>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <table class="info-table">
            <tr><th>Full Name:</th><td><?php echo esc_html($data['firstName'] . ' ' . $data['lastName']); ?></td></tr>
            <tr><th>Email:</th><td><a href="mailto:<?php echo esc_attr($data['email']); ?>"><?php echo esc_html($data['email']); ?></a></td></tr>
            <tr><th>Phone:</th><td><?php echo esc_html($data['phone']); ?></td></tr>
            <?php if (!empty($data['organization'])): ?>
            <tr><th>Organization:</th><td><?php echo esc_html($data['organization']); ?></td></tr>
            <?php endif; ?>
            <?php if (!empty($data['jobTitle'])): ?>
            <tr><th>Job Title:</th><td><?php echo esc_html($data['jobTitle']); ?></td></tr>
            <?php endif; ?>
            <?php if (!empty($data['trainingMode'])): ?>
            <tr><th>Training Mode:</th><td><?php echo esc_html($data['trainingMode']); ?></td></tr>
            <?php endif; ?>
            <?php if (!empty($data['startDate'])): ?>
            <tr><th>Training Start Date:</th><td><?php echo esc_html($data['startDate']); ?></td></tr>
            <?php endif; ?>
            <?php if (!empty($data['endDate'])): ?>
            <tr><th>Training End Date:</th><td><?php echo esc_html($data['endDate']); ?></td></tr>
            <?php endif; ?>
            <?php if (!empty($data['participants'])): ?>
            <tr><th>No. of Participants:</th><td><?php echo esc_html($data['participants']); ?></td></tr>
            <?php endif; ?>
            <?php if (!empty($data['message'])): ?>
            <tr><th>Message:</th><td><?php echo nl2br(esc_html($data['message'])); ?></td></tr>
            <?php endif; ?>
            <tr><th>Registration Date:</th><td><?php echo date('F j, Y g:i A'); ?></td></tr>
        </table>

        <p style="text-align:center;"><a href="<?php echo esc_url($admin_url); ?>" class="btn">View Full Details</a></p>
        <p style="color:#666;font-size:14px;margin-top:30px;"><strong>Action Required:</strong> Please follow up with this client as soon as possible.</p>
    </div>
    <div class="footer">
        <p>&copy; <?php echo date('Y'); ?> <?php echo esc_html($site_name); ?>. All rights reserved.</p>
        <p><a href="<?php echo esc_url($site_url); ?>" style="color:#1A1A6E;"><?php echo esc_html($site_url); ?></a></p>
    </div>
</div>
</body>
</html>
        <?php
        return ob_get_clean();
    }

    private static function get_user_email_template($data) {
        $site_name     = get_bloginfo('name');
        $site_url      = home_url();
        $contact_email = get_option('tcr_email', 'info@bluestroninstitute.com');
        ob_start();
        ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background: #f4f4f4; }
        .container { max-width: 600px; margin: 20px auto; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,.1); }
        .header { background: linear-gradient(135deg, #1A1A6E 0%, #E8401C 100%); color: #fff; padding: 40px 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 28px; }
        .content { padding: 40px 30px; }
        .welcome-box { background: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .course-box { background: #f0f0ff; padding: 20px; border-left: 4px solid #1A1A6E; margin: 20px 0; border-radius: 0 6px 6px 0; }
        .contact-box { text-align: center; background: #f8f9fa; padding: 15px; border-radius: 6px; }
        .footer { background: #f8f9fa; padding: 20px; text-align: center; font-size: 12px; color: #666; }
        a { color: #1A1A6E; }
    </style>
</head>
<body>
<div class="container">
    <div class="header"><h1>Thank You for Registering! &#127881;</h1></div>
    <div class="content">
        <p style="font-size:18px;">Dear <?php echo esc_html($data['firstName']); ?>,</p>
        <p>Thank you for your interest in our training programs! We have received your registration and our team will review it shortly.</p>

        <?php if (!empty($data['courseName'])): ?>
        <div class="course-box">
            <p style="margin:0;"><strong style="color:#1A1A6E;font-size:16px;">Course Registered:</strong></p>
            <p style="margin:10px 0 0;font-size:15px;"><?php echo esc_html($data['courseName']); ?></p>
            <?php if (!empty($data['startDate']) || !empty($data['endDate'])): ?>
            <p style="margin:8px 0 0; font-size:13px; color:#555;">
                <?php if (!empty($data['startDate'])): ?>Start: <?php echo esc_html($data['startDate']); ?><?php endif; ?>
                <?php if (!empty($data['endDate'])): ?> &nbsp;&bull;&nbsp; End: <?php echo esc_html($data['endDate']); ?><?php endif; ?>
            </p>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <div class="welcome-box">
            <p style="margin:0;"><strong>Your Registration Details:</strong></p>
            <p style="margin:10px 0 0;">
                <strong>Name:</strong> <?php echo esc_html($data['firstName'] . ' ' . $data['lastName']); ?><br>
                <strong>Email:</strong> <?php echo esc_html($data['email']); ?><br>
                <strong>Phone:</strong> <?php echo esc_html($data['phone']); ?>
                <?php if (!empty($data['organization'])): ?>
                <br><strong>Organization:</strong> <?php echo esc_html($data['organization']); ?>
                <?php endif; ?>
                <?php if (!empty($data['trainingMode'])): ?>
                <br><strong>Training Mode:</strong> <?php echo esc_html($data['trainingMode']); ?>
                <?php endif; ?>
            </p>
        </div>

        <p><strong>What happens next?</strong></p>
        <ul style="line-height:1.8;">
            <li>Our training coordinator will review your registration</li>
            <li>You'll receive an email within 24–48 hours with course details</li>
            <li>We'll provide you with payment options and schedules</li>
            <li>You'll get access to course materials upon confirmation</li>
        </ul>

        <p style="margin-top:30px;">If you have any questions, please contact us:</p>
        <div class="contact-box">
            &#128231; Email: <a href="mailto:<?php echo esc_attr($contact_email); ?>"><?php echo esc_html($contact_email); ?></a><br>
            &#127760; Website: <a href="<?php echo esc_url($site_url); ?>"><?php echo esc_html($site_url); ?></a>
        </div>

        <p style="margin-top:30px;">We're excited to have you join us!</p>
        <p>Best regards,<br><strong>The <?php echo esc_html($site_name); ?> Team</strong></p>
    </div>
    <div class="footer">
        <p>&copy; <?php echo date('Y'); ?> <?php echo esc_html($site_name); ?>. All rights reserved.</p>
        <p><a href="<?php echo esc_url($site_url); ?>"><?php echo esc_html($site_url); ?></a></p>
    </div>
</div>
</body>
</html>
        <?php
        return ob_get_clean();
    }
}
