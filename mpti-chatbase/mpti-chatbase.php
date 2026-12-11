<?php
/**
 * Plugin Name: MPTI Chatbase AI
 * Plugin URI: https://mpti.edu.gh
 * Description: Advanced AI-powered chatbot for MPTI with OpenAI integration, vector database, and sentiment analysis.
 * Version: 2.0.0
 * Author: MPTI AI Team
 * License: GPL v2 or later
 * Text Domain: mpti-chatbase
 * Requires at least: 5.8
 * Requires PHP: 7.4
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Plugin constants
define('MPTI_CHATBASE_VERSION', '2.0.0');
define('MPTI_CHATBASE_PLUGIN_URL', plugin_dir_url(__FILE__));
define('MPTI_CHATBASE_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('MPTI_CHATBASE_PLUGIN_FILE', __FILE__);

// Initialize the plugin
function mpti_chatbase_init() {
    // Check for required PHP version
    if (version_compare(PHP_VERSION, '7.4', '<')) {
        add_action('admin_notices', 'mpti_chatbase_php_version_notice');
        return;
    }
    
    // Include main plugin class
    require_once MPTI_CHATBASE_PLUGIN_PATH . 'includes/class-mpti-chatbase.php';
    
    // Initialize main plugin class
    $GLOBALS['mpti_chatbase'] = new MPTI_Chatbase();
}

// Register activation/deactivation hooks
register_activation_hook(__FILE__, function() {
    require_once MPTI_CHATBASE_PLUGIN_PATH . 'includes/class-mpti-chatbase.php';
    $plugin = new MPTI_Chatbase();
    $plugin->activate();
});

register_deactivation_hook(__FILE__, function() {
    require_once MPTI_CHATBASE_PLUGIN_PATH . 'includes/class-mpti-chatbase.php';
    $plugin = new MPTI_Chatbase();
    $plugin->deactivate();
});

// PHP version notice
function mpti_chatbase_php_version_notice() {
    ?>
    <div class="notice notice-error">
        <p><?php printf(
            __('MPTI Chatbase AI requires PHP version 7.4 or higher. Your current version is %s. Please upgrade.', 'mpti-chatbase'),
            PHP_VERSION
        ); ?></p>
    </div>
    <?php
}

// Load text domain for translations
function mpti_chatbase_load_textdomain() {
    load_plugin_textdomain('mpti-chatbase', false, dirname(plugin_basename(__FILE__)) . '/languages');
}
add_action('plugins_loaded', 'mpti_chatbase_load_textdomain');
// Handle AJAX request for backend URL
add_action('wp_ajax_mpti_get_backend_url', function() {
    wp_send_json_success([
        'backend_url' => get_option('mpti_chatbase_backend_url', '')
    ]);
});

add_action('wp_ajax_nopriv_mpti_get_backend_url', function() {
    wp_send_json_success([
        'backend_url' => get_option('mpti_chatbase_backend_url', '')
    ]);
});
// Initialize plugin
add_action('plugins_loaded', 'mpti_chatbase_init');

// Plugin update checker (optional)
// require_once MPTI_CHATBASE_PLUGIN_PATH . 'includes/class-plugin-update.php';
?>