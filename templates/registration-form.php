<!-- Cynet Course Registration Form - Final Fixed Version -->
<div class="cynet-modal-overlay" 
     id="cynetModalOverlay" 
     role="dialog" 
     aria-modal="true" 
     aria-labelledby="cynet-modal-title"
     aria-describedby="cynet-modal-description">
    <div class="cynet-modal-container">
        <button class="cynet-close-btn" 
                onclick="closeCynetModal()" 
                aria-label="Close registration form">
            ✕
        </button>

        <header class="cynet-modal-header">
            <h2 id="cynet-modal-title"><?php echo esc_html($atts['title']); ?></h2>
            <p id="cynet-modal-description"><?php echo esc_html($atts['subtitle']); ?></p>
            <div id="cynet-course-display" style="display: none; margin-top: 15px; padding: 12px 20px; background: rgba(255,255,255,0.2); border-radius: 8px; font-size: 15px;" aria-live="polite">
                <strong>📚 Course:</strong> <span id="cynet-course-display-name"></span>
            </div>
        </header>

        <main class="cynet-modal-body">
            <form id="cynetRegistrationForm" aria-label="Course registration form">
                <!-- Hidden fields for course info -->
                <input type="hidden" id="cynet-courseName" name="courseName" value="<?php echo isset($_GET['course_name']) ? esc_attr($_GET['course_name']) : ''; ?>">
                <input type="hidden" id="cynet-courseCategory" name="courseCategory" value="<?php echo isset($_GET['course_category']) ? esc_attr($_GET['course_category']) : ''; ?>">
                
                <div class="cynet-form-row">
                    <div class="cynet-form-group">
                        <label for="cynet-firstName">First Name <span style="color: #f44336;">*</span></label>
                        <input type="text" 
                               id="cynet-firstName" 
                               name="firstName" 
                               placeholder="John" 
                               required>
                        <div class="cynet-error-message" role="alert"></div>
                    </div>

                    <div class="cynet-form-group">
                        <label for="cynet-lastName">Last Name <span style="color: #f44336;">*</span></label>
                        <input type="text" 
                               id="cynet-lastName" 
                               name="lastName" 
                               placeholder="Doe" 
                               required>
                        <div class="cynet-error-message" role="alert"></div>
                    </div>
                </div>

                <div class="cynet-form-group">
                    <label for="cynet-email">Email Address <span style="color: #f44336;">*</span></label>
                    <input type="email" 
                           id="cynet-email" 
                           name="email" 
                           placeholder="john.doe@example.com" 
                           required>
                    <div class="cynet-error-message" role="alert"></div>
                </div>

                <div class="cynet-form-group">
                    <label for="cynet-phone">Phone Number <span style="color: #f44336;">*</span></label>
                    <input type="tel" 
                           id="cynet-phone" 
                           name="phone" 
                           placeholder="+254 700 000 000" 
                           required>
                    <div class="cynet-error-message" role="alert"></div>
                </div>

                <div class="cynet-form-group">
                    <label for="cynet-organization">Organization / Company</label>
                    <input type="text" 
                           id="cynet-organization" 
                           name="organization" 
                           placeholder="Your organization">
                    <div class="cynet-error-message" role="alert"></div>
                </div>

                <div class="cynet-form-group">
                    <label for="cynet-jobTitle">Job Title / Role</label>
                    <input type="text" 
                           id="cynet-jobTitle" 
                           name="jobTitle" 
                           placeholder="Your position">
                    <div class="cynet-error-message" role="alert"></div>
                </div>

                <div class="cynet-form-row">
                    <div class="cynet-form-group">
                        <label for="cynet-trainingMode">Training Mode</label>
                        <select id="cynet-trainingMode" name="trainingMode">
                            <option value="">Select mode</option>
                            <option value="Online">Online</option>
                            <option value="In-Person">In-Person</option>
                            <option value="Hybrid">Hybrid</option>
                        </select>
                        <div class="cynet-error-message" role="alert"></div>
                    </div>

                    <div class="cynet-form-group">
                        <label for="cynet-participants">Participants</label>
                        <input type="number" 
                               id="cynet-participants" 
                               name="participants" 
                               min="1" 
                               value="1" 
                               placeholder="1">
                        <div class="cynet-error-message" role="alert"></div>
                    </div>
                </div>

                <div class="cynet-form-group">
                    <label for="cynet-preferredDate">Preferred Date</label>
                    <input type="date" 
                           id="cynet-preferredDate" 
                           name="preferredDate"
                           min="<?php echo date('Y-m-d'); ?>">
                    <div class="cynet-error-message" role="alert"></div>
                    <small style="display: block; margin-top: 4px; color: #666; font-size: 12px;">
                        Leave blank if flexible
                    </small>
                </div>

                <div class="cynet-form-group">
                    <label for="cynet-message">Additional Information</label>
                    <textarea id="cynet-message" 
                              name="message" 
                              rows="3" 
                              placeholder="Any specific requirements or questions?"></textarea>
                    <div class="cynet-error-message" role="alert"></div>
                </div>

                <button type="submit" class="cynet-submit-btn">Submit Registration</button>
            </form>

            <div class="cynet-loading" role="status" aria-live="polite">
                <div class="cynet-spinner"></div>
                <p>Submitting your registration...</p>
            </div>

            <div class="cynet-success-message" role="status" aria-live="polite">
                <div class="cynet-success-icon">✓</div>
                <h3>Registration Received!</h3>
                <p><?php echo esc_html(get_option('cynet_registration_success_message', 'Thank you for your registration! We will contact you soon with more details.')); ?></p>
            </div>
        </main>
    </div>
</div>

<style>
/* Clean form styling - no SVG icons */
.cynet-input-wrapper,
.cynet-input-wrapper svg,
.cynet-form-group svg {
    display: none !important;
}

.cynet-form-group input,
.cynet-form-group textarea {
    width: 100%;
    padding: 14px 16px !important;
    border: 2px solid #e0e0e0;
    border-radius: 12px;
    font-size: 15px;
    transition: all 0.3s ease;
    background: #f8f9fa;
    box-sizing: border-box;
}

/* SELECT DROPDOWN STYLING - FIXED */
.cynet-form-group select {
    width: 100%;
    padding: 14px 40px 14px 16px !important;
    border: 2px solid #e0e0e0;
    border-radius: 12px;
    font-size: 15px;
    transition: all 0.3s ease;
    background: #f8f9fa;
    box-sizing: border-box;
    cursor: pointer;
    
    /* Remove default appearance */
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    
    /* Add custom dropdown arrow */
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 16 16'%3E%3Cpath fill='%23666' d='M8 11L3 6h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 16px center;
    background-size: 12px;
}

.cynet-form-group input:focus,
.cynet-form-group select:focus,
.cynet-form-group textarea:focus {
    outline: none;
    border-color: rgba(0, 163, 211, 1);
    background: white;
    box-shadow: 0 0 0 4px rgba(0, 163, 211, 0.1);
}

/* Close button styling */
.cynet-close-btn {
    font-size: 28px;
    line-height: 1;
    color: white;
    font-weight: 300;
    background: rgba(255, 255, 255, 0.2) !important;
}

/* Success icon */
.cynet-success-icon {
    font-size: 48px;
    color: white;
}

/* Date picker */
input[type="date"] {
    cursor: pointer;
}

input[type="date"]::-webkit-calendar-picker-indicator {
    cursor: pointer;
    opacity: 0.6;
}

input[type="date"]::-webkit-calendar-picker-indicator:hover {
    opacity: 1;
}

/* Remove fieldset borders */
fieldset {
    border: none;
    padding: 0;
    margin: 0;
}
</style>