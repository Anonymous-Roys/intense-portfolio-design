(function($) {
    'use strict';

    class MPTIChatWidget {
        constructor() {
            this.state = {
                isOpen: false,
                isTyping: false,
                conversationId: this.generateConversationId(),
                history: []
            };
            
            this.init();
        }

        init() {
            this.createChatBox();
            this.bindEvents();
            this.showWelcomeMessage();
        }

        createChatBox() {
            if (document.getElementById('mpti-chatbox')) return;

            const chatHTML = `
                <div id="mpti-chatbox" class="mpti-chatbox minimized">
                    <div class="header">
                        <div class="header-content">
                            <div class="logo">
                                <i class="fas fa-robot"></i>
                            </div>
                            <div class="title">
                                <h3>MPTI Assistant</h3>
                                <p>AI Powered • Online</p>
                            </div>
                        </div>
                        <div class="header-actions">
                            <button class="header-btn minimize-btn" title="Minimize">
                                <i class="fas fa-minus"></i>
                            </button>
                            <button class="header-btn close-btn" title="Close">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="chat-toggle">
                            <i class="fas fa-comment"></i>
                        </div>
                    </div>
                    
                    <div class="messages" id="mpti-messages"></div>
                    
                    <div class="input-area">
                        <div class="input-wrapper">
                            <textarea 
                                id="mpti-input" 
                                placeholder="Ask about courses, admissions, fees..."
                                rows="1"
                            ></textarea>
                            <button class="send-btn" id="mpti-send" title="Send message">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                        <div class="timestamp" id="mpti-timestamp"></div>
                    </div>
                </div>
            `;

            document.body.insertAdjacentHTML('beforeend', chatHTML);
            this.updateTimestamp();
        }

        bindEvents() {
            const chatbox = document.getElementById('mpti-chatbox');
            const sendBtn = document.getElementById('mpti-send');
            const input = document.getElementById('mpti-input');
            const minimizeBtn = document.querySelector('.minimize-btn');
            const closeBtn = document.querySelector('.close-btn');
            const toggleBtn = document.querySelector('.chat-toggle');

            // Toggle chatbox
            toggleBtn?.addEventListener('click', () => this.toggleChat());
            minimizeBtn?.addEventListener('click', () => this.toggleChat());

            // Close chatbox
            closeBtn?.addEventListener('click', () => this.closeChat());

            // Send message
            sendBtn?.addEventListener('click', () => this.sendMessage());
            input?.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    this.sendMessage();
                }
            });

            // Auto-resize textarea
            input?.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = Math.min(this.scrollHeight, 120) + 'px';
            });

            // Open chatbox on first interaction
            document.addEventListener('click', () => {
                if (!this.state.isOpen) {
                    this.openChat();
                }
            }, { once: true });
        }

        toggleChat() {
            const chatbox = document.getElementById('mpti-chatbox');
            if (!chatbox) return;

            this.state.isOpen = !this.state.isOpen;
            chatbox.classList.toggle('minimized', !this.state.isOpen);

            if (this.state.isOpen) {
                document.getElementById('mpti-input')?.focus();
            }
        }

        openChat() {
            const chatbox = document.getElementById('mpti-chatbox');
            if (!chatbox) return;

            this.state.isOpen = true;
            chatbox.classList.remove('minimized');
            document.getElementById('mpti-input')?.focus();
        }

        closeChat() {
            const chatbox = document.getElementById('mpti-chatbox');
            if (chatbox) {
                chatbox.style.display = 'none';
            }
        }

        async sendMessage() {
            const input = document.getElementById('mpti-input');
            const sendBtn = document.getElementById('mpti-send');
            const message = input?.value.trim();

            if (!message || this.state.isTyping) return;

            // Clear input and disable
            input.value = '';
            input.style.height = 'auto';
            input.disabled = true;
            sendBtn.disabled = true;

            // Add user message
            this.addMessage('user', message);

            // Show typing indicator
            this.showTypingIndicator();

            try {
                const response = await this.callChatAPI(message);
                
                // Remove typing indicator
                this.hideTypingIndicator();
                
                // Add bot response with enhanced features
                this.addMessage('bot', response.reply, response.sentiment, response);
                
                // Show CTAs if available (for enhanced/intelligent backends)
                if (response.ctas && response.ctas.length > 0) {
                    this.addCTAs(response.ctas);
                }
                
                // Show external links if available
                if (response.external_links && response.external_links.length > 0) {
                    this.addExternalLinks(response.external_links);
                }
                
                // Update conversation history
                this.state.history.push(
                    { role: 'user', message: message },
                    { role: 'assistant', message: response.reply, metadata: response }
                );

            } catch (error) {
                console.error('Chat error:', error);
                this.hideTypingIndicator();
                this.addMessage('bot', 'Sorry, I\'m having trouble connecting right now. Please try again in a moment.');
            } finally {
                // Re-enable input
                input.disabled = false;
                sendBtn.disabled = false;
                input.focus();
                this.updateTimestamp();
            }
        }

        async callChatAPI(message) {
            const response = await fetch(mpti_chat.rest_url + 'ask', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': mpti_chat.nonce
                },
                body: JSON.stringify({
                    message: message,
                    conversation_id: this.state.conversationId,
                    backend_mode: mpti_chat.backend_mode || 'intelligent',
                    ai_provider: mpti_chat.ai_provider || 'groq'
                })
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            return await response.json();
        }

        addMessage(role, content, sentiment = null, metadata = null) {
            const messagesContainer = document.getElementById('mpti-messages');
            if (!messagesContainer) return;

            const messageDiv = document.createElement('div');
            messageDiv.className = `message ${role}`;
            
            if (sentiment) {
                messageDiv.classList.add(`sentiment-${sentiment.urgency}`);
            }

            const avatar = role === 'user' 
                ? '<i class="fas fa-user"></i>'
                : '<i class="fas fa-robot"></i>';

            // Format content with markdown-like formatting
            const formattedContent = this.formatMessage(content);
            
            let sourceInfo = '';
            if (metadata && metadata.source) {
                const sourceLabels = {
                    'ai_enhanced_mpti': '🤖 AI Enhanced',
                    'rule_based_mpti': '📝 Rule-based',
                    'enhanced_mpti_bot': '🔗 Enhanced Bot',
                    'intelligent_agent': '🧠 Intelligent Agent',
                    'python_backend': '🐍 Python Backend'
                };
                const sourceLabel = sourceLabels[metadata.source] || metadata.source;
                sourceInfo = `<div class="message-source">${sourceLabel}</div>`;
            }

            messageDiv.innerHTML = `
                <div class="message-avatar">${avatar}</div>
                <div class="message-content">
                    ${formattedContent}
                    ${sourceInfo}
                </div>
            `;

            messagesContainer.appendChild(messageDiv);
            this.scrollToBottom();
        }

        showTypingIndicator() {
            if (this.state.isTyping) return;

            const messagesContainer = document.getElementById('mpti-messages');
            if (!messagesContainer) return;

            const typingDiv = document.createElement('div');
            typingDiv.className = 'message bot';
            typingDiv.id = 'typing-indicator';

            typingDiv.innerHTML = `
                <div class="message-avatar"><i class="fas fa-robot"></i></div>
                <div class="typing-indicator">
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                    <div class="typing-dot"></div>
                </div>
            `;

            messagesContainer.appendChild(typingDiv);
            this.scrollToBottom();
            this.state.isTyping = true;
        }

        hideTypingIndicator() {
            const typingIndicator = document.getElementById('typing-indicator');
            if (typingIndicator) {
                typingIndicator.remove();
            }
            this.state.isTyping = false;
        }

        showWelcomeMessage() {
            const messagesContainer = document.getElementById('mpti-messages');
            if (!messagesContainer) return;

            const welcomeHTML = `
                <div class="welcome-message">
                    <h4>🤖 MPTI AI Assistant</h4>
                    <p>I can help you with courses, admissions, fees, documents, and more! How can I assist you today?</p>
                </div>
            `;

            messagesContainer.innerHTML = welcomeHTML;
        }

        scrollToBottom() {
            const messagesContainer = document.getElementById('mpti-messages');
            if (messagesContainer) {
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            }
        }

        updateTimestamp() {
            const timestamp = document.getElementById('mpti-timestamp');
            if (timestamp) {
                const now = new Date();
                timestamp.textContent = `Last updated: ${now.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}`;
            }
        }

        formatMessage(text) {
            // Basic markdown-like formatting for better display
            let formatted = this.escapeHtml(text);
            
            // Format bold text
            formatted = formatted.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
            
            // Format bullet points
            formatted = formatted.replace(/^• (.+)$/gm, '<li>$1</li>');
            
            // Wrap consecutive list items in ul tags
            formatted = formatted.replace(/((<li>.*<\/li>\s*)+)/g, '<ul>$1</ul>');
            
            // Format links
            formatted = formatted.replace(/🔗 \*\*(.*?)\*\*[:\-\s]*([https?:\/\/[^\s]+)/g, 
                '<a href="$2" target="_blank" class="mpti-link"><i class="fas fa-external-link-alt"></i> $1</a>');
            
            // Format line breaks
            formatted = formatted.replace(/\n\n/g, '</p><p>');
            formatted = formatted.replace(/\n/g, '<br>');
            
            // Wrap in paragraphs if not already formatted
            if (!formatted.includes('<p>') && !formatted.includes('<ul>')) {
                formatted = '<p>' + formatted + '</p>';
            }
            
            return formatted;
        }
        
        escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        addCTAs(ctas) {
            const messagesContainer = document.getElementById('mpti-messages');
            if (!messagesContainer || !ctas.length) return;

            const ctaDiv = document.createElement('div');
            ctaDiv.className = 'message-ctas';
            
            const ctaButtons = ctas.slice(0, 3).map(cta => 
                `<a href="${cta.url}" target="_blank" class="cta-button cta-${cta.priority || 'medium'}">
                    ${cta.text}
                </a>`
            ).join('');
            
            ctaDiv.innerHTML = `
                <div class="cta-container">
                    <div class="cta-label">Quick Actions:</div>
                    <div class="cta-buttons">${ctaButtons}</div>
                </div>
            `;

            messagesContainer.appendChild(ctaDiv);
            this.scrollToBottom();
        }
        
        addExternalLinks(links) {
            const messagesContainer = document.getElementById('mpti-messages');
            if (!messagesContainer || !links.length) return;

            const linksDiv = document.createElement('div');
            linksDiv.className = 'message-external-links';
            
            const linkItems = links.slice(0, 3).map(link => 
                `<a href="${link.url}" target="_blank" class="external-link">
                    <i class="fas fa-external-link-alt"></i> ${link.text}
                </a>`
            ).join('');
            
            linksDiv.innerHTML = `
                <div class="links-container">
                    <div class="links-label">📋 Related Links:</div>
                    <div class="links-list">${linkItems}</div>
                </div>
            `;

            messagesContainer.appendChild(linksDiv);
            this.scrollToBottom();
        }

        generateConversationId() {
            return 'conv_' + Math.random().toString(36).substr(2, 9);
        }
    }

    // Initialize when DOM is ready
    document.addEventListener('DOMContentLoaded', function() {
        new MPTIChatWidget();
    });

})(jQuery);