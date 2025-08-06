<?php
/**
 * Save Gold Cart status field from user profile
 */
function indgc_save_user_profile_field($user_id) {
    // Check permissions
    if (!current_user_can('manage_options')) {
        return;
    }
    
    // Verify nonce
    if (!isset($_POST['indgc_premium_override_nonce']) || 
        !wp_verify_nonce($_POST['indgc_premium_override_nonce'], 'indgc_premium_override_nonce')) {
        return;
    }
    
    // Get current status
    $was_premium = indgc_is_premium_member($user_id);
    
    // Update status based on checkbox
    if (isset($_POST['indgc_premium_override']) && $_POST['indgc_premium_override'] === 'yes') {
        update_user_meta($user_id, '_indgc_is_premium_member', 'yes');
        $is_premium = true;
    } else {
        update_user_meta($user_id, '_indgc_is_premium_member', 'no');
        $is_premium = false;
    }
    
    // Set transient for status change notification
    if ($was_premium && !$is_premium) {
        set_transient('indgc_status_change_' . $user_id, 'lost', 30);
    } elseif (!$was_premium && $is_premium) {
        set_transient('indgc_status_change_' . $user_id, 'gained', 30);
    }
}

// Hook to save user profile
add_action('edit_user_profile_update', 'indgc_save_user_profile_field');
add_action('personal_options_update', 'indgc_save_user_profile_field');