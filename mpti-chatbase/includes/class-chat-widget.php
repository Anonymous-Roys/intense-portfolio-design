<?php
/**
 * Frontend chat widget
 */

class MPTI_Chat_Widget {
    
    public function __construct() {
        add_action('wp_footer', [$this, 'render_chat_widget']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_scripts']);
    }
    
    public function enqueue_scripts() {
        if (is_admin()) {
            return;
        }
        
        // Enqueue chat widget JavaScript
        wp_enqueue_script('mpti-chat-widget-js', 
            MPTI_CHATBASE_PLUGIN_URL . 'public/js/chat-widget.js', 
            ['jquery'], 
            MPTI_CHATBASE_VERSION, 
            true
        );
    }
    
    public function render_chat_widget() {
        if ($this->should_display_widget()) {
            include MPTI_CHATBASE_PLUGIN_PATH . 'public/views/chat-widget.php';
        }
    }
    
    public function render_shortcode($atts) {
        $atts = shortcode_atts([
            'title' => 'MPTI Assistant',
            'subtitle' => 'How can I help you today?'
        ], $atts);
        
        ob_start();
        ?>
        <div class="mpti-chat-shortcode" 
             data-title="<?php echo esc_attr($atts['title']); ?>"
             data-subtitle="<?php echo esc_attr($atts['subtitle']); ?>">
            <div class="mpti-chatbox">
                <!-- Chat widget will be injected here by JavaScript -->
            </div>
        </div>
        <?php
        return ob_get_clean();
    }
    
    private function should_display_widget() {
        // Check if widget should be displayed on current page
        $display = true;
        
        // Add conditions to hide widget on specific pages
        if (is_admin() || is_customize_preview()) {
            $display = false;
        }
        
        return apply_filters('mpti_chatbase_display_widget', $display);
    }
}
?>