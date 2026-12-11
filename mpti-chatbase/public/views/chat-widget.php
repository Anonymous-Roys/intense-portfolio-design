<?php
/**
 * Chat widget view template
 */

if (!defined('ABSPATH')) {
    exit;
}
?>

<div id="mpti-chatbox" class="mpti-chatbox" style="display: none;">
    <div class="mpti-chat-header">
        <h4>MPTI Assistant</h4>
        <button class="mpti-chat-close">&times;</button>
    </div>
    <div class="mpti-chat-messages" id="mpti-chat-messages">
        <div class="mpti-message mpti-bot-message">
            Hello! I'm MPTI Assistant. How can I help you today?
        </div>
    </div>
    <div class="mpti-chat-input">
        <textarea id="mpti-chat-input" placeholder="Type your message..." rows="2"></textarea>
        <button id="mpti-chat-send">Send</button>
    </div>
</div>

<div id="mpti-chat-toggle" class="mpti-chat-toggle">
    <i class="fa fa-comments"></i>
</div>

<style>
.mpti-chatbox {
    position: fixed;
    bottom: 80px;
    right: 20px;
    width: 350px;
    max-height: 500px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.2);
    z-index: 9999;
    font-family: Arial, sans-serif;
}

.mpti-chat-header {
    background: #0073aa;
    color: white;
    padding: 15px;
    border-radius: 10px 10px 0 0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.mpti-chat-header h4 {
    margin: 0;
    font-size: 16px;
}

.mpti-chat-close {
    background: none;
    border: none;
    color: white;
    font-size: 20px;
    cursor: pointer;
}

.mpti-chat-messages {
    height: 300px;
    overflow-y: auto;
    padding: 15px;
}

.mpti-message {
    margin-bottom: 10px;
    padding: 8px 12px;
    border-radius: 15px;
    max-width: 80%;
}

.mpti-bot-message {
    background: #f1f1f1;
    margin-right: auto;
}

.mpti-user-message {
    background: #0073aa;
    color: white;
    margin-left: auto;
    text-align: right;
}

.mpti-chat-input {
    padding: 15px;
    border-top: 1px solid #eee;
    display: flex;
    gap: 10px;
}

.mpti-chat-input textarea {
    flex: 1;
    border: 1px solid #ddd;
    border-radius: 20px;
    padding: 8px 12px;
    resize: none;
    font-family: inherit;
}

.mpti-chat-input button {
    background: #0073aa;
    color: white;
    border: none;
    border-radius: 20px;
    padding: 8px 16px;
    cursor: pointer;
}

.mpti-chat-toggle {
    position: fixed;
    bottom: 20px;
    right: 20px;
    width: 50px;
    height: 50px;
    background: #0073aa;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    cursor: pointer;
    z-index: 9998;
    font-size: 20px;
}
</style>

<script>
jQuery(document).ready(function($) {
    const chatbox = $('#mpti-chatbox');
    const toggle = $('#mpti-chat-toggle');
    const closeBtn = $('.mpti-chat-close');
    const sendBtn = $('#mpti-chat-send');
    const input = $('#mpti-chat-input');
    const messages = $('#mpti-chat-messages');

    // Toggle chat
    toggle.click(function() {
        chatbox.toggle();
        if (chatbox.is(':visible')) {
            input.focus();
        }
    });

    // Close chat
    closeBtn.click(function() {
        chatbox.hide();
    });

    // Send message
    function sendMessage() {
        const message = input.val().trim();
        if (!message) return;

        // Add user message
        messages.append(`<div class="mpti-message mpti-user-message">${message}</div>`);
        input.val('');
        messages.scrollTop(messages[0].scrollHeight);

        // Send to backend
        $.ajax({
            url: 'http://localhost/mywordpress/index.php/wp-json/mpti/v1/ask',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                message: message,
                conversation_id: 'web_' + Date.now()
            }),
            success: function(response) {
                messages.append(`<div class="mpti-message mpti-bot-message">${response.reply}</div>`);
                messages.scrollTop(messages[0].scrollHeight);
            },
            error: function() {
                messages.append(`<div class="mpti-message mpti-bot-message">Sorry, I'm having trouble connecting. Please try again.</div>`);
                messages.scrollTop(messages[0].scrollHeight);
            }
        });
    }

    sendBtn.click(sendMessage);
    input.keypress(function(e) {
        if (e.which === 13 && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    });
});
</script>