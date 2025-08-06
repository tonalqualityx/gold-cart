<?php
/**
 * Check if a user is a Gold Cart premium member
 * 
 * @param int|null $user_id User ID to check (null for current user)
 * @return bool True if user is premium member, false otherwise
 */
function indgc_is_premium_member($user_id = null) {
    // Get user ID if not provided
    if ($user_id === null) {
        $user_id = get_current_user_id();
    }
    
    // Return false if no user
    if (!$user_id) {
        return false;
    }
    
    // Check cached premium status
    $premium_status = get_user_meta($user_id, '_indgc_is_premium_member', true);
    
    // If status doesn't exist (lazy initialization for existing users)
    if ($premium_status === '') {
        // Calculate status based on requirements
        $meets_requirements = indgc_check_premium_requirements($user_id);
        
        // Cache the result
        update_user_meta($user_id, '_indgc_is_premium_member', $meets_requirements ? 'yes' : 'no');
        
        return $meets_requirements;
    }
    
    // Return cached status
    return $premium_status === 'yes';
}