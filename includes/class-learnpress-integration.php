<?php
/**
 * LearnPress Integration Class
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

class Cynet_Registration_LearnPress {
    
    public function __construct() {
        // Add LearnPress course data to form
        add_action('wp_footer', array($this, 'inject_course_data'));
        
        // Add custom button to course page
        add_action('learn-press/after-course-buttons', array($this, 'add_course_register_button'));
    }
    
    /**
     * Inject LearnPress course data into the registration modal
     */
    public function inject_course_data() {
        // Only on single course pages
        if (!function_exists('learn_press_is_course') || !learn_press_is_course()) {
            return;
        }
        
        global $post;
        $course = learn_press_get_course($post->ID);
        
        if (!$course) {
            return;
        }
        
        // Get course details
        $course_name = get_the_title($post->ID);
        $course_categories = wp_get_post_terms($post->ID, 'course_category');
        $course_category = !empty($course_categories) ? $course_categories[0]->name : '';
        
        ?>
        <script type="text/javascript">
        jQuery(document).ready(function($) {
            // When modal opens, populate course fields
            $(document).on('click', '[onclick*="openCynetModal"]', function() {
                setTimeout(function() {
                    $('#cynet-courseName').val('<?php echo esc_js($course_name); ?>');
                    $('#cynet-courseCategory').val('<?php echo esc_js($course_category); ?>');
                }, 100);
            });
            
            // Also populate on page load if modal exists
            if ($('#cynet-courseName').length) {
                $('#cynet-courseName').val('<?php echo esc_js($course_name); ?>');
                $('#cynet-courseCategory').val('<?php echo esc_js($course_category); ?>');
            }
        });
        </script>
        <?php
    }
    
    /**
     * Add custom register button to LearnPress course page
     */
    public function add_course_register_button() {
        global $post;
        
        // Check if course is already enrolled
        if (function_exists('learn_press_user_has_enrolled_course') && 
            learn_press_user_has_enrolled_course($post->ID, get_current_user_id())) {
            return;
        }
        
        ?>
        <button type="button" 
                class="button lp-button cynet-course-register-btn" 
                onclick="openCynetModal()"
                style="background: linear-gradient(135deg, rgba(0, 163, 211, 1) 0%, rgba(140, 195, 19, 1) 100%); 
                       color: white; 
                       border: none; 
                       margin-top: 10px;">
            <i class="fas fa-clipboard-list"></i> Register Interest
        </button>
        <?php
    }
}

// Initialize if LearnPress is active
if (class_exists('LearnPress')) {
    new Cynet_Registration_LearnPress();
}
