/**  
 * SkillSync - Chat Script  
 * Script untuk chat internal menggunakan AJAX  
 */  

class SkillSyncChat {  
    constructor(config = {}) {  
        this.config = {  
            apiUrl: config.apiUrl || '/api/chat',
                        containerSelector: config.containerSelector || '#chatContainer',
            messageTemplateSelector: config.messageTemplateSelector || '#messageTemplate',
            pollInterval: config.pollInterval || 3000,
            maxMessages: config.maxMessages || 50,
            userId: config.userId || null
        };

        this.messages = [];
        this.isLoading = false;
        this.pollTimer = null;

        this.init();
    }

    /**
     * Initialize Chat
     */
    init() {
        this.container = document.querySelector(this.config.containerSelector);
        
        if (!this.container) {
            console.error('Chat container not found');
            return;
        }

        this.attachEventListeners();
        this.loadMessages();
        this.startPolling();
    }

    /**
     * Attach Event Listeners
     */
    attachEventListeners() {
        // Send message button
        const sendBtn = this.container.querySelector('[data-action="send"]');
        if (sendBtn) {
            sendBtn.addEventListener('click', () => this.sendMessage());
        }

        // Message input
        const messageInput = this.container.querySelector('[data-action="message-input"]');
        if (messageInput) {
            messageInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    this.sendMessage();
                }
            });
        }

        // Scroll to bottom on load
        this.scrollToBottom();
    }

    /**
     * Send Message
     */
    async sendMessage() {
        const messageInput = this.container.querySelector('[data-action="message-input"]');
        const message = messageInput?.value.trim();

        if (!message) {
            skillsync.showNotification('Please enter a message', 'warning');
            return;
        }

        try {
            this.isLoading = true;
            const sendBtn = this.container.querySelector('[data-action="send"]');
            
            if (sendBtn) {
                sendBtn.disabled = true;
                sendBtn.innerHTML = '<i class="fas fa-spinner animate-spin"></i>';
            }

            const response = await skillsync.post(`${this.config.apiUrl}/send`, {
                message: message,
                recipient_id: this.config.recipientId || null
            });

            if (response.success) {
                messageInput.value = '';
                this.loadMessages();
                skillsync.showNotification('Message sent', 'success', 2000);
            } else {
                skillsync.showNotification('Failed to send message', 'danger');
            }
        } catch (error) {
            console.error('Send message error:', error);
            skillsync.showNotification('Error sending message', 'danger');
        } finally {
            this.isLoading = false;
            const sendBtn = this.container.querySelector('[data-action="send"]');
            
            if (sendBtn) {
                sendBtn.disabled = false;
                sendBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Send';
            }
        }
    }

    /**
     * Load Messages
     */
    async loadMessages() {
        try {
            const response = await skillsync.get(`${this.config.apiUrl}/list`);

            if (response.success) {
                this.messages = response.data || [];
                this.renderMessages();
                this.scrollToBottom();
            }
        } catch (error) {
            console.error('Load messages error:', error);
        }
    }

    /**
     * Render Messages
     */
    renderMessages() {
        const messagesContainer = this.container.querySelector('[data-action="messages"]');
        
        if (!messagesContainer) return;

        messagesContainer.innerHTML = '';

        this.messages.slice(-this.config.maxMessages).forEach(msg => {
            const messageElement = this.createMessageElement(msg);
            messagesContainer.appendChild(messageElement);
        });
    }

    /**
     * Create Message Element
     */
    createMessageElement(message) {
        const isOwn = message.sender_id === this.config.userId;
        const container = document.createElement('div');
        container.className = `message ${isOwn ? 'message-own' : 'message-other'}`;

        const timestamp = this.formatTimestamp(message.created_at);

        container.innerHTML = `
            <div class="message-content">
                <div class="message-sender">${message.sender_name}</div>
                <div class="message-text">${this.escapeHtml(message.message)}</div>
                <div class="message-time">${timestamp}</div>
            </div>
        `;

        return container;
    }

    /**
     * Format Timestamp
     */
    formatTimestamp(timestamp) {
        const date = new Date(timestamp);
        const now = new Date();
        const diff = now - date;

        // Less than a minute
        if (diff < 60000) {
            return 'now';
        }

        // Less than an hour
        if (diff < 3600000) {
            const minutes = Math.floor(diff / 60000);
            return `${minutes}m ago`;
        }

        // Less than a day
        if (diff < 86400000) {
            const hours = Math.floor(diff / 3600000);
            return `${hours}h ago`;
        }

        // Format as time
        return date.toLocaleTimeString('en-US', { 
            hour: '2-digit', 
            minute: '2-digit' 
        });
    }

    /**
     * Escape HTML
     */
    escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, m => map[m]);
    }

    /**
     * Scroll to Bottom
     */
    scrollToBottom() {
        const messagesContainer = this.container.querySelector('[data-action="messages"]');
        if (messagesContainer) {
            messagesContainer.scrollTop = messagesContainer.scrollHeight;
        }
    }

    /**
     * Start Polling
     */
    startPolling() {
        // Poll every interval
        this.pollTimer = setInterval(() => {
            this.loadMessages();
        }, this.config.pollInterval);
    }

    /**
     * Stop Polling
     */
    stopPolling() {
        if (this.pollTimer) {
            clearInterval(this.pollTimer);
            this.pollTimer = null;
        }
    }

    /**
     * Destroy
     */
    destroy() {
        this.stopPolling();
    }
}

