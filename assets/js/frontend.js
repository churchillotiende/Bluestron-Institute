/**
 * Training Course Registration - Frontend JS
 */
(function ($) {
    'use strict';

    // ── Reset helpers ──────────────────────────────────────────────
    function tcrResetModal() {
        var form = $('#tcrRegistrationForm');
        if (form[0]) form[0].reset();
        form.show();
        $('.tcr-submit-btn').prop('disabled', false).text('Submit Registration');
        $('.tcr-success-message').removeClass('active');
        $('.tcr-loading').removeClass('active');
        $('.tcr-form-group').removeClass('error');
        $('.tcr-error-message').hide();
    }

    // ── Course data ────────────────────────────────────────────────
    // Set by wp_footer script in class-learnpress-integration.php
    function tcrApplyCourseData() {
        var name = window.tcrCourseName     || '';
        var cat  = window.tcrCourseCategory || '';
        if (!name) return;
        $('#tcr-courseName').val(name);
        $('#tcr-courseCategory').val(cat);
        $('#tcr-course-display-name').text(name);
        $('#tcr-course-display').fadeIn(300);
    }

    // ── Open / Close ───────────────────────────────────────────────
    window.openTcrModal = function () {
        $('#tcrModalOverlay').addClass('active');
        $('body').css('overflow', 'hidden');
        // Apply course data every time modal opens
        setTimeout(tcrApplyCourseData, 80);
    };

    window.closeTcrModal = function () {
        $('#tcrModalOverlay').removeClass('active');
        $('body').css('overflow', '');
        // Reset everything after CSS transition finishes
        setTimeout(function () {
            tcrResetModal();
            // Re-apply course data so pill is ready for next open
            tcrApplyCourseData();
        }, 320);
    };

    // ── DOM ready ──────────────────────────────────────────────────
    $(document).ready(function () {

        // Apply course data immediately on page load
        tcrApplyCourseData();

        // Close on overlay click
        $(document).on('click', '.tcr-modal-overlay', function (e) {
            if (e.target === this) closeTcrModal();
        });

        // Close on close-btn click
        $(document).on('click', '.tcr-close-btn', function (e) {
            e.preventDefault();
            closeTcrModal();
        });

        // Close on ESC
        $(document).on('keydown', function (e) {
            if (e.key === 'Escape' && $('#tcrModalOverlay').hasClass('active')) {
                closeTcrModal();
            }
        });

        // ── Form submit ────────────────────────────────────────────
        $(document).on('submit', '#tcrRegistrationForm', function (e) {
            e.preventDefault();

            $('.tcr-form-group').removeClass('error');
            $('.tcr-error-message').hide();

            var isValid = true;
            var form    = $(this);

            // Required fields
            form.find('input[required]').each(function () {
                if (!$(this).val().trim()) {
                    isValid = false;
                    var $g = $(this).closest('.tcr-form-group');
                    $g.addClass('error');
                    $g.find('.tcr-error-message').text('This field is required').show();
                }
            });

            // Email format
            var $email = form.find('input[type="email"]');
            if ($email.val() && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test($email.val())) {
                isValid = false;
                var $eg = $email.closest('.tcr-form-group');
                $eg.addClass('error');
                $eg.find('.tcr-error-message').text('Please enter a valid email address').show();
            }

            if (!isValid) return false;

            var $btn = form.find('.tcr-submit-btn');
            $btn.prop('disabled', true).text('Processing...');

            $.ajax({
                url:  tcrReg.ajax_url,
                type: 'POST',
                data: {
                    action:        'tcr_register_user',
                    nonce:         tcrReg.nonce,
                    firstName:     form.find('[name="firstName"]').val(),
                    lastName:      form.find('[name="lastName"]').val(),
                    email:         form.find('[name="email"]').val(),
                    phone:         form.find('[name="phone"]').val(),
                    organization:  form.find('[name="organization"]').val(),
                    jobTitle:      form.find('[name="jobTitle"]').val(),
                    courseName:    form.find('[name="courseName"]').val(),
                    courseCategory:form.find('[name="courseCategory"]').val(),
                    trainingMode:  form.find('[name="trainingMode"]').val(),
                    participants:  form.find('[name="participants"]').val(),
                    startDate:     form.find('[name="startDate"]').val(),
                    endDate:       form.find('[name="endDate"]').val(),
                    message:       form.find('[name="message"]').val(),
                },
                success: function (response) {
                    if (response.success) {
                        form.hide();
                        $('.tcr-loading').removeClass('active');
                        $('.tcr-success-message').addClass('active');
                        // Reset button now (not after delay) so reopening is instant
                        $btn.prop('disabled', false).text('Submit Registration');
                        // Auto-close after 3 s
                        setTimeout(closeTcrModal, 3000);
                    } else {
                        alert(response.data.message || tcrReg.messages.error);
                        $btn.prop('disabled', false).text('Submit Registration');
                        if (response.data.field) {
                            var $f = form.find('[name="' + response.data.field + '"]');
                            var $fg = $f.closest('.tcr-form-group');
                            $fg.addClass('error');
                            $fg.find('.tcr-error-message').text(response.data.message).show();
                        }
                    }
                },
                error: function () {
                    alert(tcrReg.messages.error);
                    $btn.prop('disabled', false).text('Submit Registration');
                }
            });
        });

        // ── Real-time validation ───────────────────────────────────
        $(document).on('blur', '.tcr-form-group input', function () {
            var $i  = $(this);
            var $g  = $i.closest('.tcr-form-group');
            $g.removeClass('error');
            $g.find('.tcr-error-message').hide();
            if ($i.prop('required') && !$i.val().trim()) {
                $g.addClass('error');
                $g.find('.tcr-error-message').text('This field is required').show();
            } else if ($i.attr('type') === 'email' && $i.val() && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test($i.val())) {
                $g.addClass('error');
                $g.find('.tcr-error-message').text('Please enter a valid email address').show();
            }
        });

        $(document).on('input', '.tcr-form-group input', function () {
            var $g = $(this).closest('.tcr-form-group');
            if ($g.hasClass('error') && $(this).val().trim()) {
                $g.removeClass('error');
                $g.find('.tcr-error-message').hide();
            }
        });

        // ── Date validation ────────────────────────────────────────
        $(document).on('change', '#tcr-startDate', function () {
            var v = $(this).val();
            var $e = $('#tcr-endDate');
            if (v) {
                $e.attr('min', v);
                if ($e.val() && $e.val() < v) $e.val(v);
            }
        });

        $(document).on('change', '#tcr-endDate', function () {
            var end   = $(this).val();
            var start = $('#tcr-startDate').val();
            if (start && end && end < start) {
                var $g = $(this).closest('.tcr-form-group');
                $g.addClass('error');
                $g.find('.tcr-error-message').text('End date cannot be before start date').show();
                $(this).val('');
            }
        });

    });

})(jQuery);
