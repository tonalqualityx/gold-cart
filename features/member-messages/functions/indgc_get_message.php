<?php
/**
 * Get a configured message by type
 * 
 * @param string $type Message type
 * @param array $placeholders Optional placeholders for string replacement
 * @return string The formatted message
 */
function indgc_get_message($type, $placeholders = array()) {
    // Get default messages
    $defaults = indgc_get_default_messages();
    
    // Map type to option key
    $option_key = 'indgc_message_' . $type;
    
    // Get message from options or use default
    $message = get_option($option_key);
    
    // If option doesn't exist, use default
    if ($message === false && isset($defaults[$type])) {
        $message = $defaults[$type];
    }
    
    // Replace placeholders if provided
    if (!empty($placeholders) && is_array($placeholders)) {
        foreach ($placeholders as $key => $value) {
            $message = str_replace('{' . $key . '}', $value, $message);
        }
    }
    
    return $message;
}