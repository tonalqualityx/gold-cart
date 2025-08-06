<?php
/**
 * Register Gold Cart admin menu
 */
function indgc_admin_menu() {
    // Add top-level menu
    add_menu_page(
        __('Gold Cart', 'gold-cart'),
        __('Gold Cart', 'gold-cart'),
        'manage_options',
        'gold-cart',
        'indgc_settings_page',
        'dashicons-star-filled',
        30
    );
    
    // Add Settings submenu (rename the default first item)
    add_submenu_page(
        'gold-cart',
        __('Gold Cart Settings', 'gold-cart'),
        __('Settings', 'gold-cart'),
        'manage_options',
        'gold-cart',
        'indgc_settings_page'
    );
    
    // Add Messages submenu
    add_submenu_page(
        'gold-cart',
        __('Gold Cart Messages', 'gold-cart'),
        __('Messages', 'gold-cart'),
        'manage_options',
        'gold-cart-messages',
        'indgc_messages_page'
    );
}

/**
 * Render the messages page
 */
function indgc_messages_page() {
    // Check user capabilities
    if (!current_user_can('manage_options')) {
        return;
    }
    
    // Use the template function from member-messages feature
    echo indgc_render_messages_page();
}

// Hook to admin menu
add_action('admin_menu', 'indgc_admin_menu');