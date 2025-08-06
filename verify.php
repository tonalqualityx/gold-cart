<?php
/**
 * Gold Cart Plugin Verification Script
 * 
 * This standalone script verifies the Gold Cart plugin installation
 * Run via WP-CLI: wp eval-file wp-content/plugins/gold-cart/verify.php
 * Or include in functions.php temporarily for testing
 */

// Check if WordPress is loaded
if (!defined('ABSPATH')) {
    die('This script must be run within WordPress environment.');
}

echo "\n========================================\n";
echo "   GOLD CART PLUGIN VERIFICATION\n";
echo "========================================\n\n";

// Step 1: Check Plugin Status
echo "1. PLUGIN STATUS\n";
echo "-----------------\n";

if (defined('INDGC_VERSION')) {
    echo "✅ Plugin loaded (Version: " . INDGC_VERSION . ")\n";
} else {
    echo "❌ Plugin constants not defined\n";
}

if (is_plugin_active('gold-cart/gold-cart.php')) {
    echo "✅ Plugin is active\n";
} else {
    echo "❌ Plugin is not active\n";
}

// Step 2: Check Required Files
echo "\n2. FILE STRUCTURE\n";
echo "-----------------\n";

$required_files = array(
    'gold-cart.php' => 'Main plugin file',
    'includes.php' => 'Master includes',
    'CLAUDE.md' => 'Documentation',
    'features/member-status/includes.php' => 'Member Status feature',
    'features/account-fields/includes.php' => 'Account Fields feature',
    'features/premium-products/includes.php' => 'Premium Products feature',
    'features/member-messages/includes.php' => 'Member Messages feature',
    'features/account-indicator/includes.php' => 'Account Indicator feature',
    'admin/indgc_admin_menu.php' => 'Admin menu',
    'js/app.js' => 'Main JavaScript',
    'css/gold-cart.css' => 'Main styles'
);

$missing_files = 0;
foreach ($required_files as $file => $description) {
    $full_path = WP_PLUGIN_DIR . '/gold-cart/' . $file;
    if (file_exists($full_path)) {
        echo "✅ {$description}: {$file}\n";
    } else {
        echo "❌ Missing: {$file} ({$description})\n";
        $missing_files++;
    }
}

echo "Files check: " . (count($required_files) - $missing_files) . "/" . count($required_files) . " present\n";

// Step 3: Check Database
echo "\n3. DATABASE SETUP\n";
echo "-----------------\n";

global $wpdb;

// Check for default messages
$messages = $wpdb->get_results(
    "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE 'indgc_message_%'",
    ARRAY_A
);

$expected_messages = array(
    'indgc_message_premium_dashboard',
    'indgc_message_non_premium_dashboard',
    'indgc_message_premium_product_logged_in',
    'indgc_message_premium_product_logged_out',
    'indgc_message_new_premium_welcome',
    'indgc_message_lost_premium_status'
);

foreach ($expected_messages as $message_key) {
    $found = false;
    foreach ($messages as $msg) {
        if ($msg['option_name'] === $message_key) {
            $found = true;
            break;
        }
    }
    
    if ($found) {
        echo "✅ Message configured: " . str_replace('indgc_message_', '', $message_key) . "\n";
    } else {
        echo "⚠️  Message not set: " . str_replace('indgc_message_', '', $message_key) . "\n";
    }
}

// Step 4: Check Functions
echo "\n4. CORE FUNCTIONS\n";
echo "-----------------\n";

$core_functions = array(
    'indgc_is_premium_member' => 'Premium member check',
    'indgc_check_premium_requirements' => 'Requirements validation',
    'indgc_get_message' => 'Message retrieval',
    'indgc_normalize_phone_number' => 'Phone normalization'
);

foreach ($core_functions as $function => $description) {
    if (function_exists($function)) {
        echo "✅ {$description}: {$function}()\n";
    } else {
        echo "❌ Missing function: {$function}() - {$description}\n";
    }
}

// Step 5: Check Hooks
echo "\n5. HOOKS REGISTERED\n";
echo "--------------------\n";

global $wp_filter;

$critical_hooks = array(
    'woocommerce_save_account_details' => 'Account save hook',
    'pre_get_posts' => 'Product filtering',
    'admin_menu' => 'Admin menu',
    'template_redirect' => 'Direct access handler'
);

foreach ($critical_hooks as $hook => $description) {
    if (isset($wp_filter[$hook]) && !empty($wp_filter[$hook]->callbacks)) {
        $count = 0;
        foreach ($wp_filter[$hook]->callbacks as $priority => $callbacks) {
            $count += count($callbacks);
        }
        echo "✅ {$description} ({$hook}): {$count} callbacks\n";
    } else {
        echo "❌ No callbacks for: {$hook} - {$description}\n";
    }
}

