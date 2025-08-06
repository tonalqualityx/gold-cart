<?php
function indgc_plugin_activation() {
    // Set default options
    $default_messages = indgc_get_default_messages();
    foreach ($default_messages as $key => $message) {
        if (get_option('indgc_message_' . $key) === false) {
            add_option('indgc_message_' . $key, $message);
        }
    }
    
    // Flush rewrite rules
    flush_rewrite_rules();
}