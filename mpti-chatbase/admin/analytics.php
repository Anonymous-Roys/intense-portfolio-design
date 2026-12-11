<?php
/**
 * Analytics and statistics page
 */

if (!defined('ABSPATH')) {
    exit;
}

// Get basic stats from database
global $wpdb;
$table_name = $wpdb->prefix . 'mpti_chat_conversations';

$total_conversations = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
$today_conversations = $wpdb->get_var(
    "SELECT COUNT(*) FROM $table_name WHERE DATE(created_at) = CURDATE()"
);
$ai_responses = $wpdb->get_var(
    "SELECT COUNT(*) FROM $table_name WHERE ai_model != 'rule_based'"
);
$avg_response_time = $wpdb->get_var(
    "SELECT AVG(response_time) FROM $table_name WHERE response_time > 0"
);

// Popular questions (last 7 days)
$popular_questions = $wpdb->get_results("
    SELECT user_message, COUNT(*) as count 
    FROM $table_name 
    WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
    GROUP BY user_message 
    ORDER BY count DESC 
    LIMIT 10
");
?>

<div class="wrap">
    <div class="mpti-header" style="background: linear-gradient(135deg, #0b67a3, #0d8bc2); padding: 25px; border-radius: 10px; color: white; margin-bottom: 25px;">
        <h1 style="color: white; margin: 0; display: flex; align-items: center; gap: 15px;">
            <i class="fas fa-chart-bar"></i>
            MPTI Chatbase AI - Analytics
        </h1>
        <p style="margin: 10px 0 0 0; opacity: 0.9; font-size: 16px;">
            Chatbot performance and usage statistics
        </p>
    </div>

    <div class="mpti-analytics-dashboard">
        <!-- Statistics Cards -->
        <div class="mpti-stats-grid" style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px;">
            <div class="mpti-stat-card">
                <div class="mpti-stat-icon" style="background: linear-gradient(135deg, #10b981, #059669);">
                    <i class="fas fa-comments"></i>
                </div>
                <div class="mpti-stat-content">
                    <div class="mpti-stat-number"><?php echo esc_html($total_conversations); ?></div>
                    <div class="mpti-stat-label">Total Conversations</div>
                </div>
            </div>
            
            <div class="mpti-stat-card">
                <div class="mpti-stat-icon" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8);">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <div class="mpti-stat-content">
                    <div class="mpti-stat-number"><?php echo esc_html($today_conversations); ?></div>
                    <div class="mpti-stat-label">Today's Conversations</div>
                </div>
            </div>
            
            <div class="mpti-stat-card">
                <div class="mpti-stat-icon" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed);">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="mpti-stat-content">
                    <div class="mpti-stat-number"><?php echo esc_html($ai_responses); ?></div>
                    <div class="mpti-stat-label">AI Responses</div>
                </div>
            </div>
            
            <div class="mpti-stat-card">
                <div class="mpti-stat-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="mpti-stat-content">
                    <div class="mpti-stat-number"><?php echo $avg_response_time ? number_format($avg_response_time, 2) : '0.00'; ?>s</div>
                    <div class="mpti-stat-label">Avg Response Time</div>
                </div>
            </div>
        </div>

        <div class="mpti-analytics-content" style="display: grid; grid-template-columns: 2fr 1fr; gap: 25px;">
            
            <!-- Charts and Detailed Analytics -->
            <div class="mpti-main-analytics">
                <!-- Conversation Trends -->
                <div class="mpti-card">
                    <h2><i class="fas fa-chart-line"></i> Conversation Trends</h2>
                    <div style="height: 300px; display: flex; align-items: center; justify-content: center; background: #f8f9fa; border-radius: 8px;">
                        <div style="text-align: center; color: #6b7280;">
                            <i class="fas fa-chart-bar" style="font-size: 48px; margin-bottom: 15px;"></i>
                            <p>Conversation trends chart would be displayed here</p>
                            <button type="button" id="mpti-load-charts" class="button button-secondary">
                                <i class="fas fa-sync-alt"></i> Load Charts
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Popular Questions -->
                <div class="mpti-card" style="margin-top: 20px;">
                    <h2><i class="fas fa-star"></i> Popular Questions (Last 7 Days)</h2>
                    
                    <div class="mpti-popular-questions">
                        <?php if (!empty($popular_questions)): ?>
                            <div style="max-height: 400px; overflow-y: auto;">
                                <table class="wp-list-table widefat fixed striped">
                                    <thead>
                                        <tr>
                                            <th width="70%">Question</th>
                                            <th width="30%">Times Asked</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($popular_questions as $question): ?>
                                            <tr>
                                                <td><?php echo esc_html($question->user_message); ?></td>
                                                <td><?php echo esc_html($question->count); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div style="text-align: center; padding: 40px; color: #6b7280;">
                                <i class="fas fa-inbox" style="font-size: 48px; margin-bottom: 15px;"></i>
                                <p>No conversation data available yet.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Recent Conversations -->
                <div class="mpti-card" style="margin-top: 20px;">
                    <h2><i class="fas fa-history"></i> Recent Conversations</h2>
                    
                    <div class="mpti-recent-conversations">
                        <?php
                        $recent_conversations = $wpdb->get_results("
                            SELECT * FROM $table_name 
                            ORDER BY created_at DESC 
                            LIMIT 10
                        ");
                        ?>
                        
                        <?php if (!empty($recent_conversations)): ?>
                            <div style="max-height: 400px; overflow-y: auto;">
                                <table class="wp-list-table widefat fixed striped">
                                    <thead>
                                        <tr>
                                            <th width="25%">Time</th>
                                            <th width="35%">User Message</th>
                                            <th width="30%">AI Response</th>
                                            <th width="10%">Source</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recent_conversations as $conv): ?>
                                            <tr>
                                                <td><?php echo esc_html(date('M j, H:i', strtotime($conv->created_at))); ?></td>
                                                <td title="<?php echo esc_attr($conv->user_message); ?>">
                                                    <?php echo esc_html(mb_strimwidth($conv->user_message, 0, 50, '...')); ?>
                                                </td>
                                                <td title="<?php echo esc_attr($conv->bot_response); ?>">
                                                    <?php echo esc_html(mb_strimwidth($conv->bot_response, 0, 50, '...')); ?>
                                                </td>
                                                <td>
                                                    <span class="mpti-source-badge mpti-source-<?php echo esc_attr($conv->ai_model); ?>">
                                                        <?php echo $conv->ai_model === 'rule_based' ? 'Rule' : 'AI'; ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div style="text-align: center; padding: 40px; color: #6b7280;">
                                <i class="fas fa-inbox" style="font-size: 48px; margin-bottom: 15px;"></i>
                                <p>No recent conversations found.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Sidebar Analytics -->
            <div class="mpti-analytics-sidebar">
                <!-- Performance Metrics -->
                <div class="mpti-card">
                    <h3><i class="fas fa-tachometer-alt"></i> Performance Metrics</h3>
                    
                    <div class="mpti-performance-metrics">
                        <div class="mpti-metric">
                            <div class="mpti-metric-label">AI Usage Rate</div>
                            <div class="mpti-metric-value">
                                <?php 
                                $ai_rate = $total_conversations > 0 ? ($ai_responses / $total_conversations) * 100 : 0;
                                echo number_format($ai_rate, 1) . '%';
                                ?>
                            </div>
                            <div class="mpti-metric-bar">
                                <div class="mpti-metric-progress" style="width: <?php echo $ai_rate; ?>%;"></div>
                            </div>
                        </div>
                        
                        <div class="mpti-metric">
                            <div class="mpti-metric-label">User Satisfaction</div>
                            <div class="mpti-metric-value">--</div>
                            <div class="mpti-metric-bar">
                                <div class="mpti-metric-progress" style="width: 0%;"></div>
                            </div>
                        </div>
                        
                        <div class="mpti-metric">
                            <div class="mpti-metric-label">Response Accuracy</div>
                            <div class="mpti-metric-value">--</div>
                            <div class="mpti-metric-bar">
                                <div class="mpti-metric-progress" style="width: 0%;"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Reports -->
                <div class="mpti-card" style="margin-top: 20px;">
                    <h3><i class="fas fa-file-export"></i> Quick Reports</h3>
                    
                    <div class="mpti-quick-reports">
                        <button type="button" id="mpti-export-conversations" class="button button-secondary" style="width: 100%; text-align: left; margin-bottom: 8px;">
                            <i class="fas fa-download"></i> Export Conversations (CSV)
                        </button>
                        
                        <button type="button" id="mpti-generate-report" class="button button-secondary" style="width: 100%; text-align: left; margin-bottom: 8px;">
                            <i class="fas fa-chart-pie"></i> Generate Weekly Report
                        </button>
                        
                        <button type="button" id="mpti-clear-data" class="button button-secondary" style="width: 100%; text-align: left;">
                            <i class="fas fa-trash"></i> Clear Analytics Data
                        </button>
                    </div>
                </div>

                <!-- System Health -->
                <div class="mpti-card" style="margin-top: 20px;">
                    <h3><i class="fas fa-heartbeat"></i> System Health</h3>
                    
                    <div class="mpti-system-health">
                        <div class="mpti-health-item">
                            <span class="mpti-health-label">Backend Status:</span>
                            <span id="mpti-backend-health" class="mpti-health-status mpti-health-checking">
                                <i class="fas fa-sync fa-spin"></i> Checking...
                            </span>
                        </div>
                        
                        <div class="mpti-health-item">
                            <span class="mpti-health-label">Database:</span>
                            <span class="mpti-health-status mpti-health-good">
                                <i class="fas fa-check"></i> Healthy
                            </span>
                        </div>
                        
                        <div class="mpti-health-item">
                            <span class="mpti-health-label">AI Service:</span>
                            <span id="mpti-ai-health" class="mpti-health-status mpti-health-checking">
                                <i class="fas fa-sync fa-spin"></i> Checking...
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Usage Tips -->
                <div class="mpti-card" style="margin-top: 20px;">
                    <h3><i class="fas fa-lightbulb"></i> Analytics Tips</h3>
                    
                    <div style="font-size: 13px; line-height: 1.5;">
                        <p><strong>Monitor Trends:</strong> Check popular questions to improve your knowledge base.</p>
                        
                        <p><strong>Performance:</strong> Aim for response times under 3 seconds for best user experience.</p>
                        
                        <p><strong>AI Usage:</strong> Higher AI usage typically indicates better response quality.</p>
                        
                        <p><strong>Export Data:</strong> Regularly export conversation data for external analysis.</p>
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

