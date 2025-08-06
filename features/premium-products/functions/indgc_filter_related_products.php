<?php
/**
 * Filter premium products from related products for non-premium users
 */
function indgc_filter_related_products($related_products) {
    // Check if user is premium
    if (indgc_is_premium_member()) {
        return $related_products;
    }
    
    // Filter out premium products
    $filtered_products = array();
    
    foreach ($related_products as $product_id) {
        $is_premium = get_post_meta($product_id, '_indgc_premium_only', true);
        
        if ($is_premium !== 'yes') {
            $filtered_products[] = $product_id;
        }
    }
    
    return $filtered_products;
}

// Hook to filter related products
add_filter('woocommerce_related_products', 'indgc_filter_related_products', 10, 1);