<?php
/**
 * Add Gold Cart bulk actions to products list
 */
function indgc_add_bulk_actions($bulk_actions) {
    $bulk_actions['indgc_mark_premium'] = __('Mark as Gold Cart', 'gold-cart');
    $bulk_actions['indgc_unmark_premium'] = __('Remove from Gold Cart', 'gold-cart');
    return $bulk_actions;
}

// Hook to add bulk actions
add_filter('bulk_actions-edit-product', 'indgc_add_bulk_actions');