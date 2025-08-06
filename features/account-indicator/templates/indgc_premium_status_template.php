<?php
/**
 * Template for displaying Gold Cart status indicator
 * 
 * @param bool $is_premium Whether user is a Gold Cart member
 * @param string $message The message to display
 * @return string HTML output
 */
function indgc_premium_status_template($is_premium, $message) {
    ob_start();
    
    $status_class = $is_premium ? 'indgc-status-premium' : 'indgc-status-standard';
    $icon = $is_premium ? '★' : '☆';
    ?>
    
    <div class="indgc-status-indicator <?php echo esc_attr($status_class); ?>">
        <div class="indgc-status-header">
            <span class="indgc-status-icon"><?php echo esc_html($icon); ?></span>
            <h3 class="indgc-status-title">
                <?php 
                if ($is_premium) {
                    _e('Gold Cart Member', 'gold-cart');
                } else {
                    _e('Standard Member', 'gold-cart');
                }
                ?>
            </h3>
        </div>
        <div class="indgc-status-message">
            <p><?php echo wp_kses_post($message); ?></p>
        </div>
        <?php if (!$is_premium): ?>
            <div class="indgc-status-action">
                <a href="<?php echo esc_url(wc_get_account_endpoint_url('edit-account')); ?>" class="button">
                    <?php _e('Complete Your Account', 'gold-cart'); ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
    
    <style>
        .indgc-status-indicator {
            padding: 20px;
            margin-bottom: 30px;
            border-radius: 8px;
            background: #fff;
            border: 2px solid #e0e0e0;
        }
        
        .indgc-status-indicator.indgc-status-premium {
            border-color: #d4af37;
            background: linear-gradient(135deg, #fffbf0 0%, #fff8e5 100%);
        }
        
        .indgc-status-indicator.indgc-status-standard {
            border-color: #ccc;
        }
        
        .indgc-status-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .indgc-status-icon {
            font-size: 32px;
            margin-right: 12px;
            line-height: 1;
        }
        
        .indgc-status-premium .indgc-status-icon {
            color: #d4af37;
        }
        
        .indgc-status-standard .indgc-status-icon {
            color: #999;
        }
        
        .indgc-status-title {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
        }
        
        .indgc-status-premium .indgc-status-title {
            color: #d4af37;
        }
        
        .indgc-status-message {
            margin-bottom: 15px;
        }
        
        .indgc-status-message p {
            margin: 0;
            color: #555;
            line-height: 1.6;
        }
        
        .indgc-status-action {
            margin-top: 15px;
        }
        
        .indgc-status-action .button {
            background: #d4af37;
            color: #fff;
            border: none;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 4px;
            display: inline-block;
            transition: background 0.3s;
        }
        
        .indgc-status-action .button:hover {
            background: #b8941f;
        }
    </style>
    
    <?php
    return ob_get_clean();
}