<?php
// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

$base_dir = plugin_dir_path(__FILE__);

// Functions
$functions = [
    'register_settings',
    'get_default_messages',
    'get_message',
    'display_status_change_notice'
];

foreach ($functions as $function) {
    $file_path = $base_dir . 'functions/indgc_' . $function . '.php';
    if (file_exists($file_path)) {
        require_once $file_path;
    }
}

// Templates
$templates = ['render_messages_page'];

foreach ($templates as $template) {
    $file_path = $base_dir . 'templates/indgc_' . $template . '.php';
    if (file_exists($file_path)) {
        require_once $file_path;
    }
}