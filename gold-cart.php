<?php
/**
 * Plugin Name: Gold Cart
 * Plugin URI: https://example.com/gold-cart
 * Description: Premium membership system based on completed account information
 * Version: 1.0.0
 * Author: Mike Dion
 * Author URI: https://becomeindelible.com
 * Text Domain: gold-cart
 * Domain Path: /languages
 * Requires at least: 5.0
 * Requires PHP: 7.4
 * WC requires at least: 3.0
 * WC tested up to: 8.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('INDGC_VERSION', '1.0.0');
define('INDGC_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('INDGC_PLUGIN_URL', plugin_dir_url(__FILE__));

// Include master includes file
require_once INDGC_PLUGIN_DIR . 'includes.php';

// Register activation/deactivation hooks
register_activation_hook(__FILE__, 'indgc_plugin_activation');
register_deactivation_hook(__FILE__, 'indgc_plugin_deactivation');