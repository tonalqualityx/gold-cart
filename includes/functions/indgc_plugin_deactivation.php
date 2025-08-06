<?php
function indgc_plugin_deactivation() {
    // Only flush rewrite rules, keep all data
    flush_rewrite_rules();
}