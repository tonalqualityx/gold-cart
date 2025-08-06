<?php
/**
 * Display Gold Cart premium status on account dashboard
 */
function indgc_display_premium_status() {
    if (!is_user_logged_in()) {
        return;
    }
    
    $user_id = get_current_user_id();
    $is_premium = indgc_is_premium_member($user_id);
    
    // Get appropriate message
    if ($is_premium) {
        $message = indgc_get_message('premium_dashboard');
    } else {
        $message = indgc_get_message('non_premium_dashboard');
    }
    
    // Display the status template
    echo indgc_premium_status_template($is_premium, $message);
}

// Hook to WooCommerce account dashboard
add_action('woocommerce_account_dashboard', 'indgc_display_premium_status', 5);