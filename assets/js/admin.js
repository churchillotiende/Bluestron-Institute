/**
 * Cynet Registration Admin JavaScript
 */

(function($) {
    'use strict';
    
    $(document).ready(function() {
        
        // Confirm before deleting
        $('.delete-registration').on('click', function(e) {
            if (!confirm('Are you sure you want to delete this registration? This action cannot be undone.')) {
                e.preventDefault();
                return false;
            }
        });
        
        // Auto-submit status change
        $('.status-select').on('change', function() {
            if (confirm('Are you sure you want to change the status?')) {
                $(this).closest('form').submit();
            } else {
                // Revert to original value
                this.selectedIndex = 0;
            }
        });
        
    });
    
})(jQuery);
