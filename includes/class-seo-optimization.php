<?php
/**
 * SEO Optimization Class
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

class Cynet_Registration_SEO {
    
    public function __construct() {
        // Add structured data for course registration
        add_action('wp_footer', array($this, 'add_structured_data'), 5);
        
        // Add meta tags
        add_action('wp_head', array($this, 'add_meta_tags'));
        
        // Add noscript fallback
        add_action('wp_footer', array($this, 'add_noscript_fallback'), 99);
    }
    
    /**
     * Add Schema.org structured data for course registration
     */
    public function add_structured_data() {
        // Only on LearnPress course pages
        if (!function_exists('learn_press_is_course') || !learn_press_is_course()) {
            return;
        }
        
        global $post;
        $course = learn_press_get_course($post->ID);
        
        if (!$course) {
            return;
        }
        
        $course_name = get_the_title($post->ID);
        $course_url = get_permalink($post->ID);
        $site_name = get_bloginfo('name');
        
        // Build structured data
        $structured_data = array(
            '@context' => 'https://schema.org',
            '@type' => 'Course',
            'name' => $course_name,
            'description' => get_the_excerpt($post->ID),
            'provider' => array(
                '@type' => 'Organization',
                'name' => $site_name,
                'sameAs' => home_url()
            ),
            'offers' => array(
                '@type' => 'Offer',
                'category' => 'Course Registration',
                'availability' => 'https://schema.org/InStock',
                'url' => $course_url
            ),
            'hasCourseInstance' => array(
                '@type' => 'CourseInstance',
                'courseMode' => array('online', 'onsite', 'blended'),
                'courseWorkload' => 'Variable',
                'instructor' => array(
                    '@type' => 'Organization',
                    'name' => $site_name
                )
            )
        );
        
        // Add price if available
        if (method_exists($course, 'get_price')) {
            $price = $course->get_price();
            if ($price) {
                $structured_data['offers']['price'] = $price;
                $structured_data['offers']['priceCurrency'] = 'KES';
            }
        }
        
        ?>
        <script type="application/ld+json">
        <?php echo json_encode($structured_data, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT); ?>
        </script>
        <?php
    }
    
    /**
     * Add meta tags for SEO
     */
    public function add_meta_tags() {
        if (!function_exists('learn_press_is_course') || !learn_press_is_course()) {
            return;
        }
        
        global $post;
        $course_name = get_the_title($post->ID);
        
        ?>
        <!-- Course Registration Meta Tags -->
        <meta name="course-registration" content="available">
        <meta property="og:type" content="website">
        <meta property="og:title" content="Register for <?php echo esc_attr($course_name); ?>">
        <meta property="og:description" content="Register your interest in <?php echo esc_attr($course_name); ?> at <?php echo esc_attr(get_bloginfo('name')); ?>">
        <link rel="canonical" href="<?php echo esc_url(get_permalink($post->ID)); ?>">
        <?php
    }
    
    /**
     * Add noscript fallback for accessibility and SEO
     */
    public function add_noscript_fallback() {
        if (!function_exists('learn_press_is_course') || !learn_press_is_course()) {
            return;
        }
        
        global $post;
        $course_name = get_the_title($post->ID);
        $contact_email = get_option('cynet_registration_email', 'info@cyneteastafrica.com');
        
        ?>
        <noscript>
            <div style="position: fixed; bottom: 20px; right: 20px; background: linear-gradient(135deg, rgba(0, 163, 211, 1) 0%, rgba(140, 195, 19, 1) 100%); color: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.2); max-width: 300px; z-index: 9999;">
                <h4 style="margin: 0 0 10px; font-size: 16px;">Register for this course</h4>
                <p style="margin: 0 0 15px; font-size: 14px; opacity: 0.9;">
                    To register for <strong><?php echo esc_html($course_name); ?></strong>, please contact us directly:
                </p>
                <a href="mailto:<?php echo esc_attr($contact_email); ?>?subject=Course Registration: <?php echo urlencode($course_name); ?>" 
                   style="display: block; background: white; color: #00a3d3; text-align: center; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: 600;">
                    📧 Email Us
                </a>
                <p style="margin: 15px 0 0; font-size: 12px; opacity: 0.8;">
                    Or call us to register
                </p>
            </div>
        </noscript>
        <?php
    }
}

// Initialize
new Cynet_Registration_SEO();
