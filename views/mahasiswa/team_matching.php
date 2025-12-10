<?php  
/**  
 * SkillSync - Team Matching  
 * Halaman pencarian dan matching tim untuk mahasiswa  
 */  
require_once 'views/templates/header.php';  
?>  

<div class="main-container">  
    <?php require_once 'views/templates/sidebar.php'; ?>  

    <div class="main-wrapper">  
        <!-- Page Header -->  
        <div class="page-header" data-aos="fade-in">  
            <div>  
                <h1 class="page-title">Team Matching</h1>  
                <p class="page-subtitle">Temukan tim yang sempurna untuk proyek Anda</p>  
            </div>  
            <div class="header-actions">  
                <button class="btn-header-action" onclick="toggleFilterPanel()">  
                    <i class="fas fa-filter"></i>  
                </button>  
                <button class="btn-header-action" onclick="toggleViewMode()">  
                    <i class="fas fa-th"></i>  
                </button>  
            </div>  
        </div>  

        <!-- Main Content Grid -->  
        <div class="matching-grid">  
            <!-- Sidebar Filters -->  
            <aside class="filters-panel" id="filtersPanel">  
                <div class="filter-header">  
                    <h3 class="filter-title">Filter & Pencarian</h3>  
                    <button class="close-filter-btn" onclick="toggleFilterPanel()">  
                        <i class="fas fa-times"></i>  
                    </button>  
                </div>  

                <!-- Search -->  
                <div class="filter-section">  
                    <input type="text" class="filter-search" placeholder="Cari tim, anggota..." id="teamSearch" onkeyup="filterTeams()">  
                </div>  

                <!-- Status Filter -->  
                <div class="filter-section">  
                    <label class="filter-label">Status Tim</label>  
                    <div class="filter-options">  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterTeams()"> Sedang Mencari Anggota  
                        </label>  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterTeams()"> Lengkap  
                        </label>  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterTeams()"> Tersedia untuk Proyek Baru  
                        </label>  
                    </div>  
                </div>  

                <!-- Project Type Filter -->  
                <div class="filter-section">  
                    <label class="filter-label">Tipe Proyek</label>  
                    <div class="filter-options">  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterTeams()"> Web Development  
                        </label>  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterTeams()"> Mobile Development  
                        </label>  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterTeams()"> Data Science  
                        </label>  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterTeams()"> UI/UX Design  
                        </label>  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterTeams()"> DevOps  
                        </label>  
                    </div>  
                </div>  

                <!-- Tech Stack Filter -->  
                <div class="filter-section">  
                    <label class="filter-label">Tech Stack</label>  
                    <div class="tech-stack-filter">  
                        <button class="tech-tag" data-tech="javascript" onclick="toggleTechFilter(this)">JavaScript</button>  
                        <button class="tech-tag" data-tech="react" onclick="toggleTechFilter(this)">React</button>  
                        <button class="tech-tag" data-tech="node" onclick="toggleTechFilter(this)">Node.js</button>  
                        <button class="tech-tag" data-tech="python" onclick="toggleTechFilter(this)">Python</button>  
                        <button class="tech-tag" data-tech="react-native" onclick="toggleTechFilter(this)">React Native</button>  
                        <button class="tech-tag" data-tech="flutter" onclick="toggleTechFilter(this)">Flutter</button>  
                        <button class="tech-tag" data-tech="typescript" onclick="toggleTechFilter(this)">TypeScript</button>  
                        <button class="tech-tag" data-tech="docker" onclick="toggleTechFilter(this)">Docker</button>  
                    </div>  
                </div>  

                <!-- Team Size Filter -->  
                <div class="filter-section">  
                    <label class="filter-label">Ukuran Tim</label>  
                    <div class="filter-range">  
                        <input type="range" min="2" max="10" value="10" class="range-slider" onchange="filterTeams()">  
                        <div class="range-value">  
                            <span>2</span> - <span id="maxTeamSize">10</span> anggota  
                        </div>  
                    </div>  
                </div>  

                <!-- Experience Level Filter -->  
                <div class="filter-section">  
                    <label class="filter-label">Level Pengalaman</label>  
                    <div class="filter-options">  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterTeams()"> Beginner  
                        </label>  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterTeams()"> Intermediate  
                        </label>  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterTeams()"> Advanced  
                        </label>  
                    </div>  
                </div>  

                <!-- Match Score Filter -->  
                <div class="filter-section">  
                    <label class="filter-label">Match Score</label>  
                    <div class="filter-range">  
                        <input type="range" min="0" max="100" value="0" class="range-slider" onchange="updateMinMatchScore()">  
                        <div class="range-value">  
                            Minimum: <span id="minMatchScore">0</span>%  
                        </div>  
                    </div>  
                </div>  

                <!-- Action Buttons -->  
                <div class="filter-actions">  
                    <button class="btn-secondary" onclick="resetFilters()">  
                        <i class="fas fa-redo"></i> Reset Filter  
                    </button>  
                </div>  
            </aside>  

            <!-- Main Content -->  
            <div class="content-section">  
                <!-- Top Bar -->  
                <div class="matching-topbar">  
                    <div class="results-info">  
                        <span id="resultsCount">12</span> tim ditemukan  
                    </div>  

                    <!-- Sort Options -->  
                    <div class="sort-options">  
                        <select class="sort-select" onchange="sortTeams(this.value)">  
                            <option value="match">Match Score (Tertinggi)</option>  
                            <option value="latest">Terbaru</option>  
                            <option value="members">Jumlah Anggota</option>  
                            <option value="rating">Rating Tertinggi</option>  
                            <option value="activity">Paling Aktif</option>  
                        </select>  
                    </div>  
                </div>  

                <!-- Teams List -->  
                <div class="teams-container" id="teamsContainer">  
                    <!-- Team Card 1 -->  
                    <div class="team-card" data-match-score="95">  
                        <div class="team-card-header">  
                            <div class="team-info">  
                                <div class="team-avatar-group">  
                                    <img src="/assets/images/avatar-1.png" alt="Member" class="team-avatar">  
                                    <img src="/assets/images/avatar-2.png" alt="Member" class="team-avatar">  
                                    <img src="/assets/images/avatar-3.png" alt="Member" class="team-avatar">  
                                </div>  
                                <div>  
                                    <h3 class="team-name">Tech Innovators Squad</h3>  
                                    <p class="team-leader">  
                                        <i class="fas fa-crown"></i> Led by Sarah Johnson  
                                    </p>  
                                </div>  
                            </div>  
                            <div class="match-score-badge" data-score="95">  
                                <div class="match-score-value">95%</div>  
                                <div class="match-score-label">Match</div>  
                            </div>  
                        </div>  

                        <p class="team-description">  
                            Tim berpengalaman dalam full-stack development. Kami telah menyelesaikan 5 proyek dengan rating 4.9/5. Mencari UI/UX designer dan backend developer untuk proyek e-commerce.  
                        </p>  

                        <!-- Tech Stack -->  
                        <div class="tech-stack">  
                            <span class="tech-chip">React</span>  
                            <span class="tech-chip">Node.js</span>  
                            <span class="tech-chip">MongoDB</span>  
                            <span class="tech-chip">Docker</span>  
                        </div>  

                        <!-- Team Members Preview -->  
                        <div class="team-members-preview">  
                            <div class="member-preview">  
                                <img src="/assets/images/avatar-1.png" alt="Sarah Johnson">  
                                <div class="member-info">  
                                    <h4 class="member-name">Sarah Johnson</h4>  
                                    <p class="member-role">Lead Developer (Frontend)</p>  
                                    <div class="member-skills">  
                                        <span class="skill-tag">React</span>  
                                        <span class="skill-tag">TypeScript</span>  
                                        <span class="skill-tag">UI/UX</span>  
                                    </div>  
                                </div>  
                                <div class="member-rating">  
                                    <i class="fas fa-star"></i> 4.9  
                                </div>  
                            </div>  

                            <div class="member-preview">  
                                <img src="/assets/images/avatar-2.png" alt="Mike Chen">  
                                <div class="member-info">  
                                    <h4 class="member-name">Mike Chen</h4>  
                                    <p class="member-role">Backend Developer</p>  
                                    <div class="member-skills">  
                                        <span class="skill-tag">Node.js</span>  
                                        <span class="skill-tag">Python</span>  
                                        <span class="skill-tag">Database</span>  
                                    </div>  
                                </div>  
                                <div class="member-rating">  
                                    <i class="fas fa-star"></i> 4.8  
                                </div>  
                            </div>  

                            <div class="member-preview">  
                                <img src="/assets/images/avatar-3.png" alt="Lisa Wong">  
                                <div class="member-info">  
                                    <h4 class="member-name">Lisa Wong</h4>  
                                    <p class="member-role">DevOps Engineer</p>  
                                    <div class="member-skills">  
                                        <span class="skill-tag">Docker</span>  
                                        <span class="skill-tag">Kubernetes</span>  
                                        <span class="skill-tag">AWS</span>  
                                    </div>  
                                </div>  
                                <div class="member-rating">  
                                    <i class="fas fa-star"></i> 4.7  
                                </div>  
                            </div>  
                        </div>  

                        <!-- Team Stats -->  
                        <div class="team-stats">  
                            <div class="stat">  
                                <i class="fas fa-check-circle"></i>  
                                <span>12 proyek selesai</span>  
                            </div>  
                            <div class="stat">  
                                <i class="fas fa-star"></i>  
                                <span>4.8/5 rating</span>  
                            </div>  
                            <div class="stat">  
                                <i class="fas fa-fire"></i>  
                                <span>30 hari aktif</span>  
                            </div>  
                            <div class="stat">  
                                <i class="fas fa-users"></i>  
                                <span>3 anggota</span>  
                            </div>  
                        </div>  

                        <!-- Team Requirements -->  
                        <div class="team-requirements">  
                            <h4 class="requirements-title">Dicari:</h4>  
                            <div class="requirement-badges">  
                                <span class="requirement-badge">  
                                    <i class="fas fa-check"></i>  
                                    UI/UX Designer  
                                </span>  
                                <span class="requirement-badge">  
                                    <i class="fas fa-check"></i>  
                                    Backend Developer  
                                </span>  
                            </div>  
                        </div>  

                        <!-- Action Buttons -->  
                        <div class="team-card-actions">  
                            <button class="btn-action-secondary" onclick="viewTeamDetails(this)">  
                                <i class="fas fa-eye"></i> Lihat Detail  
                            </button>  
                            <button class="btn-action-primary" onclick="sendJoinRequest(this)">  
                                <i class="fas fa-handshake"></i> Ajukan Bergabung  
                            </button>  
                        </div>  
                    </div>  

                    <!-- Team Card 2 -->  
                    <div class="team-card" data-match-score="88">  
                        <div class="team-card-header">  
                            <div class="team-info">  
                                <div class="team-avatar-group">  
                                    <img src="/assets/images/avatar-4.png" alt="Member" class="team-avatar">  
                                    <img src="/assets/images/avatar-5.png" alt="Member" class="team-avatar">  
                                </div>  
                                <div>  
                                    <h3 class="team-name">Mobile Masters</h3>  
                                    <p class="team-leader">  
                                        <i class="fas fa-crown"></i> Led by Alex Kumar  
                                    </p>  
                                </div>  
                            </div>  
                            <div class="match-score-badge" data-score="88">  
                                <div class="match-score-value">88%</div>  
                                <div class="match-score-label">Match</div>  
                            </div>  
                        </div>  

                        <p class="team-description">  
                            Spesialis dalam native mobile development. Portfolio mencakup aplikasi financial, e-commerce, dan social media dengan 100k+ users.  
                        </p>  

                        <!-- Tech Stack -->  
                        <div class="tech-stack">  
                            <span class="tech-chip">React Native</span>  
                            <span class="tech-chip">Swift</span>  
                            <span class="tech-chip">Kotlin</span>  
                            <span class="tech-chip">Firebase</span>  
                        </div>  

                        <!-- Team Members Preview -->  
                        <div class="team-members-preview">  
                            <div class="member-preview">  
                                <img src="/assets/images/avatar-4.png" alt="Alex Kumar">  
                                <div class="member-info">  
                                    <h4 class="member-name">Alex Kumar</h4>  
                                    <p class="member-role">iOS Developer</p>  
                                    <div class="member-skills">  
                                        <span class="skill-tag">Swift</span>  
                                        <span class="skill-tag">iOS</span>  
                                    </div>  
                                </div>  
                                <div class="member-rating">  
                                    <i class="fas fa-star"></i> 4.9  
                                </div>  
                            </div>  

                            <div class="member-preview">  
                                <img src="/assets/images/avatar-5.png" alt="Emma Davis">  
                                <div class="member-info">  
                                    <h4 class="member-name">Emma Davis</h4>  
                                    <p class="member-role">Android Developer</p>  
                                    <div class="member-skills">  
                                        <span class="skill-tag">Kotlin</span>  
                                        <span class="skill-tag">Android</span>  
                                    </div>  
                                </div>  
                                <div class="member-rating">  
                                    <i class="fas fa-star"></i> 4.8  
                                </div>  
                            </div>  
                        </div>  

                        <!-- Team Stats -->  
                        <div class="team-stats">  
                            <div class="stat">  
                                <i class="fas fa-check-circle"></i>  
                                <span>8 proyek selesai</span>  
                            </div>  
                            <div class="stat">  
                                <i class="fas fa-star"></i>  
                                <span>4.8/5 rating</span>  
                            </div>  
                            <div class="stat">  
                                <i class="fas fa-fire"></i>  
                                <span>45 hari aktif</span>  
                            </div>  
                            <div class="stat">  
                                <i class="fas fa-users"></i>  
                                <span>2 anggota</span>  
                            </div>  
                        </div>  

                        <!-- Team Requirements -->  
                        <div class="team-requirements">  
                            <h4 class="requirements-title">Dicari:</h4>  
                            <div class="requirement-badges">  
                                <span class="requirement-badge">  
                                    <i class="fas fa-check"></i>  
                                    Full Stack Developer  
                                </span>  
                                <span class="requirement-badge">  
                                    <i class="fas fa-check"></i>  
                                    QA Tester  
                                </span>  
                            </div>  
                        </div>  

                        <!-- Action Buttons -->  
                        <div class="team-card-actions">  
                            <button class="btn-action-secondary" onclick="viewTeamDetails(this)">  
                                <i class="fas fa-eye"></i> Lihat Detail  
                            </button>  
                            <button class="btn-action-primary" onclick="sendJoinRequest(this)">  
                                <i class="fas fa-handshake"></i> Ajukan Bergabung  
                            </button>  
                        </div>  
                    </div>  

                    <!-- Team Card 3 -->  
                    <div class="team-card" data-match-score="82">  
                        <div class="team-card-header">  
                            <div class="team-info">  
                                <div class="team-avatar-group">  
                                    <img src="/assets/images/avatar-6.png" alt="Member" class="team-avatar">  
                                    <img src="/assets/images/avatar-1.png" alt="Member" class="team-avatar">  
                                    <img src="/assets/images/avatar-2.png" alt="Member" class="team-avatar">  
                                    <img src="/assets/images/avatar-3.png" alt="Member" class="team-avatar">  
                                </div>  
                                <div>  
                                    <h3 class="team-name">Data Science Collective</h3>  
                                    <p class="team-leader">  
                                        <i class="fas fa-crown"></i> Led by Dr. Priya Patel  
                                    </p>  
                                </div>  
                            </div>  
                            <div class="match-score-badge" data-score="82">  
                                <div class="match-score-value">82%</div>  
                                <div class="match-score-label">Match</div>  
                            </div>  
                        </div>  

                        <p class="team-description">  
                            Tim data science dengan expertise dalam machine learning, deep learning, dan big data analytics. Pengalaman dengan industri finance dan healthcare.  
                        </p>  

                        <!-- Tech Stack -->  
                        <div class="tech-stack">  
                            <span class="tech-chip">Python</span>  
                            <span class="tech-chip">TensorFlow</span>  
                            <span class="tech-chip">Pandas</span>  
                            <span class="tech-chip">SQL</span>  
                        </div>  

                        <!-- Team Members Preview (Limited) -->  
                        <div class="team-members-preview">  
                            <div class="member-preview">  
                                <img src="/assets/images/avatar-6.png" alt="Dr. Priya Patel">  
                                <div class="member-info">  
                                    <h4 class="member-name">Dr. Priya Patel</h4>  
                                    <p class="member-role">ML Engineer & Lead</p>  
                                    <div class="member-skills">  
                                        <span class="skill-tag">ML</span>  
                                        <span class="skill-tag">Deep Learning</span>  
                                    </div>  
                                </div>  
                                <div class="member-rating">  
                                    <i class="fas fa-star"></i> 5.0  
                                </div>  
                            </div>  

                            <button class="view-more-members" onclick="viewTeamDetails(this)">  
                                +3 Lihat Anggota Lainnya  
                            </button>  
                        </div>  

                        <!-- Team Stats -->  
                        <div class="team-stats">  
                            <div class="stat">  
                                <i class="fas fa-check-circle"></i>  
                                <span>15 proyek selesai</span>  
                            </div>  
                            <div class="stat">  
                                <i class="fas fa-star"></i>  
                                <span>4.9/5 rating</span>  
                            </div>  
                            <div class="stat">  
                                <i class="fas fa-fire"></i>  
                                <span>60 hari aktif</span>  
                            </div>  
                            <div class="stat">  
                                <i class="fas fa-users"></i>  
                                <span>4 anggota</span>  
                            </div>  
                        </div>  

                        <!-- Team Requirements -->  
                        <div class="team-requirements">  
                            <h4 class="requirements-title">Dicari:</h4>  
                            <div class="requirement-badges">  
                                <span class="requirement-badge">  
                                    <i class="fas fa-check"></i>  
                                    Data Engineer  
                                </span>  
                            </div>  
                        </div>  

                        <!-- Action Buttons -->  
                        <div class="team-card-actions">  
                            <button class="btn-action-secondary" onclick="viewTeamDetails(this)">  
                                <i class="fas fa-eye"></i> Lihat Detail  
                            </button>  
                            <button class="btn-action-primary" onclick="sendJoinRequest(this)">  
                                <i class="fas fa-handshake"></i> Ajukan Bergabung  
                            </button>  
                        </div>  
                    </div>  

                    <!-- Team Card 4 -->  
                    <div class="team-card" data-match-score="76">  
                        <div class="team-card-header">  
                            <div class="team-info">  
                                <div class="team-avatar-group">  
                                    <img src="/assets/images/avatar-2.png" alt="Member" class="team-avatar">  
                                    <img src="/assets/images/avatar-3.png" alt="Member" class="team-avatar">  
                                </div>  
                                <div>  
                                    <h3 class="team-name">Design Creative Studios</h3>  
                                    <p class="team-leader">  
                                        <i class="fas fa-crown"></i> Led by Jessica Wong  
                                    </p>  
                                </div>  
                            </div>  
                            <div class="match-score-badge" data-score="76">  
                                <div class="match-score-value">76%</div>  
                                <div class="match-score-label">Match</div>  
                            </div>  
                        </div>  

                        <p class="team-description">  
                            Kreatif tim design dengan fokus pada UI/UX, branding, dan motion design. Portfolio mencakup aplikasi dengan 50k+ downloads dan website dengan traffic tinggi.  
                        </p>  

                        <!-- Tech Stack -->  
                        <div class="tech-stack">  
                            <span class="tech-chip">Figma</span>  
                            <span class="tech-chip">Adobe XD</span>  
                            <span class="tech-chip">Framer</span>  
                            <span class="tech-chip">Prototyping</span>  
                        </div>  

                        <!-- Team Members Preview -->  
                        <div class="team-members-preview">  
                            <div class="member-preview">  
                                <img src="/assets/images/avatar-2.png" alt="Jessica Wong">  
                                <div class="member-info">  
                                    <h4 class="member-name">Jessica Wong</h4>  
                                    <p class="member-role">UX/UI Lead Designer</p>  
                                    <div class="member-skills">  
                                        <span class="skill-tag">UI/UX</span>  
                                        <span class="skill-tag">Figma</span>  
                                    </div>  
                                </div>  
                                <div class="member-rating">  
                                    <i class="fas fa-star"></i> 4.9  
                                </div>  
                            </div>  

                            <div class="member-preview">  
                                <img src="/assets/images/avatar-3.png" alt="Tom Bradley">  
                                <div class="member-info">  
                                    <h4 class="member-name">Tom Bradley</h4>  
                                    <p class="member-role">Motion Designer</p>  
                                    <div class="member-skills">  
                                        <span class="skill-tag">Animation</span>  
                                        <span class="skill-tag">Motion</span>  
                                    </div>  
                                </div>  
                                <div class="member-rating">  
                                    <i class="fas fa-star"></i> 4.7  
                                </div>  
                            </div>  
                        </div>  

                        <!-- Team Stats -->  
                        <div class="team-stats">  
                            <div class="stat">  
                                <i class="fas fa-check-circle"></i>  
                                <span>18 proyek selesai</span>  
                            </div>  
                            <div class="stat">  
                                <i class="fas fa-star"></i>  
                                <span>4.8/5 rating</span>  
                            </div>  
                            <div class="stat">  
                                <i class="fas fa-fire"></i>  
                                <span>50 hari aktif</span>  
                            </div>  
                            <div class="stat">  
                                <i class="fas fa-users"></i>  
                                <span>2 anggota</span>  
                            </div>  
                        </div>  

                        <!-- Team Requirements -->  
                        <div class="team-requirements">  
                            <h4 class="requirements-title">Dicari:</h4>  
                            <div class="requirement-badges">  
                                <span class="requirement-badge">  
                                    <i class="fas fa-check"></i>  
                                    Frontend Developer  
                                </span>  
                                <span class="requirement-badge">  
                                    <i class="fas fa-check"></i>  
                                    Graphic Designer  
                                </span>  
                            </div>  
                        </div>  

                        <!-- Action Buttons -->  
                        <div class="team-card-actions">  
                            <button class="btn-action-secondary" onclick="viewTeamDetails(this)">  
                                <i class="fas fa-eye"></i> Lihat Detail  
                            </button>  
                            <button class="btn-action-primary" onclick="sendJoinRequest(this)">  
                                <i class="fas fa-handshake"></i> Ajukan Bergabung  
                            </button>  
                        </div>  
                    </div>  
                </div>  

                <!-- Empty State -->  
                <div class="empty-state" id="emptyState" style="display: none;">  
                    <div class="empty-state-icon">  
                        <i class="fas fa-search"></i>  
                    </div>  
                    <h3 class="empty-state-title">Tidak ada tim yang ditemukan</h3>  
                    <p class="empty-state-description">  
                        Coba ubah filter atau cari dengan keyword berbeda  
                    </p>  
                    <button class="btn-primary" onclick="resetFilters()">  
                        <i class="fas fa-redo"></i> Reset Filter  
                    </button>  
                </div>  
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

    .matching-grid {  
        display: grid;  
        grid-template-columns: 300px 1fr;  
        gap: 25px;  
        margin-bottom: 30px;  
    }  

    .filters-panel {  
        display: flex;  
        flex-direction: column;  
        gap: 20px;  
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);  
        border: 1px solid rgba(16, 185, 129, 0.1);  
        border-radius: 12px;  
        padding: 20px;  
        height: fit-content;  
        position: sticky;  
        top: 20px;  
        max-height: 90vh;  
        overflow-y: auto;  
    }  

    .filter-header {  
        display: flex;  
        justify-content: space-between;  
        align-items: center;  
        margin-bottom: 5px;  
    }  

    .filter-title {  
        font-size: 16px;  
        font-weight: 700;  
        color: #e2e8f0;  
        margin: 0;  
    }  

    .close-filter-btn {  
        display: none;  
        background: transparent;  
        border: none;  
        color: #94a3b8;  
        font-size: 18px;  
        cursor: pointer;  
    }  

    .filter-search {  
        width: 100%;  
        padding: 10px 12px;  
        background: rgba(15, 23, 42, 0.6);  
        border: 1px solid rgba(16, 185, 129, 0.2);  
        border-radius: 8px;  
        color: #e2e8f0;  
        font-size: 13px;  
        transition: all 0.3s ease;  
    }  

    .filter-search:focus {  
        background: rgba(15, 23, 42, 0.8);  
        border-color: #10b981;  
        outline: none;  
    }  

    .filter-section {  
        display: flex;  
        flex-direction: column;  
        gap: 10px;  
        padding-bottom: 15px;  
        border-bottom: 1px solid rgba(16, 185, 129, 0.05);  
    }  

    .filter-section:last-child {  
        border-bottom: none;  
        padding-bottom: 0;  
    }  

    .filter-label {  
        font-size: 12px;  
        font-weight: 700;  
        color: #cbd5e1;  
        text-transform: uppercase;  
        letter-spacing: 0.5px;  
    }  

    .filter-options {  
        display: flex;  
        flex-direction: column;  
        gap: 8px;  
    }  

    .filter-checkbox {  
        display: flex;  
        align-items: center;  
        gap: 8px;  
        cursor: pointer;  
        font-size: 13px;  
        color: #cbd5e1;  
        transition: all 0.3s ease;  
    }  

    .filter-checkbox input {  
        width: 16px;  
        height: 16px;  
        cursor: pointer;  
        accent-color: #10b981;  
    }  

    .filter-checkbox:hover {  
        color: #86efac;  
    }  

    .tech-stack-filter {  
        display: flex;  
        flex-wrap: wrap;  
        gap: 8px;  
    }  

    .tech-tag {  
        padding: 6px 12px;  
        background: rgba(16, 185, 129, 0.1);  
        border: 1px solid rgba(16, 185, 129, 0.2);  
        border-radius: 20px;  
        color: #cbd5e1;  
        font-size: 12px;  
        font-weight: 500;  
        cursor: pointer;  
        transition: all 0.3s ease;  
    }  

    .tech-tag:hover,  
    .tech-tag.active {  
        background: rgba(16, 185, 129, 0.3);  
        border-color: rgba(16, 185, 129, 0.4);  
        color: #86efac;  
    }  

    .filter-range {  
        display: flex;  
        flex-direction: column;  
        gap: 10px;  
    }  

    .range-slider {  
        width: 100%;  
        height: 6px;  
        border-radius: 3px;  
        background: rgba(16, 185, 129, 0.1);  
        outline: none;  
        -webkit-appearance: none;  
    }  

    .range-slider::-webkit-slider-thumb {  
        -webkit-appearance: none;  
        appearance: none;  
        width: 16px;  
        height: 16px;  
        border-radius: 50%;  
        background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);  
        cursor: pointer;  
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);  
    }  

    .range-slider::-moz-range-thumb {  
        width: 16px;  
        height: 16px;  
        border-radius: 50%;  
        background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);  
        cursor: pointer;  
        border: none;  
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);  
    }  

    .range-value {  
        font-size: 12px;  
        color: #94a3b8;  
    }  

    .range-value span {  
        color: #86efac;  
        font-weight: 600;  
    }  

    .filter-actions {  
        display: flex;  
        gap: 10px;  
    }  

    .btn-secondary {  
        flex: 1;  
        padding: 10px 12px;  
        background: rgba(16, 185, 129, 0.1);  
        border: 1px solid rgba(16, 185, 129, 0.2);  
        border-radius: 8px;  
        color: #86efac;  
        font-size: 12px;  
        font-weight: 600;  
        cursor: pointer;  
        transition: all 0.3s ease;  
        display: inline-flex;  
        align-items: center;  
        justify-content: center;  
        gap: 6px;  
    }  

    .btn-secondary:hover {  
        background: rgba(16, 185, 129, 0.2);  
        border-color: rgba(16, 185, 129, 0.4);  
    }  

    .content-section {  
        display: flex;  
        flex-direction: column;  
        gap: 20px;  
    }  

    .matching-topbar {  
        display: flex;  
        justify-content: space-between;  
        align-items: center;  
        padding: 15px 20px;  
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.5) 0%, rgba(15, 23, 42, 0.6) 100%);  
        border: 1px solid rgba(16, 185, 129, 0.1);  
        border-radius: 10px;  
    }  

    .results-info {  
        font-size: 13px;  
        color: #cbd5e1;  
    }  

    .results-info strong {  
        color: #86efac;  
        font-weight: 700;  
    }  

    .sort-options {  
        display: flex;  
        gap: 10px;  
    }  

    .sort-select {  
        padding: 8px 12px;  
        background: rgba(15, 23, 42, 0.6);  
        border: 1px solid rgba(16, 185, 129, 0.2);  
        border-radius: 6px;  
        color: #e2e8f0;  
        font-size: 12px;  
        cursor: pointer;  
        transition: all 0.3s ease;  
    }  

    .sort-select:focus {  
        border-color: #10b981;  
        outline: none;  
    }  

    .teams-container {  
        display: grid;  
        gap: 20px;  
    }  

    .team-card {  
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);  
        border: 1px solid rgba(16, 185, 129, 0.1);  
        border-radius: 12px;  
        padding: 25px;  
        transition: all 0.3s ease;  
        position: relative;  
        overflow: hidden;  
    }  

    .team-card::before {  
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

    .team-card:hover {  
        border-color: rgba(16, 185, 129, 0.3);  
        box-shadow: 0 15px 40px rgba(16, 185, 129, 0.15);  
        transform: translateY(-5px);  
    }  

    .team-card:hover::before {  
        top: -30%;  
        right: -30%;  
    }  

    .team-card-header {  
        display: flex;  
        justify-content: space-between;  
        align-items: flex-start;  
        margin-bottom: 15px;  
        position: relative;  
        z-index: 1;  
    }  

    .team-info {  
        display: flex;  
        align-items: center;  
        gap: 15px;  
        flex: 1;  
    }  

    .team-avatar-group {  
        display: flex;  
        gap: -10px;  
        position: relative;  
        width: 80px;  
        height: 50px;  
    }  

    .team-avatar {  
        width: 45px;  
        height: 45px;  
        border-radius: 8px;  
        border: 2px solid rgba(15, 23, 42, 0.8);  
        object-fit: cover;  
        transition: all 0.3s ease;  
    }  

    .team-avatar:not(:first-child) {  
        margin-left: -15px;  
    }  

    .team-avatar:hover {  
        transform: translateY(-3px);  
        z-index: 10;  
    }  

    .team-name {  
        font-size: 16px;  
        font-weight: 700;  
        color: #e2e8f0;  
        margin: 0 0 5px 0;  
    }  

    .team-leader {  
        font-size: 12px;  
        color: #94a3b8;  
        margin: 0;  
        display: flex;  
        align-items: center;  
        gap: 5px;  
    }  

    .team-leader i {  
        color: #f59e0b;  
    }  

    .match-score-badge {  
        display: flex;  
        flex-direction: column;  
        align-items: center;  
        justify-content: center;  
        width: 70px;  
        height: 70px;  
        border-radius: 12px;  
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.2) 0%, rgba(14, 165, 233, 0.2) 100%);  
        border: 2px solid rgba(16, 185, 129, 0.3);  
        flex-shrink: 0;  
    }  

    .match-score-value {  
        font-size: 22px;  
        font-weight: 800;  
        color: #86efac;  
    }  

    .match-score-label {  
        font-size: 10px;  
        color: #94a3b8;  
        text-transform: uppercase;  
        letter-spacing: 0.5px;  
    }  

    .team-description {  
        font-size: 13px;  
        color: #cbd5e1;  
        line-height: 1.6;  
        margin-bottom: 15px;  
        position: relative;  
        z-index: 1;  
    }  

    .tech-stack {  
        display: flex;  
        flex-wrap: wrap;  
        gap: 8px;  
        margin-bottom: 20px;  
        position: relative;  
        z-index: 1;  
    }  

    .tech-chip {  
        display: inline-flex;  
        align-items: center;  
        gap: 6px;  
        padding: 6px 12px;  
        background: rgba(16, 185, 129, 0.1);  
        border: 1px solid rgba(16, 185, 129, 0.2);  
        border-radius: 20px;  
        font-size: 11px;  
        font-weight: 600;  
        color: #86efac;  
        text-transform: uppercase;  
        letter-spacing: 0.3px;  
    }  

    .team-members-preview {  
        display: grid;  
        gap: 12px;  
        margin-bottom: 20px;  
        position: relative;  
        z-index: 1;  
        max-height: 300px;  
        overflow-y: auto;  
    }  

    .member-preview {  
        display: flex;  
        align-items: center;  
        gap: 12px;  
        padding: 12px;  
        background: rgba(15, 23, 42, 0.5);  
        border: 1px solid rgba(16, 185, 129, 0.1);  
        border-radius: 8px;  
        transition: all 0.3s ease;  
    }  

    .member-preview:hover {  
        border-color: rgba(16, 185, 129, 0.2);  
        background: rgba(15, 23, 42, 0.7);  
    }  

    .member-preview img {  
        width: 40px;  
        height: 40px;  
        border-radius: 50%;  
        object-fit: cover;  
    }  

    .member-info {  
        flex: 1;  
        min-width: 0;  
    }  

    .member-name {  
        font-size: 12px;  
        font-weight: 700;  
        color: #e2e8f0;  
        margin: 0 0 3px 0;  
        white-space: nowrap;  
        overflow: hidden;  
        text-overflow: ellipsis;  
    }  

    .member-role {  
        font-size: 11px;  
        color: #94a3b8;  
        margin: 0 0 5px 0;  
    }  

    .member-skills {  
        display: flex;  
        flex-wrap: wrap;  
        gap: 4px;  
    }  

    .skill-tag {  
        display: inline-block;  
        padding: 2px 6px;  
        background: rgba(16, 185, 129, 0.1);  
        border-radius: 3px;  
        font-size: 10px;  
        color: #86efac;  
        font-weight: 500;  
    }  

    .member-rating {  
        display: flex;  
        align-items: center;  
        gap: 4px;  
        font-size: 12px;  
        font-weight: 700;  
        color: #f59e0b;  
        flex-shrink: 0;  
    }  

    .member-rating i {  
        font-size: 11px;  
    }  

    .view-more-members {  
        padding: 10px;  
        background: rgba(16, 185, 129, 0.1);  
        border: 1px dashed rgba(16, 185, 129, 0.2);  
        border-radius: 8px;  
        color: #86efac;  
        font-size: 12px;  
        font-weight: 600;  
        cursor: pointer;  
        transition: all 0.3s ease;  
    }  

    .view-more-members:hover {  
        background: rgba(16, 185, 129, 0.2);  
        border-style: solid;  
    }  

    .team-stats {  
        display: grid;  
        grid-template-columns: repeat(4, 1fr);  
        gap: 10px;  
        padding: 15px;  
        background: rgba(16, 185, 129, 0.05);  
        border: 1px solid rgba(16, 185, 129, 0.1);  
        border-radius: 8px;  
        margin-bottom: 15px;  
        position: relative;  
        z-index: 1;  
    }  

    .team-stats .stat {  
        display: flex;  
        align-items: center;  
        gap: 6px;  
        font-size: 12px;  
        color: #cbd5e1;  
        text-align: center;  
        flex-direction: column;  
    }  

    .team-stats .stat i {  
        color: #10b981;  
        font-size: 14px;  
    }  

    .team-requirements {  
        margin-bottom: 15px;  
        padding: 15px;  
        background: rgba(16, 185, 129, 0.05);  
        border-left: 3px solid #10b981;  
        border-radius: 8px;  
        position: relative;  
        z-index: 1;  
    }  

    .requirements-title {  
        font-size: 12px;  
        font-weight: 700;  
        color: #cbd5e1;  
        margin: 0 0 8px 0;  
        text-transform: uppercase;  
        letter-spacing: 0.5px;  
    }  

    .requirement-badges {  
        display: flex;  
        flex-wrap: wrap;  
        gap: 8px;  
    }  

    .requirement-badge {  
        display: inline-flex;  
        align-items: center;  
        gap: 4px;  
        padding: 4px 10px;  
        background: rgba(16, 185, 129, 0.15);  
        border-radius: 20px;  
        font-size: 11px;  
        font-weight: 600;  
        color: #86efac;  
    }  

    .requirement-badge i {  
        font-size: 9px;  
    }  

    .team-card-actions {  
        display: flex;  
        gap: 10px;  
        position: relative;  
        z-index: 1;  
    }  

    .btn-action-secondary,  
    .btn-action-primary {  
        flex: 1;  
        padding: 12px;  
        border: none;  
        border-radius: 8px;  
        font-weight: 600;  
        font-size: 13px;  
        cursor: pointer;  
        display: flex;  
        align-items: center;  
        justify-content: center;  
        gap: 6px;  
        transition: all 0.3s ease;  
    }  

    .btn-action-secondary {  
        background: rgba(16, 185, 129, 0.1);  
        border: 1px solid rgba(16, 185, 129, 0.2);  
        color: #86efac;  
    }  

    .btn-action-secondary:hover {  
        background: rgba(16, 185, 129, 0.2);  
        border-color: rgba(16, 185, 129, 0.4);  
        transform: translateY(-2px);  
    }  

    .btn-action-primary {  
        background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);  
        color: white;  
    }  

    .btn-action-primary:hover {  
        background: linear-gradient(135deg, #0d9668 0%, #0284c7 100%);  
        transform: translateY(-2px);  
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);  
    }  

    .empty-state {  
        text-align: center;  
        padding: 60px 20px;  
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.5) 0%, rgba(15, 23, 42, 0.6) 100%);  
        border: 1px dashed rgba(16, 185, 129, 0.1);  
        border-radius: 12px;  
    }  

    .empty-state-icon {  
        font-size: 60px;  
        color: rgba(16, 185, 129, 0.3);  
        margin-bottom: 15px;  
    }  

    .empty-state-title {  
        font-size: 18px;  
        font-weight: 700;  
        color: #cbd5e1;  
        margin: 0 0 10px 0;  
    }  

    .empty-state-description {  
        font-size: 13px;  
        color: #94a3b8;  
        margin: 0 0 20px 0;  
    }  

    /* Responsive */  
    @media (max-width: 1200px) {  
        .team-stats {  
            grid-template-columns: repeat(2, 1fr);  
        }  
    }  

    @media (max-width: 768px) {  
        .matching-grid {  
            grid-template-columns: 1fr;  
            gap: 15px;  
        }  

        .filters-panel {  
            display: none;  
            position: fixed;  
            top: 0;  
            left: 0;  
            right: 0;  
            bottom: 0;  
            z-index: 1000;  
            border-radius: 0;  
            max-height: 100vh;  
            overflow-y: auto;  
        }  

        .filters-panel.active {  
            display: flex;  
        }  

        .close-filter-btn {  
            display: block;  
        }  

        .team-avatar-group {  
            width: 100%;  
        }  

        .team-card-header {  
            flex-direction: column;  
            gap: 12px;  
        }  

        .team-avatar {  
            width: 40px;  
            height: 40px;  
        }  

        .match-score-badge {  
            width: 60px;  
            height: 60px;  
        }  

        .team-stats {  
            grid-template-columns: repeat(2, 1fr);  
        }  

        .team-card-actions {  
            flex-direction: column;  
        }  

        .btn-action-secondary,  
        .btn-action-primary {  
            width: 100%;  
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

    .team-card {  
        animation: slideInUp 0.6s ease-out;  
    }  

    .team-card:nth-child(2) {  
        animation-delay: 0.1s;  
    }  

    .team-card:nth-child(3) {  
        animation-delay: 0.2s;  
    }  

    .team-card:nth-child(4) {  
        animation-delay: 0.3s;  
    }  

    /* Scrollbar Styling */  
    .filters-panel::-webkit-scrollbar,  
    .team-members-preview::-webkit-scrollbar {  
        width: 6px;  
    }  

    .filters-panel::-webkit-scrollbar-track,  
    .team-members-preview::-webkit-scrollbar-track {  
        background: rgba(16, 185, 129, 0.05);  
        border-radius: 3px;  
    }  

    .filters-panel::-webkit-scrollbar-thumb,  
    .team-members-preview::-webkit-scrollbar-thumb {  
        background: rgba(16, 185, 129, 0.2);  
        border-radius: 3px;  
    }  

    .filters-panel::-webkit-scrollbar-thumb:hover,  
    .team-members-preview::-webkit-scrollbar-thumb:hover {  
        background: rgba(16, 185, 129, 0.3);  
    }  
</style>  

<!-- Modal untuk Join Request -->  
<div id="joinRequestModal" class="modal" style="display: none;">  
    <div class="modal-content">  
        <div class="modal-header">  
            <h2 class="modal-title">Ajukan Bergabung</h2>  
            <button class="modal-close" onclick="closeJoinModal()">  
                <i class="fas fa-times"></i>  
            </button>  
        </div>  

        <form id="joinRequestForm" class="modal-body">  
            <div class="form-group">  
                <label class="form-label">Pesan Motivasi</label>  
                <textarea class="form-control" placeholder="Ceritakan mengapa Anda ingin bergabung dengan tim ini..." rows="4"></textarea>  
            </div>  

            <div class="form-group">  
                <label class="form-label">Skill yang Anda Tawarkan</label>  
                <textarea class="form-control" placeholder="Deskripsikan skill dan pengalaman Anda..." rows="3"></textarea>  
            </div>  

            <div class="form-group">  
                <label class="form-label">Availability</label>  
                <select class="form-control">  
                    <option>Pilih Availability</option>  
                    <option>Part-time (5-10 jam/minggu)</option>  
                    <option>Part-time (10-20 jam/minggu)</option>  
                    <option>Full-time</option>  
                </select>  
            </div>  

            <div class="form-actions">  
                <button type="button" class="btn-secondary" onclick="closeJoinModal()">  
                    Batal  
                </button>  
                <button type="submit" class="btn-primary">  
                    <i class="fas fa-paper-plane"></i> Kirim Ajuan  
                </button>  
            </div>  
        </form>  
    </div>  
</div>  

<!-- Team Detail Modal -->  
<div id="teamDetailModal" class="modal" style="display: none;">  
    <div class="modal-content modal-lg">  
        <div class="modal-header">  
            <h2 class="modal-title" id="teamDetailName">Nama Tim</h2>  
            <button class="modal-close" onclick="closeTeamDetailModal()">  
                <i class="fas fa-times"></i>  
            </button>  
        </div>  

        <div class="modal-body" id="teamDetailContent">  
            <!-- Content will be loaded dynamically -->  
        </div>  
    </div>  
</div>  

<style>  
    .modal {  
        position: fixed;  
        top: 0;  
        left: 0;  
        right: 0;  
        bottom: 0;  
        background: rgba(0, 0, 0, 0.8);  
        display: flex;  
        align-items: center;  
        justify-content: center;  
        z-index: 2000;  
        padding: 20px;  
    }  

    .modal-content {  
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.95) 0%, rgba(15, 23, 42, 0.98) 100%);  
        border: 1px solid rgba(16, 185, 129, 0.2);  
        border-radius: 12px;  
        max-width: 600px;  
        width: 100%;  
        max-height: 90vh;  
        overflow-y: auto;  
        animation: slideInUp 0.3s ease-out;  
    }  

    .modal-content.modal-lg {  
        max-width: 900px;  
    }  

    .modal-header {  
        display: flex;  
        justify-content: space-between;  
        align-items: center;  
        padding: 25px;  
        border-bottom: 1px solid rgba(16, 185, 129, 0.1);  
        sticky: top 0;  
        background: rgba(15, 23, 42, 0.5);  
    }  

    .modal-title {  
        font-size: 18px;  
        font-weight: 700;  
        color: #e2e8f0;  
        margin: 0;  
    }  

    .modal-close {  
        background: transparent;  
        border: none;  
        color: #94a3b8;  
        font-size: 22px;  
        cursor: pointer;  
        transition: all 0.3s ease;  
    }  

    .modal-close:hover {  
        color: #10b981;  
        transform: rotate(90deg);  
    }  

    .modal-body {  
        padding: 25px;  
    }  

    .form-group {  
        margin-bottom: 20px;  
    }  

    .form-label {  
        display: block;  
        font-size: 13px;  
        font-weight: 700;  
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
        font-size: 13px;  
        font-family: inherit;  
        transition: all 0.3s ease;  
    }  

    .form-control:focus {  
        background: rgba(15, 23, 42, 0.8);  
        border-color: #10b981;  
        outline: none;  
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);  
    }  

    .form-actions {  
        display: flex;  
        gap: 10px;  
        margin-top: 25px;  
        padding-top: 20px;  
        border-top: 1px solid rgba(16, 185, 129, 0.1);  
    }  

    .btn-primary {  
        flex: 1;  
        padding: 12px 20px;  
        background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);  
        color: white;  
        border: none;  
        border-radius: 8px;  
        font-weight: 600;  
        cursor: pointer;  
        display: flex;  
        align-items: center;  
        justify-content: center;  
        gap: 8px;  
        transition: all 0.3s ease;  
    }  

    .btn-primary:hover {  
        background: linear-gradient(135deg, #0d9668 0%, #0284c7 100%);  
        transform: translateY(-2px);  
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);  
    }  
