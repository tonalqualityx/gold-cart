<?php
/**
 * Render the Gold Cart settings page
 */
function indgc_settings_page() {
    // Check user capabilities
    if (!current_user_can('manage_options')) {
        return;
    }
    
    // Handle data cleanup if requested
    if (isset($_POST['indgc_cleanup_data']) && wp_verify_nonce($_POST['indgc_cleanup_nonce'], 'indgc_cleanup_action')) {
        indgc_handle_data_cleanup();
    }
    ?>
    
    <div class="wrap">
        <h1><?php _e('Gold Cart Settings', 'gold-cart'); ?></h1>
        
        <div class="card">
            <h2><?php _e('Plugin Information', 'gold-cart'); ?></h2>
            <p><?php _e('Gold Cart creates a premium membership system based on completed account information.', 'gold-cart'); ?></p>
            <p><?php _e('Users automatically become Gold Cart members when they have all required fields filled:', 'gold-cart'); ?></p>
            <ul style="list-style: disc; margin-left: 20px;">
                <li><?php _e('First Name', 'gold-cart'); ?></li>
                <li><?php _e('Last Name', 'gold-cart'); ?></li>
                <li><?php _e('Email Address', 'gold-cart'); ?></li>
                <li><?php _e('Phone Number (10 digits)', 'gold-cart'); ?></li>
            </ul>
        </div>
        
        <div class="card">
            <h2><?php _e('Quick Stats', 'gold-cart'); ?></h2>
            <?php
            // Get stats
            $users = get_users(array('meta_key' => '_indgc_is_premium_member'));
            $premium_count = 0;
            foreach ($users as $user) {
                if (get_user_meta($user->ID, '_indgc_is_premium_member', true) === 'yes') {
                    $premium_count++;
                }
            }
            
            $args = array(
                'post_type' => 'product',
                'posts_per_page' => -1,
                'meta_key' => '_indgc_premium_only',
                'meta_value' => 'yes'
            );
            $premium_products = new WP_Query($args);
            ?>
            <p>
                <strong><?php _e('Gold Cart Members:', 'gold-cart'); ?></strong> 
                <?php echo esc_html($premium_count); ?>
            </p>
            <p>
                <strong><?php _e('Premium Products:', 'gold-cart'); ?></strong> 
                <?php echo esc_html($premium_products->found_posts); ?>
            </p>
        </div>
        
        <div class="card" style="border-color: #dc3232;">
            <h2 style="color: #dc3232;"><?php _e('Data Cleanup', 'gold-cart'); ?></h2>
            <p><strong><?php _e('Warning:', 'gold-cart'); ?></strong> <?php _e('This will permanently delete all Gold Cart data including:', 'gold-cart'); ?></p>
            <ul style="list-style: disc; margin-left: 20px;">
                <li><?php _e('All user Gold Cart membership status', 'gold-cart'); ?></li>
                <li><?php _e('All product Gold Cart settings', 'gold-cart'); ?></li>
                <li><?php _e('All configured messages', 'gold-cart'); ?></li>
                <li><?php _e('All plugin options', 'gold-cart'); ?></li>
            </ul>
            <p style="color: #dc3232;"><strong><?php _e('This action cannot be undone!', 'gold-cart'); ?></strong></p>
            
            <form method="post" action="" onsubmit="return confirmCleanup();">
                <?php wp_nonce_field('indgc_cleanup_action', 'indgc_cleanup_nonce'); ?>
                <input type="submit" name="indgc_cleanup_data" class="button button-secondary" value="<?php _e('Clean All Data', 'gold-cart'); ?>" style="background: #dc3232; color: #fff; border-color: #dc3232;" />
            </form>
        </div>
        
        <script>
        function confirmCleanup() {
            return confirm('<?php echo esc_js(__('Are you sure you want to delete all Gold Cart data? This action cannot be undone!', 'gold-cart')); ?>');
        }
        </script>
    </div>
    
    <?php
}

// Include the cleanup handler
require_once INDGC_PLUGIN_DIR . 'admin/functions/indgc_handle_data_cleanup.php';