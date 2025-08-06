<?php
/**
 * Clean premium products from cart when user loses Gold Cart status
 */
function indgc_clean_cart_on_status_loss() {
    // Only run if WooCommerce is active and user is logged in
    if (!function_exists('WC') || !is_user_logged_in()) {
        return;
    }
    
    $user_id = get_current_user_id();
    
    // Check for status loss transient
    $status_change = get_transient('indgc_status_change_' . $user_id);
    
    if ($status_change === 'lost') {
        // Clear the transient
        delete_transient('indgc_status_change_' . $user_id);
        
        // Get the cart
        $cart = WC()->cart;
        
        if (!$cart || $cart->is_empty()) {
            return;
        }
        
        $removed_products = array();
        
        // Loop through cart items
        foreach ($cart->get_cart() as $cart_item_key => $cart_item) {
            $product_id = $cart_item['product_id'];
            
            // Check if product is premium only
            $is_premium_only = get_post_meta($product_id, '_indgc_premium_only', true);
            
            if ($is_premium_only === 'yes') {
                // Get product name for notice
                $product = wc_get_product($product_id);
                if ($product) {
                    $removed_products[] = $product->get_name();
                }
                
                // Remove from cart
                $cart->remove_cart_item($cart_item_key);
            }
        }
        
        // Add notice if products were removed
        if (!empty($removed_products)) {
            $message = sprintf(
                __('The following Gold Cart exclusive products have been removed from your cart: %s. Please complete your account details to restore Gold Cart access.', 'gold-cart'),
                implode(', ', $removed_products)
            );
            wc_add_notice($message, 'notice');
        }
    }
}

// Hook to wp_loaded to run after WooCommerce initializes
add_action('wp_loaded', 'indgc_clean_cart_on_status_loss', 20);