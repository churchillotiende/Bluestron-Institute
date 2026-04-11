<?php
// Exit if accessed directly
if (!defined('ABSPATH')) { exit; }
?>
<div class="tcr-modal-overlay" id="tcrModalOverlay" role="dialog" aria-modal="true"
     aria-labelledby="tcr-modal-title" aria-describedby="tcr-modal-description">
    <div class="tcr-modal-container">

        <div class="tcr-modal-inner">

            <!-- Left panel: branding + info -->
            <aside class="tcr-modal-sidebar">
                <div class="tcr-sidebar-content">
                    <div class="tcr-sidebar-logo">BI</div>
                    <h2 id="tcr-modal-title"><?php echo esc_html($atts['title']); ?></h2>
                    <p id="tcr-modal-description"><?php echo esc_html($atts['subtitle'] ?? 'Complete the form to secure your spot.'); ?></p>

                    <!-- Course name pill — populated by JS from LearnPress -->
                    <div id="tcr-course-display" class="tcr-course-pill" style="display:none;" aria-live="polite">
                        <span>&#128218;</span>
                        <span id="tcr-course-display-name"></span>
                    </div>

                    <ul class="tcr-sidebar-features">
                        <li><span>&#10003;</span> Confirmation email sent instantly</li>
                        <li><span>&#10003;</span> Flexible training modes</li>
                        <li><span>&#10003;</span> Group bookings welcome</li>
                    </ul>
                </div>

                <!-- Close button inside sidebar — white on gradient, always visible -->
                <button class="tcr-close-btn" onclick="closeTcrModal()" aria-label="Close registration form">
                    &#10005;
                </button>
            </aside>

            <!-- Right panel: form -->
            <main class="tcr-modal-body">
                <form id="tcrRegistrationForm" aria-label="Course registration form" novalidate>
                    <!-- Hidden fields — populated by LearnPress integration JS -->
                    <input type="hidden" id="tcr-courseName" name="courseName" value="">
                    <input type="hidden" id="tcr-courseCategory" name="courseCategory" value="">

                    <div class="tcr-form-row">
                        <div class="tcr-form-group">
                            <label for="tcr-firstName">First Name <span class="tcr-req">*</span></label>
                            <input type="text" id="tcr-firstName" name="firstName" placeholder="John" required>
                            <div class="tcr-error-message" role="alert"></div>
                        </div>
                        <div class="tcr-form-group">
                            <label for="tcr-lastName">Last Name <span class="tcr-req">*</span></label>
                            <input type="text" id="tcr-lastName" name="lastName" placeholder="Doe" required>
                            <div class="tcr-error-message" role="alert"></div>
                        </div>
                    </div>

                    <div class="tcr-form-row">
                        <div class="tcr-form-group">
                            <label for="tcr-email">Email Address <span class="tcr-req">*</span></label>
                            <input type="email" id="tcr-email" name="email" placeholder="john@example.com" required>
                            <div class="tcr-error-message" role="alert"></div>
                        </div>
                        <div class="tcr-form-group">
                            <label for="tcr-phone">Phone Number <span class="tcr-req">*</span></label>
                            <input type="tel" id="tcr-phone" name="phone" placeholder="+254 700 000 000" required>
                            <div class="tcr-error-message" role="alert"></div>
                        </div>
                    </div>

                    <div class="tcr-form-row">
                        <div class="tcr-form-group">
                            <label for="tcr-organization">Organization</label>
                            <input type="text" id="tcr-organization" name="organization" placeholder="Your company">
                        </div>
                        <div class="tcr-form-group">
                            <label for="tcr-jobTitle">Job Title</label>
                            <input type="text" id="tcr-jobTitle" name="jobTitle" placeholder="Your role">
                        </div>
                    </div>

                    <div class="tcr-form-row">
                        <div class="tcr-form-group">
                            <label for="tcr-trainingMode">Training Mode</label>
                            <select id="tcr-trainingMode" name="trainingMode">
                                <option value="">Select mode</option>
                                <option value="Online">Online</option>
                                <option value="In-Person">In-Person</option>
                                <option value="Hybrid">Hybrid</option>
                            </select>
                        </div>
                        <div class="tcr-form-group">
                            <label for="tcr-participants">No. of Participants</label>
                            <input type="number" id="tcr-participants" name="participants" min="1" value="1">
                        </div>
                    </div>

                    <div class="tcr-form-row">
                        <div class="tcr-form-group">
                            <label for="tcr-startDate">Training Start Date</label>
                            <input type="date" id="tcr-startDate" name="startDate" min="<?php echo date('Y-m-d'); ?>">
                            <div class="tcr-error-message" role="alert"></div>
                        </div>
                        <div class="tcr-form-group">
                            <label for="tcr-endDate">Training End Date</label>
                            <input type="date" id="tcr-endDate" name="endDate" min="<?php echo date('Y-m-d'); ?>">
                            <div class="tcr-error-message" role="alert"></div>
                        </div>
                    </div>

                    <div class="tcr-form-group">
                        <label for="tcr-message">Additional Information</label>
                        <textarea id="tcr-message" name="message" rows="2"
                                  placeholder="Any specific requirements or questions?"></textarea>
                    </div>

                    <button type="submit" class="tcr-submit-btn">
                        <?php _e('Submit Registration', 'training-course-registration'); ?>
                    </button>
                </form>

                <div class="tcr-loading" role="status" aria-live="polite">
                    <div class="tcr-spinner"></div>
                    <p>Submitting your registration...</p>
                </div>

                <div class="tcr-success-message" role="status" aria-live="polite">
                    <div class="tcr-success-icon">&#10003;</div>
                    <h3>Registration Received!</h3>
                    <p><?php echo esc_html(get_option('tcr_success_message', 'Thank you! We will be in touch shortly with confirmation details.')); ?></p>
                </div>
            </main>

        </div>
    </div>
</div>
