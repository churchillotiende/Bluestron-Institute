/**
 * Cynet Registration Frontend JavaScript
 */

(function($) {
    'use strict';
    
    // Global function to open modal (accessible from buttons)
    window.openCynetModal = function() {
        $('#cynetModalOverlay').addClass('active');
        $('body').css('overflow', 'hidden');
        
        // Show course name in header if available
        const courseName = $('#cynet-courseName').val();
        if (courseName) {
            $('#cynet-course-display-name').text(courseName);
            $('#cynet-course-display').fadeIn(300);
        }
    };
    
    // Global function to close modal
    window.closeCynetModal = function() {
        $('#cynetModalOverlay').removeClass('active');
        $('body').css('overflow', '');
        $('#cynet-course-display').hide();
        
        // Reset form after closing
        setTimeout(function() {
            $('#cynetRegistrationForm')[0].reset();
            $('#cynetRegistrationForm').show();
            $('.cynet-success-message').removeClass('active');
            $('.cynet-loading').removeClass('active');
            $('.cynet-form-group').removeClass('error');
            $('.cynet-error-message').hide();
        }, 300);
    };
    
    $(document).ready(function() {
        
        // Close modal when clicking on overlay
        $(document).on('click', '.cynet-modal-overlay', function(e) {
            if (e.target === this) {
                closeCynetModal();
            }
        });
        
        // Close modal when clicking close button
        $(document).on('click', '.cynet-close-btn', function(e) {
            e.preventDefault();
            closeCynetModal();
        });
        
        // Close modal on ESC key
        $(document).on('keydown', function(e) {
            if (e.key === 'Escape' && $('#cynetModalOverlay').hasClass('active')) {
                closeCynetModal();
            }
        });
        
        // Handle form submission
        $(document).on('submit', '#cynetRegistrationForm', function(e) {
            e.preventDefault();
            
            // Clear previous errors
            $('.cynet-form-group').removeClass('error');
            $('.cynet-error-message').hide();
            
            // Validate form
            let isValid = true;
            const form = $(this);
            
            // Check required fields
            form.find('input[required]').each(function() {
                if (!$(this).val().trim()) {
                    isValid = false;
                    const formGroup = $(this).closest('.cynet-form-group');
                    formGroup.addClass('error');
                    formGroup.find('.cynet-error-message').text('This field is required').show();
                }
            });
            
            // Validate email format
            const emailInput = form.find('input[type="email"]');
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (emailInput.val() && !emailPattern.test(emailInput.val())) {
                isValid = false;
                const formGroup = emailInput.closest('.cynet-form-group');
                formGroup.addClass('error');
                formGroup.find('.cynet-error-message').text('Please enter a valid email address').show();
            }
            
            if (!isValid) {
                return false;
            }
            
            // Show loading state
            const submitBtn = form.find('.cynet-submit-btn');
            submitBtn.prop('disabled', true).text('Processing...');
            
            // Prepare form data
            const formData = {
                action: 'cynet_register_user',
                nonce: cynetReg.nonce,
                firstName: form.find('input[name="firstName"]').val(),
                lastName: form.find('input[name="lastName"]').val(),
                email: form.find('input[name="email"]').val(),
                phone: form.find('input[name="phone"]').val(),
                organization: form.find('input[name="organization"]').val(),
                jobTitle: form.find('input[name="jobTitle"]').val(),
                courseName: form.find('input[name="courseName"]').val(),
                courseCategory: form.find('input[name="courseCategory"]').val(),
                trainingMode: form.find('select[name="trainingMode"]').val(),
                preferredDate: form.find('input[name="preferredDate"]').val(),
                participants: form.find('input[name="participants"]').val(),
                message: form.find('textarea[name="message"]').val(),
            };
            
            // Submit via AJAX
            $.ajax({
                url: cynetReg.ajax_url,
                type: 'POST',
                data: formData,
                success: function(response) {
                    if (response.success) {
                        // Hide form and show success message
                        form.hide();
                        $('.cynet-success-message').addClass('active');
                        
                        // Auto close after 3 seconds
                        setTimeout(function() {
                            closeCynetModal();
                        }, 3000);
                    } else {
                        // Show error message
                        alert(response.data.message || cynetReg.messages.error);
                        submitBtn.prop('disabled', false).text('Create Account');
                        
                        // Highlight error field if specified
                        if (response.data.field) {
                            const errorField = form.find('[name="' + response.data.field + '"]');
                            const formGroup = errorField.closest('.cynet-form-group');
                            formGroup.addClass('error');
                            formGroup.find('.cynet-error-message').text(response.data.message).show();
                        }
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Registration error:', error);
                    alert(cynetReg.messages.error);
                    submitBtn.prop('disabled', false).text('Create Account');
                }
            });
        });
        
        // Real-time validation
        $(document).on('blur', '.cynet-form-group input', function() {
            const $input = $(this);
            const $formGroup = $input.closest('.cynet-form-group');
            
            // Clear error on focus
            $formGroup.removeClass('error');
            $formGroup.find('.cynet-error-message').hide();
            
            // Validate if required and empty
            if ($input.prop('required') && !$input.val().trim()) {
                $formGroup.addClass('error');
                $formGroup.find('.cynet-error-message').text('This field is required').show();
                return;
            }
            
            // Validate email format
            if ($input.attr('type') === 'email' && $input.val()) {
                const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailPattern.test($input.val())) {
                    $formGroup.addClass('error');
                    $formGroup.find('.cynet-error-message').text('Please enter a valid email address').show();
                }
            }
        });
        
        // Clear error on input
        $(document).on('input', '.cynet-form-group input', function() {
            const $formGroup = $(this).closest('.cynet-form-group');
            if ($formGroup.hasClass('error') && $(this).val().trim()) {
                $formGroup.removeClass('error');
                $formGroup.find('.cynet-error-message').hide();
            }
        });
    });
    
})(jQuery);
