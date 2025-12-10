<?php  
/**  
 * SkillSync - Project List  
 * Halaman daftar project untuk mahasiswa  
 */  
require_once(__DIR__ . '/../templates/header.php');
?>  

<div class="main-container">  
    <?php require_once(__DIR__ . '/../templates/sidebar.php'); ?> 

    <div class="main-wrapper">  
        <!-- Page Header -->  
        <div class="page-header" data-aos="fade-in">  
            <div>  
                <h1 class="page-title">Project List</h1>  
                <p class="page-subtitle">Temukan dan kelola project terbaik untuk tim Anda</p>  
            </div>  
            <div class="header-actions">  
                <button class="btn-header-action" onclick="toggleFilterPanel()" title="Filter">  
                    <i class="fas fa-filter"></i>  
                </button>  
                <button class="btn-header-action" onclick="toggleViewMode()" title="Change View">  
                    <i class="fas fa-th"></i>  
                </button>  
                <button class="btn-header-action btn-primary" onclick="openPostProjectModal()" title="Post Project">  
                    <i class="fas fa-plus"></i> Post Project  
                </button>  
            </div>  
        </div>  

        <!-- Main Content Grid -->  
        <div class="project-main-grid">  
            <!-- Sidebar Filters -->  
            <aside class="project-filters-panel" id="filtersPanel">  
                <div class="filter-header">  
                    <h3 class="filter-title">Filter Project</h3>  
                    <button class="close-filter-btn" onclick="toggleFilterPanel()">  
                        <i class="fas fa-times"></i>  
                    </button>  
                </div>  

                <!-- Search -->  
                <div class="filter-section">  
                    <input type="text" class="filter-search" placeholder="Cari project, klien..." id="projectSearch" onkeyup="filterProjects()">  
                </div>  

                <!-- Project Status Filter -->  
                <div class="filter-section">  
                    <label class="filter-label">Status Project</label>  
                    <div class="filter-options">  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterProjects()"> Open  
                        </label>  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterProjects()"> In Progress  
                        </label>  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterProjects()"> Completed  
                        </label>  
                        <label class="filter-checkbox">  
                            <input type="checkbox" onchange="filterProjects()"> On Hold  
                        </label>  
                    </div>  
                </div>  

                <!-- Project Type Filter -->  
                <div class="filter-section">  
                    <label class="filter-label">Tipe Project</label>  
                    <div class="filter-options">  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterProjects()"> Web Development  
                        </label>  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterProjects()"> Mobile Development  
                        </label>  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterProjects()"> Web Design  
                        </label>  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterProjects()"> Data Science  
                        </label>  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterProjects()"> DevOps  
                        </label>  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterProjects()"> AI/ML  
                        </label>  
                    </div>  
                </div>  

                <!-- Budget Range Filter -->  
                <div class="filter-section">  
                    <label class="filter-label">Budget Range</label>  
                    <div class="budget-range-filter">  
                        <input type="range" min="0" max="100000000" value="100000000" class="range-slider" onchange="updateBudgetRange()">  
                        <div class="range-value">  
                            Rp 0 - <span id="maxBudget">100,000,000</span>  
                        </div>  
                    </div>  
                </div>  

                <!-- Duration Filter -->  
                <div class="filter-section">  
                    <label class="filter-label">Durasi Project</label>  
                    <div class="filter-options">  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterProjects()"> < 1 Month  
                        </label>  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterProjects()"> 1-3 Months  
                        </label>  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterProjects()"> 3-6 Months  
                        </label>  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterProjects()"> 6+ Months  
                        </label>  
                    </div>  
                </div>  

                <!-- Experience Level Filter -->  
                <div class="filter-section">  
                    <label class="filter-label">Level Keahlian Dibutuhkan</label>  
                    <div class="filter-options">  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterProjects()"> Beginner  
                        </label>  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterProjects()"> Intermediate  
                        </label>  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterProjects()"> Advanced  
                        </label>  
                    </div>  
                </div>  

                <!-- Required Skills Filter -->  
                <div class="filter-section">  
                    <label class="filter-label">Skill yang Dibutuhkan</label>  
                    <div class="tech-stack-filter">  
                        <button class="tech-tag" data-tech="javascript" onclick="toggleTechFilter(this)">JavaScript</button>  
                        <button class="tech-tag" data-tech="react" onclick="toggleTechFilter(this)">React</button>  
                        <button class="tech-tag" data-tech="node" onclick="toggleTechFilter(this)">Node.js</button>  
                        <button class="tech-tag" data-tech="python" onclick="toggleTechFilter(this)">Python</button>  
                        <button class="tech-tag" data-tech="flutter" onclick="toggleTechFilter(this)">Flutter</button>  
                        <button class="tech-tag" data-tech="react-native" onclick="toggleTechFilter(this)">React Native</button>  
                        <button class="tech-tag" data-tech="docker" onclick="toggleTechFilter(this)">Docker</button>  
                        <button class="tech-tag" data-tech="aws" onclick="toggleTechFilter(this)">AWS</button>  
                    </div>  
                </div>  

                <!-- Client Rating Filter -->  
                <div class="filter-section">  
                    <label class="filter-label">Rating Klien</label>  
                    <div class="filter-options">  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterProjects()"> 4.5+ Stars  
                        </label>  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterProjects()"> 4.0+ Stars  
                        </label>  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterProjects()"> 3.5+ Stars  
                        </label>  
                        <label class="filter-checkbox">  
                            <input type="checkbox" checked onchange="filterProjects()"> All Ratings  
                        </label>  
                    </div>  
                </div>  

                <!-- Action Buttons -->  
                <div class="filter-actions">  
                    <button class="btn-secondary" onclick="resetProjectFilters()">  
                        <i class="fas fa-redo"></i> Reset Filter  
                    </button>  
                </div>  
            </aside>  

            <!-- Main Content -->  
            <div class="projects-content-section">  
                <!-- Top Bar -->  
                <div class="projects-topbar">  
                    <div class="results-info">  
                        <span id="resultsCount">12</span> project tersedia  
                    </div>  

                    <!-- View Toggle -->  
                    <div class="view-toggle">  
                        <button class="view-btn active" onclick="setProjectView('grid')" title="Grid View">  
                            <i class="fas fa-th"></i>  
                        </button>  
                        <button class="view-btn" onclick="setProjectView('list')" title="List View">  
                            <i class="fas fa-list"></i>  
                        </button>  
                    </div>  

                    <!-- Sort Options -->  
                    <div class="sort-options">  
                        <select class="sort-select" onchange="sortProjects(this.value)">  
                            <option value="recent">Terbaru</option>  
                            <option value="budget">Budget Tertinggi</option>  
                            <option value="deadline">Deadline Terdekat</option>  
                            <option value="rating">Rating Klien Tertinggi</option>  
                            <option value="views">Most Viewed</option>  
                        </select>  
                    </div>  
                </div>  

                <!-- Projects Container -->  
                <div class="projects-container grid-view" id="projectsContainer">  
                    <!-- Project Card 1 -->  
                    <div class="project-card" data-budget="50000000" data-rating="4.9">  
                        <div class="project-card-header">  
                            <div class="project-status-badge open">  
                                <i class="fas fa-circle"></i> Open  
                            </div>  
                            <button class="project-bookmark-btn" onclick="toggleBookmark(this)">  
                                <i class="far fa-bookmark"></i>  
                            </button>  
                        </div>  

                        <div class="project-type-tag">Web Development</div>  

                        <h3 class="project-title">E-Commerce Platform Development</h3>  

                        <p class="project-description">  
                            Kami mencari tim developer berpengalaman untuk membangun platform e-commerce lengkap dengan fitur payment gateway, inventory management, dan analytics dashboard. Project ini adalah prioritas tinggi dengan timeline 4 bulan.  
                        </p>  

                        <!-- Client Info -->  
                        <div class="client-info">  
                            <img src="/assets/images/avatar-client-1.png" alt="PT. TechStore" class="client-avatar">  
                            <div class="client-details">  
                                <h4 class="client-name">PT. TechStore Indonesia</h4>  
                                <div class="client-rating">  
                                    <i class="fas fa-star"></i>  
                                    <span>4.9/5</span>  
                                    <span class="rating-text">(45 reviews)</span>  
                                </div>  
                            </div>  
                        </div>  

                        <!-- Project Requirements -->  
                        <div class="project-requirements">  
                            <h4 class="req-title">Dibutuhkan:</h4>  
                            <div class="req-list">  
                                <span class="req-item">Frontend Developer</span>  
                                <span class="req-item">Backend Developer</span>  
                                <span class="req-item">Database Engineer</span>  
                            </div>  
                        </div>  

                        <!-- Tech Stack -->  
                        <div class="tech-stack">  
                            <span class="tech-chip">React</span>  
                            <span class="tech-chip">Node.js</span>  
                            <span class="tech-chip">PostgreSQL</span>  
                            <span class="tech-chip">AWS</span>  
                        </div>  

                        <!-- Project Details Grid -->  
                        <div class="project-details-grid">  
                            <div class="detail-item">  
                                <span class="detail-label">Budget</span>  
                                <span class="detail-value">Rp 50,000,000</span>  
                            </div>  
                            <div class="detail-item">  
                                <span class="detail-label">Duration</span>  
                                <span class="detail-value">4 Months</span>  
                            </div>  
                            <div class="detail-item">  
                                <span class="detail-label">Deadline</span>  
                                <span class="detail-value">30 Dec 2024</span>  
                            </div>  
                            <div class="detail-item">  
                                <span class="detail-label">Experience</span>  
                                <span class="detail-value">Advanced</span>  
                            </div>  
                        </div>  

                        <!-- Project Stats -->  
                        <div class="project-stats">  
                            <span class="stat">  
                                <i class="fas fa-eye"></i> 256 views  
                            </span>  
                            <span class="stat">  
                                <i class="fas fa-heart"></i> 18 interested  
                            </span>  
                            <span class="stat">  
                                <i class="fas fa-clock"></i> Posted 2 days ago  
                            </span>  
                        </div>  

                        <!-- Action Buttons -->  
                        <div class="project-card-actions">  
                            <button class="btn-action-outline" onclick="viewProjectDetails(this)">  
                                <i class="fas fa-eye"></i> View Details  
                            </button>  
                            <button class="btn-action-primary" onclick="applyProject(this)">  
                                <i class="fas fa-check-circle"></i> Apply Now  
                            </button>  
                        </div>  
                    </div>  

                    <!-- Project Card 2 -->  
                    <div class="project-card" data-budget="30000000" data-rating="4.7">  
                        <div class="project-card-header">  
                            <div class="project-status-badge in-progress">  
                                <i class="fas fa-circle"></i> In Progress  
                            </div>  
                            <button class="project-bookmark-btn" onclick="toggleBookmark(this)">  
                                <i class="far fa-bookmark"></i>  
                            </button>  
                        </div>  

                        <div class="project-type-tag">Mobile Development</div>  

                        <h3 class="project-title">Fitness Tracking Mobile App</h3>  

                        <p class="project-description">  
                            Aplikasi fitness tracking dengan real-time workout monitoring, social features, dan integration dengan wearable devices. Butuh tim yang berpengalaman dengan React Native dan health APIs.  
                        </p>  

                        <!-- Client Info -->  
                        <div class="client-info">  
                            <img src="/assets/images/avatar-client-2.png" alt="HealthFit" class="client-avatar">  
                            <div class="client-details">  
                                <h4 class="client-name">HealthFit Startup</h4>  
                                <div class="client-rating">  
                                    <i class="fas fa-star"></i>  
                                    <span>4.7/5</span>  
                                    <span class="rating-text">(32 reviews)</span>  
                                </div>  
                            </div>  
                        </div>  

                        <!-- Project Requirements -->  
                        <div class="project-requirements">  
                            <h4 class="req-title">Dibutuhkan:</h4>  
                            <div class="req-list">  
                                <span class="req-item">Mobile Developer</span>  
                                <span class="req-item">Backend Developer</span>  
                            </div>  
                        </div>  

                        <!-- Tech Stack -->  
                        <div class="tech-stack">  
                            <span class="tech-chip">React Native</span>  
                            <span class="tech-chip">Firebase</span>  
                            <span class="tech-chip">Node.js</span>  
                            <span class="tech-chip">MongoDB</span>  
                        </div>  

                        <!-- Project Details Grid -->  
                        <div class="project-details-grid">  
                            <div class="detail-item">  
                                <span class="detail-label">Budget</span>  
                                <span class="detail-value">Rp 30,000,000</span>  
                            </div>  
                            <div class="detail-item">  
                                <span class="detail-label">Duration</span>  
                                <span class="detail-value">3 Months</span>  
                            </div>  
                            <div class="detail-item">  
                                <span class="detail-label">Deadline</span>  
                                <span class="detail-value">15 Dec 2024</span>  
                            </div>  
                            <div class="detail-item">  
                                <span class="detail-label">Experience</span>  
                                <span class="detail-value">Intermediate</span>  
                            </div>  
                        </div>  

                        <!-- Project Stats -->  
                        <div class="project-stats">  
                            <span class="stat">  
                                <i class="fas fa-eye"></i> 189 views  
                            </span>  
                            <span class="stat">  
                                <i class="fas fa-heart"></i> 12 interested  
                            </span>  
                            <span class="stat">  
                                <i class="fas fa-clock"></i> Posted 5 days ago  
                            </span>  
                        </div>  

                        <!-- Action Buttons -->  
                        <div class="project-card-actions">  
                            <button class="btn-action-outline" onclick="viewProjectDetails(this)">  
                                <i class="fas fa-eye"></i> View Details  
                            </button>  
                            <button class="btn-action-primary" onclick="applyProject(this)">  
                                <i class="fas fa-check-circle"></i> Apply Now  
                            </button>  
                        </div>  
                    </div>  

                    <!-- Project Card 3 -->  
                    <div class="project-card" data-budget="75000000" data-rating="4.8">  
                        <div class="project-card-header">  
                            <div class="project-status-badge open">  
                                <i class="fas fa-circle"></i> Open  
                            </div>  
                            <button class="project-bookmark-btn" onclick="toggleBookmark(this)">  
                                <i class="far fa-bookmark"></i>  
                            </button>  
                        </div>  

                        <div class="project-type-tag">Web Design</div>  

                        <h3 class="project-title">Corporate Website Redesign</h3>  

                        <p class="project-description">  
                            Redesign lengkap website korporat dengan fokus pada UX/UI improvement, responsive design, dan performance optimization. Timeline 2 bulan, budget flexible berdasarkan proposal.  
                        </p>  

                        <!-- Client Info -->  
                        <div class="client-info">  
                            <img src="/assets/images/avatar-client-3.png" alt="Global Corp" class="client-avatar">  
                            <div class="client-details">  
                                <h4 class="client-name">PT. Global Corporation</h4>  
                                <div class="client-rating">  
                                    <i class="fas fa-star"></i>  
                                    <span>4.8/5</span>  
                                    <span class="rating-text">(28 reviews)</span>  
                                </div>  
                            </div>  
                        </div>  

                        <!-- Project Requirements -->  
                        <div class="project-requirements">  
                            <h4 class="req-title">Dibutuhkan:</h4>  
                            <div class="req-list">  
                                <span class="req-item">UI/UX Designer</span>  
                                <span class="req-item">Frontend Developer</span>  
                            </div>  
                        </div>  

                        <!-- Tech Stack -->  
                        <div class="tech-stack">  
                            <span class="tech-chip">Figma</span>  
                            <span class="tech-chip">React</span>  
                            <span class="tech-chip">Next.js</span>  
                            <span class="tech-chip">Tailwind CSS</span>  
                        </div>  

                        <!-- Project Details Grid -->  
                        <div class="project-details-grid">  
                            <div class="detail-item">  
                                <span class="detail-label">Budget</span>  
                                <span class="detail-value">Rp 75,000,000</span>  
                            </div>  
                            <div class="detail-item">  
                                <span class="detail-label">Duration</span>  
                                <span class="detail-value">2 Months</span>  
                            </div>  
                            <div class="detail-item">  
                                <span class="detail-label">Deadline</span>  
                                <span class="detail-value">10 Dec 2024</span>  
                            </div>  
                            <div class="detail-item">  
                                <span class="detail-label">Experience</span>  
                                <span class="detail-value">Advanced</span>  
                            </div>  
                        </div>  

                        <!-- Project Stats -->  
                        <div class="project-stats">  
                            <span class="stat">  
                                <i class="fas fa-eye"></i> 342 views  
                            </span>  
                            <span class="stat">  
                                <i class="fas fa-heart"></i> 28 interested  
                            </span>  
                            <span class="stat">  
                                <i class="fas fa-clock"></i> Posted 1 day ago  
                            </span>  
                        </div>  

                        <!-- Action Buttons -->  
                        <div class="project-card-actions">  
                            <button class="btn-action-outline" onclick="viewProjectDetails(this)">  
                                <i class="fas fa-eye"></i> View Details  
                            </button>  
                            <button class="btn-action-primary" onclick="applyProject(this)">  
                                <i class="fas fa-check-circle"></i> Apply Now  
                            </button>  
                        </div>  
                    </div>  

                    <!-- Project Card 4 -->  
                    <div class="project-card" data-budget="100000000" data-rating="4.9">  
                        <div class="project-card-header">  
                            <div class="project-status-badge open">  
                                <i class="fas fa-circle"></i> Open  
                            </div>  
                            <button class="project-bookmark-btn" onclick="toggleBookmark(this)">  
                                <i class="far fa-bookmark"></i>  
                            </button>  
                        </div>  

                        <div class="project-type-tag">Data Science</div>  

                        <h3 class="project-title">Machine Learning Prediction System</h3>  

                        <p class="project-description">  
                            Mengembangkan sistem prediksi menggunakan machine learning untuk forecasting demand di supply chain. Dataset besar, butuh expertise dalam data processing dan model optimization.  
                        </p>  

                        <!-- Client Info -->  
                        <div class="client-info">  
                            <img src="/assets/images/avatar-client-4.png" alt="Supply Chain Plus" class="client-avatar">  
                            <div class="client-details">  
                                <h4 class="client-name">Supply Chain Plus</h4>  
                                <div class="client-rating">  
                                    <i class="fas fa-star"></i>  
                                    <span>4.9/5</span>  
                                    <span class="rating-text">(56 reviews)</span>  
                                </div>  
                            </div>  
                        </div>  

                        <!-- Project Requirements -->  
                        <div class="project-requirements">  
                            <h4 class="req-title">Dibutuhkan:</h4>  
                            <div class="req-list">  
                                <span class="req-item">ML Engineer</span>  
                                <span class="req-item">Data Scientist</span>  
                                <span class="req-item">Python Developer</span>  
                            </div>  
                        </div>  

                        <!-- Tech Stack -->  
                        <div class="tech-stack">  
                            <span class="tech-chip">Python</span>  
                            <span class="tech-chip">TensorFlow</span>  
                            <span class="tech-chip">Pandas</span>  
                            <span class="tech-chip">Scikit-learn</span>  
                        </div>  

                        <!-- Project Details Grid -->  
                        <div class="project-details-grid">  
                            <div class="detail-item">  
                                <span class="detail-label">Budget</span>  
                                <span class="detail-value">Rp 100,000,000</span>  
                            </div>  
                            <div class="detail-item">  
                                <span class="detail-label">Duration</span>  
                                <span class="detail-value">6 Months</span>  
                            </div>  
                            <div class="detail-item">  
                                <span class="detail-label">Deadline</span>  
                                <span class="detail-value">28 Feb 2025</span>  
                            </div>  
                            <div class="detail-item">  
                                <span class="detail-label">Experience</span>  
                                <span class="detail-value">Advanced</span>  
                            </div>  
                        </div>  

                        <!-- Project Stats -->  
                        <div class="project-stats">  
                            <span class="stat">  
                                <i class="fas fa-eye"></i> 512 views  
                            </span>  
                            <span class="stat">  
                                <i class="fas fa-heart"></i> 42 interested  
                            </span>  
                            <span class="stat">  
                                <i class="fas fa-clock"></i> Posted 3 days ago  
                            </span>  
                        </div>  

                        <!-- Action Buttons -->  
                        <div class="project-card-actions">  
                            <button class="btn-action-outline" onclick="viewProjectDetails(this)">  
                                <i class="fas fa-eye"></i> View Details  
                            </button>  
                            <button class="btn-action-primary" onclick="applyProject(this)">  
                                <i class="fas fa-check-circle"></i> Apply Now  
                            </button>  
                        </div>  
                    </div>  

                    <!-- Project Card 5 -->  
                    <div class="project-card" data-budget="40000000" data-rating="4.6">  
                        <div class="project-card-header">  
                            <div class="project-status-badge on-hold">  
                                <i class="fas fa-circle"></i> On Hold  
                            </div>  
                            <button class="project-bookmark-btn" onclick="toggleBookmark(this)">  
                                <i class="far fa-bookmark"></i>  
                            </button>  
                        </div>  

                        <div class="project-type-tag">DevOps</div>  

                        <h3 class="project-title">Cloud Infrastructure Setup & Migration</h3>  

                        <p class="project-description">  
                            Migrasi infrastruktur dari on-premise ke cloud (AWS). Setup CI/CD pipeline, containerization, monitoring, dan documentation lengkap. Project ini akan dimulai Q1 2025.  
                        </p>  

                        <!-- Client Info -->  
                        <div class="client-info">  
                            <img src="/assets/images/avatar-client-5.png" alt="Enterprise Systems" class="client-avatar">  
                            <div class="client-details">  
                                <h4 class="client-name">Enterprise Systems Ltd</h4>  
                                <div class="client-rating">  
                                    <i class="fas fa-star"></i>  
                                    <span>4.6/5</span>  
                                    <span class="rating-text">(21 reviews)</span>  
                                </div>  
                            </div>  
                        </div>  

                        <!-- Project Requirements -->  
                        <div class="project-requirements">  
                            <h4 class="req-title">Dibutuhkan:</h4>  
                            <div class="req-list">  
                                <span class="req-item">DevOps Engineer</span>  
                                <span class="req-item">Cloud Architect</span>  
                            </div>  
                        </div>  

                        <!-- Tech Stack -->  
                        <div class="tech-stack">  
                            <span class="tech-chip">AWS</span>  
                            <span class="tech-chip">Docker</span>  
                            <span class="tech-chip">Kubernetes</span>  
                            <span class="tech-chip">Jenkins</span>  
                        </div>  

                        <!-- Project Details Grid -->  
                        <div class="project-details-grid">  
                            <div class="detail-item">  
                                <span class="detail-label">Budget</span>  
                                <span class="detail-value">Rp 40,000,000</span>  
                            </div>  
                            <div class="detail-item">  
                                <span class="detail-label">Duration</span>  
                                <span class="detail-value">5 Months</span>  
                            </div>  
                            <div class="detail-item">  
                                <span class="detail-label">Deadline</span>  
                                <span class="detail-value">31 May 2025</span>  
                            </div>  
                            <div class="detail-item">  
                                <span class="detail-label">Experience</span>  
                                <span class="detail-value">Advanced</span>  
                            </div>  
                        </div>  

                        <!-- Project Stats -->  
                        <div class="project-stats">  
                            <span class="stat">  
                                <i class="fas fa-eye"></i> 198 views  
                            </span>  
                            <span class="stat">  
                                <i class="fas fa-heart"></i> 15 interested  
                            </span>  
                            <span class="stat">  
                                <i class="fas fa-clock"></i> Posted 1 week ago  
                            </span>  
                        </div>  

                        <!-- Action Buttons -->  
                        <div class="project-card-actions">  
                            <button class="btn-action-outline" onclick="viewProjectDetails(this)">  
                                <i class="fas fa-eye"></i> View Details  
                            </button>  
                            <button class="btn-action-primary" onclick="applyProject(this)">  
                                <i class="fas fa-check-circle"></i> Apply Now  
                            </button>  
                        </div>  
                    </div>  

                    <!-- Project Card 6 -->  
                    <div class="project-card" data-budget="25000000" data-rating="4.8">  
                        <div class="project-card-header">  
                            <div class="project-status-badge open">  
                                <i class="fas fa-circle"></i> Open  
                            </div>  
                            <button class="project-bookmark-btn" onclick="toggleBookmark(this)">  
                                <i class="far fa-bookmark"></i>  
                            </button>  
                        </div>  

                        <div class="project-type-tag">Web Development</div>  

                        <h3 class="project-title">API Integration & Backend Enhancement</h3>  

                        <p class="project-description">  
                            Tambahan fitur API integration, optimization, dan enhancement untuk backend system yang sudah existing. Butuh senior developer dengan pengalaman REST API dan microservices.  
                        </p>  

                        <!-- Client Info -->  
                        <div class="client-info">  
                            <img src="/assets/images/avatar-client-6.png" alt="Digital Solutions" class="client-avatar">  
                            <div class="client-details">  
                                <h4 class="client-name">Digital Solutions Inc</h4>  
                                <div class="client-rating">  
                                    <i class="fas fa-star"></i>  
                                    <span>4.8/5</span>  
                                    <span class="rating-text">(35 reviews)</span>  
                                </div>  
                            </div>  
                        </div>  

                        <!-- Project Requirements -->  
                        <div class="project-requirements">  
                            <h4 class="req-title">Dibutuhkan:</h4>  
                            <div class="req-list">  
                                <span class="req-item">Backend Developer</span>  
                            </div>  
                        </div>  

                        <!-- Tech Stack -->  
                        <div class="tech-stack">  
                            <span class="tech-chip">Node.js</span>  
                            <span class="tech-chip">Express</span>  
                            <span class="tech-chip">PostgreSQL</span>  
                            <span class="tech-chip">Redis</span>  
                        </div>  

                        <!-- Project Details Grid -->  
                        <div class="project-details-grid">  
                            <div class="detail-item">  
                                <span class="detail-label">Budget</span>  
                                <span class="detail-value">Rp 25,000,000</span>  
                            </div>  
                            <div class="detail-item">  
                                <span class="detail-label">Duration</span>  
                                <span class="detail-value">1.5 Months</span>  
                            </div>  
                            <div class="detail-item">  
                                <span class="detail-label">Deadline</span>  
                                <span class="detail-value">15 Nov 2024</span>  
                            </div>  
                            <div class="detail-item">  
                                <span class="detail-label">Experience</span>  
                                <span class="detail-value">Advanced</span>  
                            </div>  
                        </div>  

                        <!-- Project Stats -->  
                        <div class="project-stats">  
                            <span class="stat">  
                                <i class="fas fa-eye"></i> 234 views  
                            </span>  
                            <span class="stat">  
                                <i class="fas fa-heart"></i> 22 interested  
                            </span>  
                            <span class="stat">  
                                <i class="fas fa-clock"></i> Posted 4 days ago  
                            </span>  
                        </div>  

                        <!-- Action Buttons -->  
                        <div class="project-card-actions">  
                            <button class="btn-action-outline" onclick="viewProjectDetails(this)">  
                                <i class="fas fa-eye"></i> View Details  
                            </button>  
                            <button class="btn-action-primary" onclick="applyProject(this)">  
                                <i class="fas fa-check-circle"></i> Apply Now  
                            </button>  
                        </div>  
                    </div>  
                </div>  

                <!-- Empty State -->  
                <div class="empty-state" id="emptyState" style="display: none;">  
                    <div class="empty-state-icon">  
                        <i class="fas fa-search"></i>  
                    </div>  
                    <h3 class="empty-state-title">Tidak ada project yang ditemukan</h3>  
                    <p class="empty-state-description">  
                        Coba ubah filter atau cari dengan keyword berbeda  
                    </p>  
                    <button class="btn-primary" onclick="resetProjectFilters()">  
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

    .project-main-grid {  
        display: grid;  
        grid-template-columns: 300px 1fr;  
        gap: 25px;  
        margin-bottom: 30px;  
    }  

    .project-filters-panel {  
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

    .budget-range-filter {  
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

    .filter-actions {  
        display: flex;  
        gap: 10px;  
        margin-top: 10px;  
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

    .projects-content-section {  
        display: flex;  
        flex-direction: column;  
        gap: 20px;  
    }  

    .projects-topbar {  
        display: flex;  
        justify-content: space-between;  
        align-items: center;  
        padding: 15px 20px;  
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.5) 0%, rgba(15, 23, 42, 0.6) 100%);  
        border: 1px solid rgba(16, 185, 129, 0.1);  
        border-radius: 10px;  
        flex-wrap: wrap;  
        gap: 15px;  
    }  

    .results-info {  
        font-size: 13px;  
        color: #cbd5e1;  
    }  

    .results-info strong {  
        color: #86efac;  
        font-weight: 700;  
    }  

    .view-toggle {  
        display: flex;  
        gap: 8px;  
        background: rgba(15, 23, 42, 0.5);  
        border: 1px solid rgba(16, 185, 129, 0.1);  
        border-radius: 6px;  
        padding: 4px;  
    }  

    .view-btn {  
        padding: 6px 10px;  
        background: transparent;  
        border: none;  
        color: #94a3b8;  
        font-size: 14px;  
        cursor: pointer;  
        border-radius: 4px;  
        transition: all 0.3s ease;  
    }  

    .view-btn:hover,  
    .view-btn.active {  
        background: rgba(16, 185, 129, 0.2);  
        color: #86efac;  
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

    .projects-container {  
        display: grid;  
        gap: 20px;  
    }  

    .projects-container.grid-view {  
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));  
    }  

    .projects-container.list-view {  
        grid-template-columns: 1fr;  
    }  

    .project-card {  
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);  
        border: 1px solid rgba(16, 185, 129, 0.1);  
        border-radius: 12px;  
        padding: 25px;  
        transition: all 0.3s ease;  
        position: relative;  
        overflow: hidden;  
        display: flex;  
        flex-direction: column;  
    }  

    .project-card::before {  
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

    .project-card:hover {  
        border-color: rgba(16, 185, 129, 0.3);  
        box-shadow: 0 15px 40px rgba(16, 185, 129, 0.15);  
        transform: translateY(-5px);  
    }  

    .project-card:hover::before {  
        top: -30%;  
        right: -30%;  
    }  

    .project-card-header {  
        display: flex;  
        justify-content: space-between;  
        align-items: flex-start;  
        margin-bottom: 15px;  
        position: relative;  
        z-index: 1;  
    }  

    .project-status-badge {  
        display: inline-flex;  
        align-items: center;  
        gap: 6px;  
        padding: 6px 12px;  
        border-radius: 20px;  
        font-size: 11px;  
        font-weight: 700;  
        text-transform: uppercase;  
        letter-spacing: 0.3px;  
    }  

    .project-status-badge i {  
        font-size: 6px;  
    }  

    .project-status-badge.open {  
        background: rgba(16, 185, 129, 0.2);  
        color: #86efac;  
    }  

    .project-status-badge.in-progress {  
        background: rgba(59, 130, 246, 0.2);  
        color: #93c5fd;  
    }  

    .project-status-badge.completed {  
        background: rgba(34, 197, 94, 0.2);  
        color: #bbf7d0;  
    }  

    .project-status-badge.on-hold {  
        background: rgba(245, 158, 11, 0.2);  
        color: #fcd34d;  
    }  

    .project-bookmark-btn {  
        padding: 8px;  
        background: transparent;  
        border: none;  
        color: #94a3b8;  
        font-size: 16px;  
        cursor: pointer;  
        border-radius: 6px;  
        transition: all 0.3s ease;  
    }  

    .project-bookmark-btn:hover {  
        background: rgba(16, 185, 129, 0.1);  
        color: #86efac;  
    }  

    .project-bookmark-btn.bookmarked {  
        color: #f59e0b;  
    }  

    .project-type-tag {  
        display: inline-block;  
        padding: 4px 10px;  
        background: rgba(16, 185, 129, 0.1);  
        border: 1px solid rgba(16, 185, 129, 0.2);  
        border-radius: 6px;  
        font-size: 11px;  
        font-weight: 600;  
        color: #86efac;  
        text-transform: uppercase;  
        letter-spacing: 0.3px;  
        margin-bottom: 12px;  
        position: relative;  
        z-index: 1;  
    }  

    .project-title {  
        font-size: 18px;  
        font-weight: 700;  
        color: #e2e8f0;  
        margin: 0 0 12px 0;  
        line-height: 1.4;  
        position: relative;  
        z-index: 1;  
    }  

    .project-description {  
        font-size: 13px;  
        color: #cbd5e1;  
        line-height: 1.6;  
        margin-bottom: 20px;  
        position: relative;  
        z-index: 1;  
    }  

    .client-info {  
        display: flex;  
        align-items: center;  
        gap: 12px;  
        padding: 15px;  
        background: rgba(16, 185, 129, 0.05);  
        border: 1px solid rgba(16, 185, 129, 0.1);  
        border-radius: 8px;  
        margin-bottom: 15px;  
        position: relative;  
        z-index: 1;  
    }  

    .client-avatar {  
        width: 45px;  
        height: 45px;  
        border-radius: 8px;  
        object-fit: cover;  
        flex-shrink: 0;  
    }  

    .client-details {  
        flex: 1;  
        min-width: 0;  
    }  

    .client-name {  
        font-size: 12px;  
        font-weight: 700;  
        color: #e2e8f0;  
        margin: 0 0 4px 0;  
        white-space: nowrap;  
        overflow: hidden;  
        text-overflow: ellipsis;  
    }  

    .client-rating {  
        font-size: 11px;  
        color: #94a3b8;  
        margin: 0;  
        display: flex;  
        align-items: center;  
        gap: 4px;  
    }  

    .client-rating i {  
        color: #f59e0b;  
        font-size: 10px;  
    }  

    .rating-text {  
        color: #94a3b8;  
    }  

    .project-requirements {  
        margin-bottom: 15px;  
        padding: 12px;  
        background: rgba(16, 185, 129, 0.05);  
        border-left: 3px solid #10b981;  
        border-radius: 6px;  
        position: relative;  
        z-index: 1;  
    }  

    .req-title {  
        font-size: 11px;  
        font-weight: 700;  
        color: #cbd5e1;  
        margin: 0 0 8px 0;  
        text-transform: uppercase;  
        letter-spacing: 0.3px;  
    }  

    .req-list {  
        display: flex;  
        flex-wrap: wrap;  
        gap: 6px;  
    }  

    .req-item {  
        display: inline-block;  
        padding: 4px 10px;  
        background: rgba(16, 185, 129, 0.15);  
        border-radius: 4px;  
        font-size: 11px;  
        font-weight: 600;  
        color: #86efac;  
    }  

    .tech-stack {  
        display: flex;  
        flex-wrap: wrap;  
        gap: 8px;  
        margin-bottom: 15px;  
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

    .project-details-grid {  
        display: grid;  
        grid-template-columns: repeat(2, 1fr);  
        gap: 10px;  
        padding: 15px;  
        background: rgba(16, 185, 129, 0.05);  
        border: 1px solid rgba(16, 185, 129, 0.1);  
        border-radius: 8px;  
        margin-bottom: 15px;  
        position: relative;  
        z-index: 1;  
    }  

    .detail-item {  
        display: flex;  
        flex-direction: column;  
    }  

    .detail-label {  
        font-size: 10px;  
        color: #94a3b8;  
        text-transform: uppercase;  
        letter-spacing: 0.3px;  
        margin-bottom: 4px;  
    }  

    .detail-value {  
        font-size: 13px;  
        font-weight: 700;  
        color: #86efac;  
    }  

    .project-stats {  
        display: flex;  
        flex-wrap: wrap;  
        gap: 15px;  
        padding: 12px 0;  
        border-top: 1px solid rgba(16, 185, 129, 0.1);  
        border-bottom: 1px solid rgba(16, 185, 129, 0.1);  
        margin-bottom: 15px;  
        font-size: 12px;  
        color: #94a3b8;  
        position: relative;  
        z-index: 1;  
    }  

    .stat {  
        display: flex;  
        align-items: center;  
        gap: 6px;  
    }  

    .stat i {  
        color: #10b981;  
        font-size: 12px;  
    }  

    .project-card-actions {  
        display: flex;  
        gap: 10px;  
        position: relative;  
        z-index: 1;  
        margin-top: auto;  
    }  

    .btn-action-outline,  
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

    .btn-action-outline {  
        background: rgba(16, 185, 129, 0.1);  
        border: 1px solid rgba(16, 185, 129, 0.2);  
        color: #86efac;  
    }  

    .btn-action-outline:hover {  
        background: rgba(16, 185, 129, 0.2);  
        border-color: rgba(16, 185, 129, 0.4);  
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
        grid-column: 1 / -1;  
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
        .project-details-grid {  
            grid-template-columns: 1fr;  
        }  
    }  

    @media (max-width: 768px) {  
        .project-main-grid {  
            grid-template-columns: 1fr;  
            gap: 15px;  
        }  

        .project-filters-panel {  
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

        .project-filters-panel.active {  
            display: flex;  
        }  

        .close-filter-btn {  
            display: block;  
        }  

        .projects-container.grid-view {  
            grid-template-columns: 1fr;  
        }  

        .projects-topbar {  
            flex-direction: column;  
            align-items: stretch;  
        }  

        .view-toggle,  
        .sort-options {  
            width: 100%;  
        }  

        .sort-select {  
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

    .project-card {  
        animation: slideInUp 0.6s ease-out;  
    }  

    .project-card:nth-child(2) {  
        animation-delay: 0.1s;  
    }  

    .project-card:nth-child(3) {  
        animation-delay: 0.2s;  
    }  

    .project-card:nth-child(4) {  
        animation-delay: 0.3s;  
    }  

    .project-card:nth-child(5) {  
        animation-delay: 0.4s;  
    }  

    .project-card:nth-child(6) {  
        animation-delay: 0.5s;  
    }  

    /* Scrollbar Styling */  
    .project-filters-panel::-webkit-scrollbar {  
        width: 6px;  
    }  

    .project-filters-panel::-webkit-scrollbar-track {  
        background: rgba(16, 185, 129, 0.05);  
        border-radius: 3px;  
    }  

    .project-filters-panel::-webkit-scrollbar-thumb {  
        background: rgba(16, 185, 129, 0.2);  
        border-radius: 3px;  
    }  

    .project-filters-panel::-webkit-scrollbar-thumb:hover {  
        background: rgba(16, 185, 129, 0.3);  
    }  
</style>  

<!-- Project Detail Modal -->  
<div id="projectDetailModal" class="modal" style="display: none;">  
    <div class="modal-content modal-lg">  
        <div class="modal-header">  
            <h2 class="modal-title" id="projectDetailTitle">Project Title</h2>  
            <button class="modal-close" onclick="closeProjectDetailModal()">  
                <i class="fas fa-times"></i>  
            </button>  
        </div>  

        <div class="modal-body" id="projectDetailContent">  
            <!-- Content loaded dynamically -->  
        </div>  
    </div>  
</div>  

<!-- Apply Project Modal -->  
<div id="applyProjectModal" class="modal" style="display: none;">  
    <div class="modal-content">  
        <div class="modal-header">  
            <h2 class="modal-title">Apply for Project</h2>  
            <button class="modal-close" onclick="closeApplyModal()">  
                <i class="fas fa-times"></i>  
            </button>  
        </div>  

        <form id="applyProjectForm" class="modal-body">  
            <div class="form-group">  
                <label class="form-label">Project</label>  
                <input type="text" class="form-control" id="projectNameInput" readonly>  
            </div>  

            <div class="form-group">  
                <label class="form-label">Tim / Individual</label>  
                <select class="form-control" required>  
                    <option value="">Pilih Tim atau Apply Sebagai Individual</option>  
                    <option value="tech-squad">Tech Innovators Squad</option>  
                    <option value="mobile-masters">Mobile Masters</option>  
                    <option value="self">Apply as Individual</option>  
                </select>  
            </div>  

            <div class="form-group">  
                <label class="form-label">Proposal Singkat</label>  
                <textarea class="form-control" placeholder="Jelaskan mengapa tim Anda cocok untuk project ini..." rows="4" required></textarea>  
            </div>  

            <div class="form-group">  
                <label class="form-label">Timeline                <input type="text" class="form-control" placeholder="e.g., Can start immediately, available for 4 months">
            </div>

            <div class="form-group">
                <label class="form-label">Portofolio / Referensi (Optional)</label>
                <input type="url" class="form-control" placeholder="Link ke portfolio atau project sebelumnya">
            </div>

            <div class="form-group">
                <label class="form-label">Expected Budget (Optional)</label>
                <input type="number" class="form-control" placeholder="Jika berbeda dari yang ditawarkan">
            </div>

            <div class="form-actions">
                <button type="button" class="btn-secondary" onclick="closeApplyModal()">
                    Batal
                </button>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-paper-plane"></i> Submit Application
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Post Project Modal -->
<div id="postProjectModal" class="modal" style="display: none;">
    <div class="modal-content modal-lg">
        <div class="modal-header">
            <h2 class="modal-title">Post New Project</h2>
            <button class="modal-close" onclick="closePostProjectModal()">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="postProjectForm" class="modal-body">
            <div class="form-section">
                <h4 class="form-section-title">Basic Information</h4>

                <div class="form-group">
                    <label class="form-label">Project Title *</label>
                    <input type="text" class="form-control" placeholder="e.g., E-Commerce Platform Development" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Project Description *</label>
                    <textarea class="form-control" placeholder="Jelaskan detail project Anda..." rows="5" required></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Project Type *</label>
                        <select class="form-control" required>
                            <option value="">Select Type</option>
                            <option value="web">Web Development</option>
                            <option value="mobile">Mobile Development</option>
                            <option value="design">Web Design</option>
                            <option value="data">Data Science</option>
                            <option value="devops">DevOps</option>
                            <option value="ai">AI/ML</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Experience Level Required *</label>
                        <select class="form-control" required>
                            <option value="">Select Level</option>
                            <option value="beginner">Beginner</option>
                            <option value="intermediate">Intermediate</option>
                            <option value="advanced">Advanced</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h4 class="form-section-title">Requirements & Skills</h4>

                <div class="form-group">
                    <label class="form-label">Required Skills *</label>
                    <div class="skills-input-group">
                        <input type="text" class="form-control" placeholder="Type skill and press Enter" id="skillInput">
                        <button type="button" class="btn-secondary" onclick="addSkill()">Add</button>
                    </div>
                    <div class="skills-list" id="skillsList">
                        <span class="skill-badge">React <button type="button" class="remove-skill" onclick="this.parentElement.remove()">×</button></span>
                        <span class="skill-badge">Node.js <button type="button" class="remove-skill" onclick="this.parentElement.remove()">×</button></span>
                        <span class="skill-badge">PostgreSQL <button type="button" class="remove-skill" onclick="this.parentElement.remove()">×</button></span>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Required Positions *</label>
                    <div class="positions-input-group">
                        <input type="text" class="form-control" placeholder="e.g., Frontend Developer" id="positionInput">
                        <button type="button" class="btn-secondary" onclick="addPosition()">Add</button>
                    </div>
                    <div class="positions-list" id="positionsList">
                        <span class="position-badge">Frontend Developer <button type="button" class="remove-position" onclick="this.parentElement.remove()">×</button></span>
                        <span class="position-badge">Backend Developer <button type="button" class="remove-position" onclick="this.parentElement.remove()">×</button></span>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h4 class="form-section-title">Budget & Timeline</h4>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Budget (IDR) *</label>
                        <input type="number" class="form-control" placeholder="e.g., 50000000" min="0" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Duration (Months) *</label>
                        <input type="number" class="form-control" placeholder="e.g., 4" min="1" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Start Date *</label>
                        <input type="date" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Deadline *</label>
                        <input type="date" class="form-control" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Budget Type</label>
                    <div class="radio-group">
                        <label class="radio-option">
                            <input type="radio" name="budgetType" value="fixed" checked>
                            Fixed Price
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="budgetType" value="hourly">
                            Hourly Rate
                        </label>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h4 class="form-section-title">Additional Information</h4>

                <div class="form-group">
                    <label class="form-label">Attachment (Optional)</label>
                    <div class="file-upload-area">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p>Drag and drop files here or click to browse</p>
                        <input type="file" class="file-input" multiple>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-checkbox-group">
                        <input type="checkbox" checked>
                        <span>Open untuk public</span>
                    </label>
                </div>
            </div>

            <div class="form-actions">
                <button type="button" class="btn-secondary" onclick="closePostProjectModal()">
                    Cancel
                </button>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-check"></i> Post Project
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    .form-section {
        padding: 20px 0;
        border-bottom: 1px solid rgba(16, 185, 129, 0.1);
    }

    .form-section:last-child {
        border-bottom: none;
    }

    .form-section-title {
        font-size: 14px;
        font-weight: 700;
        color: #e2e8f0;
        margin: 0 0 15px 0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-section-title::before {
        content: '';
        width: 3px;
        height: 18px;
        background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);
        border-radius: 2px;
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

    .skills-input-group,
    .positions-input-group {
        display: grid;
        grid-template-columns: 1fr 100px;
        gap: 10px;
    }

    .skills-list,
    .positions-list {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 10px;
    }

    .skill-badge,
    .position-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        background: rgba(16, 185, 129, 0.15);
        border: 1px solid rgba(16, 185, 129, 0.3);
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        color: #86efac;
    }

    .remove-skill,
    .remove-position {
        background: none;
        border: none;
        color: #86efac;
        font-size: 16px;
        cursor: pointer;
        padding: 0;
        transition: all 0.3s ease;
    }

    .remove-skill:hover,
    .remove-position:hover {
        color: #fca5a5;
    }

    .radio-group {
        display: flex;
        gap: 20px;
    }

    .radio-option {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        font-size: 13px;
        color: #cbd5e1;
    }

    .radio-option input {
        width: 16px;
        height: 16px;
        cursor: pointer;
        accent-color: #10b981;
    }

    .file-upload-area {
        border: 2px dashed rgba(16, 185, 129, 0.2);
        border-radius: 10px;
        padding: 40px 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .file-upload-area:hover {
        border-color: rgba(16, 185, 129, 0.4);
        background: rgba(16, 185, 129, 0.05);
    }

    .file-upload-area i {
        font-size: 32px;
        color: rgba(16, 185, 129, 0.3);
        margin-bottom: 10px;
        display: block;
    }

    .file-upload-area p {
        margin: 0;
        color: #94a3b8;
        font-size: 13px;
    }

    .file-input {
        display: none;
    }

    .form-checkbox-group {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        font-size: 13px;
        color: #cbd5e1;
    }

    .form-checkbox-group input {
        width: 16px;
        height: 16px;
        cursor: pointer;
        accent-color: #10b981;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid rgba(16, 185, 129, 0.1);
    }

    .btn-primary,
    .btn-secondary {
        padding: 12px 20px;
        border: none;
        border-radius: 8px;
        font-weight: 700;
        font-size: 13px;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .btn-primary {
        background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);
        color: white;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #0d9668 0%, #0284c7 100%);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
    }

    .btn-secondary {
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.2);
        color: #86efac;
    }

    .btn-secondary:hover {
        background: rgba(16, 185, 129, 0.2);
        border-color: rgba(16, 185, 129, 0.4);
    }

    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }

        .skills-input-group,
        .positions-input-group {
            grid-template-columns: 1fr;
        }
    }
</style>

<script>
    // Toggle Filter Panel
    function toggleFilterPanel() {
        const panel = document.getElementById('filtersPanel');
        panel.classList.toggle('active');
    }

    // Toggle View Mode
    function toggleViewMode() {
        const container = document.getElementById('projectsContainer');
        if (container.classList.contains('grid-view')) {
            setProjectView('list');
        } else {
            setProjectView('grid');
        }
    }

    // Set Project View
    function setProjectView(view) {
        const container = document.getElementById('projectsContainer');
        const buttons = document.querySelectorAll('.view-btn');

        container.classList.remove('grid-view', 'list-view');
        buttons.forEach(btn => btn.classList.remove('active'));

        if (view === 'list') {
            container.classList.add('list-view');
            buttons[1].classList.add('active');
        } else {
            container.classList.add('grid-view');
            buttons[0].classList.add('active');
        }
    }

    // Filter Projects
    function filterProjects() {
        const searchInput = document.getElementById('projectSearch').value.toLowerCase();
        const cards = document.querySelectorAll('.project-card');
        let visibleCount = 0;

        cards.forEach(card => {
            const title = card.querySelector('.project-title').textContent.toLowerCase();
            const description = card.querySelector('.project-description').textContent.toLowerCase();

            if (title.includes(searchInput) || description.includes(searchInput)) {
                card.style.display = 'flex';
                visibleCount++;
            } else {
                card.style.display = 'none';
            }
        });

        document.getElementById('resultsCount').textContent = visibleCount;
        document.getElementById('emptyState').style.display = visibleCount === 0 ? 'block' : 'none';
    }

    // Sort Projects
    function sortProjects(sortBy) {
        const container = document.getElementById('projectsContainer');
        const cards = Array.from(document.querySelectorAll('.project-card'));

        cards.sort((a, b) => {
            switch(sortBy) {
                case 'budget':
                    return parseInt(b.dataset.budget) - parseInt(a.dataset.budget);
                case 'rating':
                    return parseFloat(b.dataset.rating) - parseFloat(a.dataset.rating);
                case 'recent':
                    return 0; // Already in order
                default:
                    return 0;
            }
        });

        container.innerHTML = '';
        cards.forEach(card => container.appendChild(card));
    }

    // Update Budget Range
    function updateBudgetRange() {
        const slider = document.querySelector('.range-slider');
        const value = parseInt(slider.value);
        document.getElementById('maxBudget').textContent = value.toLocaleString('id-ID');
    }

    // Toggle Bookmark
    function toggleBookmark(button) {
        button.classList.toggle('bookmarked');
        button.innerHTML = button.classList.contains('bookmarked') 
            ? '<i class="fas fa-bookmark"></i>' 
            : '<i class="far fa-bookmark"></i>';
    }

    // View Project Details
    function viewProjectDetails(button) {
        const card = button.closest('.project-card');
        const title = card.querySelector('.project-title').textContent;
        const description = card.querySelector('.project-description').textContent;

        document.getElementById('projectDetailTitle').textContent = title;

        const detailContent = `
            <div class="detail-content">
                <div class="detail-section">
                    <h3>Project Details</h3>
                    <p>${description}</p>
                </div>

                <div class="detail-section">
                    <h3>Client Information</h3>
                    <div class="client-detail-info">
                        ${card.querySelector('.client-info').innerHTML}
                    </div>
                </div>

                <div class="detail-section">
                    <h3>Requirements</h3>
                    ${card.querySelector('.project-requirements').innerHTML}
                </div>

                <div class="detail-section">
                    <h3>Tech Stack</h3>
                    ${card.querySelector('.tech-stack').innerHTML}
                </div>

                <div class="detail-section">
                    <h3>Project Information</h3>
                    <div class="detail-grid">
                        ${card.querySelector('.project-details-grid').innerHTML}
                    </div>
                </div>
            </div>
        `;

        document.getElementById('projectDetailContent').innerHTML = detailContent;
        document.getElementById('projectDetailModal').style.display = 'flex';
    }

    // Close Project Detail Modal
    function closeProjectDetailModal() {
        document.getElementById('projectDetailModal').style.display = 'none';
    }

    // Apply Project
    function applyProject(button) {
        const card = button.closest('.project-card');
        const projectName = card.querySelector('.project-title').textContent;
        document.getElementById('projectNameInput').value = projectName;
        document.getElementById('applyProjectModal').style.display = 'flex';
    }

    // Close Apply Modal
    function closeApplyModal() {
        document.getElementById('applyProjectModal').style.display = 'none';
    }

    // Open Post Project Modal
    function openPostProjectModal() {
        document.getElementById('postProjectModal').style.display = 'flex';
    }

    // Close Post Project Modal
    function closePostProjectModal() {
        document.getElementById('postProjectModal').style.display = 'none';
    }

    // Add Skill
    function addSkill() {
        const input = document.getElementById('skillInput');
        const skillsList = document.getElementById('skillsList');

        if (input.value.trim()) {
            const badge = document.createElement('span');
            badge.className = 'skill-badge';
            badge.innerHTML = `${input.value} <button type="button" class="remove-skill" onclick="this.parentElement.remove()">×</button>`;
            skillsList.appendChild(badge);
            input.value = '';
        }
    }

    // Add Position
    function addPosition() {
        const input = document.getElementById('positionInput');
        const positionsList = document.getElementById('positionsList');

        if (input.value.trim()) {
            const badge = document.createElement('span');
            badge.className = 'position-badge';
            badge.innerHTML = `${input.value} <button type="button" class="remove-position" onclick="this.parentElement.remove()">×</button>`;
            positionsList.appendChild(badge);
            input.value = '';
        }
    }

    // Toggle Tech Filter
    function toggleTechFilter(button) {
        button.classList.toggle('active');
    }

    // Reset Project Filters
    function resetProjectFilters() {
        document.getElementById('projectSearch').value = '';
        document.querySelectorAll('.filter-checkbox input').forEach(input => {
            input.checked = true;
        });
        document.querySelectorAll('.tech-tag').forEach(tag => {
            tag.classList.remove('active');
        });
        document.querySelector('.range-slider').value = 100000000;
        updateBudgetRange();
        filterProjects();
    }

    // Form submissions
    document.getElementById('applyProjectForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        closeApplyModal();
        toastr.success('Application submitted successfully!');
        this.reset();
    });

    document.getElementById('postProjectForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        closePostProjectModal();
        toastr.success('Project posted successfully!');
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

    // File upload handling
    document.querySelector('.file-upload-area')?.addEventListener('click', function() {
        this.querySelector('input[type="file"]').click();
    });

    document.querySelector('.file-upload-area')?.addEventListener('dragover', function(e) {
        e.preventDefault();
        this.style.borderColor = 'rgba(16, 185, 129, 0.6)';
        this.style.background = 'rgba(16, 185, 129, 0.1)';
    });

    document.querySelector('.file-upload-area')?.addEventListener('dragleave', function() {
        this.style.borderColor = 'rgba(16, 185, 129, 0.2)';
        this.style.background = 'transparent';
    });

    document.querySelector('.file-upload-area')?.addEventListener('drop', function(e) {
        e.preventDefault();
        this.style.borderColor = 'rgba(16, 185, 129, 0.2)';
        this.style.background = 'transparent';
        // Handle file upload
    });

    // Skill input - Add on Enter
    document.getElementById('skillInput')?.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            addSkill();
        }
    });

    // Position input - Add on Enter
    document.getElementById('positionInput')?.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            addPosition();
        }
    });
</script>

<?php require_once(__DIR__ .  '/../templates/footer.php'); ?> 