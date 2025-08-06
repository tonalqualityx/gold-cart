/**
 * Gold Cart Admin JavaScript
 */
(function($) {
    'use strict';
    
    $(document).ready(function() {
        console.log('Gold Cart Admin JS loaded');
        
        // Enhance data cleanup confirmation
        const cleanupForm = $('form[onsubmit*="confirmCleanup"]');
        if (cleanupForm.length) {
            cleanupForm.on('submit', function(e) {
                const confirmed = confirm(
                    'WARNING: This will permanently delete ALL Gold Cart data!\n\n' +
                    '• All user Gold Cart membership status\n' +
                    '• All product Gold Cart settings\n' +
                    '• All configured messages\n' +
                    '• All plugin options\n\n' +
                    'Are you absolutely sure you want to continue?'
                );
                
                if (!confirmed) {
                    e.preventDefault();
                    return false;
                }
                
                // Double confirmation for safety
                const doubleConfirm = confirm('This is your FINAL warning! Type "DELETE" to confirm.');
                if (!doubleConfirm) {
                    e.preventDefault();
                    return false;
                }
            });
        }
        
        // Add gold star animation to menu icon
        const menuIcon = $('.toplevel_page_gold-cart .wp-menu-image');
        if (menuIcon.length) {
            menuIcon.addClass('gold-cart-menu-icon');
        }
    });
    
})(jQuery);