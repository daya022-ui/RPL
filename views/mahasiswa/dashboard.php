<?php  
/**  
 * SkillSync - Mahasiswa Dashboard  
 * Halaman utama dashboard mahasiswa  
 */  
require_once(__DIR__ . '/../templates/header.php'); ?>


<div class="main-container">  
    <!-- Sidebar -->  
    <?php require_once(__DIR__ . '/../templates/sidebar.php'); ?>  

    <!-- Main Content -->  
    <div class="main-wrapper">  
        <!-- Header Section -->  
        <div class="page-header" data-aos="fade-in">  
            <div class="header-content">  
                <div>  
                    <h1 class="page-title">Dashboard</h1>  
                    <p class="page-subtitle">Selamat datang kembali, <span id="userName">Mahasiswa</span>!</p>  
                </div>  
                <div class="header-actions">  
                    <button class="btn-header-action" onclick="refreshDashboard()" title="Refresh">  
                        <i class="fas fa-sync-alt"></i>  
                    </button>  
                    <button class="btn-header-action" onclick="toggleNotifications()" title="Notifications">  
                        <i class="fas fa-bell"></i>  
                        <span class="notification-badge" id="notificationBadge">3</span>  
                    </button>  
                </div>  
            </div>  

            <!-- Date & Time -->  
            <div class="header-datetime">  
                <i class="fas fa-calendar-alt"></i>  
                <span id="currentDate"></span>  
            </div>  
        </div>  

        <!-- Stats Grid -->  
        <div class="stats-grid" data-aos="fade-up">  
            <!-- Active Projects -->  
            <div class="stat-card">  
                <div class="stat-icon" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.2) 0%, rgba(14, 165, 233, 0.2) 100%);">  
                    <i class="fas fa-project-diagram" style="color: #10b981;"></i>  
                </div>  
                <div class="stat-value" id="activeProjects">3</div>  
                <div class="stat-label">Proyek Aktif</div>  
                <div class="stat-change positive">  
                    <i class="fas fa-arrow-up"></i> +1 minggu ini  
                </div>  
            </div>  

            <!-- Completed Tasks -->  
            <div class="stat-card">  
                <div class="stat-icon" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.2) 0%, rgba(14, 165, 233, 0.2) 100%);">  
                    <i class="fas fa-check-circle" style="color: #10b981;"></i>  
                </div>  
                <div class="stat-value" id="completedTasks">24</div>  
                <div class="stat-label">Tugas Selesai</div>  
                <div class="stat-change positive">  
                    <i class="fas fa-arrow-up"></i> +5 minggu ini  
                </div>  
            </div>  

            <!-- Team Members -->  
            <div class="stat-card">  
                <div class="stat-icon" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.2) 0%, rgba(14, 165, 233, 0.2) 100%);">  
                    <i class="fas fa-users" style="color: #10b981;"></i>  
                </div>  
                <div class="stat-value" id="teamMembers">5</div>  
                <div class="stat-label">Anggota Tim</div>  
                <div class="stat-change positive">  
                    <i class="fas fa-arrow-up"></i> +2 baru  
                </div>  
            </div>  

            <!-- Skill Points -->  
            <div class="stat-card">  
                <div class="stat-icon" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.2) 0%, rgba(14, 165, 233, 0.2) 100%);">  
                    <i class="fas fa-star" style="color: #10b981;"></i>  
                </div>  
                <div class="stat-value" id="skillPoints">850</div>  
                <div class="stat-label">Poin Skill</div>  
                <div class="stat-change positive">  
                    <i class="fas fa-arrow-up"></i> +120 bulan ini  
                </div>  
            </div>  
        </div>  

        <!-- Main Content Grid -->  
        <div class="content-grid">  
            <!-- Left Column -->  
            <div class="content-left">  
                <!-- Recent Projects -->  
                <section class="card-section" data-aos="fade-up">  
                    <div class="section-header">  
                        <h2 class="section-title">Proyek Terbaru</h2>  
                        <a href="/mahasiswa/projects" class="view-all-link">Lihat Semua</a>  
                    </div>  

                    <div class="projects-list" id="recentProjects">  
                        <!-- Project Item 1 -->  
                        <div class="project-card">  
                            <div class="project-header">  
                                <div>  
                                    <h3 class="project-title">E-Learning Platform</h3>  
                                    <p class="project-type">  
                                        <i class="fas fa-tag"></i>  
                                        Web Development  
                                    </p>  
                                </div>  
                                <span class="project-status active">In Progress</span>  
                            </div>  

                            <p class="project-description">  
                                Platform pembelajaran online dengan fitur interaktif, video streaming, dan quiz.  
                            </p>  

                            <div class="project-meta">  
                                <div class="project-meta-item">  
                                    <i class="fas fa-calendar"></i>  
                                    <span>14 Hari Tersisa</span>  
                                </div>  
                                <div class="project-meta-item">  
                                    <i class="fas fa-users"></i>  
                                    <span>4 Anggota</span>  
                                </div>  
                                <div class="project-meta-item">  
                                    <i class="fas fa-chart-pie"></i>  
                                    <span>65%</span>  
                                </div>  
                            </div>  

                            <div class="project-progress">  
                                <div class="progress-bar">  
                                    <div class="progress-fill" style="width: 65%;">  
                                        <span class="progress-text">65%</span>  
                                    </div>  
                                </div>  
                            </div>  

                            <div class="project-footer">  
                                <div class="team-avatars">  
                                    <img src="/assets/images/avatar-1.png" alt="Member" class="avatar-sm" title="John Doe">  
                                    <img src="/assets/images/avatar-2.png" alt="Member" class="avatar-sm" title="Jane Smith">  
                                    <img src="/assets/images/avatar-3.png" alt="Member" class="avatar-sm" title="Mike Johnson">  
                                    <div class="avatar-more">+1</div>  
                                </div>  
                                <a href="/mahasiswa/project-detail/1" class="btn-project-view">  
                                    Lihat Detail  
                                    <i class="fas fa-arrow-right"></i>  
                                </a>  
                            </div>  
                        </div>  

                        <!-- Project Item 2 -->  
                        <div class="project-card">  
                            <div class="project-header">  
                                <div>  
                                    <h3 class="project-title">Mobile Chat App</h3>  
                                    <p class="project-type">  
                                        <i class="fas fa-tag"></i>  
                                        Mobile Development  
                                    </p>  
                                </div>  
                                <span class="project-status active">In Progress</span>  
                            </div>  

                            <p class="project-description">  
                                Aplikasi chat real-time dengan enkripsi end-to-end untuk mobile.  
                            </p>  

                            <div class="project-meta">  
                                <div class="project-meta-item">  
                                    <i class="fas fa-calendar"></i>  
                                    <span>7 Hari Tersisa</span>  
                                </div>  
                                <div class="project-meta-item">  
                                    <i class="fas fa-users"></i>  
                                    <span>3 Anggota</span>  
                                </div>  
                                <div class="project-meta-item">  
                                    <i class="fas fa-chart-pie"></i>  
                                    <span>80%</span>  
                                </div>  
                            </div>  

                            <div class="project-progress">  
                                <div class="progress-bar">  
                                    <div class="progress-fill" style="width: 80%;">  
                                        <span class="progress-text">80%</span>  
                                    </div>  
                                </div>  
                            </div>  

                            <div class="project-footer">  
                                <div class="team-avatars">  
                                    <img src="/assets/images/avatar-1.png" alt="Member" class="avatar-sm" title="John Doe">  
                                    <img src="/assets/images/avatar-2.png" alt="Member" class="avatar-sm" title="Jane Smith">  
                                </div>  
                                <a href="/mahasiswa/project-detail/2" class="btn-project-view">  
                                    Lihat Detail  
                                    <i class="fas fa-arrow-right"></i>  
                                </a>  
                            </div>  
                        </div>  

                        <!-- Project Item 3 -->  
                        <div class="project-card">  
                            <div class="project-header">  
                                <div>  
                                    <h3 class="project-title">E-Commerce Platform</h3>  
                                    <p class="project-type">  
                                        <i class="fas fa-tag"></i>  
                                        Web Development  
                                    </p>  
                                </div>  
                                <span class="project-status pending">Planning</span>  
                            </div>  

                            <p class="project-description">  
                                Platform e-commerce lengkap dengan sistem pembayaran dan logistik.  
                            </p>  

                            <div class="project-meta">  
                                <div class="project-meta-item">  
                                    <i class="fas fa-calendar"></i>  
                                    <span>30 Hari Tersisa</span>  
                                </div>  
                                <div class="project-meta-item">  
                                    <i class="fas fa-users"></i>  
                                    <span>5 Anggota</span>  
                                </div>  
                                <div class="project-meta-item">  
                                    <i class="fas fa-chart-pie"></i>  
                                    <span>20%</span>  
                                </div>  
                            </div>  

                            <div class="project-progress">  
                                <div class="progress-bar">  
                                    <div class="progress-fill" style="width: 20%;">  
                                        <span class="progress-text">20%</span>  
                                    </div>  
                                </div>  
                            </div>  

                            <div class="project-footer">  
                                <div class="team-avatars">  
                                    <img src="/assets/images/avatar-1.png" alt="Member" class="avatar-sm" title="John Doe">  
                                    <img src="/assets/images/avatar-2.png" alt="Member" class="avatar-sm" title="Jane Smith">  
                                    <img src="/assets/images/avatar-3.png" alt="Member" class="avatar-sm" title="Mike Johnson">  
                                    <div class="avatar-more">+2</div>  
                                </div>  
                                <a href="/mahasiswa/project-detail/3" class="btn-project-view">  
                                    Lihat Detail  
                                    <i class="fas fa-arrow-right"></i>  
                                </a>  
                            </div>  
                        </div>  
                    </div>  
                </section>  

                <!-- Recent Tasks -->  
                <section class="card-section" data-aos="fade-up">  
                    <div class="section-header">  
                        <h2 class="section-title">Tugas Mendatang</h2>  
                        <a href="/mahasiswa/tasks" class="view-all-link">Lihat Semua</a>  
                    </div>  

                    <div class="tasks-list" id="upcomingTasks">  
                        <!-- Task 1 -->  
                        <div class="task-item">  
                            <input type="checkbox" class="task-checkbox">  
                            <div class="task-content">  
                                <div class="task-title">Finish API Documentation</div>  
                                <div class="task-meta">  
                                    <span class="task-meta-item">  
                                        <i class="fas fa-calendar"></i>  
                                        Due: 2 hari  
                                    </span>  
                                    <span class="task-meta-item">  
                                        <span class="task-priority high"></span>  
                                        High Priority  
                                    </span>  
                                    <span class="task-meta-item">  
                                        <i class="fas fa-project-diagram"></i>  
                                        E-Learning  
                                    </span>  
                                </div>  
                            </div>  
                            <div class="task-actions">  
                                <button class="task-action-btn" title="Edit">  
                                    <i class="fas fa-edit"></i>  
                                </button>  
                                <button class="task-action-btn" title="Delete">  
                                    <i class="fas fa-trash"></i>  
                                </button>  
                            </div>  
                        </div>  

                        <!-- Task 2 -->  
                        <div class="task-item">  
                            <input type="checkbox" class="task-checkbox">  
                            <div class="task-content">  
                                <div class="task-title">Frontend UI Implementation</div>  
                                <div class="task-meta">  
                                    <span class="task-meta-item">  
                                        <i class="fas fa-calendar"></i>  
                                        Due: 5 hari  
                                    </span>  
                                    <span class="task-meta-item">  
                                        <span class="task-priority medium"></span>  
                                        Medium Priority  
                                    </span>  
                                    <span class="task-meta-item">  
                                        <i class="fas fa-project-diagram"></i>  
                                        Chat App  
                                    </span>  
                                </div>  
                            </div>  
                            <div class="task-actions">  
                                <button class="task-action-btn" title="Edit">  
                                    <i class="fas fa-edit"></i>  
                                </button>  
                                <button class="task-action-btn" title="Delete">  
                                    <i class="fas fa-trash"></i>  
                                </button>  
                            </div>  
                        </div>  

                        <!-- Task 3 -->  
                        <div class="task-item">  
                            <input type="checkbox" class="task-checkbox">  
                            <div class="task-content">  
                                <div class="task-title">Database Schema Design</div>  
                                <div class="task-meta">  
                                    <span class="task-meta-item">  
                                        <i class="fas fa-calendar"></i>  
                                        Due: 7 hari  
                                    </span>  
                                    <span class="task-meta-item">  
                                        <span class="task-priority low"></span>  
                                        Low Priority  
                                    </span>  
                                    <span class="task-meta-item">  
                                        <i class="fas fa-project-diagram"></i>  
                                        E-Commerce  
                                    </span>  
                                </div>  
                            </div>  
                            <div class="task-actions">  
                                <button class="task-action-btn" title="Edit">  
                                    <i class="fas fa-edit"></i>  
                                </button>  
                                <button class="task-action-btn" title="Delete">  
                                    <i class="fas fa-trash"></i>  
                                </button>  
                            </div>  
                        </div>  
                    </div>  
                </section>  
            </div>  

            <!-- Right Column -->  
            <div class="content-right">  
                <!-- Quick Access -->  
                <section class="card-section" data-aos="fade-up">  
                    <h2 class="section-title">Akses Cepat</h2>  

                    <div class="quick-access-grid">  
                        <a href="/mahasiswa/team-matching" class="quick-access-item">  
                            <div class="quick-access-icon">  
                                <i class="fas fa-handshake"></i>  
                            </div>  
                            <div class="quick-access-content">  
                                <h3>Team Matching</h3>  
                                <p>Temukan tim yang tepat</p>  
                            </div>  
                            <i class="fas fa-arrow-right"></i>  
                        </a>  

                        <a href="/mahasiswa/profile" class="quick-access-item">  
                            <div class="quick-access-icon">  
                                <i class="fas fa-user-circle"></i>  
                            </div>  
                            <div class="quick-access-content">  
                                <h3>Profil Saya</h3>  
                                <p>Kelola profil & skill</p>  
                            </div>  
                            <i class="fas fa-arrow-right"></i>  
                        </a>  

                        <a href="/mahasiswa/chat" class="quick-access-item">  
                            <div class="quick-access-icon">  
                                <i class="fas fa-comments"></i>  
                            </div>  
                            <div class="quick-access-content">  
                                <h3>Chat</h3>  
                                <p>Pesan tim Anda</p>  
                            </div>  
                            <i class="fas fa-arrow-right"></i>  
                        </a>  

                        <a href="/mahasiswa/evaluation" class="quick-access-item">  
                            <div class="quick-access-icon">  
                                <i class="fas fa-star"></i>  
                            </div>  
                            <div class="quick-access-content">  
                                <h3>Evaluasi</h3>  
                                <p>Lihat penilaian Anda</p>  
                            </div>  
                            <i class="fas fa-arrow-right"></i>  
                        </a>  
                    </div>  
                </section>  

                <!-- Skills Overview -->  
                <section class="card-section" data-aos="fade-up">  
                    <div class="section-header">  
                        <h2 class="section-title">Skill Anda</h2>  
                        <a href="/mahasiswa/profile#skills" class="view-all-link">Edit</a>  
                    </div>  

                    <div class="skills-list">  
                        <div class="skill-item">  
                            <div class="skill-header">  
                                <span class="skill-name">JavaScript</span>  
                                <span class="skill-level">Advanced</span>  
                            </div>  
                            <div class="skill-bar">  
                                <div class="skill-progress" style="width: 85%;"></div>  
                            </div>  
                        </div>  

                        <div class="skill-item">  
                            <div class="skill-header">  
                                <span class="skill-name">React</span>  
                                <span class="skill-level">Advanced</span>  
                            </div>  
                            <div class="skill-bar">  
                                <div class="skill-progress" style="width: 80%;"></div>  
                            </div>  
                        </div>  

                        <div class="skill-item">  
                            <div class="skill-header">  
                                <span class="skill-name">Node.js</span>  
                                <span class="skill-level">Intermediate</span>  
                            </div>  
                            <div class="skill-bar">  
                                <div class="skill-progress" style="width: 70%;"></div>  
                            </div>  
                        </div>  

                        <div class="skill-item">  
                            <div class="skill-header">  
                                <span class="skill-name">Python</span>  
                                <span class="skill-level">Beginner</span>  
                            </div>  
                            <div class="skill-bar">  
                                <div class="skill-progress" style="width: 45%;"></div>  
                            </div>  
                        </div>  

                        <div class="skill-item">  
                            <div class="skill-header">  
                                <span class="skill-name">UI/UX Design</span>  
                                <span class="skill-level">Intermediate</span>  
                            </div>  
                            <div class="skill-bar">  
                                <div class="skill-progress" style="width: 65%;"></div>  
                            </div>  
                        </div>  
                    </div>  
                </section>  

                <!-- Upcoming Events -->  
                <section class="card-section" data-aos="fade-up">  
                    <div class="section-header">  
                        <h2 class="section-title">Acara Mendatang</h2>  
                    </div>  

                    <div class="events-list">  
                        <div class="event-item">  
                            <div class="event-date">  
                                <span class="event-day">28</span>  
                                <span class="event-month">Des</span>  
                            </div>  
                            <div class="event-content">  
                                <h4 class="event-title">Project Review Meeting</h4>  
                                <p class="event-time">  
                                    <i class="fas fa-clock"></i>  
                                    14:00 - 15:30  
                                </p>  
                            </div>  
                        </div>  

                        <div class="event-item">  
                            <div class="event-date">  
                                <span class="event-day">30</span>  
                                <span class="event-month">Des</span>  
                            </div>  
                            <div class="event-content">  
                                <h4 class="event-title">Team Brainstorming Session</h4>  
                                <p class="event-time">  
                                    <i class="fas fa-clock"></i>  
                                    10:00 - 11:00  
                                </p>  
                            </div>  
                        </div>  

                        <div class="event-item">  
                            <div class="event-date">  
                                <span class="event-day">02</span>  
                                <span class="event-month">Jan</span>  
                            </div>  
                            <div class="event-content">  
                                <h4 class="event-title">Final Submission Deadline</h4>  
                                <p class="event-time">  
                                    <i class="fas fa-clock"></i>  
                                    23:59  
                                </p>  
                            </div>  
                        </div>  
                    </div>  
                </section>  
            </div>  
        </div>  
    </div>  
