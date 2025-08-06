<?php
/**
 * Save Gold Cart field from quick edit
 */
function indgc_save_quick_edit_field($post_id) {
    // Check if this is a quick edit save
    if (!isset($_POST['_inline_edit'])) {
        return;
    }
    
    // Verify nonce
    if (!wp_verify_nonce($_POST['_inline_edit'], 'inlineeditnonce')) {
        return;
    }
    
    // Check permissions
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    // Save the Gold Cart status
    if (isset($_POST['indgc_premium_only']) && $_POST['indgc_premium_only'] === 'yes') {
        update_post_meta($post_id, '_indgc_premium_only', 'yes');
    } else {
        update_post_meta($post_id, '_indgc_premium_only', 'no');
    }
}

// Hook to save quick edit
add_action('save_post_product', 'indgc_save_quick_edit_field', 20);