<?php
// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

$base_dir = plugin_dir_path(__FILE__);

// Functions
$functions = [
    'is_premium_member',
    'check_premium_requirements',
    'update_premium_status',
    'add_user_column',
    'populate_user_column',
    'add_user_profile_field',
    'save_user_profile_field',
    'clean_cart_on_status_loss'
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