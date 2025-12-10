<?php  
/**  
 * SkillSync - Settings & Profile  
 * Halaman pengaturan akun dan preferensi pengguna  
 */  
require_once(__DIR__ . '/../templates/header.php');  
?>  

<div class="main-container">  
    <?php require_once(__DIR__ . '/../templates/sidebar.php'); ?>  

    <div class="main-wrapper">  
        <!-- Page Header -->  
        <div class="page-header">  
            <h1 class="page-title">Settings & Profile</h1>  
        </div>  

        <!-- Settings Layout -->  
        <div class="settings-layout">  
            <!-- Sidebar Menu -->  
            <aside class="settings-sidebar">  
                <div class="settings-menu">  
                    <button class="menu-item active" onclick="switchSettingsTab('profile')">  
                        <i class="fas fa-user"></i> Profile  
                    </button>  
                    <button class="menu-item" onclick="switchSettingsTab('account')">  
                        <i class="fas fa-lock"></i> Account  
                    </button>  
                    <button class="menu-item" onclick="switchSettingsTab('notifications')">  
                        <i class="fas fa-bell"></i> Notifications  
                    </button>  
                    <button class="menu-item" onclick="switchSettingsTab('privacy')">  
                        <i class="fas fa-shield-alt"></i> Privacy  
                    </button>  
                    <button class="menu-item" onclick="switchSettingsTab('integrations')">  
                        <i class="fas fa-plug"></i> Integrations  
                    </button>  
                    <button class="menu-item" onclick="switchSettingsTab('billing')">  
                        <i class="fas fa-credit-card"></i> Billing  
                    </button>  
                </div>  
            </aside>  

            <!-- Settings Content -->  
            <main class="settings-content">  
                <!-- Profile Tab -->  
                <div id="profile-tab" class="settings-tab active">  
                    <div class="tab-header">  
                        <h2 class="tab-title">Profile Information</h2>  
                        <p class="tab-subtitle">Manage your public profile and personal information</p>  
                    </div>  

                    <!-- Profile Photo -->  
                    <div class="settings-section">  
                        <h3 class="section-title">Profile Photo</h3>  
                        <div class="profile-photo-section">  
                            <div class="photo-preview">  
                                <img src="/assets/images/avatar-1.png" alt="Profile Photo" class="preview-img">  
                                <span class="photo-status">Active</span>  
                            </div>  

                            <div class="photo-actions">  
                                <button class="btn-upload">  
                                    <i class="fas fa-upload"></i> Upload Photo  
                                </button>  
                                <button class="btn-remove">  
                                    <i class="fas fa-trash"></i> Remove  
                                </button>  
                            </div>  

                            <p class="photo-info">JPG, PNG or GIF. Max size of 5MB.</p>  
                        </div>  
                    </div>  

                    <!-- Basic Information -->  
                    <div class="settings-section">  
                        <h3 class="section-title">Basic Information</h3>  

                        <form class="settings-form">  
                            <div class="form-row">  
                                <div class="form-group">  
                                    <label class="form-label">First Name</label>  
                                    <input type="text" class="form-control" value="Sarah">  
                                </div>  
                                <div class="form-group">  
                                    <label class="form-label">Last Name</label>  
                                    <input type="text" class="form-control" value="Johnson">  
                                </div>  
                            </div>  

                            <div class="form-group">  
                                <label class="form-label">Email</label>  
                                <input type="email" class="form-control" value="sarah.johnson@example.com">  
                            </div>  

                            <div class="form-group">  
                                <label class="form-label">Phone Number</label>  
                                <input type="tel" class="form-control" value="+1 (555) 123-4567">  
                            </div>  

                            <div class="form-row">  
                                <div class="form-group">  
                                    <label class="form-label">Date of Birth</label>  
                                    <input type="date" class="form-control" value="1998-05-15">  
                                </div>  
                                <div class="form-group">  
                                    <label class="form-label">Location</label>  
                                    <input type="text" class="form-control" value="San Francisco, USA">  
                                </div>  
                            </div>  

                            <div class="form-group">  
                                <label class="form-label">Bio</label>  
                                <textarea class="form-control" rows="4">Passionate Frontend Developer with 3+ years of experience. Specialized in React and modern JavaScript. Always eager to learn and collaborate with talented teams.</textarea>  
                            </div>  

                            <button type="submit" class="btn-save">Save Changes</button>  
                        </form>  
                    </div>  

                    <!-- Professional Information -->  
                    <div class="settings-section">  
                        <h3 class="section-title">Professional Information</h3>  

                        <form class="settings-form">  
                            <div class="form-group">  
                                <label class="form-label">Current Role</label>  
                                <input type="text" class="form-control" value="Frontend Developer">  
                            </div>  

                            <div class="form-group">  
                                <label class="form-label">Company/Organization</label>  
                                <input type="text" class="form-control" value="Tech Innovators Squad">  
                            </div>  

                            <div class="form-row">  
                                <div class="form-group">  
                                    <label class="form-label">Years of Experience</label>  
                                    <input type="number" class="form-control" value="3">  
                                </div>  
                                <div class="form-group">  
                                    <label class="form-label">Specialization</label>  
                                    <input type="text" class="form-control" value="React, JavaScript">  
                                </div>  
                            </div>  

                            <div class="form-group">  
                                <label class="form-label">Website/Portfolio</label>  
                                <input type="url" class="form-control" value="https://sarahjohnson.dev">  
                            </div>  

                            <button type="submit" class="btn-save">Save Changes</button>  
                        </form>  
                    </div>  

                    <!-- Social Links -->  
                    <div class="settings-section">  
                        <h3 class="section-title">Social Links</h3>  

                        <form class="settings-form">  
                            <div class="form-group">  
                                <label class="form-label">GitHub</label>  
                                <input type="url" class="form-control" placeholder="https://github.com/username">  
                            </div>  

                            <div class="form-group">  
                                <label class="form-label">LinkedIn</label>  
                                <input type="url" class="form-control" placeholder="https://linkedin.com/in/username">  
                            </div>  

                            <div class="form-group">  
                                <label class="form-label">Twitter</label>  
                                <input type="url" class="form-control" placeholder="https://twitter.com/username">  
                            </div>  

                            <div class="form-group">  
                                <label class="form-label">Portfolio</label>  
                                <input type="url" class="form-control" placeholder="https://yourportfolio.com">  
                            </div>  

                            <button type="submit" class="btn-save">Save Changes</button>  
                        </form>  
                    </div>  
                </div>  

                <!-- Account Tab -->  
                <div id="account-tab" class="settings-tab">  
                    <div class="tab-header">  
                        <h2 class="tab-title">Account Settings</h2>  
                        <p class="tab-subtitle">Manage your account security and login information</p>  
                    </div>  

                    <!-- Change Password -->  
                    <div class="settings-section">  
                        <h3 class="section-title">Change Password</h3>  

                        <form class="settings-form">  
                            <div class="form-group">  
                                <label class="form-label">Current Password</label>  
                                <input type="password" class="form-control" placeholder="Enter current password">  
                            </div>  

                            <div class="form-group">  
                                <label class="form-label">New Password</label>  
                                <input type="password" class="form-control" placeholder="Enter new password">  
                                <p class="form-hint">At least 8 characters, including uppercase, lowercase, and numbers</p>  
                            </div>  

                            <div class="form-group">  
                                <label class="form-label">Confirm Password</label>  
                                <input type="password" class="form-control" placeholder="Confirm new password">  
                            </div>  

                            <button type="submit" class="btn-save">Update Password</button>  
                        </form>  
                    </div>  

                    <!-- Two-Factor Authentication -->  
                    <div class="settings-section">  
                        <div class="section-header">  
                            <div>  
                                <h3 class="section-title">Two-Factor Authentication</h3>  
                                <p class="section-description">Add an extra layer of security to your account</p>  
                            </div>  
                            <label class="toggle-switch">  
                                <input type="checkbox" checked>  
                                <span class="toggle-slider"></span>  
                            </label>  
                        </div>  

                        <div class="twofa-info">  
                            <i class="fas fa-info-circle"></i>  
                            <p>2FA is currently enabled. You'll need your authentication app to sign in.</p>  
                        </div>  
                    </div>  

                    <!-- Login Sessions -->  
                    <div class="settings-section">  
                        <h3 class="section-title">Active Sessions</h3>  

                        <div class="sessions-list">  
                            <div class="session-item current">  
                                <div class="session-info">  
                                    <p class="session-device">Chrome on macOS</p>  
                                    <p class="session-location">San Francisco, USA</p>  
                                    <p class="session-time">Current session • Last active: Just now</p>  
                                </div>  
                                <span class="session-badge">Current</span>  
                            </div>  

                            <div class="session-item">  
                                <div class="session-info">  
                                    <p class="session-device">Safari on iPhone</p>  
                                    <p class="session-location">San Francisco, USA</p>  
                                    <p class="session-time">Last active: 2 hours ago</p>  
                                </div>  
                                <button class="session-action-btn">Sign Out</button>  
                            </div>  

                            <div class="session-item">  
                                <div class="session-info">  
                                    <p class="session-device">Firefox on Windows</p>  
                                    <p class="session-location">Los Angeles, USA</p>  
                                    <p class="session-time">Last active: 1 day ago</p>  
                                </div>  
                                <button class="session-action-btn">Sign Out</button>  
                            </div>  
                        </div>  

                        <button class="btn-secondary">Sign Out All Other Sessions</button>  
                    </div>  

                    <!-- Email Preferences -->  
                    <div class="settings-section">  
                        <h3 class="section-title">Email Verification</h3>  

                        <div class="email-verification">  
                            <div class="verification-status verified">  
                                <i class="fas fa-check-circle"></i>  
                                <div>  
                                    <p class="status-title">Email Verified</p>  
                                    <p class="status-email">sarah.johnson@example.com</p>  
                                </div>  
                            </div>  
                            <button class="btn-secondary">Change Email</button>  
                        </div>  
                    </div>  
                </div>  

                <!-- Notifications Tab -->  
                <div id="notifications-tab" class="settings-tab">  
                    <div class="tab-header">  
                        <h2 class="tab-title">Notification Preferences</h2>  
                        <p class="tab-subtitle">Control how you receive notifications</p>  
                    </div>  

                    <!-- Email Notifications -->  
                    <div class="settings-section">  
                        <h3 class="section-title">Email Notifications</h3>  

                        <div class="notification-list">  
                            <div class="notification-item">  
                                <div class="notification-info">  
                                    <p class="notification-title">Project Updates</p>  
                                    <p class="notification-description">Get notified about project status changes and updates</p>  
                                </div>  
                                <label class="toggle-switch">  
                                    <input type="checkbox" checked>  
                                    <span class="toggle-slider"></span>  
                                </label>  
                            </div>  

                            <div class="notification-item">  
                                <div class="notification-info">  
                                    <p class="notification-title">Task Assignments</p>  
                                    <p class="notification-description">Receive notification when new tasks are assigned to you</p>  
                                </div>  
                                <label class="toggle-switch">  
                                    <input type="checkbox" checked>  
                                    <span class="toggle-slider"></span>  
                                </label>  
                            </div>  

                            <div class="notification-item">  
                                <div class="notification-info">  
                                    <p class="notification-title">Messages & Comments</p>  
                                    <p class="notification-description">Get notified about new messages and comments</p>  
                                </div>  
                                <label class="toggle-switch">  
                                    <input type="checkbox" checked>  
                                    <span class="toggle-slider"></span>  
                                </label>  
                            </div>  

                            <div class="notification-item">  
                                <div class="notification-info">  
                                    <p class="notification-title">Performance Reviews</p>  
                                    <p class="notification-description">Get notified when performance reviews are submitted</p>  
                                </div>  
                                <label class="toggle-switch">  
                                    <input type="checkbox" checked>  
                                    <span class="toggle-slider"></span>  
                                </label>  
                            </div>  

                            <div class="notification-item">  
                                <div class="notification-info">  
                                    <p class="notification-title">Weekly Digest</p>  
                                    <p class="notification-description">Receive a weekly summary of your activity</p>  
                                </div>  
                                <label class="toggle-switch">  
                                    <input type="checkbox">  
                                    <span class="toggle-slider"></span>  
                                </label>  
                            </div>  
                        </div>  
                    </div>  

                    <!-- Push Notifications -->  
                    <div class="settings-section">  
                        <h3 class="section-title">Push Notifications</h3>  

                        <div class="notification-list">  
                            <div class="notification-item">  
                                <div class="notification-info">  
                                    <p class="notification-title">Urgent Alerts</p>  
                                    <p class="notification-description">Critical notifications that require immediate attention</p>  
                                </div>  
                                <label class="toggle-switch">  
                                    <input type="checkbox" checked>  
                                    <span class="toggle-slider"></span>  
                                </label>  
                            </div>  

                            <div class="notification-item">  
                                <div class="notification-info">  
                                    <p class="notification-title">Team Activity</p>  
                                    <p class="notification-description">Be notified about team activities and discussions</p>  
                                </div>  
                                <label class="toggle-switch">  
                                    <input type="checkbox" checked>  
                                    <span class="toggle-slider"></span>  
                                </label>  
                            </div>  
                        </div>  
                    </div>  
                </div>  

                <!-- Privacy Tab -->  
                <div id="privacy-tab" class="settings-tab">  
                    <div class="tab-header">  
                        <h2 class="tab-title">Privacy Settings</h2>  
                        <p class="tab-subtitle">Control your privacy and data sharing preferences</p>  
                    </div>  

                    <!-- Profile Visibility -->  
                    <div class="settings-section">  
                        <h3 class="section-title">Profile Visibility</h3>  

                        <div class="privacy-options">  
                            <div class="privacy-option">  
                                <div class="option-header">  
                                    <input type="radio" name="profile-visibility" value="public" id="profile-public" checked>  
                                    <label for="profile-public" class="option-label">Public</label>  
                                </div>  
                                <p class="option-description">Your profile is visible to everyone</p>  
                            </div>  

                            <div class="privacy-option">  
                                <div class="option-header">  
                                    <input type="radio" name="profile-visibility" value="private" id="profile-private">  
                                    <label for="profile-private" class="option-label">Private</label>  
                                </div>  
                                <p class="option-description">Your profile is only visible to registered members</p>  
                            </div>  

                            <div class="privacy-option">  
                                <div class="option-header">  
                                    <input type="radio" name="profile-visibility" value="restricted" id="profile-restricted">  
                                    <label for="profile-restricted" class="option-label">Restricted</label>  
                                </div>  
                                <p class="option-description">Your profile is only visible to your team members</p>  
                            </div>  
                        </div>  
                    </div>  

                    <!-- Data & Privacy -->  
                    <div class="settings-section">  
                        <h3 class="section-title">Data & Privacy</h3>  

                        <div class="privacy-list">  
                            <div class="privacy-item">  
                                <div>  
                                    <p class="privacy-title">Allow Search Engines</p>  
                                    <p class="privacy-description">Allow search engines to index your profile</p>  
                                </div>  
                                <label class="toggle-switch">  
                                    <input type="checkbox">  
                                    <span class="toggle-slider"></span>  
                                </label>  
                            </div>  

                            <div class="privacy-item">  
                                <div>  
                                    <p class="privacy-title">Show Online Status</p>  
                                    <p class="privacy-description">Show other users when you're online</p>  
                                </div>  
                                <label class="toggle-switch">  
                                    <input type="checkbox" checked>  
                                    <span class="toggle-slider"></span>  
                                </label>  
                            </div>  

                            <div class="privacy-item">  
                                                                <div>  
                                    <p class="privacy-title">Allow Direct Messages</p>  
                                    <p class="privacy-description">Let anyone send you direct messages</p>  
                                </div>  
                                <label class="toggle-switch">  
                                    <input type="checkbox" checked>  
                                    <span class="toggle-slider"></span>  
                                </label>  
                            </div>  

                            <div class="privacy-item">  
                                <div>  
                                    <p class="privacy-title">Show Activity Status</p>  
                                    <p class="privacy-description">Show your recent activity to other users</p>  
                                </div>  
                                <label class="toggle-switch">  
                                    <input type="checkbox">  
                                    <span class="toggle-slider"></span>  
                                </label>  
                            </div>  
                        </div>  
                    </div>  

                    <!-- Data Management -->  
                    <div class="settings-section danger-zone">  
                        <h3 class="section-title">Data Management</h3>  

                        <div class="data-management-options">  
                            <button class="btn-secondary">  
                                <i class="fas fa-download"></i> Download My Data  
                            </button>  
                            <button class="btn-secondary">  
                                <i class="fas fa-trash"></i> Delete Account  
                            </button>  
                        </div>  
                    </div>  
                </div>  

                <!-- Integrations Tab -->  
                <div id="integrations-tab" class="settings-tab">  
                    <div class="tab-header">  
                        <h2 class="tab-title">Integrations</h2>  
                        <p class="tab-subtitle">Connect third-party services and tools</p>  
                    </div>  

                    <div class="integrations-grid">  
                        <!-- GitHub Integration -->  
                        <div class="integration-card connected">  
                            <div class="integration-header">  
                                <div class="integration-icon github">  
                                    <i class="fab fa-github"></i>  
                                </div>  
                                <div class="integration-info">  
                                    <h4 class="integration-name">GitHub</h4>  
                                    <p class="integration-status">Connected</p>  
                                </div>  
                            </div>  
                            <p class="integration-description">Sync your GitHub repositories and activity</p>  
                            <button class="btn-secondary">Disconnect</button>  
                        </div>  

                        <!-- GitLab Integration -->  
                        <div class="integration-card">  
                            <div class="integration-header">  
                                <div class="integration-icon gitlab">  
                                    <i class="fab fa-gitlab"></i>  
                                </div>  
                                <div class="integration-info">  
                                    <h4 class="integration-name">GitLab</h4>  
                                    <p class="integration-status">Not connected</p>  
                                </div>  
                            </div>  
                            <p class="integration-description">Connect your GitLab account</p>  
                            <button class="btn-primary">Connect</button>  
                        </div>  

                        <!-- Slack Integration -->  
                        <div class="integration-card connected">  
                            <div class="integration-header">  
                                <div class="integration-icon slack">  
                                    <i class="fab fa-slack"></i>  
                                </div>  
                                <div class="integration-info">  
                                    <h4 class="integration-name">Slack</h4>  
                                    <p class="integration-status">Connected</p>  
                                </div>  
                            </div>  
                            <p class="integration-description">Receive notifications on Slack</p>  
                            <button class="btn-secondary">Disconnect</button>  
                        </div>  

                        <!-- Jira Integration -->  
                        <div class="integration-card">  
                            <div class="integration-header">  
                                <div class="integration-icon jira">  
                                    <i class="fab fa-jira"></i>  
                                </div>  
                                <div class="integration-info">  
                                    <h4 class="integration-name">Jira</h4>  
                                    <p class="integration-status">Not connected</p>  
                                </div>  
                            </div>  
                            <p class="integration-description">Sync tasks with Jira</p>  
                            <button class="btn-primary">Connect</button>  
                        </div>  

                        <!-- Google Drive Integration -->  
                        <div class="integration-card">  
                            <div class="integration-header">  
                                <div class="integration-icon drive">  
                                    <i class="fab fa-google-drive"></i>  
                                </div>  
                                <div class="integration-info">  
                                    <h4 class="integration-name">Google Drive</h4>  
                                    <p class="integration-status">Not connected</p>  
                                </div>  
                            </div>  
                            <p class="integration-description">Store and share files on Google Drive</p>  
                            <button class="btn-primary">Connect</button>  
                        </div>  

                        <!-- Figma Integration -->  
                        <div class="integration-card connected">  
                            <div class="integration-header">  
                                <div class="integration-icon figma">  
                                    <i class="fab fa-figma"></i>  
                                </div>  
                                <div class="integration-info">  
                                    <h4 class="integration-name">Figma</h4>  
                                    <p class="integration-status">Connected</p>  
                                </div>  
                            </div>  
                            <p class="integration-description">Access design files directly</p>  
                            <button class="btn-secondary">Disconnect</button>  
                        </div>  
                    </div>  
                </div>  

                <!-- Billing Tab -->  
                <div id="billing-tab" class="settings-tab">  
                    <div class="tab-header">  
                        <h2 class="tab-title">Billing & Subscription</h2>  
                        <p class="tab-subtitle">Manage your subscription and billing information</p>  
                    </div>  

                    <!-- Current Plan -->  
                    <div class="settings-section">  
                        <h3 class="section-title">Current Plan</h3>  

                        <div class="plan-card professional">  
                            <div class="plan-header">  
                                <div>  
                                    <h4 class="plan-name">Professional Plan</h4>  
                                    <p class="plan-description">Best for individual developers</p>  
                                </div>  
                                <div class="plan-price">  
                                    <span class="price">$29</span>  
                                    <span class="period">/month</span>  
                                </div>  
                            </div>  

                            <div class="plan-features">  
                                <div class="feature">  
                                    <i class="fas fa-check"></i>  
                                    <span>Up to 10 projects</span>  
                                </div>  
                                <div class="feature">  
                                    <i class="fas fa-check"></i>  
                                    <span>Unlimited collaborators</span>  
                                </div>  
                                <div class="feature">  
                                    <i class="fas fa-check"></i>  
                                    <span>Advanced analytics</span>  
                                </div>  
                                <div class="feature">  
                                    <i class="fas fa-check"></i>  
                                    <span>Priority support</span>  
                                </div>  
                            </div>  

                            <div class="plan-info">  
                                <p><strong>Next billing date:</strong> December 15, 2024</p>  
                                <p><strong>Renewal amount:</strong> $29.00</p>  
                            </div>  

                            <div class="plan-actions">  
                                <button class="btn-secondary">Change Plan</button>  
                                <button class="btn-secondary">Cancel Subscription</button>  
                            </div>  
                        </div>  
                    </div>  

                    <!-- Payment Method -->  
                    <div class="settings-section">  
                        <h3 class="section-title">Payment Method</h3>  

                        <div class="payment-method">  
                            <div class="card-display">  
                                <div class="card-logo">  
                                    <i class="fab fa-cc-visa"></i>  
                                </div>  
                                <div class="card-info">  
                                    <p class="card-type">Visa</p>  
                                    <p class="card-number">•••• •••• •••• 4242</p>  
                                </div>  
                                <div class="card-expiry">  
                                    <p class="expiry-label">Expires</p>  
                                    <p class="expiry-date">12/26</p>  
                                </div>  
                            </div>  

                            <button class="btn-secondary">Update Payment Method</button>  
                        </div>  
                    </div>  

                    <!-- Billing History -->  
                    <div class="settings-section">  
                        <h3 class="section-title">Billing History</h3>  

                        <div class="billing-table">  
                            <div class="table-header">  
                                <div class="col col-date">Date</div>  
                                <div class="col col-description">Description</div>  
                                <div class="col col-amount">Amount</div>  
                                <div class="col col-status">Status</div>  
                                <div class="col col-action">Action</div>  
                            </div>  

                            <div class="table-row">  
                                <div class="col col-date">Nov 15, 2024</div>  
                                <div class="col col-description">Professional Plan Renewal</div>  
                                <div class="col col-amount">$29.00</div>  
                                <div class="col col-status">  
                                    <span class="badge-paid">Paid</span>  
                                </div>  
                                <div class="col col-action">  
                                    <button class="btn-invoice">Invoice</button>  
                                </div>  
                            </div>  

                            <div class="table-row">  
                                <div class="col col-date">Oct 15, 2024</div>  
                                <div class="col col-description">Professional Plan Renewal</div>  
                                <div class="col col-amount">$29.00</div>  
                                <div class="col col-status">  
                                    <span class="badge-paid">Paid</span>  
                                </div>  
                                <div class="col col-action">  
                                    <button class="btn-invoice">Invoice</button>  
                                </div>  
                            </div>  

                            <div class="table-row">  
                                <div class="col col-date">Sep 15, 2024</div>  
                                <div class="col col-description">Professional Plan Renewal</div>  
                                <div class="col col-amount">$29.00</div>  
                                <div class="col col-status">  
                                    <span class="badge-paid">Paid</span>  
                                </div>  
                                <div class="col col-action">  
                                    <button class="btn-invoice">Invoice</button>  
                                </div>  
                            </div>  
                        </div>  
                    </div>  

                    <!-- Invoices -->  
                    <div class="settings-section">  
                        <h3 class="section-title">Invoicing</h3>  

                        <div class="invoice-settings">  
                            <div class="form-group">  
                                <label class="form-label">Company Name</label>  
                                <input type="text" class="form-control" value="Tech Innovators Squad">  
                            </div>  

                            <div class="form-group">  
                                <label class="form-label">Tax ID</label>  
                                <input type="text" class="form-control" placeholder="Enter tax ID (optional)">  
                            </div>  

                            <div class="form-group">  
                                <label class="form-label">Address</label>  
                                <input type="text" class="form-control" placeholder="Billing address">  
                            </div>  

                            <button type="submit" class="btn-save">Save Invoice Settings</button>  
                        </div>  
                    </div>  
                </div>  
            </main>  
        </div>  
    </div>  
