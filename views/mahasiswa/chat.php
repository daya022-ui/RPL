<?php  
/**  
 * SkillSync - Chat & Communication  
 * Halaman untuk berkomunikasi dengan tim dan klien  
 */  
require_once(__DIR__ . '/../templates/header.php'); ?>
?>  

<div class="main-container">  
    <?php require_once(__DIR__ . '/../templates/sidebar.php'); ?>  

    <div class="main-wrapper">  
        <!-- Page Header -->  
        <div class="page-header">  
            <h1 class="page-title">Messages</h1>  
        </div>  

        <!-- Chat Layout -->  
        <div class="chat-layout">  
            <!-- Sidebar - Conversations List -->  
            <aside class="chat-sidebar">  
                <!-- Search -->  
                <div class="chat-search">  
                    <input type="text" class="search-input" placeholder="Search conversations...">  
                    <i class="fas fa-search"></i>  
                </div>  

                <!-- Conversation Tabs -->  
                <div class="conversation-tabs">  
                    <button class="tab-btn active" onclick="switchConversationType('all')">All</button>  
                    <button class="tab-btn" onclick="switchConversationType('direct')">Direct</button>  
                    <button class="tab-btn" onclick="switchConversationType('group')">Groups</button>  
                </div>  

                <!-- Conversations List -->  
                <div class="conversations-list">  
                    <!-- Conversation 1 - Team -->  
                    <div class="conversation-item active" onclick="openConversation(this, 'team-1')">  
                        <div class="conversation-avatar">  
                            <img src="/assets/images/avatar-team-1.png" alt="Tech Innovators">  
                            <span class="online-indicator"></span>  
                        </div>  

                        <div class="conversation-info">  
                            <h4 class="conversation-name">Tech Innovators Squad</h4>  
                            <p class="conversation-preview">Sarah: Great work on the API integration!</p>  
                        </div>  

                        <div class="conversation-meta">  
                            <span class="time">2m</span>  
                            <span class="unread-badge">3</span>  
                        </div>  
                    </div>  

                    <!-- Conversation 2 - Client -->  
                    <div class="conversation-item" onclick="openConversation(this, 'client-1')">  
                        <div class="conversation-avatar">  
                            <img src="/assets/images/avatar-client-1.png" alt="PT. TechStore">  
                        </div>  

                        <div class="conversation-info">  
                            <h4 class="conversation-name">PT. TechStore Indonesia</h4>  
                            <p class="conversation-preview">Client: Can we schedule a call tomorrow?</p>  
                        </div>  

                        <div class="conversation-meta">  
                            <span class="time">1h</span>  
                        </div>  
                    </div>  

                    <!-- Conversation 3 - PM -->  
                    <div class="conversation-item" onclick="openConversation(this, 'pm-1')">  
                        <div class="conversation-avatar">  
                            <img src="/assets/images/avatar-3.png" alt="Lisa Wong">  
                            <span class="online-indicator"></span>  
                        </div>  

                        <div class="conversation-info">  
                            <h4 class="conversation-name">Lisa Wong (Project Manager)</h4>  
                            <p class="conversation-preview">You: Thanks for the update!</p>  
                        </div>  

                        <div class="conversation-meta">  
                            <span class="time">3h</span>  
                        </div>  
                    </div>  

                    <!-- Conversation 4 -->  
                    <div class="conversation-item" onclick="openConversation(this, 'dev-1')">  
                        <div class="conversation-avatar">  
                            <img src="/assets/images/avatar-2.png" alt="Mike Chen">  
                            <span class="online-indicator"></span>  
                        </div>  

                        <div class="conversation-info">  
                            <h4 class="conversation-name">Mike Chen</h4>  
                            <p class="conversation-preview">Mike: Frontend components are ready for review</p>  
                        </div>  

                        <div class="conversation-meta">  
                            <span class="time">5h</span>  
                        </div>  
                    </div>  

                    <!-- Conversation 5 -->  
                    <div class="conversation-item" onclick="openConversation(this, 'design-1')">  
                        <div class="conversation-avatar">  
                            <img src="/assets/images/avatar-1.png" alt="Sarah Johnson">  
                        </div>  

                        <div class="conversation-info">  
                            <h4 class="conversation-name">Sarah Johnson</h4>  
                            <p class="conversation-preview">Sarah: Design mockups are uploaded to Figma</p>  
                        </div>  

                        <div class="conversation-meta">  
                            <span class="time">1d</span>  
                        </div>  
                    </div>  
                </div>  

                <!-- New Conversation Button -->  
                <button class="btn-new-conversation" onclick="openNewConversation()">  
                    <i class="fas fa-plus"></i> New Message  
                </button>  
            </aside>  

            <!-- Main Chat Area -->  
            <main class="chat-main">  
                <!-- Chat Header -->  
                <div class="chat-header">  
                    <div class="chat-header-info">  
                        <div class="chat-avatar">  
                            <img src="/assets/images/avatar-team-1.png" alt="Tech Innovators">  
                            <span class="online-indicator"></span>  
                        </div>  
                        <div>  
                            <h3 class="chat-title">Tech Innovators Squad</h3>  
                            <p class="chat-subtitle">4 members online</p>  
                        </div>  
                    </div>  

                    <div class="chat-header-actions">  
                        <button class="header-action-btn" title="Call">  
                            <i class="fas fa-phone"></i>  
                        </button>  
                        <button class="header-action-btn" title="Video Call">  
                            <i class="fas fa-video"></i>  
                        </button>  
                        <button class="header-action-btn" title="Info">  
                            <i class="fas fa-info-circle"></i>  
                        </button>  
                    </div>  
                </div>  

                <!-- Messages Container -->  
                <div class="messages-container">  
                    <!-- Date Separator -->  
                    <div class="message-date-separator">Today</div>  

                    <!-- Message Group 1 - Other User -->  
                    <div class="message-group">  
                        <div class="message-avatar">  
                            <img src="/assets/images/avatar-1.png" alt="Sarah Johnson">  
                        </div>  

                        <div class="message-content">  
                            <div class="message-header">  
                                <span class="message-sender">Sarah Johnson</span>  
                                <span class="message-time">10:30 AM</span>  
                            </div>  

                            <div class="message-bubble">  
                                <p>Hey team! I've completed the authentication module. It's ready for testing.</p>  
                            </div>  

                            <div class="message-bubble">  
                                <p>The JWT implementation includes refresh token rotation for better security.</p>  
                            </div>  

                            <div class="message-actions">  
                                <button class="msg-action-btn" title="React">  
                                    <i class="far fa-smile"></i>  
                                </button>  
                                <button class="msg-action-btn" title="Reply">  
                                    <i class="fas fa-reply"></i>  
                                </button>  
                            </div>  
                        </div>  
                    </div>  

                    <!-- Message Group 2 - Own User -->  
                    <div class="message-group own">  
                        <div class="message-content">  
                            <div class="message-header">  
                                <span class="message-sender">You</span>  
                                <span class="message-time">10:35 AM</span>  
                            </div>  

                            <div class="message-bubble">  
                                <p>Great work Sarah! I'll start the integration testing right away.</p>  
                            </div>  

                            <div class="message-actions">  
                                <button class="msg-action-btn" title="React">  
                                    <i class="far fa-smile"></i>  
                                </button>  
                            </div>  
                        </div>  
                    </div>  

                    <!-- Message Group 3 - File Share -->  
                    <div class="message-group">  
                        <div class="message-avatar">  
                            <img src="/assets/images/avatar-2.png" alt="Mike Chen">  
                        </div>  

                        <div class="message-content">  
                            <div class="message-header">  
                                <span class="message-sender">Mike Chen</span>  
                                <span class="message-time">10:45 AM</span>  
                            </div>  

                            <div class="message-bubble">  
                                <p>I've uploaded the updated components. Check out the Figma link:</p>  
                            </div>  

                            <div class="message-file-attachment">  
                                <div class="file-icon">  
                                    <i class="fas fa-file-pdf"></i>  
                                </div>  
                                <div class="file-info">  
                                    <p class="file-name">Component_Library_v2.pdf</p>  
                                    <p class="file-size">2.4 MB</p>  
                                </div>  
                                <a href="#" class="file-download">  
                                    <i class="fas fa-download"></i>  
                                </a>  
                            </div>  

                            <div class="message-actions">  
                                <button class="msg-action-btn" title="React">  
                                    <i class="far fa-smile"></i>  
                                </button>  
                                <button class="msg-action-btn" title="Reply">  
                                    <i class="fas fa-reply"></i>  
                                </button>  
                            </div>  
                        </div>  
                    </div>  

                    <!-- Message Group 4 - Own User with Image -->  
                    <div class="message-group own">  
                        <div class="message-content">  
                            <div class="message-header">  
                                <span class="message-sender">You</span>  
                                <span class="message-time">11:00 AM</span>  
                            </div>  

                            <div class="message-bubble">  
                                <p>Here's a screenshot of the test results:</p>  
                            </div>  

                            <div class="message-image-attachment">  
                                <img src="/assets/images/screenshot-1.png" alt="Test Results">  
                            </div>  

                            <div class="message-actions">  
                                <button class="msg-action-btn" title="React">  
                                    <i class="far fa-smile"></i>  
                                </button>  
                            </div>  
                        </div>  
                    </div>  

                    <!-- Message Group 5 - Reaction -->  
                    <div class="message-group">  
                        <div class="message-avatar">  
                            <img src="/assets/images/avatar-3.png" alt="Lisa Wong">  
                        </div>  

                        <div class="message-content">  
                            <div class="message-header">  
                                <span class="message-sender">Lisa Wong</span>  
                                <span class="message-time">11:10 AM</span>  
                            </div>  

                            <div class="message-bubble">  
                                <p>Looking good! All tests passed. 🎉</p>  
                            </div>  

                            <div class="message-reactions">  
                                <button class="reaction-badge">👍 2</button>  
                                <button class="reaction-badge">🎉 3</button>  
                                <button class="reaction-badge">❤️ 1</button>  
                                <button class="reaction-add-btn">+</button>  
                            </div>  

                            <div class="message-actions">  
                                <button class="msg-action-btn" title="React">  
                                    <i class="far fa-smile"></i>  
                                </button>  
                                <button class="msg-action-btn" title="Reply">  
                                    <i class="fas fa-reply"></i>  
                                </button>  
                            </div>  
                        </div>  
                    </div>  
                </div>  

                <!-- Chat Input -->  
                <div class="chat-input-area">  
                    <div class="input-actions">  
                        <button class="input-action-btn" title="Attach File">  
                            <i class="fas fa-paperclip"></i>  
                        </button>  
                        <button class="input-action-btn" title="Emoji">  
                            <i class="fas fa-smile"></i>  
                        </button>  
                    </div>  

                    <input type="text" class="message-input" placeholder="Type a message...">  

                    <button class="input-action-btnsend" title="Send Message">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </main>

            <!-- Right Sidebar - Chat Info -->
            <aside class="chat-info-sidebar">
                <div class="info-header">
                    <h3>Squad Info</h3>
                    <button class="close-btn" onclick="toggleChatInfo()">
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <!-- Members -->
                <div class="info-section">
                    <h4 class="info-section-title">Members (4)</h4>
                    <div class="members-list">
                        <div class="member-item">
                            <img src="/assets/images/avatar-1.png" alt="Sarah Johnson" class="member-avatar">
                            <div class="member-info">
                                <p class="member-name">Sarah Johnson</p>
                                <p class="member-role">Frontend Developer</p>
                            </div>
                            <span class="online-badge">Online</span>
                        </div>

                        <div class="member-item">
                            <img src="/assets/images/avatar-2.png" alt="Mike Chen" class="member-avatar">
                            <div class="member-info">
                                <p class="member-name">Mike Chen</p>
                                <p class="member-role">Backend Developer</p>
                            </div>
                            <span class="online-badge">Online</span>
                        </div>

                        <div class="member-item">
                            <img src="/assets/images/avatar-3.png" alt="Lisa Wong" class="member-avatar">
                            <div class="member-info">
                                <p class="member-name">Lisa Wong</p>
                                <p class="member-role">Project Manager</p>
                            </div>
                            <span class="offline-badge">Offline</span>
                        </div>

                        <div class="member-item">
                            <img src="/assets/images/avatar-4.png" alt="John Park" class="member-avatar">
                            <div class="member-info">
                                <p class="member-name">John Park</p>
                                <p class="member-role">QA Engineer</p>
                            </div>
                            <span class="online-badge">Online</span>
                        </div>
                    </div>
                </div>

                <!-- Shared Files -->
                <div class="info-section">
                    <h4 class="info-section-title">Shared Files</h4>
                    <div class="shared-files-list">
                        <div class="shared-file">
                            <div class="file-icon">
                                <i class="fas fa-file-pdf"></i>
                            </div>
                            <div class="file-details">
                                <p class="file-name">API_Documentation.pdf</p>
                                <p class="file-meta">2.4 MB • 2 days ago</p>
                            </div>
                        </div>

                        <div class="shared-file">
                            <div class="file-icon">
                                <i class="fas fa-file-image"></i>
                            </div>
                            <div class="file-details">
                                <p class="file-name">Design_Mockups.figma</p>
                                <p class="file-meta">1.8 MB • 1 day ago</p>
                            </div>
                        </div>

                        <div class="shared-file">
                            <div class="file-icon">
                                <i class="fas fa-file-code"></i>
                            </div>
                            <div class="file-details">
                                <p class="file-name">Database_Schema.sql</p>
                                <p class="file-meta">456 KB • 3 hours ago</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Links -->
                <div class="info-section">
                    <h4 class="info-section-title">Important Links</h4>
                    <div class="links-list">
                        <a href="#" class="link-item">
                            <i class="fas fa-globe"></i>
                            <span>Project Repository</span>
                        </a>
                        <a href="#" class="link-item">
                            <i class="fas fa-figma"></i>
                            <span>Design Files</span>
                        </a>
                        <a href="#" class="link-item">
                            <i class="fas fa-trello"></i>
                            <span>Task Board</span>
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</div>

