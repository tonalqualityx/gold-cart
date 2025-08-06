<?php
/**
 * Save phone field when account details are saved
 */
function indgc_save_phone_field($user_id) {
    // Get posted phone value
    if (isset($_POST['billing_phone'])) {
        $phone = sanitize_text_field($_POST['billing_phone']);
        
        // Normalize the phone number
        $normalized_phone = indgc_normalize_phone_number($phone);
        
        // Save normalized phone to user meta
        update_user_meta($user_id, 'billing_phone', $normalized_phone);
    }
}

// Hook to WooCommerce account save
add_action('woocommerce_save_account_details', 'indgc_save_phone_field', 5);