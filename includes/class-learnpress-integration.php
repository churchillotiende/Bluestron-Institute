<?php
/**
 * LearnPress Integration Class
 */

if (!defined('ABSPATH')) { exit; }

class TCR_LearnPress {

    public function __construct() {
        add_action('wp_footer', array($this, 'inject_course_data'), 999);
        add_action('learn-press/after-course-buttons', array($this, 'add_course_register_button'));
    }

    public function inject_course_data() {
        // Same check used by original Cynet code — most reliable
        if (!is_singular('lp_course')) return;

        $course_name     = get_the_title();
        $terms           = get_the_terms(get_the_ID(), 'course_category');
        $course_category = ($terms && !is_wp_error($terms)) ? $terms[0]->name : '';
        ?>
        <script type="text/javascript">
        (function($){
            // Decode HTML entities (handles apostrophes, &amp; etc in course names)
            function decodeHtml(html) {
                var t = document.createElement('textarea');
                t.innerHTML = html;
                return t.value;
            }

            // Set on window so frontend.js tcrApplyCourseData() can read them
            window.tcrCourseName     = decodeHtml('<?php echo esc_js($course_name); ?>');
            window.tcrCourseCategory = decodeHtml('<?php echo esc_js($course_category); ?>');

            // Apply immediately once DOM is ready
            $(document).ready(function() {
                if (window.tcrCourseName) {
                    $('#tcr-courseName').val(window.tcrCourseName);
                    $('#tcr-courseCategory').val(window.tcrCourseCategory || '');
                    $('#tcr-course-display-name').text(window.tcrCourseName);
                    $('#tcr-course-display').fadeIn(300);
                }
            });

            console.log('TCR Course:', window.tcrCourseName, '|', window.tcrCourseCategory);
        })(jQuery);
        </script>
        <?php
    }

    public function add_course_register_button() {
        if (!is_singular('lp_course')) return;
        ?>
        <button type="button" class="button lp-button tcr-reg-trigger-btn" onclick="openTcrModal()">
            Register Interest
        </button>
        <?php
    }
}

if (class_exists('LearnPress')) {
    new TCR_LearnPress();
}
