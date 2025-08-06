<?php
/**
 * Handle data cleanup for Gold Cart plugin
 */
function indgc_handle_data_cleanup() {
    // Check user capabilities
    if (!current_user_can('manage_options')) {
        wp_die(__('You do not have sufficient permissions to perform this action.', 'gold-cart'));
    }
    
    // Verify nonce
    if (!isset($_POST['indgc_cleanup_nonce']) || !wp_verify_nonce($_POST['indgc_cleanup_nonce'], 'indgc_cleanup_action')) {
        wp_die(__('Security check failed.', 'gold-cart'));
    }
    
    global $wpdb;
    
    // Delete all user meta with _indgc_ prefix
    $deleted_user_meta = $wpdb->delete(
        $wpdb->usermeta,
        array(),
        array(),
        array(
            'meta_key' => '_indgc_%'
        )
    );
    
    // More specific query for user meta
    $wpdb->query("DELETE FROM {$wpdb->usermeta} WHERE meta_key LIKE '_indgc_%'");
    
    // Delete all product meta with _indgc_ prefix
    $wpdb->query("DELETE FROM {$wpdb->postmeta} WHERE meta_key LIKE '_indgc_%'");
    
    // Delete all options with indgc_ prefix
    $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE 'indgc_%'");
    
    // Delete all transients with indgc_ prefix
    $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_indgc_%'");
    $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_timeout_indgc_%'");
    
    // Add admin notice
    add_action('admin_notices', function() {
        ?>
        <div class="notice notice-success is-dismissible">
            <p><?php _e('All Gold Cart data has been successfully cleaned.', 'gold-cart'); ?></p>
        </div>
        <?php
    });
}