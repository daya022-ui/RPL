<?php  
/**  
 * SkillSync - Individual Team Matching  
 * Halaman untuk mencari individual developers  
 */  
require_once(__DIR__ . '/../templates/header.php'); ?> 
?>  

<div class="main-container">  
    <?php require_once(__DIR__ . '/../templates/sidebar.php'); ?>   

    <div class="main-wrapper">  
        <!-- Page Header -->  
        <div class="page-header">  
            <div>  
                <h1 class="page-title">Cari Developer</h1>  
                <p class="page-subtitle">Temukan developer yang tepat untuk tim Anda</p>  
            </div>  
        </div>  

        <!-- Individual Developer Cards -->  
        <div class="developers-grid" id="developersGrid">  
            <!-- Developer Card 1 -->  
            <div class="developer-card" data-match="92">  
                <div class="dev-card-header">  
                    <img src="/assets/images/avatar-1.png" alt="John Doe" class="dev-avatar">  
                    <div class="dev-header-info">  
                        <h3 class="dev-name">John Doe</h3>  
                        <p class="dev-title">Full Stack Developer</p>  
                        <div class="dev-badge-group">  
                            <span class="dev-badge available">Available</span>  
                            <span class="dev-badge verified">  
                                <i class="fas fa-check-circle"></i> Verified  
                            </span>  
                        </div>  
                    </div>  
                    <div class="match-badge" data-score="92">92%</div>  
                </div>  

                <p class="dev-bio">  
                    Passionate full-stack developer dengan 3 tahun pengalaman dalam JavaScript, React, Node.js, dan database design. Suka bekerja dalam tim dan selalu belajar teknologi baru.  
                </p>  

                <!-- Developer Stats -->  
                <div class="dev-stats">  
                    <div class="stat">  
                        <span class="stat-value">8</span>  
                        <span class="stat-label">Proyek</span>  
                    </div>  
                    <div class="stat">  
                        <span class="stat-value">4.9</span>  
                        <span class="stat-label">Rating</span>  
                    </div>  
                    <div class="stat">  
                        <span class="stat-value">100%</span>  
                        <span class="stat-label">Completion</span>  
                    </div>  
                    <div class="stat">  
                        <span class="stat-value">12</span>  
                        <span class="stat-label">Endorse</span>  
                    </div>  
                </div>  

                <!-- Skills -->  
                <div class="dev-skills-section">  
                    <h4 class="section-title">Top Skills</h4>  
                    <div class="dev-skills-list">  
                        <div class="dev-skill">  
                            <div class="skill-info">  
                                <span class="skill-name">JavaScript</span>  
                                <span class="skill-level">Expert</span>  
                            </div>  
                            <span class="endorse-count">  
                                <i class="fas fa-thumbs-up"></i> 45  
                            </span>  
                        </div>  

                        <div class="dev-skill">  
                            <div class="skill-info">  
                                <span class="skill-name">React</span>  
                                <span class="skill-level">Advanced</span>  
                            </div>  
                            <span class="endorse-count">  
                                <i class="fas fa-thumbs-up"></i> 38  
                            </span>  
                        </div>  

                        <div class="dev-skill">  
                            <div class="skill-info">  
                                <span class="skill-name">Node.js</span>  
                                <span class="skill-level">Advanced</span>  
                            </div>  
                            <span class="endorse-count">  
                                <i class="fas fa-thumbs-up"></i> 32  
                            </span>  
                        </div>  

                        <div class="dev-skill">  
                            <div class="skill-info">  
                                <span class="skill-name">MongoDB</span>  
                                <span class="skill-level">Intermediate</span>  
                            </div>  
                            <span class="endorse-count">  
                                <i class="fas fa-thumbs-up"></i> 28  
                            </span>  
                        </div>  

                        <div class="dev-skill">  
                            <div class="skill-info">  
                                <span class="skill-name">TypeScript</span>  
                                <span class="skill-level">Intermediate</span>  
                            </div>  
                            <span class="endorse-count">  
                                <i class="fas fa-thumbs-up"></i> 24  
                            </span>  
                        </div>  
                    </div>  
                </div>  

                <!-- Recent Reviews -->  
                <div class="dev-reviews-section">  
                    <h4 class="section-title">Recent Reviews</h4>  
                    <div class="reviews-list">  
                        <div class="review-item">  
                            <div class="review-header">  
                                <img src="/assets/images/avatar-2.png" alt="Reviewer" class="reviewer-avatar">  
                                <div class="review-info">  
                                    <h5 class="reviewer-name">Sarah Johnson</h5>  
                                    <div class="review-rating">  
                                        <i class="fas fa-star"></i>  
                                        <i class="fas fa-star"></i>  
                                        <i class="fas fa-star"></i>  
                                        <i class="fas fa-star"></i>  
                                        <i class="fas fa-star"></i>  
                                    </div>  
                                </div>  
                            </div>  
                            <p class="review-text">  
                                "John adalah developer yang sangat profesional dan responsif. Dia berhasil menyelesaikan project dengan tepat waktu dan hasil yang memuaskan."  
                            </p>  
                        </div>  
                    </div>  
                </div>  

                <!-- Action Buttons -->  
                <div class="dev-card-actions">  
                    <button class="btn-outline" onclick="viewDevProfile(this)">  
                        <i class="fas fa-eye"></i> View Profile  
                    </button>  
                    <button class="btn-primary-small" onclick="sendInvite(this)">  
                        <i class="fas fa-envelope"></i> Kirim Undangan  
                    </button>  
                </div>  
            </div>  

            <!-- Developer Card 2 -->  
            <div class="developer-card" data-match="88">  
                <div class="dev-card-header">  
                    <img src="/assets/images/avatar-4.png" alt="Alex Kumar" class="dev-avatar">  
                    <div class="dev-header-info">  
                        <h3 class="dev-name">Alex Kumar</h3>  
                        <p class="dev-title">iOS Developer</p>  
                        <div class="dev-badge-group">  
                            <span class="dev-badge available">Available</span>  
                            <span class="dev-badge verified">  
                                <i class="fas fa-check-circle"></i> Verified  
                            </span>  
                        </div>  
                    </div>  
                    <div class="match-badge" data-score="88">88%</div>  
                </div>  

                <p class="dev-bio">  
                    Experienced iOS developer dengan 4 tahun pengalaman dalam Swift, Objective-C, dan mobile UI/UX. Telah mengembangkan 12+ aplikasi yang tersedia di App Store.  
                </p>  

                <!-- Developer Stats -->  
                <div class="dev-stats">  
                    <div class="stat">  
                        <span class="stat-value">12</span>  
                        <span class="stat-label">Proyek</span>  
                    </div>  
                    <div class="stat">  
                        <span class="stat-value">4.8</span>  
                        <span class="stat-label">Rating</span>  
                    </div>  
                    <div class="stat">  
                        <span class="stat-value">95%</span>  
                        <span class="stat-label">Completion</span>  
                    </div>  
                    <div class="stat">  
                        <span class="stat-value">18</span>  
                        <span class="stat-label">Endorse</span>  
                    </div>  
                </div>  

                <!-- Skills -->  
                <div class="dev-skills-section">  
                    <h4 class="section-title">Top Skills</h4>  
                    <div class="dev-skills-list">  
                        <div class="dev-skill">  
                            <div class="skill-info">  
                                <span class="skill-name">Swift</span>  
                                <span class="skill-level">Expert</span>  
                            </div>  
                            <span class="endorse-count">  
                                <i class="fas fa-thumbs-up"></i> 52  
                            </span>  
                        </div>  

                        <div class="dev-skill">  
                            <div class="skill-info">  
                                <span class="skill-name">iOS Development</span>  
                                <span class="skill-level">Expert</span>  
                            </div>  
                            <span class="endorse-count">  
                                <i class="fas fa-thumbs-up"></i> 48  
                            </span>  
                        </div>  

                        <div class="dev-skill">  
                            <div class="skill-info">  
                                <span class="skill-name">UIKit</span>  
                                <span class="skill-level">Advanced</span>  
                            </div>  
                            <span class="endorse-count">  
                                <i class="fas fa-thumbs-up"></i> 35  
                            </span>  
                        </div>  
                    </div>  
                </div>  

                <!-- Action Buttons -->  
                <div class="dev-card-actions">  
                    <button class="btn-outline" onclick="viewDevProfile(this)">  
                        <i class="fas fa-eye"></i> View Profile  
                    </button>  
                    <button class="btn-primary-small" onclick="sendInvite(this)">  
                        <i class="fas fa-envelope"></i> Kirim Undangan  
                    </button>  
                </div>  
            </div>  

            <!-- Developer Card 3 -->  
            <div class="developer-card" data-match="85">  
                <div class="dev-card-header">  
                    <img src="/assets/images/avatar-6.png" alt="Dr. Priya Patel" class="dev-avatar">  
                    <div class="dev-header-info">  
                        <h3 class="dev-name">Dr. Priya Patel</h3>  
                        <p class="dev-title">ML Engineer / Data Scientist</p>  
                        <div class="dev-badge-group">  
                            <span class="dev-badge unavailable">Not Available</span>  
                            <span class="dev-badge verified">  
                                <i class="fas fa-check-circle"></i> Verified  
                            </span>  
                        </div>  
                    </div>  
                    <div class="match-badge" data-score="85">85%</div>  
                </div>  

                <p class="dev-bio">  
                    Ph.D. in Computer Science dengan spesialisasi di Machine Learning dan Deep Learning. Pengalaman di industri finance dan healthcare dalam membangun predictive models.  
                </p>  

                <!-- Developer Stats -->  
                <div class="dev-stats">  
                    <div class="stat">  
                        <span class="stat-value">15</span>  
                        <span class="stat-label">Proyek</span>  
                    </div>  
                    <div class="stat">  
                        <span class="stat-value">5.0</span>  
                        <span class="stat-label">Rating</span>  
                    </div>  
                    <div class="stat">  
                        <span class="stat-value">100%</span>  
                        <span class="stat-label">Completion</span>  
                    </div>  
                    <div class="stat">  
                        <span class="stat-value">25</span>  
                        <span class="stat-label">Endorse</span>  
                    </div>  
                </div>  

                <!-- Skills -->  
                <div class="dev-skills-section">  
                    <h4 class="section-title">Top Skills</h4>  
                    <div class="dev-skills-list">  
                        <div class="dev-skill">  
                            <div class="skill-info">  
                                <span class="skill-name">Machine Learning</span>  
                                <span class="skill-level">Expert</span>  
                            </div>  
                            <span class="endorse-count">  
                                <i class="fas fa-thumbs-up"></i> 60  
                            </span>  
                        </div>  

                        <div class="dev-skill">  
                            <div class="skill-info">  
                                <span class="skill-name">Python</span>  
                                <span class="skill-level">Expert</span>  
                            </div>  
                            <span class="endorse-count">  
                                <i class="fas fa-thumbs-up"></i> 55  
                            </span>  
                        </div>  

                        <div class="dev-skill">  
                            <div class="skill-info">  
                                <span class="skill-name">Deep Learning</span>  
                                <span class="skill-level">Advanced</span>  
                            </div>  
                            <span class="endorse-count">  
                                <i class="fas fa-thumbs-up"></i> 42  
                            </span>  
                        </div>  
                    </div>  
                </div>  

                <!-- Action Buttons -->  
                <div class="dev-card-actions">  
                    <button class="btn-outline" onclick="viewDevProfile(this)">  
                        <i class="fas fa-eye"></i> View Profile  
                    </button>  
                    <button class="btn-primary-small" disabled>  
                        <i class="fas fa-clock"></i> Not Available  
                    </button>  
                </div>  
            </div>  
        </div>  
    </div>  
