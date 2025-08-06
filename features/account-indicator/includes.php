<?php
// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

$base_dir = plugin_dir_path(__FILE__);

// Functions
$functions = ['display_premium_status'];

foreach ($functions as $function) {
    $file_path = $base_dir . 'functions/indgc_' . $function . '.php';
    if (file_exists($file_path)) {
        require_once $file_path;
    }
}

// Templates
$templates = ['premium_status_template'];

foreach ($templates as $template) {
    $file_path = $base_dir . 'templates/indgc_' . $template . '.php';
    if (file_exists($file_path)) {
        require_once $file_path;
    }
}