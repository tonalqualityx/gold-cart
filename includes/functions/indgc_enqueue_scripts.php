<?php
/**
 * Enqueue frontend scripts and styles
 */
function indgc_enqueue_scripts() {
    // Only enqueue on WooCommerce pages
    if (!function_exists('is_account_page') || !function_exists('is_shop')) {
        return;
    }
    
    if (is_account_page() || is_shop() || is_product()) {
        // Enqueue main JavaScript as module
        wp_enqueue_script(
            'gold-cart',
            INDGC_PLUGIN_URL . 'js/app.js',
            array(),
            INDGC_VERSION,
            true
        );
        
        // Add module type
        add_filter('script_loader_tag', function($tag, $handle) {
            if ($handle === 'gold-cart') {
                return str_replace('<script', '<script type="module"', $tag);
            }
            return $tag;
        }, 10, 2);
        
        // Enqueue styles
        wp_enqueue_style(
            'gold-cart',
            INDGC_PLUGIN_URL . 'css/gold-cart.css',
            array(),
            INDGC_VERSION
        );
    }
}
add_action('wp_enqueue_scripts', 'indgc_enqueue_scripts');

/**
 * Enqueue admin scripts and styles
 */
function indgc_admin_enqueue_scripts($hook) {
    // Enqueue on Gold Cart admin pages
    if (strpos($hook, 'gold-cart') !== false) {
        wp_enqueue_style(
            'gold-cart-admin',
            INDGC_PLUGIN_URL . 'css/gold-cart.css',
            array(),
            INDGC_VERSION
        );
    }
    
    // Enqueue on product edit pages for quick edit
    if ($hook === 'edit.php' && isset($_GET['post_type']) && $_GET['post_type'] === 'product') {
        // Create inline script for quick edit
        wp_enqueue_script(
            'gold-cart-quick-edit',
            INDGC_PLUGIN_URL . 'features/premium-products/js/quick-edit.js',
            array('jquery', 'inline-edit-post'),
            INDGC_VERSION,
            true
        );
        
        // Add module type
        add_filter('script_loader_tag', function($tag, $handle) {
            if ($handle === 'gold-cart-quick-edit') {
                return str_replace('<script', '<script type="module"', $tag);
            }
            return $tag;
        }, 10, 2);
    }
}
add_action('admin_enqueue_scripts', 'indgc_admin_enqueue_scripts');