</div>  

<!-- Styles for Individual Developers -->  
<style>  
    .developers-grid {  
        display: grid;  
        gap: 20px;  
        margin-bottom: 30px;  
    }  

    .developer-card {  
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);  
        border: 1px solid rgba(16, 185, 129, 0.1);  
        border-radius: 12px;  
        padding: 25px;  
        transition: all 0.3s ease;  
        position: relative;  
        overflow: hidden;  
    }  

    .developer-card::before {  
        content: '';  
        position: absolute;  
        top: -50%;  
        right: -50%;  
        width: 400px;  
        height: 400px;  
        border-radius: 50%;  
        background: radial-gradient(circle, rgba(16, 185, 129, 0.05) 0%, transparent 70%);  
        transition: all 0.3s ease;  
    }  

    .developer-card:hover {  
        border-color: rgba(16, 185, 129, 0.3);  
        box-shadow: 0 15px 40px rgba(16, 185, 129, 0.15);  
        transform: translateY(-5px);  
    }  

    .developer-card:hover::before {  
        top: -30%;  
        right: -30%;  
    }  

    .dev-card-header {  
        display: flex;  
        align-items: flex-start;  
        gap: 20px;  
        margin-bottom: 20px;  
        position: relative;  
        z-index: 1;  
    }  

    .dev-avatar {  
        width: 80px;  
        height: 80px;  
        border-radius: 12px;  
        border: 3px solid #10b981;  
        object-fit: cover;  
        flex-shrink: 0;  
    }  

    .dev-header-info {  
        flex: 1;  
    }  

    .dev-name {  
        font-size: 18px;  
        font-weight: 700;  
        color: #e2e8f0;  
        margin: 0 0 5px 0;  
    }  

    .dev-title {  
        font-size: 14px;  
        color: #10b981;  
        font-weight: 600;  
        margin: 0 0 8px 0;  
    }  

    .dev-badge-group {  
        display: flex;  
        gap: 8px;  
        flex-wrap: wrap;  
    }  

    .dev-badge {  
        display: inline-flex;  
        align-items: center;  
        gap: 4px;  
        padding: 4px 10px;  
        border-radius: 20px;  
        font-size: 11px;  
        font-weight: 600;  
        text-transform: uppercase;  
        letter-spacing: 0.3px;  
    }  

    .dev-badge.available {  
        background: rgba(16, 185, 129, 0.2);  
        color: #86efac;  
    }  

    .dev-badge.unavailable {  
        background: rgba(239, 68, 68, 0.2);  
        color: #fca5a5;  
    }  

    .dev-badge.verified {  
        background: rgba(59, 130, 246, 0.2);  
        color: #93c5fd;  
    }  

    .dev-badge i {  
        font-size: 9px;  
    }  

    .match-badge {  
        display: flex;  
        align-items: center;  
        justify-content: center;  
        width: 70px;  
        height: 70px;  
        border-radius: 12px;  
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.2) 0%, rgba(14, 165, 233, 0.2) 100%);  
        border: 2px solid rgba(16, 185, 129, 0.3);  
        font-size: 20px;  
        font-weight: 800;  
        color: #86efac;  
        flex-shrink: 0;  
    }  

    .dev-bio {  
        font-size: 13px;  
        color: #cbd5e1;  
        line-height: 1.6;  
        margin-bottom: 20px;  
        position: relative;  
        z-index: 1;  
    }  

    .dev-stats {  
        display: grid;  
        grid-template-columns: repeat(4, 1fr);  
        gap: 15px;  
        padding: 15px;  
        background: rgba(16, 185, 129, 0.05);  
        border: 1px solid rgba(16, 185, 129, 0.1);  
        border-radius: 8px;  
        margin-bottom: 20px;  
        position: relative;  
        z-index: 1;  
    }  

    .dev-stats .stat {  
        text-align: center;  
    }  

    .stat-value {  
        display: block;  
        font-size: 18px;  
        font-weight: 800;  
        color: #86efac;  
        margin-bottom: 5px;  
    }  

    .stat-label {  
        display: block;  
        font-size: 11px;  
        color: #94a3b8;  
        text-transform: uppercase;  
        letter-spacing: 0.5px;  
    }  

    .dev-skills-section {  
        margin-bottom: 20px;  
        position: relative;  
        z-index: 1;  
    }  

    .section-title {  
        font-size: 13px;  
        font-weight: 700;  
        color: #cbd5e1;  
        margin: 0 0 12px 0;  
        text-transform: uppercase;  
        letter-spacing: 0.5px;  
    }  

    .dev-skills-list {  
        display: flex;  
        flex-direction: column;  
        gap: 8px;  
    }  

    .dev-skill {  
        display: flex;  
        justify-content: space-between;  
        align-items: center;  
        padding: 10px 12px;  
        background: rgba(15, 23, 42, 0.5);  
        border: 1px solid rgba(16, 185, 129, 0.1);  
        border-radius: 6px;  
        transition: all 0.3s ease;  
    }  

    .dev-skill:hover {  
        border-color: rgba(16, 185, 129, 0.2);  
        background: rgba(15, 23, 42, 0.7);  
    }  

    .skill-info {  
        display: flex;  
        justify-content: space-between;  
        align-items: center;  
        flex: 1;  
        gap: 10px;  
    }  

    .skill-name {  
        font-size: 12px;  
        font-weight: 600;  
        color: #e2e8f0;  
    }  

    .skill-level {  
        font-size: 10px;  
        color: #94a3b8;  
        text-transform: uppercase;  
        letter-spacing: 0.3px;  
    }  

    .endorse-count {  
        font-size: 11px;  
        color: #f59e0b;  
        display: flex;  
        align-items: center;  
        gap: 3px;  
        font-weight: 600;  
    }  

    .endorse-count i {  
        font-size: 9px;  
    }  

    .dev-reviews-section {  
        margin-bottom: 20px;  
        position: relative;  
        z-index: 1;  
    }  

    .reviews-list {  
        display: flex;  
        flex-direction: column;  
        gap: 12px;  
        max-height: 200px;  
        overflow-y: auto;  
    }  

    .review-item {  
        padding: 12px;  
        background: rgba(15, 23, 42, 0.5);  
        border: 1px solid rgba(16, 185, 129, 0.1);  
        border-radius: 6px;  
        transition: all 0.3s ease;  
    }  

    .review-item:hover {  
        border-color: rgba(16, 185, 129, 0.2);  
    }  

    .review-header {  
        display: flex;  
        align-items: center;  
        gap: 10px;  
        margin-bottom: 10px;  
    }  

    .reviewer-avatar {  
        width: 32px;  
        height: 32px;  
        border-radius: 50%;  
        object-fit: cover;  
    }  

    .review-info {  
        flex: 1;  
    }  

    .reviewer-name {  
        font-size: 12px;  
        font-weight: 700;  
        color: #e2e8f0;  
        margin: 0 0 3px 0;  
    }  

    .review-rating {  
        display: flex;  
        gap: 2px;  
        font-size: 10px;  
    }  

    .review-rating i {  
        color: #f59e0b;  
    }  

    .review-text {  
        font-size: 11px;  
        color: #cbd5e1;  
        line-height: 1.4;  
        margin: 0;  
        font-style: italic;  
    }  

    .dev-card-actions {  
        display: flex;  
        gap: 10px;  
        position: relative;  
        z-index: 1;  
        margin-top: 20px;  
        padding-top: 20px;  
        border-top: 1px solid rgba(16, 185, 129, 0.1);  
    }  

    .btn-outline {  
        flex: 1;  
        padding: 12px;  
        background: transparent;  
        border: 1px solid rgba(16, 185, 129, 0.2);  
        border-radius: 8px;  
        color: #86efac;  
        font-weight: 600;  
        font-size: 13px;  
        cursor: pointer;  
        display: flex;  
        align-items: center;  
        justify-content: center;  
        gap: 6px;  
        transition: all 0.3s ease;  
    }  

    .btn-outline:hover {  
        background: rgba(16, 185, 129, 0.1);  
        border-color: rgba(16, 185, 129, 0.4);  
    }  

    .btn-primary-small {  
        flex: 1;  
        padding: 12px;  
        background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);  
        border: none;  
        border-radius: 8px;  
        color:  white;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all 0.3s ease;
    }

    .btn-primary-small:hover:not(:disabled) {
        background: linear-gradient(135deg, #0d9668 0%, #0284c7 100%);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
    }

    .btn-primary-small:disabled {
        background: rgba(16, 185, 129, 0.1);
        color: #94a3b8;
        cursor: not-allowed;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .dev-card-header {
            flex-direction: column;
            gap: 12px;
        }

        .dev-stats {
            grid-template-columns: repeat(2, 1fr);
        }

        .dev-card-actions {
            flex-direction: column;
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

    .developer-card {
        animation: slideInUp 0.6s ease-out;
    }

    .developer-card:nth-child(2) {
        animation-delay: 0.1s;
    }

    .developer-card:nth-child(3) {
        animation-delay: 0.2s;
    }

    .developer-card:nth-child(4) {
        animation-delay: 0.3s;
    }

    /* Scrollbar */
    .reviews-list::-webkit-scrollbar {
        width: 4px;
    }

    .reviews-list::-webkit-scrollbar-track {
        background: rgba(16, 185, 129, 0.05);
        border-radius: 2px;
    }

    .reviews-list::-webkit-scrollbar-thumb {
        background: rgba(16, 185, 129, 0.2);
        border-radius: 2px;
    }

    .reviews-list::-webkit-scrollbar-thumb:hover {
        background: rgba(16, 185, 129, 0.3);
    }
</style>

<!-- Invite Modal -->
<div id="inviteModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h2 class="modal-title">Kirim Undangan</h2>
            <button class="modal-close" onclick="closeInviteModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="inviteForm" class="modal-body">
            <div class="form-group">
                <label class="form-label">Nama Developer</label>
                <input type="text" class="form-control" id="devName" readonly>
            </div>

            <div class="form-group">
                <label class="form-label">Posisi yang Dicari</label>
                <input type="text" class="form-control" placeholder="e.g., Backend Developer, Frontend Developer">
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi Proyek</label>
                <textarea class="form-control" placeholder="Ceritakan tentang proyek Anda..." rows="4"></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Pesan Personal</label>
                <textarea class="form-control" placeholder="Mengapa Anda ingin mengundang developer ini?" rows="3"></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Budget Range (Optional)</label>
                <div class="budget-range">
                    <input type="number" class="form-control" placeholder="Min" min="0">
                    <span>-</span>
                    <input type="number" class="form-control" placeholder="Max" min="0">
                </div>
            </div>

            <div class="form-actions">
                <button type="button" class="btn-secondary" onclick="closeInviteModal()">
                    Batal
                </button>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-paper-plane"></i> Kirim Undangan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Developer Profile Modal -->
<div id="devProfileModal" class="modal" style="display: none;">
    <div class="modal-content modal-lg">
        <div class="modal-header">
            <h2 class="modal-title" id="modalDevName">Developer Name</h2>
            <button class="modal-close" onclick="closeDevProfileModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="modal-body" id="devProfileContent">
            <!-- Content loaded dynamically -->
        </div>
    </div>
</div>

<style>
    .budget-range {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .budget-range .form-control {
        flex: 1;
    }

    .budget-range span {
        color: #94a3b8;
        font-weight: 600;
    }
</style>

<script>
    // Send Invite
    function sendInvite(button) {
        const devName = button.closest('.developer-card').querySelector('.dev-name').textContent;
        document.getElementById('devName').value = devName;
        document.getElementById('inviteModal').style.display = 'flex';
    }

    // Close Invite Modal
    function closeInviteModal() {
        document.getElementById('inviteModal').style.display = 'none';
    }

    // View Developer Profile
    function viewDevProfile(button) {
        const card = button.closest('.developer-card');
        const devName = card.querySelector('.dev-name').textContent;
        const devTitle = card.querySelector('.dev-title').textContent;
        
        document.getElementById('modalDevName').textContent = devName;
        
        // Create detailed profile content
        const profileContent = `
            <div class="profile-detail">
                <div class="profile-header-detail">
                    <img src="/assets/images/avatar-1.png" alt="${devName}" class="avatar-large">
                    <div class="profile-info-detail">
                        <h3>${devName}</h3>
                        <p>${devTitle}</p>
                        <div class="profile-meta">
                            <span><i class="fas fa-map-marker-alt"></i> Jakarta, Indonesia</span>
                            <span><i class="fas fa-star"></i> 4.9/5 (45 reviews)</span>
                        </div>
                    </div>
                </div>

                <div class="profile-section">
                    <h4>Tentang</h4>
                    <p>Passionate developer dengan pengalaman lebih dari 3 tahun dalam full-stack development. Ahli dalam JavaScript, React, Node.js dan berbagai teknologi web modern.</p>
                </div>

                <div class="profile-section">
                    <h4>Pengalaman Kerja</h4>
                    <div class="experience-list-detail">
                        <div class="experience-item-detail">
                            <h5>Senior Frontend Developer</h5>
                            <p>PT. Tech Solutions - 2021 - Sekarang</p>
                            <p>Memimpin tim frontend dalam mengembangkan platform e-commerce dengan React dan Node.js</p>
                        </div>
                        <div class="experience-item-detail">
                            <h5>Full Stack Developer</h5>
                            <p>Startup ABC - 2019 - 2021</p>
                            <p>Mengembangkan aplikasi mobile dan web, setup infrastructure dan deployment</p>
                        </div>
                    </div>
                </div>

                <div class="profile-section">
                    <h4>Skills</h4>
                    <div class="skills-detail">
                        ${card.querySelector('.dev-skills-list').innerHTML}
                    </div>
                </div>

                <div class="profile-section">
                    <h4>Portofolio Proyek</h4>
                    <div class="portfolio-grid">
                        <div class="portfolio-item">
                            <h5>E-Commerce Platform</h5>
                            <p>Full-stack e-commerce dengan payment gateway integration</p>
                            <span class="tech-badge">React, Node.js, MongoDB</span>
                        </div>
                        <div class="portfolio-item">
                            <h5>Social Media App</h5>
                            <p>Real-time messaging and notifications</p>
                            <span class="tech-badge">React Native, Firebase</span>
                        </div>
                    </div>
                </div>

                <div class="profile-section">
                    <h4>Reviews</h4>
                    <div class="reviews-detail">
                        ${card.querySelector('.reviews-list').innerHTML}
                    </div>
                </div>
            </div>
        `;
        
        document.getElementById('devProfileContent').innerHTML = profileContent;
        document.getElementById('devProfileModal').style.display = 'flex';
    }

    // Close Dev Profile Modal
    function closeDevProfileModal() {
        document.getElementById('devProfileModal').style.display = 'none';
    }

    // Form submission
    document.getElementById('inviteForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        closeInviteModal();
        toastr.success('Undangan telah dikirim!');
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
</script>

<style>
    .profile-detail {
        display: flex;
        flex-direction: column;
        gap: 25px;
    }

    .profile-header-detail {
        display: flex;
        gap: 20px;
        padding-bottom: 20px;
        border-bottom: 1px solid rgba(16, 185, 129, 0.1);
    }

    .avatar-large {
        width: 100px;
        height: 100px;
        border-radius: 12px;
        border: 3px solid #10b981;
        object-fit: cover;
        flex-shrink: 0;
    }

    .profile-info-detail h3 {
        font-size: 20px;
        font-weight: 700;
        color: #e2e8f0;
        margin: 0 0 5px 0;
    }

    .profile-info-detail p {
        font-size: 14px;
        color: #10b981;
        font-weight: 600;
        margin: 0 0 10px 0;
    }

    .profile-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        font-size: 12px;
        color: #94a3b8;
    }

    .profile-meta span {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .profile-meta i {
        color: #10b981;
    }

    .profile-section {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .profile-section h4 {
        font-size: 15px;
        font-weight: 700;
        color: #e2e8f0;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .profile-section h4::before {
        content: '';
        width: 3px;
        height: 18px;
        background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);
        border-radius: 2px;
    }

    .profile-section p {
        font-size: 13px;
        color: #cbd5e1;
        line-height: 1.6;
        margin: 0;
    }

    .experience-list-detail {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .experience-item-detail {
        padding: 15px;
        background: rgba(16, 185, 129, 0.05);
        border-left: 3px solid #10b981;
        border-radius: 6px;
    }

    .experience-item-detail h5 {
        font-size: 13px;
        font-weight: 700;
        color: #86efac;
        margin: 0 0 5px 0;
    }

    .experience-item-detail p {
        font-size: 12px;
        margin: 0 0 5px 0;
    }

    .skills-detail {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .portfolio-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
    }

    .portfolio-item {
        padding: 15px;
        background: rgba(16, 185, 129, 0.05);
        border: 1px solid rgba(16, 185, 129, 0.1);
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .portfolio-item:hover {
        border-color: rgba(16, 185, 129, 0.3);
        background: rgba(16, 185, 129, 0.1);
    }

    .portfolio-item h5 {
        font-size: 13px;
        font-weight: 700;
        color: #86efac;
        margin: 0 0 5px 0;
    }

    .portfolio-item p {
        font-size: 12px;
        color: #cbd5e1;
        margin: 0 0 8px 0;
    }

    .tech-badge {
        display: inline-block;
        padding: 4px 8px;
        background: rgba(14, 165, 233, 0.1);
        border-radius: 4px;
        font-size: 10px;
        color: #93c5fd;
        font-weight: 600;
    }

    .reviews-detail {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    @media (max-width: 768px) {
        .profile-header-detail {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .portfolio-grid {
            grid-template-columns: 1fr;
        }
    }
</style>