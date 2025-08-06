<?php
/**
 * Handle Gold Cart bulk actions
 */
function indgc_handle_bulk_actions($redirect_to, $doaction, $post_ids) {
    if ($doaction !== 'indgc_mark_premium' && $doaction !== 'indgc_unmark_premium') {
        return $redirect_to;
    }
    
    $updated_count = 0;
    $status = ($doaction === 'indgc_mark_premium') ? 'yes' : 'no';
    
    foreach ($post_ids as $post_id) {
        update_post_meta($post_id, '_indgc_premium_only', $status);
        $updated_count++;
    }
    
    // Add query args for admin notice
    $redirect_to = add_query_arg(
        array(
            'indgc_bulk_action' => $doaction,
            'indgc_updated' => $updated_count
        ),
        $redirect_to
    );
    
    return $redirect_to;
}

/**
 * Display admin notice after bulk action
 */
function indgc_bulk_action_admin_notice() {
    if (!isset($_GET['indgc_bulk_action']) || !isset($_GET['indgc_updated'])) {
        return;
    }
    
    $count = intval($_GET['indgc_updated']);
    $action = sanitize_text_field($_GET['indgc_bulk_action']);
    
    if ($action === 'indgc_mark_premium') {
        $message = sprintf(
            _n(
                '%d product marked as Gold Cart exclusive.',
                '%d products marked as Gold Cart exclusive.',
                $count,
                'gold-cart'
            ),
            $count
        );
    } else {
        $message = sprintf(
            _n(
                '%d product removed from Gold Cart.',
                '%d products removed from Gold Cart.',
                $count,
                'gold-cart'
            ),
            $count
        );
    }
    
    echo '<div class="notice notice-success is-dismissible"><p>' . esc_html($message) . '</p></div>';
}

// Hook to handle bulk actions
add_filter('handle_bulk_actions-edit-product', 'indgc_handle_bulk_actions', 10, 3);
add_action('admin_notices', 'indgc_bulk_action_admin_notice');