</div>  

<!-- Styles -->  
<style>  
    :root {  
        --primary-dark: #0f172a;  
        --primary-light: #1e293b;  
        --secondary: #1e40af;  
        --accent: #0ea5e9;  
        --success: #10b981;  
        --success-light: #34d399;  
        --warning: #f59e0b;  
        --danger: #ef4444;  
    }  

    .page-header {  
        display: flex;  
        justify-content: space-between;  
        align-items: flex-start;  
        margin-bottom: 30px;  
        padding: 20px;  
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.05) 0%, rgba(14, 165, 233, 0.05) 100%);  
        border-radius: 12px;  
        border: 1px solid rgba(16, 185, 129, 0.1);  
    }  

    .header-content {  
        display: flex;  
        justify-content: space-between;  
        align-items: center;  
        width: 100%;  
        gap: 20px;  
    }  

    .page-title {  
        font-size: 32px;  
        font-weight: 800;  
        color: #e2e8f0;  
        margin: 0;  
        background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);  
        -webkit-background-clip: text;  
        -webkit-text-fill-color: transparent;  
        background-clip: text;  
    }  

    .page-subtitle {  
        font-size: 14px;  
        color: #94a3b8;  
        margin: 5px 0 0 0;  
    }  

    .page-subtitle span {  
        color: #10b981;  
        font-weight: 600;  
    }  

    .header-actions {  
        display: flex;  
        gap: 12px;  
    }  

    .btn-header-action {  
        width: 40px;  
        height: 40px;  
        background: rgba(16, 185, 129, 0.1);  
        border: 1px solid rgba(16, 185, 129, 0.2);  
        border-radius: 8px;  
        color: #10b981;  
        cursor: pointer;  
        font-size: 16px;  
        transition: all 0.3s ease;  
        position: relative;  
    }  

    .btn-header-action:hover {  
        background: rgba(16, 185, 129, 0.2);  
        border-color: rgba(16, 185, 129, 0.4);  
        transform: translateY(-2px);  
    }  

    .notification-badge {  
        position: absolute;  
        top: -8px;  
        right: -8px;  
        background: #ef4444;  
        color: white;  
        font-size: 10px;  
        font-weight: 700;  
        padding: 2px 6px;  
        border-radius: 10px;  
        min-width: 20px;  
        text-align: center;  
    }  

    .header-datetime {  
        font-size: 13px;  
        color: #64748b;  
        margin-top: 10px;  
    }  

    .header-datetime i {  
        margin-right: 6px;  
        color: #10b981;  
    }  

    .stats-grid {  
        display: grid;  
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));  
        gap: 20px;  
        margin-bottom: 30px;  
    }  

    .stat-card {  
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);  
        border: 1px solid rgba(16, 185, 129, 0.2);  
        border-radius: 12px;  
        padding: 25px;  
        position: relative;  
        overflow: hidden;  
        transition: all 0.3s ease;  
    }  

    .stat-card::before {  
        content: '';  
        position: absolute;  
        top: -50%;  
        right: -50%;  
        width: 300px;  
        height: 300px;  
        border-radius: 50%;  
        background: radial-gradient(circle, rgba(16, 185, 129, 0.1) 0%, transparent 70%);  
        transition: all 0.3s ease;  
    }  

    .stat-card:hover {  
        border-color: rgba(16, 185, 129, 0.4);  
        box-shadow: 0 15px 40px rgba(16, 185, 129, 0.15);  
        transform: translateY(-5px);  
    }  

    .stat-card:hover::before {  
        top: -30%;  
        right: -30%;  
    }  

    .stat-icon {  
        width: 60px;  
        height: 60px;  
        border-radius: 12px;  
        display: flex;  
        align-items: center;  
        justify-content: center;  
        font-size: 28px;  
        margin-bottom: 15px;  
    }  

    .stat-value {  
        font-size: 32px;  
        font-weight: 800;  
        color: #e2e8f0;  
        margin-bottom: 5px;  
    }  

    .stat-label {  
        font-size: 13px;  
        color: #94a3b8;  
        font-weight: 500;  
        text-transform: uppercase;  
        letter-spacing: 0.5px;  
        margin-bottom: 10px;  
    }  

    .stat-change {  
        font-size: 12px;  
        display: inline-flex;  
        align-items: center;  
        gap: 4px;  
        padding-top: 10px;  
        border-top: 1px solid rgba(16, 185, 129, 0.1);  
    }  

    .stat-change.positive {  
        color: #86efac;  
    }  

    .stat-change.negative {  
        color: #fca5a5;  
    }  

    .stat-change i {  
        font-size: 10px;  
    }  

    .content-grid {  
        display: grid;  
        grid-template-columns: 1fr 350px;  
        gap: 25px;  
        margin-bottom: 30px;  
    }  

    .card-section {  
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);  
        border: 1px solid rgba(16, 185, 129, 0.1);  
        border-radius: 12px;  
        padding: 25px;  
        margin-bottom: 25px;  
        transition: all 0.3s ease;  
    }  

    .card-section:hover {  
        border-color: rgba(16, 185, 129, 0.2);  
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);  
    }  

    .section-header {  
        display: flex;  
        justify-content: space-between;  
        align-items: center;  
        margin-bottom: 20px;  
    }  

    .section-title {  
        font-size: 18px;  
        font-weight: 700;  
        color: #e2e8f0;  
        margin: 0;  
    }  

    .view-all-link {  
        color: #10b981;  
        text-decoration: none;  
        font-weight: 600;  
        font-size: 13px;  
        transition: all 0.3s ease;  
    }  

    .view-all-link:hover {  
        color: #0ea5e9;  
        text-decoration: underline;  
    }  

    .project-card {  
        background: rgba(15, 23, 42, 0.5);  
        border: 1px solid rgba(16, 185, 129, 0.1);  
        border-radius: 10px;  
        padding: 20px;  
        margin-bottom: 15px;  
        transition: all 0.3s ease;  
    }  

    .project-card:hover {  
        border-color: rgba(16, 185, 129, 0.3);  
        background: rgba(15, 23, 42, 0.1);
                box-shadow: 0 8px 20px rgba(16, 185, 129, 0.1);
        transform: translateX(5px);
    }

    .project-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 12px;
    }

    .project-title {
        font-size: 16px;
        font-weight: 700;
        color: #e2e8f0;
        margin: 0 0 5px 0;
    }

    .project-type {
        font-size: 12px;
        color: #64748b;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .project-type i {
        color: #10b981;
    }

    .project-status {
        font-size: 11px;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 20px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .project-status.active {
        background: rgba(16, 185, 129, 0.2);
        color: #86efac;
    }

    .project-status.pending {
        background: rgba(245, 158, 11, 0.2);
        color: #fcd34d;
    }

    .project-status.completed {
        background: rgba(59, 130, 246, 0.2);
        color: #93c5fd;
    }

    .project-description {
        font-size: 13px;
        color: #cbd5e1;
        margin-bottom: 15px;
        line-height: 1.5;
    }

    .project-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid rgba(16, 185, 129, 0.05);
    }

    .project-meta-item {
        font-size: 12px;
        color: #94a3b8;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .project-meta-item i {
        color: #10b981;
    }

    .project-progress {
        margin-bottom: 15px;
    }

    .progress-bar {
        height: 6px;
        background: rgba(16, 185, 129, 0.1);
        border-radius: 3px;
        overflow: hidden;
        position: relative;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #10b981 0%, #0ea5e9 100%);
        border-radius: 3px;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        padding-right: 8px;
        transition: width 0.3s ease;
    }

    .progress-text {
        font-size: 10px;
        color: white;
        font-weight: 600;
    }

    .project-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
    }

    .team-avatars {
        display: flex;
        align-items: center;
        gap: -8px;
    }

    .avatar-sm {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        border: 2px solid rgba(15, 23, 42, 0.8);
        margin-left: -8px;
        transition: all 0.3s ease;
    }

    .avatar-sm:first-child {
        margin-left: 0;
    }

    .avatar-sm:hover {
        transform: translateY(-3px);
        z-index: 10;
    }

    .avatar-more {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.3) 0%, rgba(14, 165, 233, 0.3) 100%);
        border: 2px solid rgba(16, 185, 129, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 700;
        color: #10b981;
        margin-left: -8px;
    }

    .btn-project-view {
        background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);
        color: white;
        text-decoration: none;
        font-weight: 600;
        font-size: 12px;
        padding: 8px 16px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .btn-project-view:hover {
        background: linear-gradient(135deg, #0d9668 0%, #0284c7 100%);
        transform: translateX(3px);
    }

    .tasks-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .task-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 12px;
        background: rgba(15, 23, 42, 0.5);
        border: 1px solid rgba(16, 185, 129, 0.1);
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .task-item:hover {
        background: rgba(15, 23, 42, 0.8);
        border-color: rgba(16, 185, 129, 0.2);
    }

    .task-checkbox {
        width: 18px;
        height: 18px;
        margin-top: 3px;
        cursor: pointer;
        accent-color: #10b981;
        flex-shrink: 0;
    }

    .task-content {
        flex: 1;
        min-width: 0;
    }

    .task-title {
        font-size: 14px;
        font-weight: 600;
        color: #e2e8f0;
        margin-bottom: 6px;
    }

    .task-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .task-meta-item {
        font-size: 12px;
        color: #94a3b8;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .task-meta-item i {
        color: #10b981;
    }

    .task-priority {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
    }

    .task-priority.high {
        background: #ef4444;
    }

    .task-priority.medium {
        background: #f59e0b;
    }

    .task-priority.low {
        background: #10b981;
    }

    .task-actions {
        display: flex;
        gap: 8px;
        opacity: 0;
        transition: opacity 0.3s ease;
    }

    .task-item:hover .task-actions {
        opacity: 1;
    }

    .task-action-btn {
        background: transparent;
        border: none;
        color: #94a3b8;
        cursor: pointer;
        font-size: 14px;
        transition: all 0.3s ease;
        padding: 4px 8px;
    }

    .task-action-btn:hover {
        color: #10b981;
        transform: scale(1.1);
    }

    .quick-access-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 10px;
    }

    .quick-access-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        background: rgba(16, 185, 129, 0.05);
        border: 1px solid rgba(16, 185, 129, 0.1);
        border-radius: 8px;
        text-decoration: none;
        color: inherit;
        transition: all 0.3s ease;
    }

    .quick-access-item:hover {
        background: rgba(16, 185, 129, 0.1);
        border-color: rgba(16, 185, 129, 0.3);
        transform: translateX(5px);
    }

    .quick-access-icon {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.2) 0%, rgba(14, 165, 233, 0.2) 100%);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: #10b981;
        flex-shrink: 0;
    }

    .quick-access-content {
        flex: 1;
    }

    .quick-access-item h3 {
        font-size: 13px;
        font-weight: 700;
        color: #e2e8f0;
        margin: 0 0 2px 0;
    }

    .quick-access-item p {
        font-size: 12px;
        color: #94a3b8;
        margin: 0;
    }

    .quick-access-item i:last-child {
        color: #64748b;
        font-size: 14px;
    }

    .quick-access-item:hover i:last-child {
        color: #10b981;
    }

    .skills-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .skill-item {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .skill-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .skill-name {
        font-size: 13px;
        font-weight: 600;
        color: #e2e8f0;
    }

    .skill-level {
        font-size: 11px;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .skill-bar {
        height: 6px;
        background: rgba(16, 185, 129, 0.1);
        border-radius: 3px;
        overflow: hidden;
    }

    .skill-progress {
        height: 100%;
        background: linear-gradient(90deg, #10b981 0%, #0ea5e9 100%);
        border-radius: 3px;
        transition: width 0.3s ease;
    }

    .events-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .event-item {
        display: flex;
        gap: 12px;
        padding: 12px;
        background: rgba(15, 23, 42, 0.5);
        border-left: 3px solid #10b981;
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .event-item:hover {
        background: rgba(15, 23, 42, 0.8);
        border-left-color: #0ea5e9;
        transform: translateX(3px);
    }

    .event-date {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-width: 50px;
        padding: 8px;
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.2) 0%, rgba(14, 165, 233, 0.2) 100%);
        border-radius: 6px;
        flex-shrink: 0;
    }

    .event-day {
        font-size: 16px;
        font-weight: 700;
        color: #10b981;
    }

    .event-month {
        font-size: 11px;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .event-content {
        flex: 1;
    }

    .event-title {
        font-size: 13px;
        font-weight: 600;
        color: #e2e8f0;
        margin: 0 0 5px 0;
    }

    .event-time {
        font-size: 12px;
        color: #94a3b8;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .event-time i {
        color: #10b981;
        font-size: 10px;
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .content-grid {
            grid-template-columns: 1fr;
        }

        .content-right {
            order: -1;
        }
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            gap: 15px;
        }

        .header-content {
            flex-direction: column;
            align-items: flex-start;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .project-card {
            padding: 15px;
        }

        .project-header {
            flex-direction: column;
            gap: 10px;
        }

        .project-footer {
            flex-direction: column;
            align-items: flex-start;
        }

        .section-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
    }

    /* Animations */
    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    [data-aos="fade-up"] {
        animation: slideInUp 0.6s ease-out;
    }

    [data-aos="fade-in"] {
        animation: fadeIn 0.6s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
</style>

<!-- Scripts -->
<script>
    // Update current date
    function updateDateTime() {
        const now = new Date();
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        const dateString = now.toLocaleDateString('id-ID', options);
        document.getElementById('currentDate').textContent = dateString;
    }

    // Refresh dashboard
    function refreshDashboard() {
        const btn = event.target.closest('button');
        btn.style.animation = 'spin 1s linear';
        setTimeout(() => {
            btn.style.animation = 'none';
        }, 1000);
    }

    // Toggle notifications
    function toggleNotifications() {
        // Will be implemented with notification system
        console.log('Notifications toggled');
    }

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        updateDateTime();
        setInterval(updateDateTime, 60000);
        
        // Load user data
        loadUserData();
    });

    function loadUserData() {
        const user = JSON.parse(localStorage.getItem('currentUser') || '{}');
        document.getElementById('userName').textContent = user.first_name || 'Mahasiswa';
    }

    // Sync animation for refresh button
    const style = document.createElement('style');
    style.textContent = `
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    `;
    document.head.appendChild(style);
</script>