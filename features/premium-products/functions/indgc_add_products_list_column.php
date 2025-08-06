<?php
/**
 * Add Gold Cart column to products list
 */
function indgc_add_products_list_column($columns) {
    // Insert Gold Cart column after price
    $new_columns = array();
    foreach ($columns as $key => $value) {
        $new_columns[$key] = $value;
        if ($key === 'price') {
            $new_columns['gold_cart'] = __('Gold Cart', 'gold-cart');
        }
    }
    
    // If price column wasn't found, just add at the end
    if (!isset($new_columns['gold_cart'])) {
        $new_columns['gold_cart'] = __('Gold Cart', 'gold-cart');
    }
    
    return $new_columns;
}

// Hook to add column
add_filter('manage_product_posts_columns', 'indgc_add_products_list_column');