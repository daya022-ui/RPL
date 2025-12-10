<?php  
/**  
 * SkillSync - My Teams  
 * Halaman tim yang sudah diikuti mahasiswa  
 */  
require_once(__DIR__ . '/../templates/header.php'); ?>
?>  

<div class="main-container">  
    <?php require_once(__DIR__ . '/../templates/sidebar.php'); ?>

    <div class="main-wrapper">  
        <!-- Page Header -->  
        <div class="page-header">  
            <div>  
                <h1 class="page-title">Tim Saya</h1>  
                <p class="page-subtitle">Kelola tim dan anggota Anda</p>  
            </div>  
            <div class="header-actions">  
                <button class="btn-header" onclick="openCreateTeamModal()">  
                    <i class="fas fa-plus"></i> Buat Tim Baru  
                </button>  
            </div>  
        </div>  

        <!-- Tabs Navigation -->  
        <div class="tabs-navigation">  
            <button class="tab-btn active" onclick="switchTeamTab('active')">  
                <i class="fas fa-users"></i> Tim Aktif  
            </button>  
            <button class="tab-btn" onclick="switchTeamTab('pending')">  
                <i class="fas fa-hourglass-half"></i> Pending  
            </button>  
            <button class="tab-btn" onclick="switchTeamTab('archived')">  
                <i class="fas fa-archive"></i> Archived  
            </button>  
        </div>  

        <!-- My Teams Content -->  
        <div class="my-teams-content">  
            <!-- Active Teams Tab -->  
            <div id="active-tab" class="team-tab-content active">  
                <div class="teams-list">  
                    <!-- Team Card - As Leader -->  
                    <div class="my-team-card">  
                        <div class="team-card-header">  
                            <div class="team-info">  
                                <h3 class="team-name">Tech Innovators Squad</h3>  
                                <p class="team-status">  
                                    <i class="fas fa-circle"></i> Active  
                                </p>  
                            </div>  
                            <div class="team-role-badge leader">  
                                <i class="fas fa-crown"></i> Leader  
                            </div>  
                        </div>  

                        <div class="team-stats-row">  
                            <div class="stat">  
                                <span class="stat-label">Members</span>  
                                <span class="stat-value">3</span>  
                            </div>  
                            <div class="stat">  
                                <span class="stat-label">Projects</span>  
                                <span class="stat-value">5</span>  
                            </div>  
                            <div class="stat">  
                                <span class="stat-label">Rating</span>  
                                <span class="stat-value">4.9/5</span>  
                            </div>  
                            <div class="stat">  
                                <span class="stat-label">Joined</span>  
                                <span class="stat-value">30 days</span>  
                            </div>  
                        </div>  

                        <!-- Team Members -->  
                        <div class="team-members-section">  
                            <h4 class="section-title">Anggota Tim</h4>  
                            <div class="members-list">  
                                <div class="member-item">  
                                    <img src="/assets/images/avatar-1.png" alt="Member" class="member-avatar">  
                                    <div class="member-details">  
                                        <h5 class="member-name">Sarah Johnson</h5>  
                                        <p class="member-role">Lead Developer (Frontend)</p>  
                                    </div>  
                                    <span class="member-status you">You</span>  
                                </div>  

                                <div class="member-item">  
                                    <img src="/assets/images/avatar-2.png" alt="Member" class="member-avatar">  
                                    <div class="member-details">  
                                        <h5 class="member-name">Mike Chen</h5>  
                                        <p class="member-role">Backend Developer</p>  
                                    </div>  
                                    <button class="btn-member-action" onclick="manageMember(this)">  
                                        <i class="fas fa-ellipsis-v"></i>  
                                    </button>  
                                </div>  

                                <div class="member-item">  
                                    <img src="/assets/images/avatar-3.png" alt="Member" class="member-avatar">  
                                    <div class="member-details">  
                                        <h5 class="member-name">Lisa Wong</h5>  
                                        <p class="member-role">DevOps Engineer</p>  
                                    </div>  
                                    <button class="btn-member-action" onclick="manageMember(this)">  
                                        <i class="fas fa-ellipsis-v"></i>  
                                    </button>  
                                </div>  
                            </div>  
                        </div>  

                        <!-- Team Actions -->  
                        <div class="team-card-footer">  
                            <button class="btn-outline" onclick="viewTeamDetails(this)">  
                                <i class="fas fa-eye"></i> View Details  
                            </button>  
                            <button class="btn-outline" onclick="editTeam(this)">  
                                <i class="fas fa-edit"></i> Edit Team  
                            </button>  
                            <button class="btn-outline danger" onclick="leaveTeam(this)">  
                                <i class="fas fa-sign-out-alt"></i> Leave  
                            </button>  
                        </div>  
                    </div>  

                    <!-- Team Card - As Member -->  
                    <div class="my-team-card">  
                        <div class="team-card-header">  
                            <div class="team-info">  
                                <h3 class="team-name">Mobile Masters</h3>  
                                <p class="team-status">  
                                    <i class="fas fa-circle"></i> Active  
                                </p>  
                            </div>  
                            <div class="team-role-badge member">  
                                <i class="fas fa-user"></i> Member  
                            </div>  
                        </div>  

                        <div class="team-stats-row">  
                            <div class="stat">  
                                <span class="stat-label">Members</span>  
                                <span class="stat-value">2</span>  
                            </div>  
                            <div class="stat">  
                                <span class="stat-label">Projects</span>  
                                <span class="stat-value">3</span>  
                            </div>  
                            <div class="stat">  
                                <span class="stat-label">Rating</span>  
                                <span class="stat-value">4.8/5</span>  
                            </div>  
                            <div class="stat">  
                                <span class="stat-label">Joined</span>  
                                <span class="stat-value">15 days</span>  
                            </div>  
                        </div>  

                        <!-- Team Members -->  
                        <div class="team-members-section">  
                            <h4 class="section-title">Anggota Tim</h4>  
                            <div class="members-list">  
                                <div class="member-item">  
                                    <img src="/assets/images/avatar-4.png" alt="Member" class="member-avatar">  
                                    <div class="member-details">  
                                        <h5 class="member-name">Alex Kumar</h5>  
                                        <p class="member-role">iOS Developer</p>  
                                    </div>  
                                    <span class="member-status leader">Leader</span>  
                                </div>  

                                <div class="member-item">  
                                    <img src="/assets/images/avatar-5.png" alt="Member" class="member-avatar">  
                                    <div class="member-details">  
                                        <h5 class="member-name">Emma Davis</h5>  
                                        <p class="member-role">Android Developer</p>  
                                    </div>  
                                    <span class="member-status you">You</span>  
                                </div>  
                            </div>  
                        </div>  

                        <!-- Team Actions -->  
                        <div class="team-card-footer">  
                            <button class="btn-outline" onclick="viewTeamDetails(this)">  
                                <i class="fas fa-eye"></i> View Details  
                            </button>  
                            <button class="btn-outline" onclick="openChat(this)">  
                                <i class="fas fa-comments"></i> Chat  
                            </button>  
                            <button class="btn-outline danger" onclick="leaveTeam(this)">  
                                <i class="fas fa-sign-out-alt"></i> Leave  
                            </button>  
                        </div>  
                    </div>  
                </div>  
            </div>  

            <!-- Pending Tab -->  
            <div id="pending-tab" class="team-tab-content">  
                <div class="pending-requests">  
                    <!-- Pending Request 1 -->  
                    <div class="pending-card">  
                        <div class="pending-header">  
                            <h4>Bergabung dengan Team "Design Creative Studios"</h4>  
                            <span class="pending-date">Requested 2 days ago</span>  
                        </div>  

                        <p class="pending-message">  
                            Pesan dari Leader: "Kami mencari frontend developer yang berpengalaman dalam React. Portfolio Anda sangat impressive!"  
                        </p>  

                        <div class="team-brief">  
                            <span><i class="fas fa-users"></i> 2 members</span>  
                            <span><i class="fas fa-star"></i> 4.8/5</span>  
                            <span><i class="fas fa-briefcase"></i> 18 projects</span>  
                        </div>  

                        <div class="pending-actions">  
                            <button class="btn-primary-small" onclick="acceptTeamInvite(this)">  
                                <i class="fas fa-check"></i> Accept  
                            </button>  
                            <button class="btn-outline" onclick="rejectTeamInvite(this)">  
                                <i class="fas fa-times"></i> Reject  
                            </button>  
                        </div>  
                    </div>  

                    <!-- Pending Request 2 -->  
                    <div class="pending-card">  
                        <div class="pending-header">  
                            <h4>Your Team Invitation - "Data Science Collective"</h4>  
                            <span class="pending-date">Pending response</span>  
                        </div>  

                        <p class="pending-message">  
                            Pesan Anda: "Saya sangat tertarik untuk bergabung dengan tim Anda. Saya memiliki pengalaman di machine learning dan Python."  
                        </p>  

                        <div class="team-brief">  
                            <span><i class="fas fa-users"></i> 4 members</span>  
                            <span><i class="fas fa-star"></i> 4.9/5</span>  
                            <span><i class="fas fa-briefcase"></i> 15 projects</span>  
                        </div>  

                        <div class="pending-actions">  
                            <button class="btn-outline" onclick="cancelInvite(this)">  
                                <i class="fas fa-times"></i> Cancel Request  
                            </button>  
                        </div>  
                    </div>  
                </div>  
            </div>  

            <!-- Archived Tab -->  
            <div id="archived-tab" class="team-tab-content">  
                <div class="archived-teams">  
                    <div class="archived-card">  
                        <div class="archived-header">  
                            <h3>Project Alpha Team</h3>  
                            <span class="archived-badge">Archived 1 month ago</span>  
                        </div>  

                        <p class="archived-info">  
                            <strong>Final Rating:</strong> 4.7/5 | <strong>Total Projects:</strong> 3 | <strong>Duration:</strong> 3 months  
                        </p>  

                        <p class="archive-reason">  
                            Tim selesai setelah menyelesaikan semua project yang ditargetkan.  
                        </p>  

                        <div class="archived-actions">  
                            <button class="btn-outline" onclick="viewArchivedTeam(this)">  
                                <i class="fas fa-eye"></i> View Details  
                            </button>  
                        </div>  
                    </div>  
                </div>  
            </div>  
        </div>  
    </div>  
