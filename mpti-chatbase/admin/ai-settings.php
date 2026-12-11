<?php
/**
 * AI Settings page
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap">
    <div class="mpti-header" style="background: linear-gradient(135deg, #0b67a3, #0d8bc2); padding: 25px; border-radius: 10px; color: white; margin-bottom: 25px;">
        <h1 style="color: white; margin: 0; display: flex; align-items: center; gap: 15px;">
            <i class="fas fa-brain"></i>
            MPTI Chatbase AI - AI Settings
        </h1>
        <p style="margin: 10px 0 0 0; opacity: 0.9; font-size: 16px;">
            Configure AI models and advanced features
        </p>
    </div>

    <?php if (isset($_GET['settings-updated'])): ?>
        <div class="notice notice-success is-dismissible">
            <p><strong>AI settings saved successfully!</strong></p>
        </div>
    <?php endif; ?>

    <div class="mpti-ai-settings" style="display: grid; grid-template-columns: 2fr 1fr; gap: 25px; margin-top: 20px;">
        
        <!-- AI Configuration -->
        <div class="mpti-main-config">
            <div class="mpti-card">
                <h2><i class="fas fa-robot"></i> OpenAI Configuration</h2>
                
                <form method="post" action="options.php">
                    <?php
                    settings_fields('mpti_ai_settings');
                    do_settings_sections('mpti-ai-settings');
                    ?>
                    
                    <table class="form-table">
                        <tr>
                            <th scope="row">
                                <label for="mpti_chatbase_openai_key">OpenAI API Key</label>
                            </th>
                            <td>
                                <input type="password" 
                                       id="mpti_chatbase_openai_key" 
                                       name="mpti_chatbase_openai_key" 
                                       value="<?php echo esc_attr(get_option('mpti_chatbase_openai_key', '')); ?>" 
                                       class="regular-text"
                                       placeholder="sk-..." />
                                <p class="description">
                                    Your OpenAI API key. Get it from 
                                    <a href="https://platform.openai.com/api-keys" target="_blank">OpenAI Platform</a>
                                </p>
                                <button type="button" id="mpti-test-openai" class="button button-secondary" style="margin-top: 5px;">
                                    <i class="fas fa-vial"></i> Test API Key
                                </button>
                                <span id="mpti-openai-status" style="margin-left: 10px;"></span>
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row">
                                <label for="mpti_chatbase_ai_model">AI Model</label>
                            </th>
                            <td>
                                <select id="mpti_chatbase_ai_model" name="mpti_chatbase_ai_model" class="regular-text">
                                    <option value="gpt-3.5-turbo" <?php selected(get_option('mpti_chatbase_ai_model', 'gpt-3.5-turbo'), 'gpt-3.5-turbo'); ?>>GPT-3.5 Turbo (Fast & Cost-effective)</option>
                                    <option value="gpt-4" <?php selected(get_option('mpti_chatbase_ai_model', 'gpt-3.5-turbo'), 'gpt-4'); ?>>GPT-4 (More capable)</option>
                                    <option value="gpt-4-turbo" <?php selected(get_option('mpti_chatbase_ai_model', 'gpt-3.5-turbo'), 'gpt-4-turbo'); ?>>GPT-4 Turbo (Latest)</option>
                                </select>
                                <p class="description">
                                    Choose which OpenAI model to use for responses
                                </p>
                            </td>
                        </tr>
                    </table>
                    
                    <hr style="margin: 20px 0;">
                    
                    <h3><i class="fas fa-toggle-on"></i> Feature Toggles</h3>
                    
                    <table class="form-table">
                        <tr>
                            <th scope="row">Enable AI Responses</th>
                            <td>
                                <label>
                                    <input type="checkbox" 
                                           name="mpti_chatbase_enable_ai" 
                                           value="1" 
                                           <?php checked(get_option('mpti_chatbase_enable_ai', 1), 1); ?> />
                                    Use AI for chat responses (when API key is available)
                                </label>
                                <p class="description">
                                    If disabled, will use rule-based responses only
                                </p>
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row">Enable Sentiment Analysis</th>
                            <td>
                                <label>
                                    <input type="checkbox" 
                                           name="mpti_chatbase_enable_sentiment" 
                                           value="1" 
                                           <?php checked(get_option('mpti_chatbase_enable_sentiment', 1), 1); ?> />
                                    Analyze user sentiment for better responses
                                </label>
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row">Enable Knowledge Base</th>
                            <td>
                                <label>
                                    <input type="checkbox" 
                                           name="mpti_chatbase_enable_knowledge_base" 
                                           value="1" 
                                           <?php checked(get_option('mpti_chatbase_enable_knowledge_base', 1), 1); ?> />
                                    Use knowledge base for context-aware responses
                                </label>
                            </td>
                        </tr>
                    </table>
                    
                    <?php submit_button('Save AI Settings', 'primary', 'submit', false); ?>
                </form>
            </div>

            <!-- AI Test Interface -->
            <div class="mpti-card" style="margin-top: 20px;">
                <h2><i class="fas fa-vial"></i> AI Test Interface</h2>
                
                <div class="mpti-ai-test">
                    <div style="margin-bottom: 15px;">
                        <textarea id="mpti-ai-test-message" 
                                  style="width: 100%; height: 80px; padding: 12px;" 
                                  placeholder="Test how the AI would respond to this message..."></textarea>
                    </div>
                    
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <button type="button" id="mpti-test-ai-response" class="button button-primary">
                            <i class="fas fa-brain"></i> Test AI Response
                        </button>
                        <div style="flex: 1;">
                            <label>
                                <input type="checkbox" id="mpti-use-ai" checked /> Use AI (uncheck for rule-based)
                            </label>
                        </div>
                    </div>
                    
                    <div id="mpti-ai-test-result" style="margin-top: 20px; display: none;">
                        <div style="background: #f8f9fa; border-radius: 8px; padding: 15px;">
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                                <strong>AI Response:</strong>
                                <span id="mpti-response-source" style="font-size: 12px; padding: 2px 8px; background: #e9ecef; border-radius: 10px;"></span>
                            </div>
                            <div id="mpti-ai-test-response" style="padding: 12px; background: white; border-radius: 4px; border: 1px solid #e1e5e9;"></div>
                            <div id="mpti-response-metrics" style="margin-top: 10px; font-size: 12px; color: #666;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- AI Information Sidebar -->
        <div class="mpti-sidebar">
            <!-- AI Status -->
            <div class="mpti-card">
                <h3><i class="fas fa-info-circle"></i> AI Status</h3>
                
                <div class="mpti-status-list">
                    <div class="mpti-status-item">
                        <span class="mpti-status-label">OpenAI Key:</span>
                        <span id="mpti-openai-config-status" class="mpti-status-badge mpti-status-checking">
                            <?php echo get_option('mpti_chatbase_openai_key') ? 'Configured' : 'Not Set'; ?>
                        </span>
                    </div>
                    
                    <div class="mpti-status-item">
                        <span class="mpti-status-label">AI Model:</span>
                        <span><?php echo esc_html(get_option('mpti_chatbase_ai_model', 'gpt-3.5-turbo')); ?></span>
                    </div>
                    
                    <div class="mpti-status-item">
                        <span class="mpti-status-label">AI Enabled:</span>
                        <span><?php echo get_option('mpti_chatbase_enable_ai', 1) ? 'Yes' : 'No'; ?></span>
                    </div>
                    
                    <div class="mpti-status-item">
                        <span class="mpti-status-label">Sentiment Analysis:</span>
                        <span><?php echo get_option('mpti_chatbase_enable_sentiment', 1) ? 'Enabled' : 'Disabled'; ?></span>
                    </div>
                    
                    <div class="mpti-status-item">
                        <span class="mpti-status-label">Knowledge Base:</span>
                        <span><?php echo get_option('mpti_chatbase_enable_knowledge_base', 1) ? 'Enabled' : 'Disabled'; ?></span>
                    </div>
                </div>
            </div>

            <!-- AI Capabilities -->
            <div class="mpti-card" style="margin-top: 20px;">
                <h3><i class="fas fa-star"></i> AI Capabilities</h3>
                
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-comment" style="color: #0b67a3;"></i>
                        <span>Natural conversations</span>
                    </div>
                    
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-graduation-cap" style="color: #0b67a3;"></i>
                        <span>MPTI-specific knowledge</span>
                    </div>
                    
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-heart" style="color: #0b67a3;"></i>
                        <span>Sentiment understanding</span>
                    </div>
                    
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-book" style="color: #0b67a3;"></i>
                        <span>Context-aware responses</span>
                    </div>
                    
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <i class="fas fa-history" style="color: #0b67a3;"></i>
                        <span>Conversation memory</span>
                    </div>
                </div>
            </div>

            <!-- Usage Tips -->
            <div class="mpti-card" style="margin-top: 20px;">
                <h3><i class="fas fa-lightbulb"></i> Usage Tips</h3>
                
                <div style="font-size: 13px; line-height: 1.5;">
                    <p><strong>Cost Optimization:</strong> GPT-3.5 Turbo is recommended for most use cases as it's fast and cost-effective.</p>
                    
                    <p><strong>API Key Security:</strong> Never share your API key. It's stored encrypted in your database.</p>
                    
                    <p><strong>Fallback System:</strong> If AI is unavailable, the system automatically uses rule-based responses.</p>
                    
                    <p><strong>Testing:</strong> Always test your AI configuration before going live.</p>
                </div>
            </div>
            <div class="mpti-status-item">
    <span class="mpti-status-label">Backend URL:</span>
    <span id="mpti-backend-url-display" style="font-family: monospace;">
        <?php echo esc_html(get_option('mpti_chatbase_backend_url', 'Not configured')); ?>
    </span>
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

.mpti-status-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.mpti-status-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
    border-bottom: 1px solid #f0f0f0;
}

.mpti-status-item:last-child {
    border-bottom: none;
}

.mpti-status-label {
    font-weight: 500;
    color: #555;
}

.mpti-status-badge {
    padding: 4px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 500;
}

.mpti-status-checking {
    background: #fff3cd;
    color: #856404;
}

.mpti-status-success {
    background: #d1edff;
    color: #0b67a3;
}

.mpti-status-error {
    background: #f8d7da;
    color: #721c24;
}
</style>

<script>
jQuery(document).ready(function($) {
    // Test OpenAI API key
    $('#mpti-test-openai').on('click', function() {
        const apiKey = $('#mpti_chatbase_openai_key').val().trim();
        if (!apiKey) {
            alert('Please enter an OpenAI API key first');
            return;
        }

        const $status = $('#mpti-openai-status');
        const $badge = $('#mpti-openai-config-status');
        
        $status.html('<i class="fas fa-spinner fa-spin"></i> Testing API key...');
        $badge.removeClass('mpti-status-success mpti-status-error').addClass('mpti-status-checking').text('Testing...');

        // Simple test by calling OpenAI API directly
        $.ajax({
            url: 'https://api.openai.com/v1/models',
            method: 'GET',
            headers: {
                'Authorization': 'Bearer ' + apiKey
            },
            timeout: 15000
        }).done(function(response) {
            $status.html('<span style="color: green;"><i class="fas fa-check"></i> API key is valid!</span>');
            $badge.removeClass('mpti-status-checking').addClass('mpti-status-success').text('Valid');
        }).fail(function(xhr, status, error) {
            let errorMsg = 'API key test failed: ';
            if (xhr.status === 401) {
                errorMsg += 'Invalid API key';
            } else if (xhr.status === 429) {
                errorMsg += 'Rate limit exceeded';
            } else {
                errorMsg += 'HTTP ' + xhr.status + ' - ' + error;
            }
            
            $status.html('<span style="color: red;"><i class="fas fa-times"></i> ' + errorMsg + '</span>');
            $badge.removeClass('mpti-status-checking').addClass('mpti-status-error').text('Invalid');
        });
    });

    // Test AI response
    $('#mpti-test-ai-response').on('click', function() {
        // Get backend URL from the main settings field
        // const backendUrl = $('#mpti_chatbase_backend_url').val();
        const backendUrl = 'http://localhost:5000'; // Temporary hardcode
        if (!backendUrl) {
            alert('Please configure the Backend URL in the main Settings page first.');
            return;
        }

        const message = $('#mpti-ai-test-message').val().trim();
        const useAI = $('#mpti-use-ai').is(':checked');
        
        if (!message) {
            alert('Please enter a test message');
            return;
        }

        const $button = $(this);
        const $result = $('#mpti-ai-test-result');
        const $response = $('#mpti-ai-test-response');
        const $source = $('#mpti-response-source');
        const $metrics = $('#mpti-response-metrics');
        
        $button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Testing...');
        $result.hide();

        const endpoint = useAI ? '/chat/ai' : '/chat/simple';
        const startTime = Date.now();

        // Test if backend is reachable first
        $.ajax({
            url: backendUrl + '/health',
            method: 'GET',
            timeout: 5000
        }).then(function(healthResponse) {
            // Backend is reachable, now test the chat
            return $.ajax({
                url: backendUrl + endpoint,
                method: 'POST',
                contentType: 'application/json',
                data: JSON.stringify({
                    message: message,
                    conversation_id: 'ai_test_' + Date.now(),
                    use_ai: useAI
                }),
                timeout: 30000
            });
        }).done(function(response) {
            const responseTime = Date.now() - startTime;
            
            $response.html(response.reply || 'No response received');
            $source.text(response.source || 'unknown');
            $metrics.html('Response time: ' + responseTime + 'ms | Sources used: ' + (response.sources_used || 0));
            
            if (response.sentiment) {
                $metrics.append(' | Sentiment: ' + response.sentiment.sentiment + ' (' + response.sentiment.urgency + ' urgency)');
            }
            
            $result.show();
        }).fail(function(xhr, status, error) {
            let errorMsg = 'Request failed: ';
            if (xhr.status === 0) {
                errorMsg += 'Cannot connect to backend. Make sure your Python backend is running on ' + backendUrl;
            } else if (xhr.responseJSON && xhr.responseJSON.error) {
                errorMsg += xhr.responseJSON.error;
            } else {
                errorMsg += 'HTTP ' + xhr.status + ' - ' + error;
            }
            
            $response.html('<span style="color: red;">' + errorMsg + '</span>');
            $source.text('error');
            $metrics.html('');
            $result.show();
        }).always(function() {
            $button.prop('disabled', false).html('<i class="fas fa-brain"></i> Test AI Response');
        });
    });

    // Update OpenAI status badge
    function updateOpenAIStatus() {
        const apiKey = $('#mpti_chatbase_openai_key').val();
        const $badge = $('#mpti-openai-config-status');
        
        if (apiKey) {
            $badge.removeClass('mpti-status-error').addClass('mpti-status-success').text('Configured');
        } else {
            $badge.removeClass('mpti-status-success').addClass('mpti-status-error').text('Not Set');
        }
    }

    // Get backend URL from main settings and display it
    function loadBackendUrl() {
        // This would typically make an AJAX call to get the setting
        // For now, we'll check if the backend URL input exists on this page
        const backendUrlInput = $('#mpti_chatbase_backend_url');
        if (backendUrlInput.length) {
            // We're on the main settings page, URL input is available
            console.log('Backend URL input found:', backendUrlInput.val());
        } else {
            // We're on AI settings page, need to get the value from database
            $.ajax({
                url: ajaxurl,
                method: 'POST',
                data: {
                    action: 'mpti_get_backend_url'
                }
            }).done(function(response) {
                if (response.success) {
                    $('#mpti-backend-url-display').text(response.data.backend_url || 'Not set');
                }
            }).fail(function() {
                console.log('Could not load backend URL');
            });
        }
    }

    // Update on input change
    $('#mpti_chatbase_openai_key').on('input', updateOpenAIStatus);
    
    // Initialize
    updateOpenAIStatus();
    loadBackendUrl();
});
</script>