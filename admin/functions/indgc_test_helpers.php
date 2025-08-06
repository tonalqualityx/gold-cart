<?php
/**
 * Gold Cart Test Helper Functions
 * These functions assist with testing and debugging the plugin
 */

/**
 * Create a test user with specified profile completion
 */
function indgc_create_test_user($complete_profile = false) {
    $username = 'test_user_' . wp_rand(1000, 9999);
    $email = $username . '@test.com';
    
    $user_id = wp_create_user($username, 'testpass123', $email);
    
    if (!is_wp_error($user_id)) {
        if ($complete_profile) {
            update_user_meta($user_id, 'first_name', 'Test');
            update_user_meta($user_id, 'last_name', 'User');
            update_user_meta($user_id, 'billing_phone', '5551234567');
        }
        
        return $user_id;
    }
    
    return false;
}

/**
 * Create a test product with Gold Cart status
 */
function indgc_create_test_product($is_premium = false) {
    $product = new WC_Product_Simple();
    $product->set_name('Test Product ' . wp_rand(1000, 9999));
    $product->set_status('publish');
    $product->set_catalog_visibility('visible');
    $product->set_price(19.99);
    $product->set_regular_price(19.99);
    $product->set_manage_stock(true);
    $product->set_stock_quantity(100);
    $product->set_stock_status('instock');
    
    $product_id = $product->save();
    
    if ($is_premium) {
        update_post_meta($product_id, '_indgc_premium_only', 'yes');
    }
    
    return $product_id;
}

/**
 * Get plugin statistics for testing
 */
function indgc_get_plugin_stats() {
    global $wpdb;
    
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
    
    // Count configured messages
    $messages = $wpdb->get_var(
        "SELECT COUNT(*) 
         FROM {$wpdb->options} 
         WHERE option_name LIKE 'indgc_message_%'"
    );
    
    return array(
        'premium_members' => $premium_members ?: 0,
        'premium_products' => $premium_products ?: 0,
        'configured_messages' => $messages ?: 0,
        'plugin_version' => INDGC_VERSION
    );
}

/**
 * Verify all hooks are registered
 */
function indgc_verify_hooks() {
    global $wp_filter;
    
    $required_hooks = array(
        // Actions
        'woocommerce_save_account_details' => array('indgc_update_premium_status', 'indgc_save_phone_field'),
        'woocommerce_edit_account_form' => array('indgc_add_phone_to_account_form'),
        'woocommerce_account_dashboard' => array('indgc_display_premium_status'),
        'admin_menu' => array('indgc_admin_menu'),
        'admin_init' => array('indgc_register_settings'),
        'wp_loaded' => array('indgc_clean_cart_on_status_loss'),
        'template_redirect' => array('indgc_handle_direct_access'),
        'pre_get_posts' => array('indgc_filter_premium_products'),
        
        // Filters
        'manage_users_columns' => array('indgc_add_user_column'),
        'manage_product_posts_columns' => array('indgc_add_products_list_column'),
        'bulk_actions-edit-product' => array('indgc_add_bulk_actions'),
        'woocommerce_related_products' => array('indgc_filter_related_products')
    );
    
    $results = array();
    
    foreach ($required_hooks as $hook => $functions) {
        $results[$hook] = array();
        
        if (isset($wp_filter[$hook])) {
            foreach ($functions as $function) {
                $found = false;
                foreach ($wp_filter[$hook]->callbacks as $priority => $callbacks) {
                    foreach ($callbacks as $callback) {
                        if (is_string($callback['function']) && $callback['function'] === $function) {
                            $found = true;
                            break 2;
                        }
                    }
                }
                $results[$hook][$function] = $found;
            }
        } else {
            foreach ($functions as $function) {
                $results[$hook][$function] = false;
            }
        }
    }
    
    return $results;
}

/**
 * Run a complete plugin health check
 */
