<?php
/**
 * REST API handler
 */

class MPTI_API_Handler {
    
    private $namespace = 'mpti/v1';
    
    public function register_routes() {
        // Chat endpoint
        register_rest_route($this->namespace, '/ask', [
            'methods' => 'POST',
            'callback' => [$this, 'handle_chat_request'],
            'permission_callback' => [$this, 'check_permission'],
            'args' => [
                'message' => [
                    'required' => true,
                    'validate_callback' => function($param) {
                        return !empty(sanitize_text_field($param));
                    }
                ],
                'conversation_id' => [
                    'required' => false,
                    'sanitize_callback' => 'sanitize_text_field'
                ]
            ]
        ]);
        
        // Analytics endpoint
        register_rest_route($this->namespace, '/analytics', [
            'methods' => 'GET',
            'callback' => [$this, 'get_analytics'],
            'permission_callback' => function() {
                return current_user_can('manage_options');
            }
        ]);
        
        // Knowledge base endpoints
        register_rest_route($this->namespace, '/knowledge/search', [
            'methods' => 'POST',
            'callback' => [$this, 'search_knowledge_base'],
            'permission_callback' => [$this, 'check_permission']
        ]);
        
        // Website content refresh endpoint
        register_rest_route($this->namespace, '/website/refresh', [
            'methods' => 'POST',
            'callback' => [$this, 'refresh_website_content'],
            'permission_callback' => function() {
                return current_user_can('manage_options');
            }
        ]);
        
        error_log('✅ MPTI Chatbase REST API routes registered with enhanced MPTI integration');
    }
    
    public function check_permission() {
        // Allow public access for MPTI information sharing
        return true; // Enable public access to MPTI chatbot
        // Alternative: return is_user_logged_in() || $this->is_public_chat_enabled();
    }
    
    private function is_public_chat_enabled() {
        // Enable public access by default for MPTI information sharing
        return apply_filters('mpti_chatbase_public_access', true);
    }
    
    public function handle_chat_request($request) {
        global $mpti_chatbase;
        
        $params = $request->get_json_params();
        $user_message = sanitize_text_field($params['message']);
        $conversation_id = sanitize_text_field($params['conversation_id'] ?? 'default');
        
        // Validate backend URL
        $backend_url = get_option('mpti_chatbase_backend_url');
        if (empty($backend_url)) {
            return new WP_Error('configuration_error', 
                __('Chat backend not configured', 'mpti-chatbase'), 
                ['status' => 500]
            );
        }
        
        // Get backend mode and determine endpoint
        $backend_mode = get_option('mpti_chatbase_backend_mode', 'main');
        $endpoint = $this->get_chat_endpoint($backend_mode);
        
        // Prepare enhanced request to AI backend
        $request_body = [
            'message' => $user_message,
            'conversation_id' => $conversation_id,
            'use_ai' => !empty(get_option('mpti_chatbase_groq_api_key')),
            'enable_sentiment' => get_option('mpti_chatbase_enable_sentiment', true),
            'enable_knowledge_base' => get_option('mpti_chatbase_enable_knowledge_base', true),
            'ai_provider' => get_option('mpti_chatbase_ai_provider', 'groq'),
            'ai_model' => get_option('mpti_chatbase_ai_model', 'llama3-8b-8192'),
            'comprehensive_search' => true,
            'mpti_context' => true
        ];
        
        $response = wp_remote_post($backend_url . $endpoint, [
            'body' => json_encode($request_body),
            'headers' => [
                'Content-Type' => 'application/json',
            ],
            'timeout' => 30,
            'redirection' => 5,
        ]);
        
        if (is_wp_error($response)) {
            error_log('MPTI Chatbase backend error: ' . $response->get_error_message());
            return new WP_Error('backend_error', 
                __('Unable to connect to chat service', 'mpti-chatbase'), 
                ['status' => 502]
            );
        }
        
        $response_code = wp_remote_retrieve_response_code($response);
        $response_body = wp_remote_retrieve_body($response);
        
        if ($response_code !== 200) {
            error_log("MPTI Chatbase backend HTTP error: $response_code - $response_body");
            return new WP_Error('backend_error', 
                __('Chat service returned an error', 'mpti-chatbase'), 
                ['status' => $response_code]
            );
        }
        
        $data = json_decode($response_body, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log('MPTI Chatbase JSON parse error: ' . json_last_error_msg());
            return new WP_Error('parse_error', 
                __('Invalid response from chat service', 'mpti-chatbase'), 
                ['status' => 500]
            );
        }
        
        // Log conversation
        $this->log_conversation($conversation_id, $user_message, $data['reply'], $data);
        
        return rest_ensure_response([
            'reply' => $data['reply'] ?? 'No response received',
            'conversation_id' => $data['conversation_id'] ?? $conversation_id,
            'sentiment' => $data['sentiment'] ?? null,
            'sources_used' => $data['sources_used'] ?? 0,
            'source' => $data['source'] ?? 'python_backend',
            'response_time' => $data['response_time'] ?? 0,
            'backend_mode' => $backend_mode,
            'intent' => $data['intent'] ?? null,
            'ctas' => $data['ctas'] ?? [],
            'external_links' => $data['external_links'] ?? []
        ]);
    }
    
