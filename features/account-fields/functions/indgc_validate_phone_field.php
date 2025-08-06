<?php
/**
 * Validate phone field when saving account details
 */
function indgc_validate_phone_field($errors) {
    // Get posted phone value
    $phone = isset($_POST['billing_phone']) ? sanitize_text_field($_POST['billing_phone']) : '';
    
    // Normalize the phone number
    $normalized_phone = indgc_normalize_phone_number($phone);
    
    // If phone is provided, validate it's exactly 10 digits
    if (!empty($phone) && strlen($normalized_phone) !== 10) {
        $errors->add(
            'billing_phone_error',
            __('Please enter a valid 10-digit US phone number.', 'gold-cart')
        );
    }
    
    return $errors;
}

// Hook to WooCommerce account validation
add_action('woocommerce_save_account_details_errors', 'indgc_validate_phone_field', 10, 1);