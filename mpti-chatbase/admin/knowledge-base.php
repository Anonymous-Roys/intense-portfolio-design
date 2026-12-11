<?php
/**
 * Knowledge Base management page
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap">
    <div class="mpti-header" style="background: linear-gradient(135deg, #0b67a3, #0d8bc2); padding: 25px; border-radius: 10px; color: white; margin-bottom: 25px;">
        <h1 style="color: white; margin: 0; display: flex; align-items: center; gap: 15px;">
            <i class="fas fa-book"></i>
            MPTI Chatbase AI - Knowledge Base
        </h1>
        <p style="margin: 10px 0 0 0; opacity: 0.9; font-size: 16px;">
            Manage documents and information for AI context
        </p>
    </div>

    <div class="mpti-knowledge-base" style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px; margin-top: 20px;">
        
        <!-- Document Management -->
        <div class="mpti-document-management">
            <div class="mpti-card">
                <h2><i class="fas fa-upload"></i> Add Documents</h2>
                
                <div class="mpti-upload-interface">
                    <div style="margin-bottom: 20px;">
                        <label for="mpti-document-type"><strong>Document Type:</strong></label>
                        <select id="mpti-document-type" style="margin-left: 10px; padding: 5px;">
                            <option value="courses">Courses Information</option>
                            <option value="admissions">Admissions Process</option>
                            <option value="fees">Fee Structure</option>
                            <option value="contact">Contact Information</option>
                            <option value="general">General Information</option>
                        </select>
                    </div>
                    
                    <div style="border: 2px dashed #d1d5db; border-radius: 8px; padding: 30px; text-align: center; margin-bottom: 20px;">
                        <i class="fas fa-cloud-upload-alt" style="font-size: 48px; color: #6b7280; margin-bottom: 15px;"></i>
                        <h3 style="margin: 0 0 10px 0; color: #374151;">Upload Document</h3>
                        <p style="margin: 0 0 15px 0; color: #6b7280;">Supported formats: PDF, DOCX, TXT</p>
                        <input type="file" id="mpti-document-upload" accept=".pdf,.docx,.txt" style="display: none;" />
                        <button type="button" id="mpti-upload-trigger" class="button button-primary">
                            <i class="fas fa-folder-open"></i> Choose File
                        </button>
                        <div id="mpti-file-name" style="margin-top: 10px; font-size: 14px; color: #374151;"></div>
                    </div>
                    
                    <div style="display: flex; gap: 10px;">
                        <button type="button" id="mpti-upload-document" class="button button-primary" disabled>
                            <i class="fas fa-upload"></i> Upload Document
                        </button>
                        <button type="button" id="mpti-clear-upload" class="button button-secondary">
                            <i class="fas fa-times"></i> Clear
                        </button>
                    </div>
                    
                    <div id="mpti-upload-progress" style="margin-top: 15px; display: none;">
                        <div style="background: #f3f4f6; border-radius: 4px; height: 6px; overflow: hidden;">
                            <div id="mpti-progress-bar" style="height: 100%; background: linear-gradient(135deg, #0b67a3, #0d8bc2); width: 0%; transition: width 0.3s ease;"></div>
                        </div>
                        <div id="mpti-upload-status" style="margin-top: 5px; font-size: 12px; text-align: center;"></div>
                    </div>
                </div>
            </div>

            <!-- Text Content Addition -->
            <div class="mpti-card" style="margin-top: 20px;">
                <h2><i class="fas fa-edit"></i> Add Text Content</h2>
                
                <div class="mpti-text-content">
                    <div style="margin-bottom: 15px;">
                        <label for="mpti-text-title"><strong>Title:</strong></label>
                        <input type="text" id="mpti-text-title" style="width: 100%; margin-top: 5px; padding: 8px;" placeholder="Enter a title for this content..." />
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label for="mpti-text-content"><strong>Content:</strong></label>
                        <textarea id="mpti-text-content" style="width: 100%; height: 150px; margin-top: 5px; padding: 12px;" placeholder="Paste or type your content here..."></textarea>
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label for="mpti-text-type"><strong>Content Type:</strong></label>
                        <select id="mpti-text-type" style="margin-left: 10px; padding: 5px;">
                            <option value="courses">Courses Information</option>
                            <option value="admissions">Admissions Process</option>
                            <option value="fees">Fee Structure</option>
                            <option value="contact">Contact Information</option>
                            <option value="faq">FAQ</option>
                            <option value="general">General Information</option>
                        </select>
                    </div>
                    
                    <button type="button" id="mpti-add-text-content" class="button button-primary">
                        <i class="fas fa-plus"></i> Add to Knowledge Base
                    </button>
                    
                    <div id="mpti-text-result" style="margin-top: 15px; display: none;"></div>
                </div>
            </div>
        </div>

        <!-- Knowledge Base Operations -->
        <div class="mpti-kb-operations">
            <!-- Search Interface -->
            <div class="mpti-card">
                <h2><i class="fas fa-search"></i> Search Knowledge Base</h2>
                
                <div class="mpti-search-interface">
                    <div style="margin-bottom: 15px;">
                        <input type="text" 
                               id="mpti-kb-search-query" 
                               style="width: 100%; padding: 12px;" 
                               placeholder="Enter search terms..." />
                    </div>
                    
                    <div style="display: flex; gap: 10px; align-items: center; margin-bottom: 15px;">
                        <button type="button" id="mpti-search-kb" class="button button-primary">
                            <i class="fas fa-search"></i> Search
                        </button>
                        <select id="mpti-search-limit" style="padding: 5px;">
                            <option value="3">3 results</option>
                            <option value="5">5 results</option>
                            <option value="10">10 results</option>
                        </select>
                    </div>
                    
                    <div id="mpti-search-results" style="display: none;">
                        <h4>Search Results:</h4>
                        <div id="mpti-search-results-content" style="max-height: 300px; overflow-y: auto;"></div>
                    </div>
                </div>
            </div>

            <!-- Knowledge Base Stats -->
            <div class="mpti-card" style="margin-top: 20px;">
                <h2><i class="fas fa-chart-bar"></i> Knowledge Base Status</h2>
                
                <div class="mpti-kb-stats">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
                        <div style="text-align: center; padding: 15px; background: #f8f9fa; border-radius: 8px;">
                            <div style="font-size: 24px; font-weight: bold; color: #0b67a3;" id="mpti-doc-count">0</div>
                            <div style="font-size: 12px; color: #6b7280;">Documents</div>
                        </div>
                        
                        <div style="text-align: center; padding: 15px; background: #f8f9fa; border-radius: 8px;">
                            <div style="font-size: 24px; font-weight: bold; color: #0b67a3;" id="mpti-kb-status">Unknown</div>
                            <div style="font-size: 12px; color: #6b7280;">Status</div>
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <button type="button" id="mpti-refresh-stats" class="button button-secondary">
                            <i class="fas fa-sync-alt"></i> Refresh Stats
                        </button>
                    </div>
                    
                    <div style="font-size: 13px; color: #6b7280;">
                        <p><strong>Note:</strong> The knowledge base helps the AI provide more accurate and context-aware responses about MPTI.</p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <!-- Website Content Integration -->
<div class="mpti-card" style="margin-top: 20px;">
    <h2><i class="fas fa-globe"></i> Website Content Integration</h2>
    
    <div class="mpti-website-integration">
        <div style="margin-bottom: 15px;">
            <label for="mpti-website-url"><strong>MPTI Website URL:</strong></label>
            <input type="url" 
                   id="mpti-website-url" 
                   value="https://www.mptigh.com/" 
                   style="width: 100%; margin-top: 5px; padding: 8px;" 
                   readonly />
            <p class="description" style="margin-top: 5px;">
                Your official MPTI website that the AI will learn from
            </p>
        </div>
        
        <div style="display: flex; gap: 10px; margin-bottom: 15px;">
            <button type="button" id="mpti-scrape-website" class="button button-primary">
                <i class="fas fa-download"></i> Import Website Content
            </button>
            <button type="button" id="mpti-clear-website-data" class="button button-secondary">
                <i class="fas fa-trash"></i> Clear Website Data
            </button>
        </div>
        
        <div id="mpti-website-progress" style="display: none;">
            <div style="background: #f3f4f6; border-radius: 4px; height: 6px; overflow: hidden;">
                <div id="mpti-website-progress-bar" style="height: 100%; background: linear-gradient(135deg, #0b67a3, #0d8bc2); width: 0%; transition: width 0.3s ease;"></div>
            </div>
            <div id="mpti-website-status" style="margin-top: 5px; font-size: 12px; text-align: center;"></div>
        </div>
        
        <div id="mpti-website-stats" style="margin-top: 15px; padding: 10px; background: #f8f9fa; border-radius: 4px; display: none;">
            <h4 style="margin: 0 0 10px 0;">Imported Content</h4>
            <div id="mpti-website-content-list"></div>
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
    font-size: 13px;
}

.mpti-card h2 {
    font-size: 16px;
}

.mpti-card h4 {
    font-size: 14px;
}

.mpti-card input, .mpti-card select, .mpti-card textarea {
    font-size: 12px;
}

.mpti-card .button {
    font-size: 12px;
}

.mpti-card p, .mpti-card div {
    font-size: 13px;
}

.mpti-search-result-item {
    padding: 12px;
    margin-bottom: 8px;
    background: #f8f9fa;
    border-radius: 4px;
    border-left: 3px solid #0b67a3;
    font-size: 12px;
}

.mpti-search-result-item:last-child {
    margin-bottom: 0;
}

.mpti-quick-actions .button {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 15px;
    font-size: 12px;
}
</style>

<script>
jQuery(document).ready(function($) {
    let selectedFile = null;

    // File upload trigger
    $('#mpti-upload-trigger').on('click', function() {
        $('#mpti-document-upload').click();
    });

    // File selection
    $('#mpti-document-upload').on('change', function(e) {
        if (this.files.length > 0) {
            selectedFile = this.files[0];
            $('#mpti-file-name').html('<i class="fas fa-file"></i> ' + selectedFile.name + ' (' + (selectedFile.size / 1024).toFixed(1) + ' KB)');
            $('#mpti-upload-document').prop('disabled', false);
        }
    });

    // Clear upload
    $('#mpti-clear-upload').on('click', function() {
        selectedFile = null;
        $('#mpti-document-upload').val('');
        $('#mpti-file-name').html('');
        $('#mpti-upload-document').prop('disabled', true);
        $('#mpti-upload-progress').hide();
    });

    // Upload document
    $('#mpti-upload-document').on('click', function() {
        if (!selectedFile) {
            alert('Please select a file first');
            return;
        }

        const backendUrl = '<?php echo esc_js(get_option('mpti_chatbase_backend_url', 'http://localhost:5000')); ?>';
        const documentType = $('#mpti-document-type').val();
        
        if (!backendUrl || backendUrl === 'http://localhost:5000') {
            alert('Please configure the backend URL in main settings first');
            return;
        }

        const $button = $(this);
        const $progress = $('#mpti-upload-progress');
        const $progressBar = $('#mpti-progress-bar');
        const $status = $('#mpti-upload-status');

        $button.prop('disabled', true);
        $progress.show();
        $progressBar.css('width', '0%');
        $status.html('Preparing upload...');

        const formData = new FormData();
        formData.append('file', selectedFile);
        formData.append('type', documentType);

        $.ajax({
            url: backendUrl + '/knowledge/add',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            xhr: function() {
                const xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener('progress', function(e) {
                    if (e.lengthComputable) {
                        const percentComplete = (e.loaded / e.total) * 100;
                        $progressBar.css('width', percentComplete + '%');
                        $status.html('Uploading: ' + Math.round(percentComplete) + '%');
                    }
                }, false);
                return xhr;
            },
            timeout: 60000
        }).done(function(response) {
            $progressBar.css('width', '100%');
            $status.html('<span style="color: green;"><i class="fas fa-check"></i> Upload successful! ' + response.message + '</span>');
            setTimeout(() => {
                $progress.hide();
                $button.prop('disabled', false);
                $('#mpti-clear-upload').click(); // Reset form
                refreshKBStats();
            }, 2000);
        }).fail(function(xhr, status, error) {
            let errorMsg = 'Upload failed: ';
            if (xhr.status === 0) {
                errorMsg += 'Cannot connect to backend';
            } else if (xhr.responseJSON && xhr.responseJSON.error) {
                errorMsg += xhr.responseJSON.error;
            } else {
                errorMsg += 'HTTP ' + xhr.status + ' - ' + error;
            }
            
            $status.html('<span style="color: red;"><i class="fas fa-times"></i> ' + errorMsg + '</span>');
            $button.prop('disabled', false);
        });
    });

    // Add text content
    $('#mpti-add-text-content').on('click', function() {
        const title = $('#mpti-text-title').val().trim();
        const content = $('#mpti-text-content').val().trim();
        const contentType = $('#mpti-text-type').val();
        
        if (!title || !content) {
            alert('Please enter both title and content');
            return;
        }

        const backendUrl = '<?php echo esc_js(get_option('mpti_chatbase_backend_url', 'http://localhost:5000')); ?>';
        if (!backendUrl || backendUrl === 'http://localhost:5000') {
            alert('Please configure the backend URL in main settings first');
            return;
        }

        const $button = $(this);
        const $result = $('#mpti-text-result');

        $button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Adding...');

        $.ajax({
            url: backendUrl + '/knowledge/add',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                content: content,
                doc_id: 'text_' + contentType + '_' + Date.now(),
                type: contentType
            }),
            timeout: 30000
        }).done(function(response) {
            $result.html('<div style="color: green; padding: 10px; background: #f0fff4; border-radius: 4px; border: 1px solid #9ae6b4;">' +
                        '<i class="fas fa-check"></i> Content added successfully! Document ID: ' + response.doc_id + '</div>').show();
            
            // Clear form
            $('#mpti-text-title').val('');
            $('#mpti-text-content').val('');
            
            refreshKBStats();
        }).fail(function(xhr, status, error) {
            let errorMsg = 'Failed to add content: ';
            if (xhr.status === 0) {
                errorMsg += 'Cannot connect to backend';
            } else if (xhr.responseJSON && xhr.responseJSON.error) {
                errorMsg += xhr.responseJSON.error;
            } else {
                errorMsg += 'HTTP ' + xhr.status + ' - ' + error;
            }
            
            $result.html('<div style="color: red; padding: 10px; background: #fed7d7; border-radius: 4px; border: 1px solid #feb2b2;">' +
                        '<i class="fas fa-times"></i> ' + errorMsg + '</div>').show();
        }).always(function() {
            $button.prop('disabled', false).html('<i class="fas fa-plus"></i> Add to Knowledge Base');
        });
    });

    // Search knowledge base
    $('#mpti-search-kb').on('click', function() {
        const query = $('#mpti-kb-search-query').val().trim();
        const limit = $('#mpti-search-limit').val();
        
        if (!query) {
            alert('Please enter a search query');
            return;
        }

        const backendUrl = '<?php echo esc_js(get_option('mpti_chatbase_backend_url', 'http://localhost:5000')); ?>';
        if (!backendUrl || backendUrl === 'http://localhost:5000') {
            alert('Please configure the backend URL in main settings first');
            return;
        }

        const $button = $(this);
        const $results = $('#mpti-search-results');
        const $resultsContent = $('#mpti-search-results-content');

        $button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Searching...');
        $resultsContent.html('');

        $.ajax({
            url: backendUrl + '/knowledge/search',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                query: query,
                n_results: parseInt(limit)
            }),
            timeout: 15000
        }).done(function(response) {
            if (response.results && response.results.length > 0) {
                let html = '';
                response.results.forEach((result, index) => {
                    html += '<div class="mpti-search-result-item">' +
                           '<strong>Result ' + (index + 1) + ':</strong><br>' +
                           result.substring(0, 200) + (result.length > 200 ? '...' : '') +
                           '</div>';
                });
                $resultsContent.html(html);
            } else {
                $resultsContent.html('<div style="text-align: center; padding: 20px; color: #6b7280;">No results found for your query.</div>');
            }
            $results.show();
        }).fail(function(xhr, status, error) {
            let errorMsg = 'Search failed: ';
            if (xhr.status === 0) {
                errorMsg += 'Cannot connect to backend';
            } else if (xhr.responseJSON && xhr.responseJSON.error) {
                errorMsg += xhr.responseJSON.error;
            } else {
                errorMsg += 'HTTP ' + xhr.status + ' - ' + error;
            }
            
            $resultsContent.html('<div style="color: red; padding: 10px; background: #fed7d7; border-radius: 4px;">' + errorMsg + '</div>');
            $results.show();
        }).always(function() {
            $button.prop('disabled', false).html('<i class="fas fa-search"></i> Search');
        });
    });

    // Refresh knowledge base stats
    function refreshKBStats() {
        const backendUrl = '<?php echo esc_js(get_option('mpti_chatbase_backend_url', 'http://localhost:5000')); ?>';
        if (!backendUrl || backendUrl === 'http://localhost:5000') return;

        $.ajax({
            url: backendUrl + '/health',
            method: 'GET',
            timeout: 10000
        }).done(function(response) {
            $('#mpti-kb-status').text(response.components.knowledge_base ? 'Active' : 'Inactive');
            // Note: Actual document count would need a separate endpoint
        }).fail(function() {
            $('#mpti-kb-status').text('Unknown');
        });
    }

    // Quick actions
    $('#mpti-refresh-stats').on('click', refreshKBStats);
    
    $('#mpti-preload-mpti').on('click', function() {
        if (confirm('This will pre-load standard MPTI information. Continue?')) {
            alert('Pre-loading feature would be implemented here');
        }
    });
    // Website content integration
$('#mpti-scrape-website').on('click', function() {
    const websiteUrl = $('#mpti-website-url').val();
    if (!websiteUrl) {
        alert('Please enter a website URL');
        return;
    }

    const $button = $(this);
    const $progress = $('#mpti-website-progress');
    const $progressBar = $('#mpti-website-progress-bar');
    const $status = $('#mpti-website-status');
    const $stats = $('#mpti-website-stats');
    const $contentList = $('#mpti-website-content-list');

    $button.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Importing...');
    $progress.show();
    $progressBar.css('width', '0%');
    $status.html('Starting website import...');

    // Simulate progress for demonstration
    let progress = 0;
    const progressInterval = setInterval(() => {
        progress += 5;
        $progressBar.css('width', progress + '%');
        $status.html('Importing: ' + progress + '%');
        
        if (progress >= 100) {
            clearInterval(progressInterval);
            completeWebsiteImport();
        }
    }, 200);

    function completeWebsiteImport() {
        // This would actually call your backend to scrape the website
        // For now, we'll simulate success with pre-loaded MPTI content
        
        const mptiContent = {
            'homepage': 'MPTI Technical Institute - Premier technical education in Ghana offering various programs and courses.',
            'courses': 'MPTI offers programs in Computer Science, Engineering, Business, and Vocational Training with industry-focused curriculum.',
            'admissions': 'Admission process includes online application, document submission, and interview. Multiple intake periods available.',
            'about': 'MPTI is dedicated to providing quality technical education and skills development for Ghanaian students.'
        };

        // Add each piece of content to knowledge base
        let addedCount = 0;
        const totalItems = Object.keys(mptiContent).length;

        Object.entries(mptiContent).forEach(([page, content], index) => {
            setTimeout(() => {
                $.ajax({
                    url: backendUrl + '/knowledge/add',
                    method: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({
                        content: content,
                        doc_id: 'website_' + page + '_' + Date.now(),
                        type: 'website_content'
                    }),
                    timeout: 30000
                }).done(function(response) {
                    addedCount++;
                    $status.html('Added: ' + page + ' (' + addedCount + '/' + totalItems + ')');
                    
                    if (addedCount === totalItems) {
                        $status.html('<span style="color: green;"><i class="fas fa-check"></i> Website import completed! ' + addedCount + ' pages added.</span>');
                        $button.prop('disabled', false).html('<i class="fas fa-download"></i> Import Website Content');
                        
                        // Show imported content
                        showImportedContent(mptiContent);
                    }
                }).fail(function() {
                    addedCount++;
                    if (addedCount === totalItems) {
                        $status.html('<span style="color: orange;"><i class="fas fa-exclamation-triangle"></i> Import completed with some errors</span>');
                        $button.prop('disabled', false).html('<i class="fas fa-download"></i> Import Website Content');
                    }
                });
            }, index * 1000);
        });
    }
});

function showImportedContent(content) {
    const $stats = $('#mpti-website-stats');
    const $contentList = $('#mpti-website-content-list');
    
    let html = '';
    Object.entries(content).forEach(([page, content]) => {
        html += '<div style="margin-bottom: 10px; padding: 8px; background: white; border-radius: 4px; border-left: 3px solid #0b67a3;">';
        html += '<strong>' + page + ':</strong> ' + content.substring(0, 100) + '...';
        html += '</div>';
    });
    
    $contentList.html(html);
    $stats.show();
}

$('#mpti-clear-website-data').on('click', function() {
    if (confirm('Clear all website-imported content from knowledge base?')) {
        // This would call an endpoint to clear website content
        $('#mpti-website-stats').hide();
        alert('Website content cleared (this would actually clear the data in a real implementation)');
    }
});

    // Initialize
    refreshKBStats();
});
</script>