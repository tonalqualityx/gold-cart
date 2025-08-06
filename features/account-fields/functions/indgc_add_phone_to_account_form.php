<?php
/**
 * Add phone field to WooCommerce account form
 */
function indgc_add_phone_to_account_form() {
    $user_id = get_current_user_id();
    $phone = get_user_meta($user_id, 'billing_phone', true);
    ?>
    <p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
        <label for="billing_phone"><?php _e('Phone', 'gold-cart'); ?> <span class="required">*</span></label>
        <input type="tel" class="woocommerce-Input woocommerce-Input--text input-text" name="billing_phone" id="billing_phone" value="<?php echo esc_attr($phone); ?>" required />
        <span class="description"><?php _e('Enter your 10-digit US phone number', 'gold-cart'); ?></span>
    </p>
    <?php
}

// Hook to WooCommerce account form
add_action('woocommerce_edit_account_form', 'indgc_add_phone_to_account_form', 15);