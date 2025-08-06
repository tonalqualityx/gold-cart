<?php
/**
 * Save Gold Cart product meta when product is saved
 */
function indgc_save_premium_product_meta($post_id) {
    // Check if nonce is set
    if (!isset($_POST['indgc_product_meta_box_nonce'])) {
        return;
    }
    
    // Verify nonce
    if (!wp_verify_nonce($_POST['indgc_product_meta_box_nonce'], 'indgc_product_meta_box')) {
        return;
    }
    
    // Check autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    // Check permissions
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    // Save or delete the meta based on checkbox
    if (isset($_POST['indgc_premium_only']) && $_POST['indgc_premium_only'] === 'yes') {
        update_post_meta($post_id, '_indgc_premium_only', 'yes');
    } else {
        update_post_meta($post_id, '_indgc_premium_only', 'no');
    }
}

// Hook to save product meta
add_action('save_post_product', 'indgc_save_premium_product_meta');