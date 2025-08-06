<?php
/**
 * Add Gold Cart meta box to product edit screen
 */
function indgc_add_product_meta_box() {
    add_meta_box(
        'indgc_product_settings',
        __('Gold Cart Settings', 'gold-cart'),
        'indgc_product_meta_box_callback',
        'product',
        'side',
        'default'
    );
}

/**
 * Render the meta box content
 */
function indgc_product_meta_box_callback($post) {
    // Add nonce for security
    wp_nonce_field('indgc_product_meta_box', 'indgc_product_meta_box_nonce');
    
    // Get current value
    $is_premium = get_post_meta($post->ID, '_indgc_premium_only', true);
    ?>
    <p>
        <label for="indgc_premium_only">
            <input type="checkbox" name="indgc_premium_only" id="indgc_premium_only" value="yes" <?php checked($is_premium, 'yes'); ?> />
            <?php _e('Gold Cart Members Only', 'gold-cart'); ?>
        </label>
    </p>
    <p class="description">
        <?php _e('Check this box to make this product available only to Gold Cart members.', 'gold-cart'); ?>
    </p>
    <?php
}

// Hook to add meta box
add_action('add_meta_boxes', 'indgc_add_product_meta_box');