<!-- New Conversation Modal -->
<div id="newConversationModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2 class="modal-title">Start New Conversation</h2>
            <button class="modal-close" onclick="closeNewConversation()">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form class="modal-body">
            <div class="form-group">
                <label class="form-label">Select Recipient(s)</label>
                <div class="user-selection">
                    <div class="user-option">
                        <input type="checkbox" id="user-1" value="sarah">
                        <label for="user-1">
                            <img src="/assets/images/avatar-1.png" alt="Sarah">
                            <span>Sarah Johnson - Frontend Developer</span>
                        </label>
                    </div>

                    <div class="user-option">
                        <input type="checkbox" id="user-2" value="mike">
                        <label for="user-2">
                            <img src="/assets/images/avatar-2.png" alt="Mike">
                            <span>Mike Chen - Backend Developer</span>
                        </label>
                    </div>

                    <div class="user-option">
                        <input type="checkbox" id="user-3" value="lisa">
                        <label for="user-3">
                            <img src="/assets/images/avatar-3.png" alt="Lisa">
                            <span>Lisa Wong - Project Manager</span>
                        </label>
                    </div>

                    <div class="user-option">
                        <input type="checkbox" id="user-4" value="john">
                        <label for="user-4">
                            <img src="/assets/images/avatar-4.png" alt="John">
                            <span>John Park - QA Engineer</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Message</label>
                <textarea class="form-control" placeholder="Type your message..." rows="4"></textarea>
            </div>

            <div class="form-actions">
                <button type="button" class="btn-secondary" onclick="closeNewConversation()">Cancel</button>
                <button type="submit" class="btn-primary">Start Conversation</button>
            </div>
        </form>
    </div>