</div>  

<!-- Styles -->  
<style>  
    .tabs-navigation {  
        display: flex;  
        gap: 10px;  
        margin-bottom: 25px;  
        border-bottom: 1px solid rgba(16, 185, 129, 0.1);  
        padding-bottom: 0;  
    }  

    .tab-btn {  
        padding: 12px 20px;  
        background: transparent;  
        border: none;  
        border-bottom: 3px solid transparent;  
        color: #94a3b8;  
        font-weight: 600;  
        font-size: 13px;  
        cursor: pointer;  
        display: flex;  
        align-items: center;  
        gap: 8px;  
        transition: all 0.3s ease;  
        text-transform: uppercase;  
        letter-spacing: 0.5px;  
    }  

    .tab-btn:hover {  
        color: #86efac;  
    }  

    .tab-btn.active {  
        color: #86efac;  
        border-bottom-color: #10b981;  
    }  

    .tab-btn i {  
        font-size: 14px;  
    }  

    .team-tab-content {  
        display: none;  
    }  

    .team-tab-content.active {  
        display: block;  
    }  

    .teams-list {  
        display: grid;  
        gap: 20px;  
    }  

    .my-team-card {  
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);  
        border: 1px solid rgba(16, 185, 129, 0.1);  
        border-radius: 12px;  
        padding: 25px;  
        transition: all 0.3s ease;  
    }  

    .my-team-card:hover {  
        border-color: rgba(16, 185, 129, 0.3);  
        box-shadow: 0 15px 40px rgba(16, 185, 129, 0.15);  
        transform: translateY(-5px);  
    }  

    .team-card-header {  
        display: flex;  
        justify-content: space-between;  
        align-items: flex-start;  
        margin-bottom: 20px;  
    }  

    .team-info {  
        flex: 1;  
    }  

    .team-name {  
        font-size: 18px;  
        font-weight: 700;  
        color: #e2e8f0;  
        margin: 0 0 8px 0;  
    }  

    .team-status {  
        font-size: 12px;  
        color: #94a3b8;  
        margin: 0;  
        display: flex;  
        align-items: center;  
        gap: 6px;  
    }  

    .team-status i {  
        color: #10b981;  
        font-size: 6px;  
        animation: pulse 2s infinite;  
    }  

    @keyframes pulse {  
        0%, 100% { opacity: 1; }  
        50% { opacity: 0.5; }  
    }  

    .team-role-badge {  
        padding: 8px 12px;  
        border-radius: 6px;  
        font-size: 12px;  
        font-weight: 700;  
        display: flex;  
        align-items: center;  
        gap: 6px;  
        text-transform: uppercase;  
        letter-spacing: 0.5px;  
    }  

    .team-role-badge.leader {  
        background: rgba(245, 158, 11, 0.2);  
        color: #fcd34d;  
    }  

    .team-role-badge.member {  
        background: rgba (16, 185, 129, 0.2);
        color: #86efac;
    }

    .team-stats-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
        margin-bottom: 20px;
        padding: 15px;
        background: rgba(16, 185, 129, 0.05);
        border: 1px solid rgba(16, 185, 129, 0.1);
        border-radius: 8px;
    }

    .team-stats-row .stat {
        text-align: center;
    }

    .stat-label {
        display: block;
        font-size: 11px;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 5px;
    }

    .stat-value {
        display: block;
        font-size: 18px;
        font-weight: 800;
        color: #86efac;
    }

    .team-members-section {
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 1px solid rgba(16, 185, 129, 0.1);
    }

    .section-title {
        font-size: 13px;
        font-weight: 700;
        color: #cbd5e1;
        margin: 0 0 12px 0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .section-title::before {
        content: '';
        width: 3px;
        height: 16px;
        background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);
        border-radius: 2px;
    }

    .members-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .member-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px;
        background: rgba(15, 23, 42, 0.5);
        border: 1px solid rgba(16, 185, 129, 0.1);
        border-radius: 6px;
        transition: all 0.3s ease;
    }

    .member-item:hover {
        border-color: rgba(16, 185, 129, 0.2);
        background: rgba(15, 23, 42, 0.7);
    }

    .member-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        object-fit: cover;
        flex-shrink: 0;
    }

    .member-details {
        flex: 1;
        min-width: 0;
    }

    .member-name {
        font-size: 12px;
        font-weight: 700;
        color: #e2e8f0;
        margin: 0 0 2px 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .member-role {
        font-size: 11px;
        color: #94a3b8;
        margin: 0;
    }

    .member-status {
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .member-status.you {
        background: rgba(14, 165, 233, 0.2);
        color: #93c5fd;
    }

    .member-status.leader {
        background: rgba(245, 158, 11, 0.2);
        color: #fcd34d;
    }

    .btn-member-action {
        padding: 6px 10px;
        background: transparent;
        border: none;
        color: #94a3b8;
        font-size: 14px;
        cursor: pointer;
        border-radius: 4px;
        transition: all 0.3s ease;
    }

    .btn-member-action:hover {
        background: rgba(16, 185, 129, 0.1);
        color: #86efac;
    }

    .team-card-footer {
        display: flex;
        gap: 10px;
        padding-top: 20px;
        border-top: 1px solid rgba(16, 185, 129, 0.1);
    }

    .btn-outline {
        flex: 1;
        padding: 10px 12px;
        background: transparent;
        border: 1px solid rgba(16, 185, 129, 0.2);
        border-radius: 6px;
        color: #86efac;
        font-weight: 600;
        font-size: 12px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .btn-outline:hover {
        background: rgba(16, 185, 129, 0.1);
        border-color: rgba(16, 185, 129, 0.4);
    }

    .btn-outline.danger {
        color: #fca5a5;
        border-color: rgba(239, 68, 68, 0.2);
    }

    .btn-outline.danger:hover {
        background: rgba(239, 68, 68, 0.1);
        border-color: rgba(239, 68, 68, 0.4);
    }

    .pending-requests {
        display: grid;
        gap: 15px;
    }

    .pending-card {
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);
        border-left: 4px solid #f59e0b;
        border: 1px solid rgba(16, 185, 129, 0.1);
        border-left: 4px solid #f59e0b;
        border-radius: 8px;
        padding: 20px;
        transition: all 0.3s ease;
    }

    .pending-card:hover {
        border-color: rgba(245, 158, 11, 0.3);
        box-shadow: 0 10px 30px rgba(245, 158, 11, 0.1);
    }

    .pending-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }

    .pending-header h4 {
        font-size: 14px;
        font-weight: 700;
        color: #e2e8f0;
        margin: 0;
    }

    .pending-date {
        font-size: 11px;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .pending-message {
        font-size: 12px;
        color: #cbd5e1;
        line-height: 1.5;
        margin: 0 0 12px 0;
        padding: 10px;
        background: rgba(245, 158, 11, 0.05);
        border-radius: 4px;
        border-left: 3px solid #f59e0b;
    }

    .team-brief {
        display: flex;
        gap: 15px;
        font-size: 12px;
        color: #94a3b8;
        margin-bottom: 15px;
    }

    .team-brief span {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .team-brief i {
        color: #10b981;
    }

    .pending-actions {
        display: flex;
        gap: 10px;
    }

    .btn-primary-small {
        flex: 1;
        padding: 10px 12px;
        background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);
        border: none;
        border-radius: 6px;
        color: white;
        font-weight: 700;
        font-size: 12px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .btn-primary-small:hover {
        background: linear-gradient(135deg, #0d9668 0%, #0284c7 100%);
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(16, 185, 129, 0.3);
    }

    .archived-teams {
        display: grid;
        gap: 15px;
    }

    .archived-card {
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.6) 0%, rgba(15, 23, 42, 0.7) 100%);
        border: 1px solid rgba(16, 185, 129, 0.05);
        border-radius: 8px;
        padding: 20px;
        opacity: 0.8;
    }

    .archived-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }

    .archived-header h3 {
        font-size: 15px;
        font-weight: 700;
        color: #cbd5e1;
        margin: 0;
    }

    .archived-badge {
        padding: 4px 8px;
        background: rgba(107, 114, 128, 0.2);
        border-radius: 4px;
        font-size: 10px;
        color: #9ca3af;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .archived-info {
        font-size: 12px;
        color: #94a3b8;
        margin: 0 0 10px 0;
    }

    .archive-reason {
        font-size: 12px;
        color: #94a3b8;
        line-height: 1.5;
        margin: 0 0 15px 0;
    }

    .archived-actions {
        display: flex;
        gap: 10px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .team-stats-row {
            grid-template-columns: repeat(2, 1fr);
        }

        .team-card-footer {
            flex-direction: column;
        }

        .pending-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .team-brief {
            flex-direction: column;
        }
    }
</style>

<!-- Create Team Modal -->
<div id="createTeamModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2 class="modal-title">Buat Tim Baru</h2>
            <button class="modal-close" onclick="closeCreateTeamModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="createTeamForm" class="modal-body">
            <div class="form-group">
                <label class="form-label">Nama Tim</label>
                <input type="text" class="form-control" placeholder="e.g., Tech Innovators" required>
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi Tim</label>
                <textarea class="form-control" placeholder="Ceritakan tentang tim Anda..." rows="4" required></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Tipe Proyek</label>
                <select class="form-control" required>
                    <option value="">Pilih Tipe Proyek</option>
                    <option value="web">Web Development</option>
                    <option value="mobile">Mobile Development</option>
                    <option value="data">Data Science</option>
                    <option value="design">UI/UX Design</option>
                    <option value="devops">DevOps</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Tech Stack</label>
                <input type="text" class="form-control" placeholder="e.g., React, Node.js, MongoDB">
            </div>

            <div class="form-group">
                <label class="form-label">Target Members</label>
                <input type="number" class="form-control" min="2" max="10" placeholder="Berapa anggota target?" required>
            </div>

            <div class="form-actions">
                <button type="button" class="btn-secondary" onclick="closeCreateTeamModal()">
                    Batal
                </button>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-check"></i> Buat Tim
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Member Management Menu -->
<div id="memberMenuDropdown" class="dropdown-menu" style="display: none;">
    <button onclick="viewMemberProfile()">
        <i class="fas fa-user"></i> View Profile
    </button>
    <button onclick="removeMember()">
        <i class="fas fa-trash"></i> Remove Member
    </button>
</div>

<script>
    // Switch Team Tab
    function switchTeamTab(tabName) {
        // Hide all tabs
        document.querySelectorAll('.team-tab-content').forEach(tab => {
            tab.classList.remove('active');
        });

        // Remove active from all buttons
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('active');
        });

        // Show selected tab
        document.getElementById(tabName + '-tab').classList.add('active');
        event.target.classList.add('active');
    }

    // Open Create Team Modal
    function openCreateTeamModal() {
        document.getElementById('createTeamModal').style.display = 'flex';
    }

    // Close Create Team Modal
    function closeCreateTeamModal() {
        document.getElementById('createTeamModal').style.display = 'none';
    }

    // Manage Member
    function manageMember(button) {
        const dropdown = document.getElementById('memberMenuDropdown');
        const rect = button.getBoundingClientRect();
        dropdown.style.top = (rect.bottom + 10) + 'px';
        dropdown.style.left = (rect.left - 150) + 'px';
        dropdown.style.display = 'block';
    }

    // View Member Profile
    function viewMemberProfile() {
        document.getElementById('memberMenuDropdown').style.display = 'none';
        toastr.info('View member profile');
    }

    // Remove Member
    function removeMember() {
        document.getElementById('memberMenuDropdown').style.display = 'none';
        if (confirm('Apakah Anda yakin ingin menghapus anggota ini?')) {
            toastr.success('Anggota telah dihapus dari tim');
        }
    }

    // Leave Team
    function leaveTeam(button) {
        if (confirm('Apakah Anda yakin ingin keluar dari tim ini?')) {
            toastr.warning('Anda telah keluar dari tim');
        }
    }

    // Accept Team Invite
    function acceptTeamInvite(button) {
        button.closest('.pending-card').style.animation = 'slideOut 0.3s ease-out forwards';
        setTimeout(() => {
            button.closest('.pending-card').remove();
            toastr.success('Anda telah bergabung dengan tim!');
        }, 300);
    }

    // Reject Team Invite
    function rejectTeamInvite(button) {
        button.closest('.pending-card').style.animation = 'slideOut 0.3s ease-out forwards';
        setTimeout(() => {
            button.closest('.pending-card').remove();
            toastr.warning('Undangan telah ditolak');
        }, 300);
    }

    // Cancel Invite
    function cancelInvite(button) {
        if (confirm('Batalkan permintaan bergabung?')) {
            button.closest('.pending-card').style.animation = 'slideOut 0.3s ease-out forwards';
            setTimeout(() => {
                button.closest('.pending-card').remove();
                toastr.warning('Permintaan telah dibatalkan');
            }, 300);
        }
    }

    // View Team Details
    function viewTeamDetails(button) {
        toastr.info('Membuka detail tim...');
    }

    // Edit Team
    function editTeam(button) {
        toastr.info('Edit tim');
    }

    // View Archived Team
    function viewArchivedTeam(button) {
        toastr.info('Membuka tim yang diarsipkan...');
    }

    // Open Chat
    function openChat(button) {
        toastr.info('Membuka chat tim...');
    }

    // Form submission
    document.getElementById('createTeamForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        closeCreateTeamModal();
        toastr.success('Tim baru telah dibuat!');
        this.reset();
    });

    // Close modal when clicking outside
    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                this.style.display = 'none';
            }
        });
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        const dropdown = document.getElementById('memberMenuDropdown');
        if (!e.target.closest('.btn-member-action')) {
            dropdown.style.display = 'none';
        }
    });

    // Animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideOut {
            from {
                opacity: 1;
                transform: translateX(0);
            }
            to {
                opacity: 0;
                transform: translateX(100%);
            }
        }
    `;
    document.head.appendChild(style);
</script>

<style>
    .dropdown-menu {
        position: fixed;
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.95) 0%, rgba(15, 23, 42, 0.98) 100%);
        border: 1px solid rgba(16, 185, 129, 0.2);
        border-radius: 8px;
        overflow: hidden;
        z-index: 1000;
        min-width: 150px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }

    .dropdown-menu button {
        display: flex;
        align-items: center;
        gap: 8px;
        width: 100%;
        padding: 12px 15px;
        background: transparent;
        border: none;
        color: #cbd5e1;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        text-align: left;
        transition: all 0.3s ease;
        border-bottom: 1px solid rgba(16, 185, 129, 0.05);
    }

    .dropdown-menu button:last-child {
        border-bottom: none;
    }

    .dropdown-menu button:hover {
        background: rgba(16, 185, 129, 0.1);
        color: #86efac;
    }

    .dropdown-menu button i {
        font-size: 12px;
    }
</style>