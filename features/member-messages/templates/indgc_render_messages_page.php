<?php
/**
 * Render the admin messages configuration page
 * 
 * @return string HTML output for the messages page
 */
function indgc_render_messages_page() {
    ob_start();
    
    // Get default messages for reference
    $defaults = indgc_get_default_messages();
    
    // Check if form was submitted
    if (isset($_POST['indgc_save_messages']) && wp_verify_nonce($_POST['indgc_messages_nonce'], 'indgc_save_messages_nonce')) {
        // Save each message
        foreach ($defaults as $key => $default) {
            if (isset($_POST['indgc_message_' . $key])) {
                update_option('indgc_message_' . $key, wp_kses_post($_POST['indgc_message_' . $key]));
            }
        }
        
        echo '<div class="notice notice-success"><p>' . __('Messages saved successfully!', 'gold-cart') . '</p></div>';
    }
    ?>
    
    <div class="wrap">
        <h1><?php _e('Gold Cart Messages', 'gold-cart'); ?></h1>
        
        <form method="post" action="">
            <?php wp_nonce_field('indgc_save_messages_nonce', 'indgc_messages_nonce'); ?>
            
            <h2><?php _e('Dashboard Messages', 'gold-cart'); ?></h2>
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="indgc_message_premium_dashboard">
                            <?php _e('Premium Member Dashboard', 'gold-cart'); ?>
                        </label>
                    </th>
                    <td>
                        <textarea name="indgc_message_premium_dashboard" id="indgc_message_premium_dashboard" rows="3" cols="60" class="large-text">
<?php echo esc_textarea(get_option('indgc_message_premium_dashboard', $defaults['premium_dashboard'])); ?>
                        </textarea>
                        <p class="description"><?php _e('Shown to Gold Cart members on their account dashboard.', 'gold-cart'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <label for="indgc_message_non_premium_dashboard">
                            <?php _e('Non-Premium Dashboard', 'gold-cart'); ?>
                        </label>
                    </th>
                    <td>
                        <textarea name="indgc_message_non_premium_dashboard" id="indgc_message_non_premium_dashboard" rows="3" cols="60" class="large-text">
<?php echo esc_textarea(get_option('indgc_message_non_premium_dashboard', $defaults['non_premium_dashboard'])); ?>
                        </textarea>
                        <p class="description"><?php _e('Shown to non-Gold Cart members on their account dashboard.', 'gold-cart'); ?></p>
                    </td>
                </tr>
            </table>
            
            <h2><?php _e('Premium Product Access Messages', 'gold-cart'); ?></h2>
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="indgc_message_premium_product_logged_in">
                            <?php _e('Logged In Non-Premium', 'gold-cart'); ?>
                        </label>
                    </th>
                    <td>
                        <textarea name="indgc_message_premium_product_logged_in" id="indgc_message_premium_product_logged_in" rows="3" cols="60" class="large-text">
<?php echo esc_textarea(get_option('indgc_message_premium_product_logged_in', $defaults['premium_product_logged_in'])); ?>
                        </textarea>
                        <p class="description"><?php _e('Shown when a logged-in non-premium user tries to access a Gold Cart product.', 'gold-cart'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <label for="indgc_message_premium_product_logged_out">
                            <?php _e('Logged Out Visitor', 'gold-cart'); ?>
                        </label>
                    </th>
                    <td>
                        <textarea name="indgc_message_premium_product_logged_out" id="indgc_message_premium_product_logged_out" rows="3" cols="60" class="large-text">
<?php echo esc_textarea(get_option('indgc_message_premium_product_logged_out', $defaults['premium_product_logged_out'])); ?>
                        </textarea>
                        <p class="description"><?php _e('Shown when a logged-out visitor tries to access a Gold Cart product.', 'gold-cart'); ?></p>
                    </td>
                </tr>
            </table>
            
            <h2><?php _e('Status Change Messages', 'gold-cart'); ?></h2>
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="indgc_message_new_premium_welcome">
                            <?php _e('New Premium Welcome', 'gold-cart'); ?>
                        </label>
                    </th>
                    <td>
                        <textarea name="indgc_message_new_premium_welcome" id="indgc_message_new_premium_welcome" rows="3" cols="60" class="large-text">
<?php echo esc_textarea(get_option('indgc_message_new_premium_welcome', $defaults['new_premium_welcome'])); ?>
                        </textarea>
                        <p class="description"><?php _e('Shown when a user becomes a Gold Cart member.', 'gold-cart'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <label for="indgc_message_lost_premium_status">
                            <?php _e('Lost Premium Status', 'gold-cart'); ?>
                        </label>
                    </th>
                    <td>
                        <textarea name="indgc_message_lost_premium_status" id="indgc_message_lost_premium_status" rows="3" cols="60" class="large-text">
<?php echo esc_textarea(get_option('indgc_message_lost_premium_status', $defaults['lost_premium_status'])); ?>
                        </textarea>
                        <p class="description"><?php _e('Shown when a user loses Gold Cart membership.', 'gold-cart'); ?></p>
                    </td>
                </tr>
            </table>
            
            <p class="submit">
                <input type="submit" name="indgc_save_messages" class="button-primary" value="<?php _e('Save Messages', 'gold-cart'); ?>" />
            </p>
        </form>
    </div>
    
    <?php
    return ob_get_clean();
}