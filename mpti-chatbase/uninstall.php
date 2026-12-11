<?php
/**
 * Uninstall script for MPTI Chatbase AI
 */

// Prevent direct access
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Clean up options
$options = [
    'mpti_chatbase_backend_url',
    'mpti_chatbase_openai_key',
    'mpti_chatbase_ai_model',
    'mpti_chatbase_enable_sentiment',
    'mpti_chatbase_enable_knowledge_base'
];

foreach ($options as $option) {
    delete_option($option);
}

// Clean up database tables
global $wpdb;
$table_name = $wpdb->prefix . 'mpti_chat_conversations';
$wpdb->query("DROP TABLE IF EXISTS $table_name");

// Clean up transients
$wpdb->query("DELETE FROM $wpdb->options WHERE option_name LIKE '%mpti_chatbase%'");

// Log uninstall
error_log('MPTI Chatbase AI plugin uninstalled');
?>