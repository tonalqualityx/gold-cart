<?php
// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

$base_dir = plugin_dir_path(__FILE__);

// Functions
$functions = [
    'add_product_meta_box',
    'save_premium_product_meta',
    'add_products_list_column',
    'populate_products_list_column',
    'add_quick_edit_field',
    'save_quick_edit_field',
    'add_bulk_actions',
    'handle_bulk_actions',
    'filter_premium_products',
    'handle_direct_access',
    'filter_related_products'
];

foreach ($functions as $function) {
    $file_path = $base_dir . 'functions/indgc_' . $function . '.php';
    if (file_exists($file_path)) {
        require_once $file_path;
    }
}

// Templates - to be added as they are created
$templates = [];

foreach ($templates as $template) {
    $file_path = $base_dir . 'templates/indgc_' . $template . '.php';
    if (file_exists($file_path)) {
        require_once $file_path;
    }
}