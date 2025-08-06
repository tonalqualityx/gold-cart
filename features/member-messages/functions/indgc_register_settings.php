<?php
/**
 * Register settings for Gold Cart messages
 */
function indgc_register_settings() {
    // Get default messages
    $defaults = indgc_get_default_messages();
    
    // Register each message setting
    foreach ($defaults as $key => $default_value) {
        register_setting(
            'indgc_messages_group',
            'indgc_message_' . $key,
            array(
                'type' => 'string',
                'sanitize_callback' => 'wp_kses_post',
                'default' => $default_value
            )
        );
    }
}

// Hook to admin_init
add_action('admin_init', 'indgc_register_settings');