    private function log_conversation($conversation_id, $user_message, $bot_response, $metadata) {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'mpti_chat_conversations';
        
        // Insert into database if table exists
        if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") == $table_name) {
            $wpdb->insert(
                $table_name,
                [
                    'conversation_id' => $conversation_id,
                    'user_message' => $user_message,
                    'bot_response' => $bot_response,
                    'sentiment' => $metadata['sentiment']['sentiment'] ?? null,
                    'emotion' => $metadata['sentiment']['emotion'] ?? null,
                    'ai_model' => $metadata['source'] ?? 'python_backend',
                    'response_time' => $metadata['response_time'] ?? 0,
                    'created_at' => current_time('mysql')
                ],
                ['%s', '%s', '%s', '%s', '%s', '%s', '%f', '%s']
            );
        }
        
        // Log successful interaction to error log
        error_log(sprintf(
            'MPTI Chat: User="%s" | Response=%s chars | Source=%s | Mode=%s | Time=%.2fs',
            substr($user_message, 0, 50),
            strlen($bot_response),
            $metadata['source'] ?? 'unknown',
            get_option('mpti_chatbase_backend_mode', 'main'),
            $metadata['response_time'] ?? 0
        ));
    }
    
    public function get_analytics($request) {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'mpti_chat_conversations';
        
        // Check if table exists
        if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") != $table_name) {
            return rest_ensure_response([
                'total_conversations' => 0,
                'today_conversations' => 0,
                'ai_responses' => 0,
                'avg_response_time' => 0,
                'popular_questions' => [],
                'backend_status' => $this->check_backend_health(),
                'message' => 'Database table not found - please reactivate plugin'
            ]);
        }
        
        // Get analytics data
        $total = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
        $today = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table_name WHERE DATE(created_at) = %s",
            current_time('Y-m-d')
        ));
        $ai_responses = $wpdb->get_var("SELECT COUNT(*) FROM $table_name WHERE ai_model IS NOT NULL");
        $avg_time = $wpdb->get_var("SELECT AVG(response_time) FROM $table_name WHERE response_time > 0");
        
        return rest_ensure_response([
            'total_conversations' => (int) $total,
            'today_conversations' => (int) $today,
            'ai_responses' => (int) $ai_responses,
            'avg_response_time' => round((float) $avg_time, 2),
            'popular_questions' => [],
            'backend_status' => $this->check_backend_health(),
            'backend_mode' => get_option('mpti_chatbase_backend_mode', 'main')
        ]);
    }
    
    private function get_chat_endpoint($backend_mode) {
        switch ($backend_mode) {
            case 'intelligent':
                return '/chat';
            case 'enhanced':
                return '/chat';
            case 'intelligent':
            default:
                return '/chat';
        }
    }
    
    private function check_backend_health() {
        $backend_url = get_option('mpti_chatbase_backend_url');
        if (empty($backend_url)) {
            return ['status' => 'not_configured'];
        }
        
        $response = wp_remote_get($backend_url . '/health', [
            'timeout' => 5,
            'headers' => ['Accept' => 'application/json']
        ]);
        
        if (is_wp_error($response)) {
            return ['status' => 'unreachable', 'error' => $response->get_error_message()];
        }
        
        $status_code = wp_remote_retrieve_response_code($response);
        if ($status_code === 200) {
            $body = json_decode(wp_remote_retrieve_body($response), true);
            return [
                'status' => 'healthy',
                'version' => $body['version'] ?? 'unknown',
                'backend_mode' => get_option('mpti_chatbase_backend_mode', 'main'),
                'ai_provider' => $body['components']['ai_models'] ?? false,
                'knowledge_base' => $body['components']['knowledge_base'] ?? false,
                'sentiment_analyzer' => $body['components']['sentiment_analyzer'] ?? false
            ];
        }
        
        return ['status' => 'error', 'code' => $status_code];
    }
    
    public function search_knowledge_base($request) {
        $params = $request->get_json_params();
        $query = sanitize_text_field($params['query'] ?? '');
        
        if (empty($query)) {
            return new WP_Error('invalid_query', __('Query is required', 'mpti-chatbase'));
        }
        
        $backend_url = get_option('mpti_chatbase_backend_url');
        $response = wp_remote_post($backend_url . '/knowledge/search', [
            'body' => json_encode([
                'query' => $query,
                'n_results' => 5,
                'mpti_focused' => true
            ]),
            'headers' => ['Content-Type' => 'application/json'],
            'timeout' => 15
        ]);
        
        if (is_wp_error($response)) {
            return new WP_Error('search_error', __('Search service unavailable', 'mpti-chatbase'));
        }
        
        $data = json_decode(wp_remote_retrieve_body($response), true);
        
        return rest_ensure_response([
            'results' => $data['results'] ?? [],
            'count' => count($data['results'] ?? []),
            'query' => $query,
            'source' => 'mpti_knowledge_base'
        ]);
    }
    
    public function refresh_website_content($request) {
        if (!current_user_can('manage_options')) {
            return new WP_Error('permission_denied', __('Insufficient permissions', 'mpti-chatbase'));
        }
        
        $backend_url = get_option('mpti_chatbase_backend_url');
        if (empty($backend_url)) {
            return new WP_Error('configuration_error', __('Backend URL not configured', 'mpti-chatbase'));
        }
        
        $backend_mode = get_option('mpti_chatbase_backend_mode', 'main');
        $refresh_endpoint = $this->get_refresh_endpoint($backend_mode);
        
        $response = wp_remote_post($backend_url . $refresh_endpoint, [
            'timeout' => 60,
            'headers' => ['Content-Type' => 'application/json']
        ]);
        
        if (is_wp_error($response)) {
            return new WP_Error('refresh_error', __('Failed to refresh content', 'mpti-chatbase'));
        }
        
        $data = json_decode(wp_remote_retrieve_body($response), true);
        
        return rest_ensure_response([
            'message' => __('MPTI website content refreshed successfully', 'mpti-chatbase'),
            'pages_scraped' => $data['pages_scraped'] ?? $data['pages_analyzed'] ?? 0,
            'pages_added' => $data['pages_added'] ?? $data['sections'] ?? 0,
            'backend_mode' => $backend_mode,
            'status' => 'success'
        ]);
    }
    
    private function get_refresh_endpoint($backend_mode) {
        switch ($backend_mode) {
            case 'intelligent':
                return '/refresh-intelligence';
            case 'enhanced':
                return '/refresh';
            case 'intelligent':
            default:
                return '/refresh-intelligence';
        }
    }
}
?>