<?php
/**
 * Sentiment analysis integration
 */

class MPTI_Sentiment_Analyzer {
    
    private $backend_url;
    private $enabled;
    
    public function __construct() {
        $this->backend_url = get_option('mpti_chatbase_backend_url');
        $this->enabled = get_option('mpti_chatbase_enable_sentiment', true);
    }
    
    public function analyze($text) {
        if (!$this->enabled || empty($this->backend_url)) {
            return $this->get_basic_sentiment($text);
        }
        
        $response = wp_remote_post($this->backend_url . '/analyze/sentiment', [
            'body' => json_encode(['text' => $text]),
            'headers' => ['Content-Type' => 'application/json'],
            'timeout' => 10
        ]);
        
        if (is_wp_error($response)) {
            return $this->get_basic_sentiment($text);
        }
        
        $data = json_decode(wp_remote_retrieve_body($response), true);
        
        return $data ?: $this->get_basic_sentiment($text);
    }
    
    private function get_basic_sentiment($text) {
        $text_lower = strtolower($text);
        
        $positive_words = ['great', 'good', 'excellent', 'amazing', 'wonderful', 'happy', 'thanks', 'thank you'];
        $negative_words = ['bad', 'terrible', 'awful', 'horrible', 'angry', 'frustrated', 'disappointed'];
        $urgent_words = ['urgent', 'emergency', 'asap', 'immediately', 'now', 'help'];
        
        $sentiment = 'NEUTRAL';
        $emotion = 'neutral';
        $urgency = 'low';
        
        // Check for positive/negative words
        foreach ($positive_words as $word) {
            if (strpos($text_lower, $word) !== false) {
                $sentiment = 'POSITIVE';
                $emotion = 'joy';
                break;
            }
        }
        
        foreach ($negative_words as $word) {
            if (strpos($text_lower, $word) !== false) {
                $sentiment = 'NEGATIVE';
                $emotion = 'anger';
                break;
            }
        }
        
        // Check for urgency
        foreach ($urgent_words as $word) {
            if (strpos($text_lower, $word) !== false) {
                $urgency = 'high';
                break;
            }
        }
        
        return [
            'sentiment' => $sentiment,
            'sentiment_score' => 0.8,
            'emotion' => $emotion,
            'emotion_score' => 0.7,
            'urgency' => $urgency
        ];
    }
    
    public function is_enabled() {
        return $this->enabled;
    }
}
?>