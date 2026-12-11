<?php
/**
 * AI configuration settings page
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap">
    <div class="mpti-header" style="background: linear-gradient(135deg, #0b67a3, #0d8bc2); padding: 25px; border-radius: 10px; color: white; margin-bottom: 25px;">
        <h1 style="color: white; margin: 0; display: flex; align-items: center; gap: 15px;">
            <i class="fas fa-brain"></i>
            AI Configuration
        </h1>
        <p style="margin: 10px 0 0 0; opacity: 0.9; font-size: 16px;">
            Configure AI providers and models for enhanced MPTI chatbot responses
        </p>
    </div>

    <?php if (isset($_GET['settings-updated'])): ?>
        <div class="notice notice-success is-dismissible">
            <p><strong>AI settings saved successfully!</strong></p>
        </div>
    <?php endif; ?>
    
    <div class="mpti-card">
        <form method="post" action="options.php">
            <?php
            settings_fields('mpti_ai_settings');
            do_settings_sections('mpti-ai-settings');
            ?>
            
            <table class="form-table">
                <tr>
                    <th scope="row">
                        <label for="mpti_chatbase_ai_provider">AI Provider</label>
                    </th>
                    <td>
                        <select id="mpti_chatbase_ai_provider" name="mpti_chatbase_ai_provider">
                            <option value="groq" <?php selected(get_option('mpti_chatbase_ai_provider', 'groq'), 'groq'); ?>>
                                Groq (Fast & Free)
                            </option>
                            <option value="ollama" <?php selected(get_option('mpti_chatbase_ai_provider'), 'ollama'); ?>>
                                Ollama (Local)
                            </option>
                            <option value="rule_based" <?php selected(get_option('mpti_chatbase_ai_provider'), 'rule_based'); ?>>
                                Rule-based (No API)
                            </option>
                        </select>
                        <p class="description">
                            Choose your AI provider. Groq offers fast, free API access.
                        </p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <label for="mpti_chatbase_groq_api_key">Groq API Key</label>
                    </th>
                    <td>
                        <input type="password" 
                               id="mpti_chatbase_groq_api_key" 
                               name="mpti_chatbase_groq_api_key" 
                               value="<?php echo esc_attr(get_option('mpti_chatbase_groq_api_key')); ?>" 
                               class="regular-text" 
                               placeholder="gsk_..." />
                        <p class="description">
                            Get your free Groq API key from <a href="https://console.groq.com/keys" target="_blank">console.groq.com</a>
                        </p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <label for="mpti_chatbase_ai_model">AI Model</label>
                    </th>
                    <td>
                        <select id="mpti_chatbase_ai_model" name="mpti_chatbase_ai_model">
                            <option value="llama3-8b-8192" <?php selected(get_option('mpti_chatbase_ai_model', 'llama3-8b-8192'), 'llama3-8b-8192'); ?>>
                                Llama 3 8B (Recommended)
                            </option>
                            <option value="llama3-70b-8192" <?php selected(get_option('mpti_chatbase_ai_model'), 'llama3-70b-8192'); ?>>
                                Llama 3 70B (Advanced)
                            </option>
                            <option value="mixtral-8x7b-32768" <?php selected(get_option('mpti_chatbase_ai_model'), 'mixtral-8x7b-32768'); ?>>
                                Mixtral 8x7B
                            </option>
                            <option value="gemma-7b-it" <?php selected(get_option('mpti_chatbase_ai_model'), 'gemma-7b-it'); ?>>
                                Gemma 7B
                            </option>
                        </select>
                        <p class="description">
                            Select the AI model to use. Llama 3 8B offers the best balance of speed and quality.
                        </p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <label for="mpti_chatbase_enable_sentiment">Enable Sentiment Analysis</label>
                    </th>
                    <td>
                        <input type="checkbox" 
                               id="mpti_chatbase_enable_sentiment" 
                               name="mpti_chatbase_enable_sentiment" 
                               value="1" 
                               <?php checked(get_option('mpti_chatbase_enable_sentiment', true)); ?> />
                        <label for="mpti_chatbase_enable_sentiment">Analyze user emotions and sentiment for better responses</label>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row">
                        <label for="mpti_chatbase_enable_knowledge_base">Enable Knowledge Base</label>
                    </th>
                    <td>
                        <input type="checkbox" 
                               id="mpti_chatbase_enable_knowledge_base" 
                               name="mpti_chatbase_enable_knowledge_base" 
                               value="1" 
                               <?php checked(get_option('mpti_chatbase_enable_knowledge_base', true)); ?> />
                        <label for="mpti_chatbase_enable_knowledge_base">Use MPTI website content for enhanced responses</label>
                    </td>
                </tr>
            </table>
            
            <?php submit_button('Save AI Settings', 'primary'); ?>
        </form>
    </div>
    
    <!-- AI Provider Information -->
    <div class="mpti-card" style="margin-top: 20px;">
        <h2><i class="fas fa-info-circle"></i> AI Provider Information</h2>
        
        <div class="mpti-provider-info">
            <div class="provider-option">
                <h3>🚀 Groq (Recommended)</h3>
                <p>Fast, free AI API with excellent performance for educational use.</p>
                <ul>
                    <li>✅ Free tier with generous limits</li>
                    <li>✅ Very fast response times</li>
                    <li>✅ Multiple model options</li>
                    <li>✅ Perfect for MPTI chatbot</li>
                </ul>
                <a href="https://console.groq.com/keys" target="_blank" class="button button-secondary">
                    Get Groq API Key
                </a>
            </div>
            
            <div class="provider-option">
                <h3>🏠 Ollama (Local)</h3>
                <p>Run AI models locally on your server for complete privacy.</p>
                <ul>
                    <li>✅ Complete privacy and control</li>
                    <li>✅ No API costs</li>
                    <li>⚠️ Requires powerful hardware</li>
                    <li>⚠️ Slower than cloud APIs</li>
                </ul>
            </div>
            
            <div class="provider-option">
                <h3>📝 Rule-based</h3>
                <p>Simple pattern-matching responses without AI.</p>
                <ul>
                    <li>✅ No API required</li>
                    <li>✅ Always available</li>
                    <li>⚠️ Limited response quality</li>
                    <li>⚠️ No learning capability</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<style>
.mpti-card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    border: 1px solid #e1e5e9;
}

.mpti-provider-info {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    margin-top: 15px;
}

.provider-option {
    padding: 20px;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 4px solid #0b67a3;
}

.provider-option h3 {
    margin-top: 0;
    color: #0b67a3;
}

.provider-option ul {
    margin: 10px 0;
    padding-left: 20px;
}

.provider-option li {
    margin: 5px 0;
}
</style>