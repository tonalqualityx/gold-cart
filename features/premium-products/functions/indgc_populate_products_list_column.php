<?php
/**
 * Populate Gold Cart column in products list
 */
function indgc_populate_products_list_column($column, $post_id) {
    if ($column === 'gold_cart') {
        $is_premium = get_post_meta($post_id, '_indgc_premium_only', true);
        
        if ($is_premium === 'yes') {
            echo '<span class="indgc-premium-badge" data-product-id="' . esc_attr($post_id) . '" style="color: #d4af37; font-size: 20px;" title="' . esc_attr__('Gold Cart Members Only', 'gold-cart') . '">★</span>';
        } else {
            echo '<span class="indgc-standard-badge" data-product-id="' . esc_attr($post_id) . '" style="color: #ccc;">–</span>';
        }
    }
}

// Hook to populate column
add_action('manage_product_posts_custom_column', 'indgc_populate_products_list_column', 10, 2);