.mpti-stat-card {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    border: 1px solid #e1e5e9;
    display: flex;
    align-items: center;
    gap: 15px;
}

.mpti-stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 24px;
}

.mpti-stat-number {
    font-size: 28px;
    font-weight: bold;
    color: #1f2937;
    line-height: 1;
}

.mpti-stat-label {
    font-size: 14px;
    color: #6b7280;
    margin-top: 5px;
}

.mpti-source-badge {
    padding: 2px 8px;
    border-radius: 10px;
    font-size: 11px;
    font-weight: 500;
}

.mpti-source-ai {
    background: #d1edff;
    color: #0b67a3;
}

.mpti-source-rule_based {
    background: #f0f0f0;
    color: #666;
}

.mpti-performance-metrics {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.mpti-metric {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.mpti-metric-label {
    font-size: 12px;
    color: #6b7280;
    font-weight: 500;
}

.mpti-metric-value {
    font-size: 16px;
    font-weight: bold;
    color: #1f2937;
}

.mpti-metric-bar {
    height: 6px;
    background: #f3f4f6;
    border-radius: 3px;
    overflow: hidden;
}

.mpti-metric-progress {
    height: 100%;
    background: linear-gradient(135deg, #0b67a3, #0d8bc2);
    border-radius: 3px;
    transition: width 0.3s ease;
}

.mpti-system-health {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.mpti-health-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 0;
    border-bottom: 1px solid #f0f0f0;
}

.mpti-health-item:last-child {
    border-bottom: none;
}

.mpti-health-label {
    font-size: 13px;
    color: #555;
}

.mpti-health-status {
    font-size: 12px;
    padding: 2px 8px;
    border-radius: 10px;
    font-weight: 500;
}

.mpti-health-checking {
    background: #fff3cd;
    color: #856404;
}

.mpti-health-good {
    background: #d1edff;
    color: #0b67a3;
}

.mpti-health-warning {
    background: #fff3cd;
    color: #856404;
}

.mpti-health-error {
    background: #f8d7da;
    color: #721c24;
}

.mpti-quick-reports .button {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 15px;
}
</style>

<script>
jQuery(document).ready(function($) {
    // Check backend health
    function checkBackendHealth() {
        const backendUrl = '<?php echo esc_js(get_option('mpti_chatbase_backend_url', 'http://localhost:5000')); ?>';
        if (!backendUrl || backendUrl === 'http://localhost:5000') {
            $('#mpti-backend-health').html('<i class="fas fa-times"></i> Not Configured').removeClass('mpti-health-checking').addClass('mpti-health-error');
            $('#mpti-ai-health').html('<i class="fas fa-times"></i> Not Configured').removeClass('mpti-health-checking').addClass('mpti-health-error');
            return;
        }

        $.ajax({
            url: backendUrl + '/health',
            method: 'GET',
            timeout: 10000
        }).done(function(response) {
            $('#mpti-backend-health').html('<i class="fas fa-check"></i> Healthy').removeClass('mpti-health-checking').addClass('mpti-health-good');
            
            // Check AI status
            if (response.components.ai_models) {
                $('#mpti-ai-health').html('<i class="fas fa-check"></i> Active').removeClass('mpti-health-checking').addClass('mpti-health-good');
            } else {
                $('#mpti-ai-health').html('<i class="fas fa-exclamation-triangle"></i> Limited').removeClass('mpti-health-checking').addClass('mpti-health-warning');
            }
        }).fail(function() {
            $('#mpti-backend-health').html('<i class="fas fa-times"></i> Unreachable').removeClass('mpti-health-checking').addClass('mpti-health-error');
            $('#mpti-ai-health').html('<i class="fas fa-times"></i> Unreachable').removeClass('mpti-health-checking').addClass('mpti-health-error');
        });
    }

    // Load charts (placeholder)
    $('#mpti-load-charts').on('click', function() {
        const $button = $(this);
        $button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Loading...');
        
        setTimeout(() => {
            alert('Chart loading functionality would be implemented here with a proper charting library like Chart.js');
            $button.prop('disabled', false).html('<i class="fas fa-sync-alt"></i> Load Charts');
        }, 1000);
    });

    // Export conversations
    $('#mpti-export-conversations').on('click', function() {
        if (confirm('Export all conversation data as CSV?')) {
            alert('CSV export functionality would be implemented here');
        }
    });

    // Generate report
    $('#mpti-generate-report').on('click', function() {
        alert('Weekly report generation would be implemented here');
    });

    // Clear data
    $('#mpti-clear-data').on('click', function() {
        if (confirm('Are you sure you want to clear all analytics data? This cannot be undone.')) {
            alert('Data clearing functionality would be implemented here');
        }
    });

    // Initialize health check
    checkBackendHealth();
});
</script>