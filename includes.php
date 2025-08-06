<?php
// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Features (order matters - member-messages before others that use it)
$features = [
    'member-messages',
    'member-status',
    'account-fields',
    'premium-products',
    'account-indicator'
];

foreach ($features as $feature) {
    $feature_includes = INDGC_PLUGIN_DIR . 'features/' . $feature . '/includes.php';
    if (file_exists($feature_includes)) {
        require_once $feature_includes;
    }
}

// Admin files
if (is_admin()) {
    $admin_dir = INDGC_PLUGIN_DIR . 'admin/';
    if (file_exists($admin_dir . 'indgc_admin_menu.php')) {
        require_once $admin_dir . 'indgc_admin_menu.php';
    }
    if (file_exists($admin_dir . 'indgc_settings_page.php')) {
        require_once $admin_dir . 'indgc_settings_page.php';
    }
}

// Global functions
$includes_dir = INDGC_PLUGIN_DIR . 'includes/functions/';
if (file_exists($includes_dir . 'indgc_plugin_activation.php')) {
    require_once $includes_dir . 'indgc_plugin_activation.php';
}
if (file_exists($includes_dir . 'indgc_plugin_deactivation.php')) {
    require_once $includes_dir . 'indgc_plugin_deactivation.php';
}
if (file_exists($includes_dir . 'indgc_enqueue_scripts.php')) {
    require_once $includes_dir . 'indgc_enqueue_scripts.php';
}