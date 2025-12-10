<?php
/**
 * SkillSync - Mahasiswa Profile
 * Halaman profil dan pengaturan mahasiswa
 */
require_once(__DIR__ . '/../templates/header.php');
?>

<div class="main-container">
    <?php require_once(__DIR__ . '/../templates/sidebar.php'); ?>

    <div class="main-wrapper">
        <!-- Page Header -->
        <div class="page-header">
            <div>
                <h1 class="page-title">Profil Saya</h1>
                <p class="page-subtitle">Kelola profil dan skill Anda</p>
            </div>
        </div>

        <!-- Profile Content -->
        <div class="profile-container">
            <!-- Profile Sidebar -->
            <div class="profile-sidebar">
                <!-- Avatar Section -->
                <div class="avatar-section">
                    <div class="avatar-container">
                        <img src="/assets/images/avatar-default.png" alt="Profile" id="profileAvatar" class="profile-avatar">
                        <button class="avatar-upload-btn" onclick="triggerAvatarUpload()">
                            <i class="fas fa-camera"></i>
                        </button>
                        <input type="file" id="avatarInput" hidden accept="image/*" onchange="handleAvatarUpload(event)">
                    </div>

                    <h2 class="profile-name" id="profileName">John Doe</h2>
                    <p class="profile-email" id="profileEmail">john.doe@email.com</p>

                    <div class="profile-badges">
                        <div class="badge">
                            <i class="fas fa-star"></i>
                            <span id="badgeLevel">Advanced</span>
                        </div>
                        <div class="badge">
                            <i class="fas fa-fire"></i>
                            <span id="streakDays">15</span> hari
                        </div>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="profile-nav">
                    <button class="profile-nav-item active" onclick="switchTab('overview')">
                        <i class="fas fa-user"></i>
                        <span>Overview</span>
                    </button>
                    <button class="profile-nav-item" onclick="switchTab('skills')">
                        <i class="fas fa-star"></i>
                        <span>Skills</span>
                    </button>
                    <button class="profile-nav-item" onclick="switchTab('experience')">
                        <i class="fas fa-briefcase"></i>
                        <span>Experience</span>
                    </button>
                    <button class="profile-nav-item" onclick="switchTab('settings')">
                        <i class="fas fa-cog"></i>
                        <span>Settings</span>
                    </button>
                </nav>

                <!-- Stats -->
                <div class="profile-stats">
                    <div class="stat">
                        <div class="stat-value" id="completedProjects">12</div>
                        <div class="stat-label">Proyek Selesai</div>
                    </div>
                    <div class="stat">
                        <div class="stat-value" id="avgRating">4.8</div>
                        <div class="stat-label">Rating</div>
                    </div>
                </div>
            </div>

            <!-- Profile Main Content -->
            <div class="profile-main">
                <!-- Overview Tab -->
                <div id="overview" class="profile-tab active">
                    <div class="section">
                        <h3 class="section-title">Informasi Dasar</h3>
                        
                        <form id="basicInfoForm" class="form-grid">
                            <div class="form-group">
                                <label class="form-label">Nama Depan</label>
                                <input type="text" class="form-control" id="firstName" name="first_name" value="John">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Nama Belakang</label>
                                <input type="text" class="form-control" id="lastName" name="last_name" value="Doe">
                            </div>

                            <div class="form-group full">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" value="john.doe@email.com">
                            </div>

                            <div class="form-group full">
                                <label class="form-label">Nomor Telepon</label>
                                <input type="tel" class="form-control" id="phone" name="phone" value="+62 812 3456 7890">
                            </div>

                            <div class="form-group full">
                                <label class="form-label">Bio</label>
                                <textarea class="form-control" id="bio" name="bio" rows="4" placeholder="Ceritakan tentang diri Anda...">Mahasiswa semester 5 yang passionate tentang web development dan UI/UX design.</textarea>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Universitas</label>
                                <input type="text" class="form-control" id="university" name="university" value="Universitas Indonesia">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Jurusan</label>
                                <input type="text" class="form-control" id="major" name="major" value="Teknik Informatika">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Tahun Angkatan</label>
                                <input type="number" class="form-control" id="year" name="year" value="2021">
                            </div>

                            <div class="form-group">
                                <label class="form-label">Lokasi</label>
                                <input type="text" class="form-control" id="location" name="location" value="Jakarta, Indonesia">
                            </div>

                            <div class="form-group full">
                                <button type="submit" class="btn-primary">
                                    <i class="fas fa-save"></i> Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Social Links -->
                    <div class="section">
                        <h3 class="section-title">Link Sosial Media</h3>

                        <div class="social-links-list">
                            <div class="social-link-item">
                                <div class="social-link-icon">
                                    <i class="fab fa-github"></i>
                                </div>
                                <div class="social-link-content">
                                    <input type="text" class="form-control" placeholder="GitHub profile URL" value="github.com/johndoe">
                                </div>
                                <button class="btn-icon" onclick="removeSocialLink(this)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>

                            <div class="social-link-item">
                                <div class="social-link-icon">
                                    <i class="fab fa-linkedin"></i>
                                </div>
                                <div class="social-link-content">
                                    <input type="text" class="form-control" placeholder="LinkedIn profile URL" value="linkedin.com/in/johndoe">
                                </div>
                                <button class="btn-icon" onclick="removeSocialLink(this)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>

                            <div class="social-link-item">
                                <div class="social-link-icon">
                                    <i class="fab fa-twitter"></i>
                                </div>
                                <div class="social-link-content">
                                    <input type="text" class="form-control" placeholder="Twitter profile URL" value="@johndoe">
                                </div>
                                <button class="btn-icon" onclick="removeSocialLink(this)">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>

                        <button class="btn-secondary" onclick="addSocialLink()">
                            <i class="fas fa-plus"></i> Tambah Link Sosial
                        </button>
                    </div>
                </div>

                <!-- Skills Tab -->
                <div id="skills" class="profile-tab">
                    <div class="section">
                        <div class="section-header">
                            <h3 class="section-title">Skill & Expertise</h3>
                            <button class="btn-secondary" onclick="openAddSkillModal()">
                                <i class="fas fa-plus"></i> Tambah Skill
                            </button>
                        </div>

                        <div class="skills-grid">
                            <div class="skill-card">
                                <div class="skill-header">
                                    <h4 class="skill-name">JavaScript</h4>
                                    <span class="skill-level-badge advanced">Advanced</span>
                                </div>
                                <p class="skill-description">Expert dalam JavaScript modern, ES6+, dan framework populer</p>
                                <div class="skill-bar">
                                    <div class="skill-progress" style="width: 90%;"></div>
                                </div>
                                <div class="skill-footer">
                                    <span class="skill-endorsements">
                                        <i class="fas fa-thumbs-up"></i> 45 endorsements
                                    </span>
                                    <button class="btn-icon" onclick="removeSkill(this)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="skill-card">
                                <div class="skill-header">
                                    <h4 class="skill-name">React</h4>
                                    <span class="skill-level-badge advanced">Advanced</span>
                                </div>
                                <p class="skill-description">Pengalaman membuat aplikasi kompleks dengan React dan Redux</p>
                                <div class="skill-bar">
                                    <div class="skill-progress" style="width: 85%;"></div>
                                </div>
                                <div class="skill-footer">
                                    <span class="skill-endorsements">
                                        <i class="fas fa-thumbs-up"></i> 38 endorsements
                                    </span>
                                    <button class="btn-icon" onclick="removeSkill(this)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="skill-card">
                                <div class="skill-header">
                                    <h4 class="skill-name">Node.js</h4>
                                    <span class="skill-level-badge intermediate">Intermediate</span>
                                </div>
                                <p class="skill-description">Membangun REST API dan server-side applications</p>
                                <div class="skill-bar">
                                    <div class="skill-progress" style="width: 70%;"></div>
                                </div>
                                <div class="skill-footer">
                                    <span class="skill-endorsements">
                                        <i class="fas fa-thumbs-up"></i> 28 endorsements
                                    </span>
                                    <button class="btn-icon" onclick="removeSkill(this)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="skill-card">
                                <div class="skill-header">
                                    <h4 class="skill-name">UI/UX Design</h4>
                                    <span class="skill-level-badge intermediate">Intermediate</span>
                                </div>
                                <p class="skill-description">Desain interface yang user-friendly dengan Figma</p>
                                <div class="skill-bar">
                                    <div class="skill-progress" style="width: 65%;"></div>
                                </div>
                                <div class="skill-footer">
                                    <span class="skill-endorsements">
                                        <i class="fas fa-thumbs-up"></i> 22 endorsements
                                    </span>
                                    <button class="btn-icon" onclick="removeSkill(this)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="skill-card">
                                <div class="skill-header">
                                    <h4 class="skill-name">Git & GitHub</h4>
                                    <span class="skill-level-badge intermediate">Intermediate</span>
                                </div>
                                <p class="skill-description">Version control dan kolaborasi menggunakan Git</p>
                                <div class="skill-bar">
                                    <div class="skill-progress" style="width: 75%;"></div>
                                </div>
                                <div class="skill-footer">
                                    <span class="skill-endorsements">
                                        <i class="fas fa-thumbs-up"></i> 31 endorsements
                                    </span>
                                    <button class="btn-icon" onclick="removeSkill(this)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="skill-card">
                                <div class="skill-header">
                                    <h4 class="skill-name">Python</h4>
                                    <span class="skill-level-badge beginner">Beginner</span>
                                </div>
                                <p class="skill-description">Dasar-dasar Python untuk data analysis</p>
                                <div class="skill-bar">
                                    <div class="skill-progress" style="width: 40%;"></div>
                                </div>
                                <div class="skill-footer">
                                    <span class="skill-endorsements">
                                        <i class="fas fa-thumbs-up"></i> 8 endorsements
                                    </span>
                                    <button class="btn-icon" onclick="removeSkill(this)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Experience Tab -->
                <div id="experience" class="profile-tab">
                    <div class="section">
                        <div class="section-header">
                            <h3 class="section-title">Pengalaman Kerja</h3>
                            <button class="btn-secondary" onclick="openAddExperienceModal()">
                                <i class="fas fa-plus"></i> Tambah Pengalaman
                            </button>
                        </div>

                        <div class="experience-list">
                            <div class="experience-item">
                                <div class="experience-header">
                                    <h4 class="experience-title">Junior Web Developer</h4>
                                    <span class="experience-type">Full Time</span>
                                </div>
                                <p class="experience-company">
                                    <i class="fas fa-building"></i>
                                    PT. Digital Innovation Indonesia
                                </p>
                                <p class="experience-period">
                                    <i class="fas fa-calendar"></i>
                                    Januari 2023 - Sekarang (6 bulan)
                                </p>
                                <p class="experience-description">
                                    Mengembangkan website e-commerce menggunakan React dan Node.js, implementasi fitur pembayaran, dan optimasi performa aplikasi.
                                </p>
                                <div class="experience-actions">
                                    <button class="btn-icon" onclick="editExperience(this)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn-icon" onclick="removeExperience(this)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="experience-item">
                                <div class="experience-header">
                                    <h4 class="experience-title">Internship - Frontend Developer</h4>
                                    <span class="experience-type">Internship</span>
                                </div>
                                <p class="experience-company">
                                    <i class="fas fa-building"></i>
                                    Startup XYZ
                                </p>
                                <p class="experience-period">
                                    <i class="fas fa-calendar"></i>
                                    Juli 2022 - Desember 2022 (4 bulan)
                                </p>
                                <p class="experience-description">
                                    Membuat komponen UI reusable, melakukan responsive design, dan kolaborasi dengan UI/UX team.
                                </p>
                                <div class="experience-actions">
                                    <button class="btn-icon" onclick="editExperience(this)">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn-icon" onclick="removeExperience(this)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Settings Tab -->
                <div id="settings" class="profile-tab">
                    <div class="section">
                        <h3 class="section-title">Pengaturan Akun</h3>

                        <div class="settings-form">
                            <div class="setting-group">
                                <div class="setting-header">
                                    <h4 class="setting-title">Ubah Password</h4>
                                    <p class="setting-description">Ganti password akun Anda secara berkala untuk keamanan</p>
                                </div>
                                <button class="btn-secondary" onclick="openChangePasswordModal()">
                                    Ubah Password
                                </button>
                            </div>

                            <div class="setting-group">
                                <div class="setting-header">
                                    <h4 class="setting-title">Two-Factor Authentication</h4>
                                    <p class="setting-description">Tambahkan lapisan keamanan tambahan ke akun Anda</p>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" id="twoFAToggle">
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>

                            <div class="setting-group">
                                <div class="setting-header">
                                    <h4 class="setting-title">Email Notifications</h4>
                                    <p class="setting-description">Terima notifikasi tentang aktivitas akun Anda</p>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" id="emailNotifToggle" checked>
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>

                            <div class="setting-group">
                                <div class="setting-header">
                                    <h4 class="setting-title">Privacy Mode</h4>
                                    <p class="setting-description">Jangan tampilkan profil Anda di pencarian publik</p>
                                </div>
                                <label class="toggle-switch">
                                    <input type="checkbox" id="privacyToggle">
                                    <span class="toggle-slider"></span>
                                </label>
                            </div>

                            <div class="setting-group danger">
                                <div class="setting-header">
                                    <h4 class="setting-title">Hapus Akun</h4>
                                    <p class="setting-description">Permanen menghapus akun dan semua data Anda</p>
                                </div>
                                <button class="btn-danger" onclick="openDeleteAccountModal()">
                                    Hapus Akun
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Styles -->
<style>
    .profile-container {
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 30px;
        margin-bottom: 30px;
    }

    .profile-sidebar {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }

    .avatar-section {
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);
        border: 1px solid rgba(16, 185, 129, 0.1);
        border-radius: 12px;
        padding: 25px;
        text-align: center;
    }

    .avatar-container {
        position: relative;
        width: 120px;
        height: 120px;
        margin: 0 auto 20px;
    }

    .profile-avatar {
        width: 100%;
        height: 100%;
        border-radius: 50%;
        border: 4px solid #10b981;
        object-fit: cover;
    }

    .avatar-upload-btn {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);
        border: none;
        border-radius: 50%;
        color: white;
        font-size: 16px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .avatar-upload-btn:hover {
        transform: scale(1.1);
        box-shadow: 0 5px 15px rgba(16, 185, 129, 0.3);
    }

    .profile-name {
        font-size: 20px;
        font-weight: 700;
        color: #e2e8f0;
        margin: 0 0 5px 0;
    }

    .profile-email {
        font-size: 13px;
        color: #94a3b8;
        margin: 0 0 15px 0;
    }

    .profile-badges {
        display: flex;
        gap: 10px;
        justify-content: center;
        margin-bottom: 20px;
    }

    .badge {
        display: flex;
        align-items: center;
        gap: 5px;
        padding: 6px 12px;
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.2);
        border-radius: 20px;
        font-size: 12px;
        color: #86efac;
        font-weight: 600;
    }

    .badge i {
        font-size: 14px;
    }

    .profile-nav {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .profile-nav-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        background: transparent;
        border: 1px solid rgba(16, 185, 129, 0.1);
        border-radius: 8px;
        color: #cbd5e1;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.3s ease;
        border-left: 3px solid transparent;
    }

    .profile-nav-item:hover {
        background: rgba(16, 185, 129, 0.05);
        border-color: rgba(16, 185, 129, 0.2);
    }

    .profile-nav-item.active {
        background: rgba(16, 185, 129, 0.1);
        border-color: rgba(16, 185, 129, 0.3);
        border-left-color: #10b981;
        color: #86efac;
    }

    .profile-nav-item i {
        font-size: 16px;
    }

    .profile-stats {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        padding: 15px;
        background: rgba(16, 185, 129, 0.05);
        border: 1px solid rgba(16, 185, 129, 0.1);
        border-radius: 8px;
    }

    .stat {
        text-align: center;
    }

    .stat-value {
        font-size: 22px;
        font-weight: 800;
        color: #86efac;
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 11px;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .profile-main {
        display: flex;
        flex-direction: column;
    }

    .profile-tab {
        display: none;
    }

    .profile-tab.active {
        display: block;
    }

    .section {
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);
        border: 1px solid rgba(16, 185, 129, 0.1);
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 25px;
    }

    .section-title {
        font-size: 18px;
        font-weight: 700;
        color: #e2e8f0;
        margin: 0 0 20px 0;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #cbd5e1;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .form-control {
        width: 100%;
        padding: 12px;
        background: rgba(15, 23, 42, 0.6);
        border: 1px solid rgba(16, 185, 129, 0.2);
        border-radius: 8px;
        color: #e2e8f0;
        font-size: 14px;
        transition: all 0.3s ease;
        font-family: inherit;
    }

    .form-control:focus {
        background: rgba(15, 23, 42, 0.8);
        border-color: #10b981;
        outline: none;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }

    .btn-primary {
        background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #0d9668 0%, #0284c7 100%);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
    }

    .btn-secondary {
        background: rgba(16, 185, 129, 0.1);
        color: #86efac;
        border: 1px solid rgba(16, 185, 129, 0.2);
        padding: 10px 16px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
    }

    .btn-secondary:hover {
        background: rgba(16, 185, 129, 0.2);
        border-color: rgba(16, 185, 129, 0.4);
    }

    .btn-icon {
        background: transparent;
        border: none;
        color: #94a3b8;
        cursor: pointer;
        font-size: 14px;
        padding: 6px 10px;
        transition: all 0.3s ease;
    }

    .btn-icon:hover {
        color: #10b981;
        transform: scale(1.1);
    }

    .btn-danger {
        background: rgba(239, 68, 68, 0.1);
        color: #fca5a5;
        border: 1px solid rgba(239, 68, 68, 0.2);
        padding: 10px 16px;
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-danger:hover {
        background: rgba(239, 68, 68, 0.2);
        border-color: rgba(239, 68, 68, 0.4);
    }

    .social-links-list {
        margin-bottom: 20px;
    }

    .social-link-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        background: rgba(15, 23, 42, 0.5);
        border: 1px solid rgba(16, 185, 129, 0.1);
        border-radius: 8px;
        margin-bottom: 10px;
    }

    .social-link-icon {
        width: 40px;
        height: 40px;
        background: rgba(16, 185, 129, 0.1);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: #10b981;
        flex-shrink: 0;
    }

    .social-link-content {
        flex: 1;
    }

    .social-link-content .form-control {
        margin: 0;
        padding: 8px 12px;
    }

    .skills-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
    }

    .skill-card {
        background: rgba(15, 23, 42, 0.5);
        border: 1px solid rgba(16, 185, 129, 0.1);
        border-radius: 10px;
        padding: 20px;
        transition: all 0.3s ease;
    }

    .skill-card:hover {
        border-color: rgba(16, 185, 129, 0.3);
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.1);
    }

    .skill-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 10px;
    }

    .skill-name {
        font-size: 14px;
        font-weight: 700;
        color: #e2e8f0;
        margin: 0;
    }

    .skill-level-badge {
        font-size: 11px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 20px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .skill-level-badge.advanced {
        background: rgba(16, 185, 129, 0.2);
        color: #86efac;
    }

    .skill-level-badge.intermediate {
        background: rgba(245, 158, 11, 0.2);
        color: #fcd34d;
    }

    .skill-level-badge.beginner {
        background: rgba(59, 130, 246, 0.2);
        color: #93c5fd;
    }

    .skill-description {
        font-size: 12px;
        color: #cbd5e1;
        margin: 0 0 12px 0;
        line-height: 1.4;
    }

    .skill-bar {
        height: 6px;
        background: rgba(16, 185, 129, 0.1);
        border-radius: 3px;
        overflow: hidden;
        margin-bottom: 12px;
    }

    .skill-progress {
        height: 100%;
        background: linear-gradient(90deg, #10b981 0%, #0ea5e9 100%);
        border-radius: 3px;
    }

    .skill-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 12px;
        border-top: 1px solid rgba(16, 185, 129, 0.05);
    }

    .skill-endorsements {
        font-size: 11px;
        color: #94a3b8;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .skill-endorsements i {
        color: #10b981;
        font-size: 10px;
    }

    .experience-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .experience-item {
        background: rgba(15, 23, 42, 0.5);
        border: 1px solid rgba(16, 185, 129, 0.1);
        border-left: 3px solid #10b981;
        border-radius: 10px;
        padding: 20px;
        transition: all 0.3s ease;
    }

    .experience-item:hover {
        border-left-color: #0ea5e9;
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.1);
    }

    .experience-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 10px;
    }

    .experience-title {
        font-size: 15px;
        font-weight: 700;
        color: #e2e8f0;
        margin: 0;
    }

    .experience-type {
        font-size: 11px;
        font-weight: 600;
        padding: 4px 10px;
        background: rgba(16, 185, 129, 0.1);
        border-radius: 20px;
        color: #86efac;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .experience-company {
        font-size: 13px;
        color: #94a3b8;
        margin: 8px 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .experience-company i {
        color: #10b981;
    }

    .experience-period {
        font-size: 13px;
        color: #64748b;
        margin: 5px 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .experience-period i {
        color: #10b981;
    }

    .experience-description {
        font-size: 13px;
        color: #cbd5e1;
        margin: 12px 0;
        line-height: 1.5;
    }

    .experience-actions {
        display: flex;
        gap: 8px;
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px solid rgba(16, 185, 129, 0.05);
    }

    .settings-form {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .setting-group {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px;
        background: rgba(15, 23, 42, 0.5);
        border: 1px solid rgba(16, 185, 129, 0.1);
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .setting-group:hover {
        border-color: rgba(16, 185, 129, 0.2);
    }

    .setting-group.danger {
        border-color: rgba(239, 68, 68, 0.1);
    }

    .setting-group.danger:hover {
        border-color: rgba(239, 68, 68, 0.2);
        background: rgba(239, 68, 68, 0.05);
    }

    .setting-header {
        flex: 1;
    }

    .setting-title {
        font-size: 14px;
        font-weight: 700;
        color: #e2e8f0;
        margin: 0 0 5px 0;
    }

    .setting-description {
        font-size: 12px;
        color: #94a3b8;
        margin: 0;
    }

    .toggle-switch {
        display: inline-flex;
        align-items: center;
        cursor: pointer;
        user-select: none;
    }

    .toggle-switch input {
        display: none;
    }

    .toggle-slider {
        width: 50px;
        height: 26px;
        background: rgba(16, 185, 129, 0.2);
        border: 1px solid rgba(16, 185, 129, 0.3);
        border-radius: 13px;
        position: relative;
        transition: all 0.3s ease;
    }

    .toggle-slider::before {
        content: '';
        position: absolute;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: white;
        top: 2px;
        left: 2px;
        transition: all 0.3s ease;
    }

    .toggle-switch input:checked + .toggle-slider {
        background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);
        border-color: #10b981;
    }

    .toggle-switch input:checked + .toggle-slider::before {
        left: 26px;
    }

    /* Responsive */
    @media (max-width: 1024px) {
        .profile-container {
            grid-template-columns: 250px 1fr;
            gap: 20px;
        }

        .skills-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .profile-container {
            grid-template-columns: 1fr;
        }

        .profile-nav {
            flex-direction: row;
            flex-wrap: wrap;
        }

        .profile-nav-item {
            flex: 1;
            min-width: 120px;
            justify-content: center;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .skills-grid {
            grid-template-columns: 1fr;
        }

        .setting-group {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }
    }
</style>

<!-- Scripts -->
<script>
    function switchTab(tabName) {
        // Hide all tabs
        document.querySelectorAll('.profile-tab').forEach(tab => {
            tab.classList.remove('active');
        });

        // Remove active class from nav items
        document.querySelectorAll('.profile-nav-item').forEach(item => {
            item.classList.remove('active');
        });

        // Show selected tab
        document.getElementById(tabName).classList.add('active');

        // Add active class to nav item
        event.target.closest('.profile-nav-item').classList.add('active');
    }

    function triggerAvatarUpload() {
        document.getElementById('avatarInput').click();
    }

    function handleAvatarUpload(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profileAvatar').src = e.target.result;
                toastr.success('Avatar updated successfully');
            };
            reader.readAsDataURL(file);
        }
    }

    function openAddSkillModal() {
        // Implementation for add skill modal
        alert('Add Skill Modal');
    }

    function removeSkill(button) {
        button.closest('.skill-card').remove();
        toastr.success('Skill removed');
    }

    function openAddExperienceModal() {
        alert('Add Experience Modal');
    }

    function editExperience(button) {
        alert('Edit Experience Modal');
    }

    function removeExperience(button) {
        button.closest('.experience-item').remove();
        toastr.success('Experience removed');
    }

    function addSocialLink() {
        alert('Add Social Link Modal');
    }

    function removeSocialLink(button) {
        button.closest('.social-link-item').remove();
        toastr.success('Social link removed');
    }

    function openChangePasswordModal() {
        alert('Change Password Modal');
    }

    function openDeleteAccountModal() {
        if (confirm('Apakah Anda yakin ingin menghapus akun? Tindakan ini tidak dapat dibatalkan.')) {
            alert('Delete Account Modal');
        }
    }

    // Form submission
    document.getElementById('basicInfoForm').addEventListener('submit', function(e) {
        e.preventDefault();
        // Submit form data
        toastr.success('Profile updated successfully');
    });
</script>