</div>  

<style>  
    .settings-layout {  
        display: grid;  
        grid-template-columns: 250px 1fr;  
        gap: 30px;  
    }  

    .settings-sidebar {  
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);  
        border: 1px solid rgba(16, 185, 129, 0.1);  
        border-radius: 12px;  
        padding: 20px 0;  
        height: fit-content;  
        position: sticky;  
        top: 100px;  
    }  

    .settings-menu {  
        display: flex;  
        flex-direction: column;  
        gap: 0;  
    }  

    .menu-item {  
        padding: 12px 20px;  
        background: transparent;  
        border: none;  
        color: #94a3b8;  
        font-size: 13px;  
        font-weight: 600;  
        cursor: pointer;  
        transition: all 0.3s ease;  
        display: flex;  
        align-items: center;  
        gap: 10px;  
        border-left: 3px solid transparent;  
    }  

    .menu-item:hover,  
    .menu-item.active {  
        background: rgba(16, 185, 129, 0.1);  
        color: #86efac;  
        border-left-color: #10b981;  
    }  

    .menu-item i {  
        font-size: 14px;  
        width: 20px;  
    }  

    .settings-content {  
        display: flex;  
        flex-direction: column;  
        gap: 40px;  
    }  

    .settings-tab {  
        display: none;  
    }  

    .settings-tab.active {  
        display: block;  
    }  

    .tab-header {  
        margin-bottom: 30px;  
    }  

    .tab-title {  
        font-size: 24px;  
        font-weight: 800;  
        color: #e2e8f0;  
        margin: 0 0 8px 0;  
    }  

    .tab-subtitle {  
        font-size: 14px;  
        color: #94a3b8;  
        margin: 0;  
    }  

    .settings-section {  
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);  
        border: 1px solid rgba(16, 185, 129, 0.1);  
        border-radius: 12px;  
        padding: 25px;  
        transition: all 0.3s ease;  
    }  

    .settings-section:hover {  
        border-color: rgba(16, 185, 129, 0.3);  
    }  

    .settings-section.danger-zone {  
        border-color: rgba(239, 68, 68, 0.2);  
    }  

    .section-title {  
        font-size: 16px;  
        font-weight: 700;  
        color: #e2e8f0;  
        margin: 0 0 20px 0;  
    }  

    .section-header {  
        display: flex;  
        justify-content: space-between;  
        align-items: flex-start;  
        margin-bottom: 20px;  
    }  

    .section-description {  
        font-size: 13px;  
        color: #94a3b8;  
        margin: 4px 0 0 0;  
    }  

    .profile-photo-section {  
        display: flex;  
        gap: 30px;  
        align-items: flex-start;  
    }  

    .photo-preview {  
        position: relative;  
        flex-shrink: 0;  
    }  

    .preview-img {  
        width: 120px;  
        height: 120px;  
        border-radius: 8px;  
        object-fit: cover;  
    }  

    .photo-status {  
        position: absolute;  
        bottom: 10px;  
        right: 10px;  
        background: #10b981;  
        color: white;  
        padding: 4px 8px;  
        border-radius: 4px;  
        font-size: 10px;  
        font-weight: 700;  
        text-transform: uppercase;  
    }  

    .photo-actions {  
        display: flex;  
        flex-direction: column;  
        gap: 10px;  
    }  

    .photo-info {  
        font-size: 12px;  
        color: #94a3b8;  
        margin: 0;  
    }  

    .settings-form {  
        display: flex;  
        flex-direction: column;  
        gap: 20px;  
    }  

    .form-row {  
        display: grid;  
        grid-template-columns: repeat(2, 1fr);  
        gap: 15px;  
    }  

    .form-group {  
        display: flex;  
        flex-direction: column;  
        gap: 8px;  
    }  

    .form-label {  
        font-size: 12px;  
        font-weight: 700;  
        color: #cbd5e1;  
        text-transform: uppercase;  
        letter-spacing: 0.3px;  
    }  

    .form-control {  
        padding: 12px;  
        background: rgba(15, 23, 42, 0.6);  
        border: 1px solid rgba(16, 185, 129, 0.2);  
        border-radius: 8px;  
        color: #e2e8f0;  
        font-size: 13px;  
        transition: all 0.3s ease;  
    }  

    .form-control:focus {  
        background: rgba(15, 23, 42, 0.8);  
        border-color: #10b981;  
        outline: none;  
    }  

    .form-control::placeholder {  
        color: #64748b;  
    }  

    .form-hint {  
        font-size: 11px;  
        color: #94a3b8;  
        margin: 4px 0 0 0;  
    }  

    .toggle-switch {  
        position: relative;  
        display: inline-flex;  
        width: 50px;  
        height: 28px;  
        cursor: pointer;  
    }  

    .toggle-switch input {  
        display: none;  
    }  

    .toggle-slider {  
        position: absolute;  
        cursor: pointer;  
        top: 0;  
        left: 0;  
        right: 0;  
        bottom: 0;  
        background-color: rgba(16, 185, 129, 0.2);  
        border: 1px solid rgba(16, 185, 129, 0.3);  
        transition: 0.3s;  
        border-radius: 28px;  
    }  

    .toggle-slider:before {  
        position: absolute;  
        content: "";  
        height: 22px;  
        width: 22px;  
        left: 2px;  
        bottom: 2px;  
        background-color: #94a3b8;  
        transition: 0.3s;  
        border-radius: 50%;  
    }  

    .toggle-switch input:checked + .toggle-slider {  
        background-color: #10b981;  
        border-color: #10b981;  
    }  

    .toggle-switch input:checked + .toggle-slider:before {  
        transform: translateX(22px);  
        background-color: white;  
    }  

    .notification-list,  
    .privacy-list {  
        display: flex;  
        flex-direction: column;  
        gap: 15px;  
    }  

    .notification-item,  
    .privacy-item {  
        display: flex;  
        justify-content: space-between;  
        align-items: center;  
        padding: 15px;  
        background: rgba(16, 185, 129, 0.05);  
        border: 1px solid rgba(16, 185, 129, 0.1);  
        border-radius: 8px;  
    }  

    .notification-title,  
    .privacy-title {  
        font-size: 13px;  
        font-weight: 700;  
        color: #e2e8f0;  
        margin: 0;  
    }  

    .notification-description,  
    .privacy-description {  
        font-size: 12px;  
        color: #94a3b8;  
        margin: 4px 0 0 0;  
    }  

    .twofa-info {  
        display: flex;  
        gap: 12px;  
        padding: 12px;  
        background: rgba(16, 185, 129, 0.1);  
        border: 1px solid rgba(16, 185, 129, 0.2);  
        border-radius: 8px;  
        margin-bottom: 20px;  
    }  

    .twofa-info i {  
        color: #86efac;  
        font-size: 14px;  
        flex-shrink: 0;  
    }  

    .twofa-info p {  
        font-size: 12px;  
        color: #cbd5e1;  
        margin: 0;  
    }  

    .sessions-list {  
        display: flex;  
        flex-direction: column;  
        gap: 12px;  
        margin-bottom: 20px;  
    }  

    .session-item {  
        display: flex;  
        justify-content: space-between;  
        align-items: center;  
        padding: 15px;  
        background: rgba(16, 185, 129, 0.05);  
        border: 1px solid rgba(16, 185, 129, 0.1);  
        border-radius: 8px;  
    }  

    .session-item.current {  
        border-color: #10b981;  
        background: rgba(16, 185, 129, 0.15);  
    }  

    .session-device {  
        font-size: 13px;  
        font-weight: 700;  
        color: #e2e8f0;  
        margin: 0;  
    }  

    .session-location {  
        font-size: 12px;  
        color: #94a3b8;  
        margin: 4px 0;  
    }  

    .session-time {  
        font-size: 11px;  
        color: #64748b;  
        margin: 0;  
    }  

    .session-badge,  
    .badge-paid {  
        padding: 4px 10px;  
        background: rgba(16, 185, 129, 0.2);  
        color: #86efac;  
        border-radius: 4px;  
        font-size: 10px;  
        font-weight: 700;  
        text-transform: uppercase;  
        letter-spacing: 0.2px;  
    }  

    .session-action-btn {  
        padding: 8px 15px;  
        background: rgba(239, 68, 68, 0.1);  
        border: 1px solid rgba(239, 68, 68, 0.2);  
        border-radius: 6px;  
        color: #fca5a5;  
        font-size: 12px;  
        font-weight: 700;  
        cursor: pointer;  
        transition: all 0.3s ease;  
    }  

    .session-action-btn:hover {  
        background: rgba(239, 68, 68, 0.2);  
        border-color: rgba(239, 68, 68, 0.3);  
    }  

    .email-verification {  
        display: flex;  
        justify-content: space-between;  
        align-items: center;  
        padding: 15px;  
        background: rgba(16, 185, 129, 0.1);  
        border: 1px solid rgba(16, 185, 129, 0.2);  
        border-radius: 8px;  
    }  

    .verification-status {  
        display: flex;  
        align-items: center;  
        gap: 12px;  
    }  

    .verification-status.verified i {  
        color: #10b981;  
        font-size: 18px;  
    }  

    .status-title {  
        font-size: 13px;  
        font-weight: 700;  
        color: #e2e8f0;  
        margin: 0;  
    }  

    .status-email {  
        font-size: 12px;  
        color: #94a3b8;  
        margin: 2px 0 0 0;  
    }  

    .privacy-options {  
        display: flex;  
        flex-direction: column;  
        gap: 12px;  
    }  

    .privacy-option {  
        padding: 15px;  
        background: rgba(16, 185, 129, 0.05);  
        border: 1px solid rgba(16, 185, 129, 0.1);  
        border-radius: 8px;  
        cursor: pointer;  
        transition: all 0.3s ease;  
    }  

    .privacy-option:hover {  
        background: rgba(16, 185, 129, 0.1);  
        border-color: rgba(16, 185, 129, 0.2);  
    }  

    .privacy-option input[type="radio"] {  
        accent-color: #10b981;  
        cursor: pointer;  
    }  

    .option-header {  
        display: flex;  
        align-items: center;  
        gap: 10px;  
        margin-bottom: 6px;  
    }  

    .option-label {  
        font-size: 13px;  
        font-weight: 700;  
        color: #e2e8f0;  
        cursor: pointer;  
    }  

    .option-description {  
        font-size: 12px;  
        color: #94a3b8;  
        margin: 0;  
        margin-left: 28px;  
    }  

    .data-management-options {  
        display: flex;  
        gap: 12px;  
    }  

    .integrations-grid {  
        display: grid;  
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));  
        gap: 20px;  
    }  

    .integration-card {  
        background: rgba(16, 185, 129, 0.05);  
        border: 1px solid rgba(16, 185, 129, 0.1);  
        border-radius: 8px;  
        padding: 20px;  
        transition: all 0.3s ease;  
        display: flex;  
        flex-direction: column;  
        gap: 12px;  
    }  

    .integration-card:hover {  
        border-color: rgba(16, 185, 129, 0.3);  
        background: rgba(16, 185, 129, 0.1);  
    }  

    .integration-card.connected {  
        border-color: #10b981;  
        background: rgba(16, 185, 129, 0.15);  
    }  

    .integration-header {  
        display: flex;  
        align-items: center;  
        gap: 12px;  
    }  

    .integration-icon {  
        width: 48px;  
        height: 48px;  
        display: flex;  
        align-items: center;  
        justify-content: center;  
        border-radius: 8px;  
        font-size: 24px;  
        flex-shrink: 0;  
    }  

    .integration-icon.github {  
        background: rgba(0, 0, 0, 0.2);  
        color: #e2e8f0;  
    }  

    .integration-icon.gitlab {  
        background: rgba(252, 100, 60, 0.2);  
        color: #fc643c;  
    }  

    .integration-icon.slack {  
        background: rgba(74, 144, 226, 0.2);  
        color: #4a90e2;  
    }  

    .integration-icon.jira {  
        background: rgba(0, 82, 204, 0.2);  
        color: #0052cc;  
    }  

    .integration-icon.drive {  
        background: rgba(76, 175, 80, 0.2);  
        color: #4cb50;  
    }  

    .integration-icon.figma {  
        background: rgba(162, 85, 255, 0.2);  
        color: #a255ff;  
    }  

    .integration-name {  
        font-size: 14px;  
        font-weight: 700;  
        color: #e2e8f0;  
        margin: 0;  
    }  

    .integration-status {  
        font-size: 11px;  
        color: #94a3b8;  
        margin: 2px 0 0 0;  
    }  

    .integration-description {  
        font-size: 12px;  
        color: #cbd5e1;  
        margin: 0;  
    }  

    .plan-card {  
        background: rgba(16, 185, 129, 0.1);  
        border: 1px solid rgba(16, 185, 129, 0.2);  
        border-radius: 12px;  
        padding: 25px;  
    }  

    .plan-card.professional {  
        border-color: #10b981;  
        background: rgba(16, 185, 129, 0.15);  
    }  

    .plan-header {  
        display: flex;  
        justify-content: space-between;  
        align-items: flex-start;  
        margin-bottom: 20px;  
        padding-bottom: 20px;  
        border-bottom: 1px solid rgba(16, 185, 129, 0.2);  
    }  

    .plan-name {  
        font-size: 16px;  
        font-weight: 800;  
        color: #e2e8f0;  
        margin: 0;  
    }  

    .plan-description {  
        font-size: 12px;  
        color: #94a3b8;  
        margin: 4px 0 0 0;  
    }  

    .plan-price {  
        display: flex;  
        align-items: baseline;  
        gap: 4px;  
    }  

    .price {  
        font-size: 28px;  
        font-weight: 800;  
        color: #86efac;  
    }  

    .period {  
        font-size: 12px;  
        color: #94a3b8;  
    }  

    .plan-features {  
        display: flex;  
        flex-direction: column;  
        gap: 10px;  
        margin-bottom: 20px;  
    }  

    .feature {  
        display: flex;  
        align-items: center;  
        gap: 10px;  
        font-size: 13px;  
        color: #cbd5e1;  
    }  

    .feature i {  
        color: #10b981;  
    }  

    .plan-info {  
        padding: 12px;  
        background: rgba(16, 185, 129, 0.05);  
        border-radius: 6px;  
        margin-bottom: 20px;  
    }  

    .plan-info p {  
        font-size: 12px;  
        color: #cbd5e1;  
        margin: 0;  
        line-height: 1.6;  
    }  

    .plan-actions {  
        display: flex;  
        gap: 12px;  
    }  

    .payment-method {  
        display: flex;  
        justify-content: space-between;  
        align-items: center;  
        padding: 20px;  
        background: rgba(16, 185, 129, 0.05);  
        border: 1px solid rgba(16, 185, 129, 0.1);  
        border-radius: 8px;  
    }  

    .card-display {  
        display: flex;  
        align-items: center;  
        gap: 20px;  
        flex: 1;  
    }  

    .card-logo {  
        font-size: 32px;  
        color: #1a56db;  
    }

        .card-info {
        flex: 1;
    }

    .card-type {
        font-size: 12px;
        color: #94a3b8;
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 0.2px;
    }

    .card-number {
        font-size: 14px;
        font-weight: 700;
        color: #e2e8f0;
        margin: 2px 0 0 0;
        letter-spacing: 2px;
    }

    .card-expiry {
        text-align: right;
    }

    .expiry-label {
        font-size: 10px;
        color: #94a3b8;
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 0.2px;
    }

    .expiry-date {
        font-size: 14px;
        font-weight: 700;
        color: #e2e8f0;
        margin: 2px 0 0 0;
    }

    .billing-table {
        display: flex;
        flex-direction: column;
        border: 1px solid rgba(16, 185, 129, 0.1);
        border-radius: 8px;
        overflow: hidden;
    }

    .table-header,
    .table-row {
        display: grid;
        grid-template-columns: 1fr 2fr 1fr 1fr 1fr;
        gap: 15px;
        padding: 15px;
        align-items: center;
    }

    .table-header {
        background: rgba(16, 185, 129, 0.05);
        border-bottom: 1px solid rgba(16, 185, 129, 0.1);
    }

    .table-row {
        border-bottom: 1px solid rgba(16, 185, 129, 0.1);
    }

    .table-row:last-child {
        border-bottom: none;
    }

    .table-header .col {
        font-size: 11px;
        font-weight: 700;
        color: #cbd5e1;
        text-transform: uppercase;
        letter-spacing: 0.2px;
    }

    .table-row .col {
        font-size: 13px;
        color: #cbd5e1;
    }

    .col-date {
        color: #94a3b8;
    }

    .col-amount {
        font-weight: 700;
        color: #86efac;
    }

    .btn-invoice {
        padding: 6px 12px;
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.2);
        border-radius: 4px;
        color: #86efac;
        font-size: 11px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.2px;
    }

    .btn-invoice:hover {
        background: rgba(16, 185, 129, 0.2);
        border-color: rgba(16, 185, 129, 0.4);
    }

    .invoice-settings {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .btn-save,
    .btn-primary,
    .btn-secondary,
    .btn-upload,
    .btn-remove {
        padding: 12px 20px;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-transform: uppercase;
        letter-spacing: 0.2px;
        width: fit-content;
    }

    .btn-save {
        background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);
        color: white;
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
    }

    .btn-primary {
        background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);
        color: white;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
    }

    .btn-secondary {
        background: rgba(16, 185, 129, 0.1);
        color: #86efac;
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .btn-secondary:hover {
        background: rgba(16, 185, 129, 0.2);
        border-color: rgba(16, 185, 129, 0.4);
    }

    .btn-upload {
        background: rgba(16, 185, 129, 0.1);
        color: #86efac;
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    .btn-upload:hover {
        background: rgba(16, 185, 129, 0.2);
        border-color: rgba(16, 185, 129, 0.4);
    }

    .btn-remove {
        background: rgba(239, 68, 68, 0.1);
        color: #fca5a5;
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    .btn-remove:hover {
        background: rgba(239, 68, 68, 0.2);
        border-color: rgba(239, 68, 68, 0.4);
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .settings-layout {
            grid-template-columns: 200px 1fr;
            gap: 20px;
        }

        .form-row {
            grid-template-columns: 1fr;
        }

        .table-header,
        .table-row {
            grid-template-columns: 1fr 1fr;
        }

        .col-status,
        .col-action {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 768px) {
        .settings-layout {
            grid-template-columns: 1fr;
        }

        .settings-sidebar {
            position: static;
        }

        .settings-menu {
            flex-direction: row;
            overflow-x: auto;
        }

        .menu-item {
            padding: 10px 15px;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .profile-photo-section {
            flex-direction: column;
        }

        .payment-method {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .integrations-grid {
            grid-template-columns: 1fr;
        }

        .plan-actions {
            flex-direction: column;
            width: 100%;
        }

        .btn-save,
        .btn-primary,
        .btn-secondary {
            width: 100%;
        }
    }
</style>

<script>
    function switchSettingsTab(tabName) {
        // Hide all tabs
        document.querySelectorAll('.settings-tab').forEach(tab => {
            tab.classList.remove('active');
        });

        // Remove active class from all menu items
        document.querySelectorAll('.menu-item').forEach(item => {
            item.classList.remove('active');
        });

        // Show selected tab
        document.getElementById(tabName + '-tab').classList.add('active');

        // Add active class to clicked menu item
        event.target.closest('.menu-item').classList.add('active');

        // Scroll to top
        window.scrollTo(0, 0);
    }

    // Form submission handlers
    document.querySelectorAll('.settings-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            toastr.success('Changes saved successfully!');
        });
    });

    // Initialize first tab as active
    document.querySelector('.menu-item').classList.add('active');
    document.querySelector('.settings-tab').classList.add('active');
</script>


<?php require_once(__DIR__ . '/../templates/footer.php'); ?>