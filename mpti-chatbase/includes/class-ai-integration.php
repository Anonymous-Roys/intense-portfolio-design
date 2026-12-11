<?php
/**
 * AI model integration handler
 */

class MPTI_AI_Integration {
    
    private $openai_key;
    private $ai_model;
    
    public function __construct() {
        $this->openai_key = get_option('mpti_chatbase_openai_key');
        $this->ai_model = get_option('mpti_chatbase_ai_model', 'gpt-3.5-turbo');
    }
    
    public function generate_response($message, $context = '', $history = []) {
        if (empty($this->openai_key)) {
            return $this->get_fallback_response($message);
        }
        
        return $this->call_openai_api($message, $context, $history);
    }
    
    private function call_openai_api($message, $context, $history) {
        $api_url = 'https://api.openai.com/v1/chat/completions';
        
        $messages = $this->build_message_prompt($message, $context, $history);
        
        $request_body = [
            'model' => $this->ai_model,
            'messages' => $messages,
            'max_tokens' => 500,
            'temperature' => 0.7,
            'top_p' => 0.9
        ];
        
        $response = wp_remote_post($api_url, [
            'headers' => [
                'Authorization' => 'Bearer ' . $this->openai_key,
                'Content-Type' => 'application/json'
            ],
            'body' => json_encode($request_body),
            'timeout' => 30
        ]);
        
        if (is_wp_error($response)) {
            error_log('OpenAI API error: ' . $response->get_error_message());
            return $this->get_fallback_response($message);
        }
        
        $data = json_decode(wp_remote_retrieve_body($response), true);
        
        if (isset($data['error'])) {
            error_log('OpenAI API error: ' . $data['error']['message']);
            return $this->get_fallback_response($message);
        }
        
        return $data['choices'][0]['message']['content'] ?? $this->get_fallback_response($message);
    }
    
    private function build_message_prompt($message, $context, $history) {
        $system_prompt = "You are MPTI Assistant, a helpful AI for MPTI Technical Institute. ";
        $system_prompt .= "Provide accurate, friendly information about courses, admissions, and student services. ";
        $system_prompt .= "Use the following context when relevant:\n\n$context\n\n";
        $system_prompt .= "Keep responses concise but helpful. Use emojis appropriately.";
        
        $messages = [
            ['role' => 'system', 'content' => $system_prompt]
        ];
        
        // Add conversation history
        foreach (array_slice($history, -6) as $msg) {
            $messages[] = [
                'role' => $msg['role'] === 'user' ? 'user' : 'assistant',
                'content' => $msg['message']
            ];
        }
        
        // Add current message
        $messages[] = ['role' => 'user', 'content' => $message];
        
        return $messages;
    }
    
    private function get_fallback_response($message) {
        // Simple rule-based fallback
        $message_lower = strtolower($message);
        
        if (strpos($message_lower, 'course') !== false) {
            return "🎓 MPTI offers various technical courses including Computer Science, Engineering, Business Management, and Vocational Training. Visit our Courses page for detailed information!";
        }
        
        if (strpos($message_lower, 'admission') !== false) {
            return "📝 Admissions are open! You can apply online through our Admissions portal. We have flexible intake periods throughout the year.";
        }
        
        if (strpos($message_lower, 'fee') !== false || strpos($message_lower, 'cost') !== false) {
            return "💰 Tuition fees vary by program. We offer flexible payment plans and scholarship opportunities. Contact our finance office for detailed fee structure.";
        }
        
        return "Hello! I'm MPTI Assistant. I can help you with information about courses, admissions, fees, and more. What would you like to know?";
    }
    
    public function test_connection() {
        if (empty($this->openai_key)) {
            return ['success' => false, 'message' => 'OpenAI API key not set'];
        }
        
        $test_response = $this->call_openai_api('Hello, are you working?', 'Test context', []);
        
        if (strlen($test_response) > 10) {
            return ['success' => true, 'message' => 'AI connection successful'];
        }
        
        return ['success' => false, 'message' => 'AI connection failed'];
    }
}
?>