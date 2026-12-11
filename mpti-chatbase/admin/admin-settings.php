<?php
/**
 * Main admin settings page
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap">
    <div class="mpti-header" style="background: linear-gradient(135deg, #0b67a3, #0d8bc2); padding: 25px; border-radius: 10px; color: white; margin-bottom: 25px;">
        <h1 style="color: white; margin: 0; display: flex; align-items: center; gap: 15px;">
            <i class="fas fa-robot" style="font-size: 36px;"></i>
            MPTI Chatbase AI - Settings
        </h1>
        <p style="margin: 10px 0 0 0; opacity: 0.9; font-size: 16px;">
            Advanced AI-powered chatbot for MPTI Technical Institute
        </p>
    </div>

    <?php if (isset($_GET['settings-updated'])): ?>
        <div class="notice notice-success is-dismissible">
            <p><strong>Settings saved successfully!</strong></p>
        </div>
    <?php endif; ?>

    <div class="mpti-dashboard" style="display: grid; grid-template-columns: 2fr 1fr; gap: 25px; margin-top: 20px;">
        
        <!-- Main Configuration -->
        <div class="mpti-main-config">
            <div class="mpti-card">
                <h2><i class="fas fa-cog"></i> Backend Configuration</h2>
                
                <form method="post" action="options.php">
                    <?php
                    settings_fields('mpti_chatbase_settings');
                    do_settings_sections('mpti-chatbase');
                    ?>
                    
                    <table class="form-table">
                        <tr>
                            <th scope="row">
                                <label for="mpti_chatbase_backend_url">Backend Server URL</label>
                            </th>
                            <td>
                                <input type="url" 
                                       id="mpti_chatbase_backend_url" 
                                       name="mpti_chatbase_backend_url" 
                                       value="<?php echo esc_attr(get_option('mpti_chatbase_backend_url', 'http://localhost:5000')); ?>" 
                                       class="regular-text"
                                       placeholder="http://localhost:5000"
                                       required />
                                <p class="description">
                                    Enter the URL of your Python backend server. Must include http:// or https://
                                </p>
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row">
                                <label for="mpti_chatbase_backend_mode">Backend Mode</label>
                            </th>
                            <td>
                                <select id="mpti_chatbase_backend_mode" name="mpti_chatbase_backend_mode">
                                    <option value="intelligent" <?php selected(get_option('mpti_chatbase_backend_mode', 'intelligent'), 'intelligent'); ?>>
                                        Intelligent Agent (intelligent_agent.py) - Advanced Analysis
                                    </option>
                                    <option value="enhanced" <?php selected(get_option('mpti_chatbase_backend_mode'), 'enhanced'); ?>>
                                        Enhanced Backend (enhanced_chatbot.py) - External Links
                                    </option>
                                </select>
                                <p class="description">
                                    Choose which Python backend application to use for chat processing
                                </p>
                            </td>
                        </tr>
                        
                        <tr>
                            <th scope="row">Connection Status</th>
                            <td>
                                <button type="button" id="mpti-test-connection" class="button button-secondary">
                                    <i class="fas fa-plug"></i> Test Connection
                                </button>
                                <span id="mpti-connection-status" style="margin-left: 10px;"></span>
                            </td>
                        </tr>
                    </table>
                    
                    <?php submit_button('Save Settings', 'primary', 'submit', false); ?>
                </form>
            </div>

            <!-- Quick Test Interface -->
            <div class="mpti-card" style="margin-top: 20px;">
                <h2><i class="fas fa-vial"></i> Quick Test</h2>
                
                <div class="mpti-test-interface">
                    <div style="margin-bottom: 15px;">
                        <textarea id="mpti-test-message" 
                                  style="width: 100%; height: 80px; padding: 12px;" 
                                  placeholder="Type a test message to check if your backend is working..."></textarea>
                    </div>
                    
                    <div style="display: flex; gap: 10px; align-items: center;">
                        <button type="button" id="mpti-send-test" class="button button-primary">
                            <i class="fas fa-paper-plane"></i> Send Test Message
                        </button>
                        <select id="mpti-test-endpoint" style="padding: 5px;">
                            <option value="/chat/intelligent">Intelligent Agent - Advanced</option>
                            <option value="/chat">Enhanced Backend - External Links</option>
                            <option value="/health">Health Check</option>
                        </select>
                    </div>
                    
                    <div id="mpti-test-result" style="margin-top: 20px; display: none;">
                        <div style="background: #f8f9fa; border-radius: 8px; padding: 15px; border-left: 4px solid #0b67a3;">
                            <strong>Response:</strong>
                            <div id="mpti-test-response" style="margin-top: 8px; padding: 10px; background: white; border-radius: 4px;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Information -->
        <div class="mpti-sidebar">
            <!-- System Status -->
            <div class="mpti-card">
                <h3><i class="fas fa-info-circle"></i> System Status</h3>
                
                <div class="mpti-status-list">
                    <div class="mpti-status-item">
                        <span class="mpti-status-label">Backend URL:</span>
                        <code id="mpti-backend-display"><?php echo esc_html(get_option('mpti_chatbase_backend_url', 'Not set')); ?></code>
                    </div>
                    
                    <div class="mpti-status-item">
                        <span class="mpti-status-label">Backend Mode:</span>
                        <span id="mpti-backend-mode"><?php echo esc_html(ucfirst(get_option('mpti_chatbase_backend_mode', 'intelligent'))); ?></span>
                    </div>
                    
                    <div class="mpti-status-item">
                        <span class="mpti-status-label">Connection:</span>
                        <span id="mpti-backend-status" class="mpti-status-badge mpti-status-checking">
                            <i class="fas fa-sync fa-spin"></i> Checking...
                        </span>
                    </div>
                    
                    <div class="mpti-status-item">
                        <span class="mpti-status-label">WordPress Version:</span>
                        <span><?php echo esc_html(get_bloginfo('version')); ?></span>
                    </div>
                    
                    <div class="mpti-status-item">
                        <span class="mpti-status-label">PHP Version:</span>
                        <span><?php echo esc_html(PHP_VERSION); ?></span>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="mpti-card" style="margin-top: 20px;">
                <h3><i class="fas fa-rocket"></i> Quick Links</h3>
                
                <div class="mpti-quick-links">
                    <a href="?page=mpti-ai-settings" class="button button-secondary" style="width: 100%; text-align: left; margin-bottom: 8px;">
                        <i class="fas fa-brain"></i> AI Settings
                    </a>
                    
                    <a href="?page=mpti-knowledge-base" class="button button-secondary" style="width: 100%; text-align: left; margin-bottom: 8px;">
                        <i class="fas fa-book"></i> Knowledge Base
                    </a>
                    
                    <a href="?page=mpti-analytics" class="button button-secondary" style="width: 100%; text-align: left; margin-bottom: 8px;">
                        <i class="fas fa-chart-bar"></i> Analytics
                    </a>
                </div>
            </div>

            <!-- API Information -->
            <div class="mpti-card" style="margin-top: 20px;">
                <h3><i class="fas fa-code"></i> API Endpoints</h3>
                
                <div class="mpti-endpoints">
                    <div class="mpti-endpoint">
                        <strong>Health Check:</strong>
                        <code><?php echo esc_html(get_option('mpti_chatbase_backend_url', 'http://localhost:5000')); ?>/health</code>
                    </div>
                    
                    <div class="mpti-endpoint">
                        <strong>Enhanced Backend:</strong>
                        <code><?php echo esc_html(get_option('mpti_chatbase_backend_url', 'http://localhost:5000')); ?>/chat</code>
                    </div>
                    
                    <div class="mpti-endpoint">
                        <strong>Intelligent Agent:</strong>
                        <code><?php echo esc_html(get_option('mpti_chatbase_backend_url', 'http://localhost:5000')); ?>/chat/intelligent</code>
                    </div>
                    
                    <div class="mpti-endpoint">
                        <strong>WordPress API:</strong>
                        <code><?php echo esc_url(rest_url('mpti/v1/ask')); ?></code>
                    </div>
                </div>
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

.mpti-endpoints {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.mpti-endpoint {
    padding: 8px;
    background: #f8f9fa;
    border-radius: 4px;
    font-size: 12px;
}

.mpti-endpoint code {
    background: #e9ecef;
    padding: 2px 6px;
    border-radius: 3px;
    display: block;
    margin-top: 4px;
    word-break: break-all;
}

.mpti-quick-links .button {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 15px;
}
</style>

<script>
jQuery(document).ready(function($) {
    // Test backend connection
    $('#mpti-test-connection').on('click', function() {
        const backendUrl = $('#mpti_chatbase_backend_url').val();
        if (!backendUrl) {
            alert('Please enter a backend URL first');
            return;
        }

        const $status = $('#mpti-connection-status');
        const $badge = $('#mpti-backend-status');
        
        $status.html('<i class="fas fa-spinner fa-spin"></i> Testing connection...');
        $badge.html('<i class="fas fa-sync fa-spin"></i> Checking...').removeClass('mpti-status-success mpti-status-error').addClass('mpti-status-checking');

        $.ajax({
            url: backendUrl + '/health',
            method: 'GET',
            timeout: 10000
        }).done(function(response) {
            $status.html('<span style="color: green;"><i class="fas fa-check"></i> Connection successful! Backend is running.</span>');
            $badge.html('<i class="fas fa-check"></i> Connected').removeClass('mpti-status-checking').addClass('mpti-status-success');
        }).fail(function(xhr, status, error) {
            let errorMsg = 'Connection failed: ';
            if (xhr.status === 0) {
                errorMsg += 'Backend server not reachable. Make sure it\'s running on ' + backendUrl;
            } else {
                errorMsg += 'HTTP ' + xhr.status + ' - ' + error;
            }
            
            $status.html('<span style="color: red;"><i class="fas fa-times"></i> ' + errorMsg + '</span>');
            $badge.html('<i class="fas fa-times"></i> Failed').removeClass('mpti-status-checking').addClass('mpti-status-error');
        });
    });

    // Send test message
    $('#mpti-send-test').on('click', function() {
        const backendUrl = $('#mpti_chatbase_backend_url').val();
        const message = $('#mpti-test-message').val().trim();
        const endpoint = $('#mpti-test-endpoint').val();
        
        if (!backendUrl) {
            alert('Please configure and save the backend URL first');
            return;
        }
        
        if (!message) {
            alert('Please enter a test message');
            return;
        }

        const $button = $(this);
        const $result = $('#mpti-test-result');
        const $response = $('#mpti-test-response');
        
        $button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Sending...');
        $result.hide();

        $.ajax({
            url: backendUrl + endpoint,
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                message: message,
                conversation_id: 'admin_test'
            }),
            timeout: 30000
        }).done(function(response) {
            $response.html(response.reply || 'No reply received');
            $result.show();
        }).fail(function(xhr, status, error) {
            let errorMsg = 'Request failed: ';
            if (xhr.status === 0) {
                errorMsg += 'Cannot connect to backend';
            } else if (xhr.responseJSON && xhr.responseJSON.error) {
                errorMsg += xhr.responseJSON.error;
            } else {
                errorMsg += 'HTTP ' + xhr.status + ' - ' + error;
            }
            
            $response.html('<span style="color: red;">' + errorMsg + '</span>');
            $result.show();
        }).always(function() {
            $button.prop('disabled', false).html('<i class="fas fa-paper-plane"></i> Send Test Message');
        });
    });

    // Auto-test connection on page load
    function autoTestConnection() {
        const backendUrl = $('#mpti_chatbase_backend_url').val();
        if (backendUrl && backendUrl.startsWith('http')) {
            setTimeout(() => {
                $('#mpti-test-connection').click();
            }, 1000);
        }
    }

    autoTestConnection();
});
</script>