</div>

<style>
    .chat-layout {
        display: grid;
        grid-template-columns: 300px 1fr 320px;
        gap: 0;
        height: calc(100vh - 200px);
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.5) 0%, rgba(15, 23, 42, 0.6) 100%);
        border: 1px solid rgba(16, 185, 129, 0.1);
        border-radius: 12px;
        overflow: hidden;
    }

    .chat-sidebar {
        border-right: 1px solid rgba(16, 185, 129, 0.1);
        display: flex;
        flex-direction: column;
        background: rgba(15, 23, 42, 0.8);
    }

    .chat-search {
        position: relative;
        padding: 15px;
        border-bottom: 1px solid rgba(16, 185, 129, 0.1);
    }

    .search-input {
        width: 100%;
        padding: 10px 12px;
        padding-right: 35px;
        background: rgba(30, 41, 59, 0.6);
        border: 1px solid rgba(16, 185, 129, 0.2);
        border-radius: 8px;
        color: #e2e8f0;
        font-size: 13px;
    }

    .search-input:focus {
        border-color: #10b981;
        outline: none;
    }

    .chat-search i {
        position: absolute;
        right: 25px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        pointer-events: none;
    }

    .conversation-tabs {
        display: flex;
        gap: 0;
        padding: 0;
        border-bottom: 1px solid rgba(16, 185, 129, 0.1);
    }

    .tab-btn {
        flex: 1;
        padding: 12px;
        background: transparent;
        border: none;
        color: #94a3b8;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        border-bottom: 2px solid transparent;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .tab-btn:hover,
    .tab-btn.active {
        color: #86efac;
        border-bottom-color: #10b981;
        background: rgba(16, 185, 129, 0.05);
    }

    .conversations-list {
        flex: 1;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
    }

    .conversation-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        border-left: 3px solid transparent;
    }

    .conversation-item:hover {
        background: rgba(16, 185, 129, 0.1);
        border-left-color: #10b981;
    }

    .conversation-item.active {
        background: rgba(16, 185, 129, 0.15);
        border-left-color: #10b981;
    }

    .conversation-avatar {
        position: relative;
        flex-shrink: 0;
    }

    .conversation-avatar img {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        object-fit: cover;
    }

    .online-indicator {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 12px;
        height: 12px;
        background: #10b981;
        border: 2px solid rgba(15, 23, 42, 1);
        border-radius: 50%;
    }

    .conversation-info {
        flex: 1;
        min-width: 0;
    }

    .conversation-name {
        font-size: 13px;
        font-weight: 700;
        color: #e2e8f0;
        margin: 0 0 4px 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .conversation-preview {
        font-size: 12px;
        color: #94a3b8;
        margin: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .conversation-meta {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 4px;
        flex-shrink: 0;
    }

    .time {
        font-size: 11px;
        color: #94a3b8;
    }

    .unread-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 20px;
        height: 20px;
        background: #10b981;
        border-radius: 50%;
        color: white;
        font-size: 10px;
        font-weight: 700;
    }

    .btn-new-conversation {
        margin: 15px;
        padding: 12px;
        background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);
        border: none;
        border-radius: 8px;
        color: white;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-new-conversation:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
    }

    .chat-main {
        display: flex;
        flex-direction: column;
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.4) 0%, rgba(15, 23, 42, 0.5) 100%);
    }

    .chat-header {
        padding: 15px 20px;
        border-bottom: 1px solid rgba(16, 185, 129, 0.1);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .chat-header-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .chat-avatar {
        position: relative;
    }

    .chat-avatar img {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        object-fit: cover;
    }

    .chat-title {
        font-size: 14px;
        font-weight: 700;
        color: #e2e8f0;
        margin: 0;
    }

    .chat-subtitle {
        font-size: 11px;
        color: #94a3b8;
        margin: 0;
    }

    .chat-header-actions {
        display: flex;
        gap: 10px;
    }

    .header-action-btn {
        padding: 8px;
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.2);
        border-radius: 6px;
        color: #86efac;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .header-action-btn:hover {
        background: rgba(16, 185, 129, 0.2);
        border-color: rgba(16, 185, 129, 0.4);
    }

    .messages-container {
        flex: 1;
        overflow-y: auto;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .message-date-separator {
        text-align: center;
        color: #94a3b8;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin: 10px 0;
    }

    .message-group {
        display: flex;
        gap: 12px;
        margin-bottom: 10px;
    }

    .message-group.own {
        justify-content: flex-end;
    }

    .message-avatar {
        flex-shrink: 0;
    }

    .message-avatar img {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        object-fit: cover;
    }

    .message-content {
        max-width: 60%;
    }

    .message-group.own .message-content {
        max-width: 60%;
    }

    .message-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 4px;
        font-size: 12px;
    }

    .message-sender {
        font-weight: 700;
        color: #e2e8f0;
    }

    .message-time {
        color: #94a3b8;
        font-size: 11px;
    }

    .message-bubble {
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.2);
        border-radius: 10px;
        padding: 10px 12px;
        margin-bottom: 4px;
        word-break: break-word;
    }

    .message-group.own .message-bubble {
        background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);
        border: none;
        color: white;
    }

    .message-bubble p {
        margin: 0;
        font-size: 13px;
        color: #e2e8f0;
        line-height: 1.4;
    }

    .message-group.own .message-bubble p {
        color: white;
    }

    .message-file-attachment,
    .message-image-attachment {
        margin: 8px 0;
        border-radius: 8px;
        overflow: hidden;
    }

    .message-file-attachment {
        display: flex;
        align-items: center;
        gap: 12px;
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.2);
        padding: 12px;
        border-radius: 8px;
    }

    .file-icon {
        width: 40px;
        height: 40px;
        background: rgba(16, 185, 129, 0.2);
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #86efac;
        font-size: 18px;
        flex-shrink: 0;
    }

    .file-info {
        flex: 1;
    }

    .file-name {
        font-size: 12px;
        font-weight: 600;
        color: #e2e8f0;
        margin: 0;
    }

    .file-size {
        font-size: 11px;
        color: #94a3b8;
        margin: 0;
    }

    .file-download {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(16, 185, 129, 0.2);
        border-radius: 6px;
        color: #86efac;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .file-download:hover {
        background: rgba(16, 185, 129, 0.3);
    }

    .message-image-attachment img {
        max-width: 100%;
        border-radius: 8px;
        max-height: 300px;
    }

    .message-reactions {
        display: flex;
        gap: 4px;
        margin: 8px 0;
        flex-wrap: wrap;
    }

    .reaction-badge,
    .reaction-add-btn {
        padding: 4px 8px;
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.2);
        border-radius: 12px;
        font-size: 11px;
        cursor: pointer;
        transition: all 0.3s ease;
        color: #86efac;
    }

    .reaction-badge:hover,
    .reaction-add-btn:hover {
        background: rgba(16, 185, 129, 0.2);
        border-color: rgba(16, 185, 129, 0.4);
    }

    .message-actions {
        display: flex;
        gap: 6px;
        margin-top: 6px;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .message-group:hover .message-actions {
        opacity: 1;
    }

    .msg-action-btn {
        padding: 4px 8px;
        background: transparent;
        border: none;
        color: #94a3b8;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .msg-action-btn:hover {
        color: #86efac;
    }

    .chat-input-area {
        padding: 15px 20px;
        border-top: 1px solid rgba(16, 185, 129, 0.1);
        display: flex;
        gap: 10px;
        align-items: flex-end;
    }

    .input-actions {
        display: flex;
        gap: 8px;
    }

    .input-action-btn {
        padding: 10px;
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.2);
        border-radius: 6px;
        color: #86efac;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .input-action-btn:hover {
        background: rgba(16, 185, 129, 0.2);
        border-color: rgba(16, 185, 129, 0.4);
    }

    .message-input {
        flex: 1;
        padding: 12px;
        background: rgba(15, 23, 42, 0.6);
        border: 1px solid rgba(16, 185, 129, 0.2);
        border-radius: 8px;
        color: #e2e8f0;
        font-size: 13px;
        resize: none;
        max-height: 100px;
    }

    .message-input:focus {
        border-color: #10b981;
        outline: none;
    }

    .message-input::placeholder {
        color: #64748b;
    }

    .chat-info-sidebar {
        border-left: 1px solid rgba(16, 185, 129, 0.1);
        background: rgba(15, 23, 42, 0.8);
        display: flex;
        flex-direction: column;
        overflow-y: auto;
    }

    .info-header {
        padding: 15px 20px;
        border-bottom: 1px solid rgba(16, 185, 129, 0.1);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .info-header h3 {
        margin: 0;
        font-size: 14px;
        font-weight: 700;
        color: #e2e8f0;
    }

    .close-btn {
        background: transparent;
        border: none;
        color: #94a3b8;
        font-size: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .close-btn:hover {
        color: #86efac;
    }

    .info-section {
        padding: 15px 20px;
        border-bottom: 1px solid rgba(16, 185, 129, 0.1);
    }

    .info-section-title {
        font-size: 12px;
        font-weight: 700;
        color: #cbd5e1;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin: 0 0 12px 0;
    }

    .members-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .member-item {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .member-avatar {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        object-fit: cover;
        flex-shrink: 0;
    }

    .member-info {
        flex: 1;
        min-width: 0;
    }

    .member-name {
        font-size: 12px;
        font-weight: 700;
        color: #e2e8f0;
        margin: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .member-role {
        font-size: 11px;
        color: #94a3b8;
        margin: 0;
    }

    .online-badge,
    .offline-badge {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.2px;
        padding: 2px 6px;
        border-radius: 4px;
        flex-shrink: 0;
    }

    .online-badge {
        background: rgba(16, 185, 129, 0.2);
        color: #86efac;
    }

    .offline-badge {
        background: rgba(148, 163, 184, 0.1);
        color: #94a3b8;
    }

    .shared-files-list,
    .links-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .shared-file {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px;
        background: rgba(16, 185, 129, 0.05);
        border: 1px solid rgba(16, 185, 129, 0.1);
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .shared-file:hover {
        background: rgba(16, 185, 129, 0.1);
        border-color: rgba(16, 185, 129, 0.2);
    }

    .file-icon {
        width: 32px;
        height: 32px;
        background: rgba(16, 185, 129, 0.2);
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #86efac;
        font-size: 14px;
        flex-shrink: 0;
    }

    .file-details {
        flex: 1;
        min-width: 0;
    }

    .file-name {
        font-size: 12px;
        font-weight: 600;
        color: #e2e8f0;
        margin: 0 0 2px 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .file-meta {
        font-size: 10px;
        color: #94a3b8;
        margin: 0;
    }

    .link-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px;
        background: rgba(16, 185, 129, 0.05);
        border: 1px solid rgba(16, 185, 129, 0.1);
        border-radius: 6px;
        color: #86efac;
        text-decoration: none;
        font-size: 12px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .link-item:hover {
        background: rgba(16, 185, 129, 0.15);
        border-color: rgba(16, 185, 129, 0.3);
    }

    .link-item i {
        font-size: 14px;
        flex-shrink: 0;
    }

    .user-selection {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .user-option {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .user-option input {
        width: 18px;
        height: 18px;
        cursor: pointer;
        accent-color: #10b981;
    }

    .user-option label {
        display: flex;
        align-items: center;
        gap: 10px;
        flex: 1;
        cursor: pointer;
    }

    .user-option img {
        width: 36px;
        height: 36px;
        border-radius: 6px;
        object-fit: cover;
    }

    .user-option span {
        font-size: 13px;
        color: #e2e8f0;
    }

    /* Scrollbar */
    .conversations-list::-webkit-scrollbar,
    .messages-container::-webkit-scrollbar,
    .chat-info-sidebar::-webkit-scrollbar {
        width: 6px;
    }

    .conversations-list::-webkit-scrollbar-track,
    .messages-container::-webkit-scrollbar-track,
    .chat-info-sidebar::-webkit-scrollbar-track {
        background: rgba(16, 185, 129, 0.05);
    }

    .conversations-list::-webkit-scrollbar-thumb,
    .messages-container::-webkit-scrollbar-thumb,
    .chat-info-sidebar::-webkit-scrollbar-thumb {
        background: rgba(16, 185, 129, 0.2);
        border-radius: 3px;
    }

    .conversations-list::-webkit-scrollbar-thumb:hover,
    .messages-container::-webkit-scrollbar-thumb:hover,
    .chat-info-sidebar::-webkit-scrollbar-thumb:hover {
        background: rgba(16, 185, 129, 0.3);
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .chat-layout {
            grid-template-columns: 250px 1fr;
        }

        .chat-info-sidebar {
            display: none;
        }

        .message-content {
            max-width: 80%;
        }

        .message-group.own .message-content {
            max-width: 80%;
        }
    }

    @media (max-width: 768px) {
        .chat-layout {
            grid-template-columns: 200px 1fr;
            height: auto;
            border-radius: 0;
        }

        .conversation-item {
            padding: 10px;
        }

        .messages-container {
            min-height: 500px;
        }

        .message-content {
            max-width: 100%;
        }

        .message-group.own .message-content {
            max-width: 100%;
        }
    }
</style>

<script>
    // Switch Conversation Type
    function switchConversationType(type) {
        document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
        event.target.classList.add('active');
        console.log('Switched to:', type);
    }

    // Open Conversation
    function openConversation(element, conversationId) {
        document.querySelectorAll('.conversation-item').forEach(item => {
            item.classList.remove('active');
        });
        element.classList.add('active');
        console.log('Opened conversation:', conversationId);
    }

    // Open New Conversation
    function openNewConversation() {
        document.getElementById('newConversationModal').style.display = 'flex';
    }

    // Close New Conversation
    function closeNewConversation() {
        document.getElementById('newConversationModal').style.display = 'none';
    }

    // Toggle Chat Info
    function toggleChatInfo() {
        document.querySelector('.chat-info-sidebar').style.display = 'none';
    }

    // Send Message
    document.querySelector('.input-action-btn.send')?.addEventListener('click', function() {
        const input = document.querySelector('.message-input');
        if (input.value.trim()) {
            console.log('Message sent:', input.value);
            input.value = '';
        }
    });

    // Enter to send message
    document.querySelector('.message-input')?.addEventListener('keypress', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            document.querySelector('.input-action-btn.send').click();
        }
    });

    // Modal Click Outside
    document.getElementById('newConversationModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeNewConversation();
        }
    });

    // Form Submission
    document.querySelector('#newConversationModal form')?.addEventListener('submit', function(e) {
        e.preventDefault();
        closeNewConversation();
        toastr.success('Conversation started!');
    });

    // Auto scroll to bottom
    const messagesContainer = document.querySelector('.messages-container');
    if (messagesContainer) {
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }
</script>

<?php require_once(__DIR__ . '/../templates/footer.php'); ?>