// ============================================
// CHAT NOTIFICATION HANDLER
// ============================================

class ChatNotificationHandler {
    constructor(config = {}) {
        this.config = {
            apiUrl: config.apiUrl || '/api/notifications',
            checkInterval: config.checkInterval || 5000,
            userId: config.userId || null
        };

        this.unreadCount = 0;
        this.checkTimer = null;

        this.init();
    }

    /**
     * Initialize
     */
    init() {
        this.checkNotifications();
        this.startChecking();
    }

    /**
     * Check Notifications
     */
    async checkNotifications() {
        try {
            const response = await skillsync.get(`${this.config.apiUrl}/unread`);

            if (response.success) {
                const count = response.data.count || 0;
                this.updateBadge(count);

                // Show notification if new messages
                if (count > this.unreadCount) {
                    const newMessages = count - this.unreadCount;
                    skillsync.showNotification(
                        `You have ${newMessages} new message(s)`,
                        'info',
                        5000
                    );
                }

                this.unreadCount = count;
            }
        } catch (error) {
            console.error('Check notifications error:', error);
        }
    }

    /**
     * Update Badge
     */
    updateBadge(count) {
        const badge = document.querySelector('[data-notification-badge]');
        
        if (!badge) return;

        if (count > 0) {
            badge.textContent = count > 99 ? '99+' : count;
            badge.style.display = 'flex';
        } else {
            badge.style.display = 'none';
        }
    }

    /**
     * Start Checking
     */
    startChecking() {
        this.checkTimer = setInterval(() => {
            this.checkNotifications();
        }, this.config.checkInterval);
    }

    /**
     * Stop Checking
     */
    stopChecking() {
        if (this.checkTimer) {
            clearInterval(this.checkTimer);
            this.checkTimer = null;
        }
    }

    /**
     * Destroy
     */
    destroy() {
        this.stopChecking();
    }
}

// ============================================
// TYPING INDICATOR
// ============================================

class TypingIndicator {
    constructor(config = {}) {
        this.config = {
            containerSelector: config.containerSelector || '[data-typing-indicator]',
            showDuration: config.showDuration || 3000
        };

        this.container = document.querySelector(this.config.containerSelector);
        this.hideTimer = null;
    }

    /**
     * Show
     */
    show() {
        if (this.container) {
            this.container.style.display = 'flex';
            
            // Clear existing timer
            if (this.hideTimer) {
                clearTimeout(this.hideTimer);
            }

            // Auto hide after duration
            this.hideTimer = setTimeout(() => {
                this.hide();
            }, this.config.showDuration);
        }
    }

    /**
     * Hide
     */
    hide() {
        if (this.container) {
            this.container.style.display = 'none';
        }
    }
}

// ============================================
// INITIALIZATION
// ============================================

// Initialize chat on page load
skillsync.$ = document.querySelector.bind(document);
skillsync.$$ = document.querySelectorAll.bind(document);

// Export classes
window.SkillSyncChat = SkillSyncChat;
window.ChatNotificationHandler = ChatNotificationHandler;
window.TypingIndicator = TypingIndicator;

/**
 * Example Usage:
 * 
 * const chat = new SkillSyncChat({
 *     apiUrl: '/api/chat',
 *     containerSelector: '#chatContainer',
 *     userId: userId,
 *     recipientId: recipientId
 * });
 * 
 * const notifications = new ChatNotificationHandler({
 *     apiUrl: '/api/notifications',
 *     userId: userId
 * });
 */