<?php
/**
 * Add Gold Cart status field to user profile
 */
function indgc_add_user_profile_field($user) {
    // Only show to admins
    if (!current_user_can('manage_options')) {
        return;
    }
    
    // Get current status
    $is_premium = indgc_is_premium_member($user->ID);
    $meets_requirements = indgc_check_premium_requirements($user->ID);
    ?>
    <h3><?php _e('Gold Cart Membership', 'gold-cart'); ?></h3>
    <table class="form-table">
        <tr>
            <th><label for="indgc_premium_override"><?php _e('Gold Cart Status', 'gold-cart'); ?></label></th>
            <td>
                <?php wp_nonce_field('indgc_premium_override_nonce', 'indgc_premium_override_nonce'); ?>
                <label>
                    <input type="checkbox" name="indgc_premium_override" id="indgc_premium_override" value="yes" <?php checked($is_premium); ?> />
                    <?php _e('Gold Cart Member', 'gold-cart'); ?>
                </label>
                <p class="description">
                    <?php if ($meets_requirements): ?>
                        <span style="color: green;"><?php _e('✓ User meets all requirements automatically', 'gold-cart'); ?></span>
                    <?php else: ?>
                        <span style="color: orange;"><?php _e('⚠ User does not meet automatic requirements', 'gold-cart'); ?></span>
                    <?php endif; ?>
                </p>
                <p class="description">
                    <?php _e('Check this box to manually override Gold Cart membership status.', 'gold-cart'); ?>
                </p>
            </td>
        </tr>
    </table>
    <?php
}

// Hook to user profile pages
add_action('edit_user_profile', 'indgc_add_user_profile_field');
add_action('show_user_profile', 'indgc_add_user_profile_field');