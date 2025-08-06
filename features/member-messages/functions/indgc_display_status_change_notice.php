<?php
/**
 * Display status change notices on account dashboard
 */
function indgc_display_status_change_notice() {
    if (!is_user_logged_in()) {
        return;
    }
    
    $user_id = get_current_user_id();
    
    // Check for status change transient
    $status_change = get_transient('indgc_status_change_' . $user_id);
    
    if (!$status_change) {
        return;
    }
    
    // Clear the transient
    delete_transient('indgc_status_change_' . $user_id);
    
    // Get appropriate message
    if ($status_change === 'gained') {
        $message = indgc_get_message('new_premium_welcome');
        $notice_class = 'woocommerce-message';
    } elseif ($status_change === 'lost') {
        $message = indgc_get_message('lost_premium_status');
        $notice_class = 'woocommerce-error';
    } else {
        return;
    }
    
    // Display the notice
    ?>
    <div class="<?php echo esc_attr($notice_class); ?> indgc-status-notice">
        <?php echo wp_kses_post($message); ?>
    </div>
    <?php
}

// Hook to display before account navigation
add_action('woocommerce_before_account_navigation', 'indgc_display_status_change_notice');