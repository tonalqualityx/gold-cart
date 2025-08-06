<?php
/**
 * Populate Gold Cart Status column in users list
 */
function indgc_populate_user_column($value, $column_name, $user_id) {
    if ($column_name === 'gold_cart_status') {
        $is_premium = indgc_is_premium_member($user_id);
        
        if ($is_premium) {
            return '<span style="color: #d4af37; font-weight: bold;">★ Gold Cart</span>';
        } else {
            return '<span style="color: #666;">Standard</span>';
        }
    }
    
    return $value;
}

// Hook to populate column
add_filter('manage_users_custom_column', 'indgc_populate_user_column', 10, 3);