// Step 6: Statistics
echo "\n6. PLUGIN STATISTICS\n";
echo "--------------------\n";

// Count Gold Cart members
$premium_members = $wpdb->get_var(
    "SELECT COUNT(DISTINCT user_id) 
     FROM {$wpdb->usermeta} 
     WHERE meta_key = '_indgc_is_premium_member' 
     AND meta_value = 'yes'"
);

// Count Gold Cart products  
$premium_products = $wpdb->get_var(
    "SELECT COUNT(DISTINCT post_id) 
     FROM {$wpdb->postmeta} 
     WHERE meta_key = '_indgc_premium_only' 
     AND meta_value = 'yes'"
);

// Total users with status
$total_tracked = $wpdb->get_var(
    "SELECT COUNT(DISTINCT user_id) 
     FROM {$wpdb->usermeta} 
     WHERE meta_key = '_indgc_is_premium_member'"
);

echo "Gold Cart Members: " . ($premium_members ?: 0) . "\n";
echo "Standard Members: " . (($total_tracked ?: 0) - ($premium_members ?: 0)) . "\n";
echo "Premium Products: " . ($premium_products ?: 0) . "\n";
echo "Total Products: " . wp_count_posts('product')->publish . "\n";

// Step 7: Compatibility Check
echo "\n7. COMPATIBILITY\n";
echo "-----------------\n";

echo "PHP Version: " . PHP_VERSION . " ";
if (version_compare(PHP_VERSION, '7.4', '>=')) {
    echo "✅\n";
} else {
    echo "❌ (Requires 7.4+)\n";
}

global $wp_version;
echo "WordPress Version: " . $wp_version . " ";
if (version_compare($wp_version, '5.0', '>=')) {
    echo "✅\n";
} else {
    echo "❌ (Requires 5.0+)\n";
}

if (class_exists('WooCommerce')) {
    echo "WooCommerce Version: " . WC()->version . " ";
    if (version_compare(WC()->version, '3.0', '>=')) {
        echo "✅\n";
    } else {
        echo "❌ (Requires 3.0+)\n";
    }
} else {
    echo "WooCommerce: ❌ Not Active\n";
}

// Step 8: Quick Functional Test
echo "\n8. FUNCTIONAL TEST\n";
echo "------------------\n";

// Test user requirements check
$test_cases = array(
    array('first' => 'John', 'last' => 'Doe', 'email' => 'test@test.com', 'phone' => '5551234567', 'expected' => true),
    array('first' => '', 'last' => 'Doe', 'email' => 'test@test.com', 'phone' => '5551234567', 'expected' => false),
    array('first' => 'John', 'last' => 'Doe', 'email' => 'test@test.com', 'phone' => '555123', 'expected' => false),
);

echo "Testing requirement validation:\n";
$test_user_id = wp_create_user('goldcart_test_' . time(), 'testpass', 'test@goldcart.test');

if (!is_wp_error($test_user_id)) {
    foreach ($test_cases as $i => $case) {
        update_user_meta($test_user_id, 'first_name', $case['first']);
        update_user_meta($test_user_id, 'last_name', $case['last']);
        wp_update_user(array('ID' => $test_user_id, 'user_email' => $case['email']));
        update_user_meta($test_user_id, 'billing_phone', $case['phone']);
        
        $result = indgc_check_premium_requirements($test_user_id);
        $status = ($result === $case['expected']) ? '✅' : '❌';
        
        echo "  Test case " . ($i + 1) . ": {$status} ";
        echo "(" . ($case['expected'] ? 'Should pass' : 'Should fail') . ")\n";
    }
    
    // Clean up test user
    wp_delete_user($test_user_id);
    echo "Test user cleaned up.\n";
} else {
    echo "⚠️  Could not create test user\n";
}

// Final Summary
echo "\n========================================\n";
echo "           VERIFICATION SUMMARY\n";
echo "========================================\n";

$all_good = true;

if (!defined('INDGC_VERSION')) {
    echo "❌ Plugin not properly loaded\n";
    $all_good = false;
}

if ($missing_files > 0) {
    echo "❌ Missing " . $missing_files . " required files\n";
    $all_good = false;
}

if (!class_exists('WooCommerce')) {
    echo "❌ WooCommerce not active\n";
    $all_good = false;
}

if ($all_good) {
    echo "\n✅ GOLD CART PLUGIN IS PROPERLY INSTALLED!\n";
    echo "\nNext steps:\n";
    echo "1. Visit Gold Cart → Settings in admin\n";
    echo "2. Configure messages in Gold Cart → Messages\n";
    echo "3. Mark some products as Gold Cart exclusive\n";
    echo "4. Test with a user account\n";
} else {
    echo "\n⚠️  ISSUES DETECTED - Please review above\n";
}

echo "\n========================================\n\n";