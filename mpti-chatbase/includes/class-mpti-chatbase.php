<?php
/**
 * Main plugin class
 */

class MPTI_Chatbase {
    
    private $api_handler;
    private $ai_integration;
    private $knowledge_base;
    private $sentiment_analyzer;
    private $chat_widget;
    
    // Plugin options
    private $options = [
        'backend_url' => 'mpti_chatbase_backend_url',
        'backend_mode' => 'mpti_chatbase_backend_mode',
        'groq_api_key' => 'mpti_chatbase_groq_api_key',
        'ai_model' => 'mpti_chatbase_ai_model',
        'enable_sentiment' => 'mpti_chatbase_enable_sentiment',
        'enable_knowledge_base' => 'mpti_chatbase_enable_knowledge_base',
        'ai_provider' => 'mpti_chatbase_ai_provider'
    ];
    
    public function __construct() {
        $this->load_dependencies();
        $this->init_components();
        $this->register_hooks();
    }
    
    private function load_dependencies() {
        require_once MPTI_CHATBASE_PLUGIN_PATH . 'includes/class-api-handler.php';
        require_once MPTI_CHATBASE_PLUGIN_PATH . 'includes/class-ai-integration.php';
        require_once MPTI_CHATBASE_PLUGIN_PATH . 'includes/class-knowledge-base.php';
        require_once MPTI_CHATBASE_PLUGIN_PATH . 'includes/class-sentiment-analyzer.php';
        require_once MPTI_CHATBASE_PLUGIN_PATH . 'includes/class-chat-widget.php';
    }
    
    private function init_components() {
        $this->api_handler = new MPTI_API_Handler();
        $this->ai_integration = new MPTI_AI_Integration();
        $this->knowledge_base = new MPTI_Knowledge_Base();
        $this->sentiment_analyzer = new MPTI_Sentiment_Analyzer();
        $this->chat_widget = new MPTI_Chat_Widget();
    }
    
    private function register_hooks() {
        // Admin hooks
        add_action('admin_menu', [$this, 'admin_menu']);
        add_action('admin_init', [$this, 'admin_init']);
        add_action('admin_enqueue_scripts', [$this, 'admin_scripts']);
        
        // Frontend hooks
        add_action('wp_enqueue_scripts', [$this, 'frontend_scripts']);
        add_shortcode('mpti_chatbot', [$this->chat_widget, 'render_shortcode']);
        
        // REST API hooks
        add_action('rest_api_init', [$this->api_handler, 'register_routes']);
    }
    
    public function activate() {
        // Set default options
        add_option($this->options['backend_url'], 'http://localhost:5000');
        add_option($this->options['backend_mode'], 'intelligent');
        add_option($this->options['ai_provider'], 'groq');
        add_option($this->options['ai_model'], 'llama3-8b-8192');
        add_option($this->options['enable_sentiment'], '1');
        add_option($this->options['enable_knowledge_base'], '1');
        
        // Create database tables
        $this->create_database_tables();
        
        // Log activation
        error_log('MPTI Chatbase AI plugin activated with Python backend integration');
    }
    
    public function deactivate() {
        // Cleanup temporary data
        $this->cleanup_temporary_data();
        
        // Log deactivation
        error_log('MPTI Chatbase AI plugin deactivated');
    }
    
    private function create_database_tables() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        
        $table_name = $wpdb->prefix . 'mpti_chat_conversations';
        
