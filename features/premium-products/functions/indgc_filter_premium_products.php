<?php
/**
 * Filter premium products from queries for non-premium users
 */
function indgc_filter_premium_products($query) {
    // Only filter on frontend
    if (is_admin()) {
        return;
    }
    
    // Check if this is a product query we should filter
    $should_filter = false;
    
    // Filter main queries and product archives
    if ($query->is_main_query() && (is_shop() || is_product_category() || is_product_tag())) {
        $should_filter = true;
    }
    
    // Filter product queries
    if (isset($query->query_vars['post_type']) && $query->query_vars['post_type'] === 'product') {
        $should_filter = true;
    }
    
    // Filter WooCommerce product queries
    if (isset($query->query_vars['wc_query']) && $query->query_vars['wc_query'] === 'product_query') {
        $should_filter = true;
    }
    
    if (!$should_filter) {
        return;
    }
    
    // Check if user is premium
    if (!indgc_is_premium_member()) {
        // Add meta query to exclude premium products
        $meta_query = $query->get('meta_query');
        if (!is_array($meta_query)) {
            $meta_query = array();
        }
        
        $meta_query[] = array(
            'relation' => 'OR',
            array(
                'key' => '_indgc_premium_only',
                'value' => 'yes',
                'compare' => '!='
            ),
            array(
                'key' => '_indgc_premium_only',
                'compare' => 'NOT EXISTS'
            )
        );
        
        $query->set('meta_query', $meta_query);
    }
}

// Hook to filter products
add_action('pre_get_posts', 'indgc_filter_premium_products', 10);