function indgc_health_check() {
    $health = array(
        'status' => 'healthy',
        'issues' => array(),
        'stats' => indgc_get_plugin_stats(),
        'checks' => array()
    );
    
    // Check PHP version
    if (version_compare(PHP_VERSION, '7.4', '<')) {
        $health['issues'][] = 'PHP version is below 7.4';
        $health['status'] = 'critical';
    }
    $health['checks']['php_version'] = PHP_VERSION;
    
    // Check WordPress version
    global $wp_version;
    if (version_compare($wp_version, '5.0', '<')) {
        $health['issues'][] = 'WordPress version is below 5.0';
        $health['status'] = 'critical';
    }
    $health['checks']['wp_version'] = $wp_version;
    
    // Check WooCommerce
    if (!class_exists('WooCommerce')) {
        $health['issues'][] = 'WooCommerce is not active';
        $health['status'] = 'critical';
    } else {
        $health['checks']['wc_version'] = WC()->version;
    }
    
    // Check hooks
    $hooks = indgc_verify_hooks();
    $failed_hooks = 0;
    foreach ($hooks as $hook => $functions) {
        foreach ($functions as $function => $registered) {
            if (!$registered) {
                $failed_hooks++;
                $health['issues'][] = "Hook not registered: {$function} on {$hook}";
            }
        }
    }
    
    if ($failed_hooks > 0 && $health['status'] !== 'critical') {
        $health['status'] = 'warning';
    }
    
    $health['checks']['hooks_registered'] = count($hooks) - $failed_hooks . '/' . count($hooks);
    
    // Check database tables
    global $wpdb;
    $tables = array(
        $wpdb->usermeta,
        $wpdb->postmeta,
        $wpdb->options
    );
    
    foreach ($tables as $table) {
        if ($wpdb->get_var("SHOW TABLES LIKE '{$table}'") !== $table) {
            $health['issues'][] = "Required table missing: {$table}";
            $health['status'] = 'critical';
        }
    }
    
    // Check file permissions
    $required_files = array(
        INDGC_PLUGIN_DIR . 'gold-cart.php',
        INDGC_PLUGIN_DIR . 'includes.php',
        INDGC_PLUGIN_DIR . 'css/gold-cart.css',
        INDGC_PLUGIN_DIR . 'js/app.js'
    );
    
    foreach ($required_files as $file) {
        if (!file_exists($file)) {
            $health['issues'][] = "Required file missing: " . basename($file);
            if ($health['status'] !== 'critical') {
                $health['status'] = 'warning';
            }
        }
    }
    
    return $health;
}

/**
 * Display health check results in admin
 */
function indgc_display_health_check() {
    if (!current_user_can('manage_options')) {
        return;
    }
    
    $health = indgc_health_check();
    
    $status_colors = array(
        'healthy' => '#46b450',
        'warning' => '#ffb900',
        'critical' => '#dc3232'
    );
    
    $status_color = isset($status_colors[$health['status']]) ? $status_colors[$health['status']] : '#666';
    ?>
    
    <div class="notice notice-info">
        <h3><?php _e('Gold Cart Health Check', 'gold-cart'); ?></h3>
        
        <p>
            <strong><?php _e('Status:', 'gold-cart'); ?></strong>
            <span style="color: <?php echo esc_attr($status_color); ?>; font-weight: bold;">
                <?php echo esc_html(ucfirst($health['status'])); ?>
            </span>
        </p>
        
        <?php if (!empty($health['issues'])): ?>
            <h4><?php _e('Issues Found:', 'gold-cart'); ?></h4>
            <ul style="list-style: disc; margin-left: 20px;">
                <?php foreach ($health['issues'] as $issue): ?>
                    <li><?php echo esc_html($issue); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
        
        <h4><?php _e('System Checks:', 'gold-cart'); ?></h4>
        <ul>
            <?php foreach ($health['checks'] as $check => $value): ?>
                <li>
                    <strong><?php echo esc_html(ucwords(str_replace('_', ' ', $check))); ?>:</strong>
                    <?php echo esc_html($value); ?>
                </li>
            <?php endforeach; ?>
        </ul>
        
        <h4><?php _e('Plugin Statistics:', 'gold-cart'); ?></h4>
        <ul>
            <li><?php _e('Gold Cart Members:', 'gold-cart'); ?> <?php echo esc_html($health['stats']['premium_members']); ?></li>
            <li><?php _e('Premium Products:', 'gold-cart'); ?> <?php echo esc_html($health['stats']['premium_products']); ?></li>
            <li><?php _e('Configured Messages:', 'gold-cart'); ?> <?php echo esc_html($health['stats']['configured_messages']); ?></li>
        </ul>
    </div>
    
    <?php
}

// Add health check to Gold Cart settings page if requested
add_action('admin_notices', function() {
    if (isset($_GET['page']) && $_GET['page'] === 'gold-cart' && isset($_GET['health_check'])) {
        indgc_display_health_check();
    }
});