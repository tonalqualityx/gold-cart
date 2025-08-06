<?php
/**
 * Get default messages for all Gold Cart scenarios
 * 
 * @return array Associative array of default messages
 */
function indgc_get_default_messages() {
    return array(
        'premium_dashboard' => 'Congratulations! You are a Gold Cart Member.',
        'non_premium_dashboard' => 'Become a Gold Cart Member by completing your account details.',
        'premium_product_logged_in' => 'This product is available to Gold Cart Members only. Complete your account details to become a Gold Cart Member.',
        'premium_product_logged_out' => 'Please log in and become a Gold Cart Member to access this product.',
        'new_premium_welcome' => 'Welcome to Gold Cart Membership! You now have access to exclusive products.',
        'lost_premium_status' => 'Your Gold Cart Membership has been suspended. Please complete all account details to restore access.'
    );
}