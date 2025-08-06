<?php
/**
 * Add Gold Cart Status column to users list
 */
function indgc_add_user_column($columns) {
    $columns['gold_cart_status'] = __('Gold Cart Status', 'gold-cart');
    return $columns;
}

// Hook to add column
add_filter('manage_users_columns', 'indgc_add_user_column');