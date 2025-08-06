<?php
/**
 * Check if a user meets all Gold Cart premium requirements
 * 
 * @param int $user_id User ID to check
 * @return bool True if all requirements are met, false otherwise
 */
function indgc_check_premium_requirements($user_id) {
    // Get user object
    $user = get_user_by('id', $user_id);
    
    if (!$user) {
        return false;
    }
    
    // Get user data
    $first_name = get_user_meta($user_id, 'first_name', true);
    $last_name = get_user_meta($user_id, 'last_name', true);
    $email = $user->user_email;
    $phone = get_user_meta($user_id, 'billing_phone', true);
    
    // Validate first name (at least 1 character)
    if (strlen(trim($first_name)) < 1) {
        return false;
    }
    
    // Validate last name (at least 1 character)
    if (strlen(trim($last_name)) < 1) {
        return false;
    }
    
    // Validate email format
    if (!is_email($email)) {
        return false;
    }
    
    // Validate phone (exactly 10 digits after stripping non-numeric)
    $phone_digits = preg_replace('/[^0-9]/', '', $phone);
    if (strlen($phone_digits) !== 10) {
        return false;
    }
    
    // All requirements passed
    return true;
}