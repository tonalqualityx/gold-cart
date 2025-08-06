<?php
/**
 * Update user's Gold Cart premium status when account details are saved
 */
function indgc_update_premium_status($user_id) {
    // Get current premium status
    $was_premium = indgc_is_premium_member($user_id);
    
    // Check if requirements are met
    $meets_requirements = indgc_check_premium_requirements($user_id);
    
    // Update status
    update_user_meta($user_id, '_indgc_is_premium_member', $meets_requirements ? 'yes' : 'no');
    
    // Set transient for status change notification
    if ($was_premium && !$meets_requirements) {
        // Lost premium status
        set_transient('indgc_status_change_' . $user_id, 'lost', 30);
    } elseif (!$was_premium && $meets_requirements) {
        // Gained premium status
        set_transient('indgc_status_change_' . $user_id, 'gained', 30);
    }
}

// Hook to WooCommerce account save
add_action('woocommerce_save_account_details', 'indgc_update_premium_status', 10, 1);