        $sql = "CREATE TABLE $table_name (
            id bigint(20) NOT NULL AUTO_INCREMENT,
            conversation_id varchar(100) NOT NULL,
            user_message text NOT NULL,
            bot_response text NOT NULL,
            sentiment varchar(50),
            emotion varchar(50),
            ai_model varchar(50),
            response_time float,
            created_at datetime DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY conversation_id (conversation_id),
            KEY created_at (created_at)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
    }
    
    private function cleanup_temporary_data() {
        // Cleanup any temporary files or cache
        // This can be expanded based on needs
    }
    
    public function admin_menu() {
        // Main menu
        add_menu_page(
            __('MPTI Chatbase AI', 'mpti-chatbase'),
            __('MPTI Chat AI', 'mpti-chatbase'),
            'manage_options',
            'mpti-chatbase',
            [$this, 'admin_settings_page'],
            'dashicons-format-chat',
            30
        );
        
        // Submenus
        add_submenu_page(
            'mpti-chatbase',
            __('Settings', 'mpti-chatbase'),
            __('Settings', 'mpti-chatbase'),
            'manage_options',
            'mpti-chatbase',
            [$this, 'admin_settings_page']
        );
        
        add_submenu_page(
            'mpti-chatbase',
            __('AI Settings', 'mpti-chatbase'),
            __('AI Settings', 'mpti-chatbase'),
            'manage_options',
            'mpti-ai-settings',
            [$this, 'ai_settings_page']
        );
        
        add_submenu_page(
            'mpti-chatbase',
            __('Knowledge Base', 'mpti-chatbase'),
            __('Knowledge Base', 'mpti-chatbase'),
            'manage_options',
            'mpti-knowledge-base',
            [$this, 'knowledge_base_page']
        );
        
        add_submenu_page(
            'mpti-chatbase',
            __('Analytics', 'mpti-chatbase'),
            __('Analytics', 'mpti-chatbase'),
            'manage_options',
            'mpti-analytics',
            [$this, 'analytics_page']
        );
    }
    
    public function admin_init() {
        $this->register_settings();
    }
    
    private function register_settings() {
        // Basic settings
        register_setting('mpti_chatbase_settings', $this->options['backend_url'], [
            'type' => 'string',
            'sanitize_callback' => [$this, 'sanitize_backend_url'],
            'default' => 'http://localhost:5000'
        ]);
        
        register_setting('mpti_chatbase_settings', $this->options['backend_mode'], [
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default' => 'intelligent'
        ]);
        
        // AI settings
        register_setting('mpti_ai_settings', $this->options['groq_api_key'], [
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field'
        ]);
        
        register_setting('mpti_ai_settings', $this->options['ai_provider'], [
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default' => 'groq'
        ]);
        
        register_setting('mpti_ai_settings', $this->options['ai_model'], [
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default' => 'llama3-8b-8192'
        ]);
        
        // Feature toggles
        register_setting('mpti_ai_settings', $this->options['enable_sentiment'], [
            'type' => 'boolean',
            'default' => true
        ]);
        
        register_setting('mpti_ai_settings', $this->options['enable_knowledge_base'], [
            'type' => 'boolean',
            'default' => true
        ]);
    }
    
    public function sanitize_backend_url($url) {
        $url = esc_url_raw(trim($url));
        if (!empty($url) && !preg_match('#^https?://#', $url)) {
            add_settings_error($this->options['backend_url'], 'invalid_url', 
                __('Backend URL must start with http:// or https://', 'mpti-chatbase'));
            return '';
        }
        return $url;
    }
    
    public function admin_scripts($hook) {
        if (strpos($hook, 'mpti-chatbase') === false) {
            return;
        }
        
        wp_enqueue_style('mpti-admin-css', 
            MPTI_CHATBASE_PLUGIN_URL . 'admin/css/admin.css', 
            [], 
            MPTI_CHATBASE_VERSION
        );
        
        wp_enqueue_script('mpti-admin-js', 
            MPTI_CHATBASE_PLUGIN_URL . 'admin/js/admin.js', 
            ['jquery', 'chartjs'], 
            MPTI_CHATBASE_VERSION, 
            true
        );
        
        // Localize script for AJAX
        wp_localize_script('mpti-admin-js', 'mpti_admin', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('mpti_admin_nonce'),
            'backend_url' => get_option($this->options['backend_url'])
        ]);
        
        // Enqueue Chart.js for analytics
        wp_enqueue_script('chartjs', 
            'https://cdn.jsdelivr.net/npm/chart.js', 
            [], 
            '3.9.1', 
            true
        );
    }
    
    public function frontend_scripts() {
        if (is_admin()) {
            return;
        }
        
        // Enqueue chat widget CSS
        wp_enqueue_style('mpti-chat-widget-css', 
            MPTI_CHATBASE_PLUGIN_URL . 'public/css/chat-widget.css', 
            [], 
            MPTI_CHATBASE_VERSION
        );
        
        // Enqueue chat widget JavaScript
        wp_enqueue_script('mpti-chat-widget-js', 
            MPTI_CHATBASE_PLUGIN_URL . 'public/js/chat-widget.js', 
            ['jquery'], 
            MPTI_CHATBASE_VERSION, 
            true
        );
        
        // Enqueue Font Awesome for icons
        wp_enqueue_style('font-awesome', 
            'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css', 
            [], 
            '6.4.0'
        );
        
        // Localize script for frontend
        wp_localize_script('mpti-chat-widget-js', 'mpti_chat', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'rest_url' => rest_url('mpti/v1/'),
            'nonce' => wp_create_nonce('wp_rest'),
            'backend_url' => get_option($this->options['backend_url']),
            'backend_mode' => get_option($this->options['backend_mode'], 'main'),
            'ai_provider' => get_option($this->options['ai_provider'], 'groq'),
            'user_id' => get_current_user_id()
        ]);
    }
    
    public function admin_settings_page() {
        require_once MPTI_CHATBASE_PLUGIN_PATH . 'admin/admin-settings.php';
    }
    
    public function ai_settings_page() {
        require_once MPTI_CHATBASE_PLUGIN_PATH . 'admin/ai-settings-new.php';
    }
    
    public function knowledge_base_page() {
        require_once MPTI_CHATBASE_PLUGIN_PATH . 'admin/knowledge-base.php';
    }
    
    public function analytics_page() {
        require_once MPTI_CHATBASE_PLUGIN_PATH . 'admin/analytics.php';
    }
    
    // Getters for components
    public function get_api_handler() {
        return $this->api_handler;
    }
    
    public function get_ai_integration() {
        return $this->ai_integration;
    }
    
    public function get_knowledge_base() {
        return $this->knowledge_base;
    }
    
    public function get_sentiment_analyzer() {
        return $this->sentiment_analyzer;
    }
    
    public function get_chat_widget() {
        return $this->chat_widget;
    }
}
?>