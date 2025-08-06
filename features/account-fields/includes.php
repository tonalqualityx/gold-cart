<?php
// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

$base_dir = plugin_dir_path(__FILE__);

// Functions
$functions = [
    'add_phone_to_account_form',
    'validate_phone_field', 
    'normalize_phone_number',
    'save_phone_field'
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