</style>  

<!-- Scripts -->  
<script>  
    // Toggle Filter Panel  
    function toggleFilterPanel() {  
        const panel = document.getElementById('filtersPanel');  
        panel.classList.toggle('active');  
    }  

    // Toggle View Mode  
    function toggleViewMode() {  
        const container = document.getElementById('teamsContainer');  
        container.style.display = container.style.display === 'grid' ? 'list' : 'grid';  
    }  

    // Filter Teams  
    function filterTeams() {  
        const searchQuery = document.getElementById('teamSearch').value.toLowerCase();  
        const teams = document.querySelectorAll('.team-card');  
        let visibleCount = 0;  

        teams.forEach(team => {  
            const text = team.textContent.toLowerCase();  
            if (text.includes(searchQuery)) {  
                team.style.display = 'block';  
                visibleCount++;  
            } else {  
                team.style.display = 'none';  
            }  
        });  

        // Update results count  
        document.getElementById('resultsCount').textContent = visibleCount;  

        // Show empty state if no results  
        const emptyState = document.getElementById('emptyState');  
        emptyState.style.display = visibleCount === 0 ? 'block' : 'none';  
    }  

    // Toggle Tech Filter  
    function toggleTechFilter(button) {  
        button.classList.toggle('active');  
        filterTeams();  
    }  

    // Update Min Match Score  
    function updateMinMatchScore() {  
        const value = event.target.value;  
        document.getElementById('minMatchScore').textContent = value;  
    }  

    // Reset Filters  
    function resetFilters() {  
        document.getElementById('teamSearch').value = '';  
        document.querySelectorAll('.tech-tag.active').forEach(tag => {  
            tag.classList.remove('active');  
        });  
        document.querySelectorAll('input[type="range"]').forEach(range => {  
            range.value = range.dataset.defaultValue ||             range.max;
        });
        document.getElementById('minMatchScore').textContent = '0';
        filterTeams();
    }

    // Sort Teams
    function sortTeams(sortBy) {
        const container = document.getElementById('teamsContainer');
        const teams = Array.from(document.querySelectorAll('.team-card'));

        teams.sort((a, b) => {
            switch(sortBy) {
                case 'match':
                    return parseInt(b.dataset.matchScore) - parseInt(a.dataset.matchScore);
                case 'latest':
                    return new Date(b.dataset.date) - new Date(a.dataset.date);
                case 'rating':
                    return parseFloat(b.dataset.rating) - parseFloat(a.dataset.rating);
                default:
                    return 0;
            }
        });

        container.innerHTML = '';
        teams.forEach(team => container.appendChild(team));
    }

    // Send Join Request
    function sendJoinRequest(button) {
        const modal = document.getElementById('joinRequestModal');
        modal.style.display = 'flex';
        modal.dataset.teamId = button.closest('.team-card').dataset.teamId || '1';
    }

    // Close Join Modal
    function closeJoinModal() {
        document.getElementById('joinRequestModal').style.display = 'none';
    }

    // View Team Details
    function viewTeamDetails(button) {
        const modal = document.getElementById('teamDetailModal');
        const teamCard = button.closest('.team-card');
        const teamName = teamCard.querySelector('.team-name').textContent;
        
        document.getElementById('teamDetailName').textContent = teamName;
        
        // Load team details (simplified - would be dynamic in real app)
        const detailContent = `
            <div class="team-detail-full">
                <div class="detail-section">
                    <h3>Tentang Tim</h3>
                    <p>${teamCard.querySelector('.team-description').textContent}</p>
                </div>

                <div class="detail-section">
                    <h3>Semua Anggota Tim</h3>
                    ${teamCard.querySelector('.team-members-preview').innerHTML}
                </div>

                <div class="detail-section">
                    <h3>Proyek Sebelumnya</h3>
                    <div class="projects-showcase">
                        <div class="project-item">
                            <h4>E-Commerce Platform</h4>
                            <p>Platform e-commerce dengan fitur payment gateway dan inventory management</p>
                            <div class="project-stats">
                                <span>Rating: 4.9/5</span>
                                <span>Completed: 2023</span>
                            </div>
                        </div>
                        <div class="project-item">
                            <h4>Social Media App</h4>
                            <p>Aplikasi media sosial dengan real-time messaging dan feed notifications</p>
                            <div class="project-stats">
                                <span>Rating: 4.8/5</span>
                                <span>Completed: 2023</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        document.getElementById('teamDetailContent').innerHTML = detailContent;
        modal.style.display = 'flex';
    }

    // Close Team Detail Modal
    function closeTeamDetailModal() {
        document.getElementById('teamDetailModal').style.display = 'none';
    }

    // Form submission
    document.getElementById('joinRequestForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        closeJoinModal();
        toastr.success('Ajuan bergabung telah dikirim!');
    });

    // Close modal when clicking outside
    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                this.style.display = 'none';
            }
        });
    });

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        filterTeams();
    });
</script>