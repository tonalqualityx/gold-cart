<?php
/**
 * Handle direct access to premium products
 */
function indgc_handle_direct_access() {
    // Only run on single product pages
    if (!is_product()) {
        return;
    }
    
    global $post;
    
    // Check if product is premium only
    $is_premium_only = get_post_meta($post->ID, '_indgc_premium_only', true);
    
    if ($is_premium_only !== 'yes') {
        return;
    }
    
    // Check if user is premium member
    if (indgc_is_premium_member()) {
        return;
    }
    
    // Get appropriate message based on login status
    if (is_user_logged_in()) {
        $message = indgc_get_message('premium_product_logged_in');
    } else {
        $message = indgc_get_message('premium_product_logged_out');
    }
    
    // Display the message
    ?>
    <!DOCTYPE html>
    <html <?php language_attributes(); ?>>
    <head>
        <meta charset="<?php bloginfo('charset'); ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <?php wp_head(); ?>
        <style>
            .indgc-premium-notice {
                max-width: 600px;
                margin: 100px auto;
                padding: 40px;
                text-align: center;
                background: #fff;
                border: 2px solid #d4af37;
                border-radius: 8px;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }
            .indgc-premium-notice h1 {
                color: #d4af37;
                margin-bottom: 20px;
            }
            .indgc-premium-notice p {
                font-size: 16px;
                line-height: 1.6;
                color: #333;
                margin-bottom: 30px;
            }
            .indgc-premium-notice .button {
                display: inline-block;
                padding: 12px 30px;
                background: #d4af37;
                color: #fff;
                text-decoration: none;
                border-radius: 4px;
                transition: background 0.3s;
            }
            .indgc-premium-notice .button:hover {
                background: #b8941f;
            }
        </style>
    </head>
    <body <?php body_class(); ?>>
        <div class="indgc-premium-notice">
            <h1><?php _e('Gold Cart Exclusive', 'gold-cart'); ?></h1>
            <p><?php echo esc_html($message); ?></p>
            <?php if (is_user_logged_in()): ?>
                <a href="<?php echo esc_url(wc_get_account_endpoint_url('edit-account')); ?>" class="button">
                    <?php _e('Complete Your Account', 'gold-cart'); ?>
                </a>
            <?php else: ?>
                <a href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>" class="button">
                    <?php _e('Login / Register', 'gold-cart'); ?>
                </a>
            <?php endif; ?>
            <p style="margin-top: 20px;">
                <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>">
                    <?php _e('← Back to Shop', 'gold-cart'); ?>
                </a>
            </p>
        </div>
        <?php wp_footer(); ?>
    </body>
    </html>
    <?php
    exit;
}

// Hook to template redirect
add_action('template_redirect', 'indgc_handle_direct_access');