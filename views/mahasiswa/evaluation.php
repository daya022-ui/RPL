<?php  
/**  
 * SkillSync - Evaluation & Performance Review  
 * Halaman untuk evaluasi kinerja mahasiswa dalam project  
 */  
require_once(__DIR__ . '/../templates/header.php'); ?>
?>  

<div class="main-container">  
    <?php require_once(__DIR__ . '/../views/templates/sidebar.php'); ?>  

    <div class="main-wrapper">  
        <!-- Page Header -->  
        <div class="page-header">  
            <div>  
                <h1 class="page-title">Evaluation & Reviews</h1>  
                <p class="page-subtitle">Track your performance and receive feedback</p>  
            </div>  
            <div class="header-actions">  
                <button class="btn-header-action" onclick="toggleFilterEvaluation()">  
                    <i class="fas fa-filter"></i>  
                </button>  
            </div>  
        </div>  

        <!-- Overall Score Card -->  
        <div class="overall-score-section">  
            <div class="score-card">  
                <div class="score-display">  
                    <div class="score-circle">  
                        <svg width="200" height="200" viewBox="0 0 200 200">  
                            <circle cx="100" cy="100" r="90" fill="none" stroke="rgba(16, 185, 129, 0.2)" stroke-width="6"/>  
                            <circle cx="100" cy="100" r="90" fill="none" stroke="url(#scoreGradient)" stroke-width="6"   
                                    stroke-dasharray="424" stroke-dashoffset="85" stroke-linecap="round"   
                                    transform="rotate(-90 100 100)"/>  
                            <defs>  
                                <linearGradient id="scoreGradient" x1="0%" y1="0%" x2="100%" y2="100%">  
                                    <stop offset="0%" style="stop-color:#10b981;stop-opacity:1" />  
                                    <stop offset="100%" style="stop-color:#0ea5e9;stop-opacity:1" />  
                                </linearGradient>  
                            </defs>  
                        </svg>  
                        <div class="score-value">  
                            <span class="score-number">4.6</span>  
                            <span class="score-label">/ 5.0</span>  
                        </div>  
                    </div>  

                    <div class="score-stats">  
                        <div class="stat">  
                            <span class="stat-value">8</span>  
                            <span class="stat-label">Evaluations</span>  
                        </div>  
                        <div class="stat">  
                            <span class="stat-value">7</span>  
                            <span class="stat-label">Projects</span>  
                        </div>  
                        <div class="stat">  
                            <span class="stat-value">95%</span>  
                            <span class="stat-label">On Time</span>  
                        </div>  
                    </div>  
                </div>  

                <div class="score-breakdown">  
                    <h4 class="breakdown-title">Performance Breakdown</h4>  

                    <div class="metric-item">  
                        <div class="metric-header">  
                            <span class="metric-label">Code Quality</span>  
                            <span class="metric-score">4.8</span>  
                        </div>  
                        <div class="metric-bar">  
                            <div class="metric-fill" style="width: 96%"></div>  
                        </div>  
                    </div>  

                    <div class="metric-item">  
                        <div class="metric-header">  
                            <span class="metric-label">Collaboration</span>  
                            <span class="metric-score">4.5</span>  
                        </div>  
                        <div class="metric-bar">  
                            <div class="metric-fill" style="width: 90%"></div>  
                        </div>  
                    </div>  

                    <div class="metric-item">  
                        <div class="metric-header">  
                            <span class="metric-label">Time Management</span>  
                            <span class="metric-score">4.7</span>  
                        </div>  
                        <div class="metric-bar">  
                            <div class="metric-fill" style="width: 94%"></div>  
                        </div>  
                    </div>  

                    <div class="metric-item">  
                        <div class="metric-header">  
                            <span class="metric-label">Communication</span>  
                            <span class="metric-score">4.4</span>  
                        </div>  
                        <div class="metric-bar">  
                            <div class="metric-fill" style="width: 88%"></div>  
                        </div>  
                    </div>  

                    <div class="metric-item">  
                        <div class="metric-header">  
                            <span class="metric-label">Problem Solving</span>  
                            <span class="metric-score">4.9</span>  
                        </div>  
                        <div class="metric-bar">  
                            <div class="metric-fill" style="width: 98%"></div>  
                        </div>  
                    </div>  
                </div>  
            </div>  

            <!-- Skills Progress -->  
            <div class="skills-progress-card">  
                <h3 class="card-title">Skills Development</h3>  

                <div class="skill-progress-item">  
                    <div class="skill-header">  
                        <span class="skill-name">React.js</span>  
                        <span class="skill-level">Advanced</span>  
                    </div>  
                    <div class="skill-bar">  
                        <div class="skill-fill advanced" style="width: 85%"></div>  
                    </div>  
                    <p class="skill-meta">Improved from Intermediate in last 3 months</p>  
                </div>  

                <div class="skill-progress-item">  
                    <div class="skill-header">  
                        <span class="skill-name">Node.js</span>  
                        <span class="skill-level">Intermediate</span>  
                    </div>  
                    <div class="skill-bar">  
                        <div class="skill-fill intermediate" style="width: 60%"></div>  
                    </div>  
                    <p class="skill-meta">On track for Advanced level</p>  
                </div>  

                <div class="skill-progress-item">  
                    <div class="skill-header">  
                        <span class="skill-name">PostgreSQL</span>  
                        <span class="skill-level">Advanced</span>  
                    </div>  
                    <div class="skill-bar">  
                        <div class="skill-fill advanced" style="width: 82%"></div>  
                    </div>  
                    <p class="skill-meta">Strong performance in recent projects</p>  
                </div>  

                <div class="skill-progress-item">  
                    <div class="skill-header">  
                        <span class="skill-name">DevOps/Docker</span>  
                        <span class="skill-level">Beginner</span>  
                    </div>  
                    <div class="skill-bar">  
                        <div class="skill-fill beginner" style="width: 35%"></div>  
                    </div>  
                    <p class="skill-meta">Recently started learning</p>  
                </div>  

                <div class="skill-progress-item">  
                    <div class="skill-header">  
                        <span class="skill-name">AWS</span>  
                        <span class="skill-level">Intermediate</span>  
                    </div>  
                    <div class="skill-bar">  
                        <div class="skill-fill intermediate" style="width: 55%"></div>  
                    </div>  
                    <p class="skill-meta">Gaining practical experience</p>  
                </div>  
            </div>  
        </div>  

        <!-- Evaluations Timeline -->  
        <div class="evaluations-section">  
            <h2 class="section-title">Recent Evaluations</h2>  

            <div class="evaluations-container">  
                <!-- Evaluation 1 -->  
                <div class="evaluation-card">  
                    <div class="evaluation-header">  
                        <div class="evaluation-project">  
                            <h4 class="project-name">E-Commerce Platform</h4>  
                            <p class="project-role">Frontend Developer</p>  
                        </div>  
                        <span class="evaluation-date">Nov 30, 2024</span>  
                    </div>  

                    <div class="evaluation-score">  
                        <div class="score-badge">  
                            <i class="fas fa-star"></i>  
                            <span>4.7/5.0</span>  
                        </div>  
                        <p class="evaluator">Evaluated by: PT. TechStore Indonesia</p>  
                    </div>  

                    <div class="evaluation-metrics">  
                        <div class="metric">  
                            <span class="metric-name">Code Quality</span>  
                            <span class="metric-value">5.0</span>  
                        </div>  
                        <div class="metric">  
                            <span class="metric-name">Collaboration</span>  
                            <span class="metric-value">4.5</span>  
                        </div>  
                        <div class="metric">  
                            <span class="metric-name">Time Mgmt</span>  
                            <span class="metric-value">4.7</span>  
                        </div>  
                        <div class="metric">  
                            <span class="metric-name">Communication</span>  
                            <span class="metric-value">4.4</span>  
                        </div>  
                    </div>  

                    <div class="evaluation-feedback">  
                        <h5 class="feedback-title">Feedback:</h5>  
                        <p class="feedback-text">Sarah delivered exceptional work on the React components. Her code was clean, well-documented, and followed best practices. She was proactive in communication and quickly adapted to our requirements.</p>  

                        <div class="feedback-highlights">  
                            <span class="highlight-tag positive">✓ Excellent code quality</span>  
                            <span class="highlight-tag positive">✓ Great teamwork</span>  
                            <span class="highlight-tag positive">✓ Quick learner</span>  
                            <span class="highlight-tag neutral">~ Could improve documentation</span>  
                        </div>  
                    </div>  

                    <button class="btn-view-details" onclick="viewEvaluationDetails(this)">  
                        View Full Review  
                    </button>  
                </div>  

                <!-- Evaluation 2 -->  
                <div class="evaluation-card">  
                    <div class="evaluation-header">  
                        <div class="evaluation-project">  
                            <h4 class="project-name">Fitness Tracking App</h4>  
                            <p class="project-role">Frontend Developer</p>  
                        </div>  
                        <span class="evaluation-date">Nov 15, 2024</span>  
                    </div>  

                    <div class="evaluation-score">  
                        <div class="score-badge">  
                            <i class="fas fa-star"></i>  
                            <span>4.5/5.0</span>  
                        </div>  
                        <p class="evaluator">Evaluated by: HealthFit Startup</p>  
                    </div>  

                    <div class="evaluation-metrics">  
                        <div class="metric">  
                            <span class="metric-name">Code Quality</span>  
                            <span class="metric-value">4.6</span>  
                        </div>  
                        <div class="metric">  
                            <span class="metric-name">Collaboration</span>  
                            <span class="metric-value">4.5</span>  
                        </div>  
                        <div class="metric">  
                            <span class="metric-name">Time Mgmt</span>  
                            <span class="metric-value">4.7</span>  
                        </div>  
                        <div class="metric">  
                            <span class="metric-name">Communication</span>  
                            <span class="metric-value">4.3</span>  
                        </div>  
                    </div>  

                    <div class="evaluation-feedback">  
                        <h5 class="feedback-title">Feedback:</h5>  
                        <p class="feedback-text">Strong technical skills demonstrated throughout the project. Sarah effectively implemented complex UI features and collaborated well with the design team. Response time could be improved during critical phases.</p>  

                        <div class="feedback-highlights">  
                            <span class="highlight-tag positive">✓ Technical expertise</span>  
                            <span class="highlight-tag positive">✓ Design collaboration</span>  
                            <span class="highlight-tag negative">✗ Response time during urgent issues</span>  
                        </div>  
                    </div>  

                    <button class="btn-view-details" onclick="viewEvaluationDetails(this)">  
                        View Full Review  
                    </button>  
                </div>  

                <!-- Evaluation 3 -->  
                <div class="evaluation-card">  
                    <div class="evaluation-header">  
                        <div class="evaluation-project">  
                            <h4 class="project-name">Data Analytics Dashboard</h4>  
                            <p class="project-role">Full Stack Developer</p>  
                        </div>  
                        <span class="evaluation-date">Oct 28, 2024</span>  
                    </div>  

                    <div class="evaluation-score">  
                        <div class="score-badge">  
                            <i class="fas fa-star"></i>  
                            <span>4.8/5.0</span>  
                        </div>  
                        <p class="evaluator">Evaluated by: Analytics Corp</p>  
                    </div>  

                    <div class="evaluation-metrics">  
                        <div class="metric">  
                            <span class="metric-name">Code Quality</span>  
                            <span class="metric-value">4.9</span>  
                        </div>  
                        <div class="metric">  
                            <span class="metric-name">Collaboration</span>  
                            <span class="metric-value">4.8</span>  
                        </div>  
                        <div class="metric">  
                            <span class="metric-name">Time Mgmt</span>  
                            <span class="metric-value">4.7</span>  
                        </div>  
                        <div class="metric">  
                            <span class="metric-name">Communication</span>  
                            <span class="metric-value">4.8</span>  
                        </div>  
                    </div>  

                    <div class="evaluation-feedback">  
                        <h5 class="feedback-title">Feedback:</h5>  
                        <p class="feedback-text">Outstanding performance! Sarah demonstrated excellent problem-solving skills and took initiative in optimizing the data pipeline. Her communication with the team was clear and regular.</p>  

                        <div class="feedback-highlights">  
                            <span class="highlight-tag positive">✓ Problem solving</span>  
                            <span class="highlight-tag positive">✓ Initiative & proactiveness</span>  
                            <span class="highlight-tag positive">✓ Clear communication</span>  
                            <span class="highlight-tag positive">✓ Full stack capabilities</span>  
                        </div>  
                    </div>  

                    <button class="btn-view-details" onclick="viewEvaluationDetails(this)">  
                        View Full Review  
                    </button>  
                </div>  

                <!-- Evaluation 4 -->  
                <div class="evaluation-card">  
                    <div class="evaluation-header">  
                        <div class="evaluation-project">  
                            <h4 class="project-name">Mobile App Development</h4>  
                            <p class="project-role">React Native Developer</p>  
                        </div>  
                        <span class="evaluation-date">Oct 10, 2024</span>  
                    </div>  

                    <div class="evaluation-score">  
                        <div class="score-badge">  
                            <i class="fas fa-star"></i>  
                            <span>4.4/5.0</span>  
                        </div>  
                        <p class="evaluator">Evaluated by: MobileFirst Inc</p>  
                    </div>  

                    <div class="evaluation-metrics">  
                        <div class="metric">  
                            <span class="metric-name">Code Quality</span>  
                            <span class="metric-value">4.5</span>  
                        </div>  
                        <div class="metric">  
                            <span class="metric-name">Collaboration</span>  
                            <span class="metric-value">4.3</span>  
                        </div>  
                        <div class="metric">  
                            <span class="metric-name">Time Mgmt</span>  
                            <span class="metric-value">4.5</span>  
                        </div>  
                        <div class="metric">  
                            <span class="metric-name">Communication</span>  
                            <span class="metric-value">4.3</span>  
                        </div>  
                    </div>  

                    <div class="evaluation-feedback">  
                        <h5 class="feedback-title">Feedback:</h5>  
                        <p class="feedback-text">Good work on the mobile application. Sarah quickly adapted to React Native framework. Some areas for improvement include better documentation of code and more proactive communication during development phases.</p>  

                        <div class="feedback-highlights">  
                            <span class="highlight-tag positive">✓ Rapid framework adaptation</span>  
                            <span class="highlight-tag neutral">~ Documentation needs improvement</span>  
                            <span class="highlight-tag neutral">~ Could be more proactive in communication</span>  
                        </div>  
                    </div>  

                    <button class="btn-view-details" onclick="viewEvaluationDetails(this)">  
                        View Full Review  
                    </button>  
                </div>  
            </div>  
        </div>  

        <!-- Goals & Recommendations -->  
        <div class="goals-section">  
            <div class="goals-card">  
                <h3 class="card-title">Learning Goals</h3>  

                <div class="goal-item achieved">  
                    <div class="goal-icon">  
                        <i class="fas fa-check-circle"></i>  
                    </div>  
                    <div class="goal-content">  
                        <h5 class="goal-title">Master React Advanced Patterns</h5>  
                        <p class="goal-description">Learn and implement advanced React patterns including hooks, context API, and render props</p>  
                        <div class="goal-progress">  
                            <div class="progress-fill" style="width: 100%"></div>  
                        </div>  
                        <span class="goal-status">Completed in Oct 2024</span>  
                    </div>  
                </div>  

                <div class="goal-item in-progress">  
                    <div class="goal-icon">  
                        <i class="fas fa-spinner"></i>  
                    </div>  
                    <div class="goal-content">  
                        <h5 class="goal-title">Learn Backend Development</h5>  
                        <p class="goal-description">Develop proficiency in Node.js and Express for full-stack development</p>  
                        <div class="goal-progress">  
                            <div class="progress-fill" style="width: 70%"></div>  
                        </div>  
                        <span class="goal-status">70% Complete - Target: Dec 2024</span>  
                    </div>  
                </div>  

                <div class="goal-item pending">  
                    <div class="goal-icon">  
                        <i class="fas fa-circle"></i>  
                    </div>  
                    <div class="goal-content">  
                        <h5 class="goal-title">Cloud Infrastructure & DevOps</h5>  
                        <p class="goal-description">Gain hands-on experience with AWS, Docker, and CI/CD pipelines</p>  
                        <div class="goal-progress">  
                            <div class="progress-fill" style="width: 25%"></div>  
                        </div>  
                        <span class="goal-status">25% Complete - Target: Feb 2025</span>  
                    </div>  
                </div>  
            </div>  

            <div class="recommendations-card">  
                <h3 class="card-title">Personalized Recommendations</h3>  

                <div class="recommendation-item">  
                    <div class="rec-icon">  
                        <i class="fas fa-lightbulb"></i>  
                    </div>  
                    <div class="rec-content">  
                        <h5 class="rec-title">Improve Backend Skills</h5>  
                        <p class="rec-text">Based on your evaluation scores, consider taking on more backend-focused projects to balance your full-stack capabilities.</p>  
                        <a href="#" class="rec-action">Explore Backend Projects →</a>  
                    </div>  
                </div>  

                <div class="recommendation-item">  
                    <div class="rec-icon">  
                        <i class="fas fa-people-arrows"></i>  
                    </div>  
                    <div class="rec-content">  
                        <h5 class="rec-title">Leadership & Mentoring</h5>  
                        <p class="rec-text">Your strong technical skills make you a great candidate for mentoring junior developers or taking lead roles in projects.</p>  
                        <a href="#" class="rec-action">View Mentoring Opportunities →</a>  
                    </div>  
                </div>  

                <div class="recommendation-item">  
                    <div class="rec-icon">  
                        <i class="fas fa-book"></i>  
                    </div>  
                    <div class="rec-content">  
                        <h5 class="rec-title">Advanced Learning Path</h5>  
                        <p class="rec-text">Consider pursuing advanced certifications in cloud architecture or system design to enhance your career prospects.</p>  
                        <a href="#" class="rec-action">View Learning Paths →</a>  
                    </div>  
                </div>  
            </div>  
        </div>  
    </div>  
</div>  

<style>  
    .overall-score-section {  
        display: grid;  
        grid-template-columns: 1fr 1fr;  
        gap: 25px;  
        margin-bottom: 40px;  
    }  

    .score-card,  
    .skills-progress-card,  
    .goals-card,  
    .recommendations-card {  
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);  
        border: 1px solid rgba(16, 185, 129, 0.1);  
        border-radius: 12px;  
        padding: 25px;  
        transition: all 0.3s ease;  
    }  

    .score-card:hover,  
    .skills-progress-card:hover,  
    .goals-card:hover,  
    .recommendations-card:hover {  
        border-color: rgba(16, 185, 129, 0.3);  
        box-shadow: 0 15px 40px rgba(16, 185, 129, 0.15);  
    }  

    .score-display {  
        display: flex;  
        align-items: center;  
        gap: 30px;  
        margin-bottom: 30px;  
        padding-bottom: 30px;  
        border-bottom: 1px solid rgba(16, 185, 129, 0.1);  
    }  

    .score-circle {  
        position: relative;  
        flex-shrink: 0;  
    }  

    .score-circle svg {  
        filter: drop-shadow(0 0 10px rgba(16, 185, 129, 0.2));  
    }  

    .score-value {  
        position: absolute;  
        top: 50%;  
        left: 50%;  
        transform: translate(-50%, -50%);  
        text-align: center;  
    }  

    .score-number {  
        display: block;  
        font-size: 32px;  
        font-weight: 800;  
        color: #86efac;  
    }  

    .score-label {  
        display: block;  
        font-size: 14px;  
        color: #94a3b8;  
    }  

    .score-stats {  
        display: flex;  
        flex-direction: column;  
        gap: 20px;  
    }  

    .stat {  
        display: flex;  
        flex-direction: column;  
        align-items: center;  
    }  

    .stat-value {  
        font-size: 20px;  
        font-weight: 800;  
        color: #e2e8f0;  
    }  

    .stat-label {  
        font-size: 11px;  
        color: #94a3b8;  
        text-transform: uppercase;  
        letter-spacing: 0.3px;  
    }  

    .score-breakdown {  
        display: flex;  
        flex-direction: column;  
        gap: 15px;  
    }  

    .breakdown-title {  
        font-size: 14px;  
        font-weight: 700;  
        color: #e2e8f0;  
        margin: 0;  
        margin-bottom: 10px;  
    }  

    .metric-item {  
        display: flex;  
        flex-direction: column;  
        gap: 6px;  
    }  

    .metric-header {  
        display: flex;  
        justify-content: space-between;  
        align-items: center;  
    }  

    .metric-label {  
        font-size: 12px;  
        font-weight: 600;  
        color: #cbd5e1;  
    }  

    .metric-score {  
        font-size: 12px;  
        font-weight: 700;  
        color: #86efac;  
    }  

    .metric-bar {  
        height: 6px;  
        background: rgba(16, 185, 129, 0.1);  
        border-radius: 3px;  
        overflow: hidden;  
    }  

    .metric-fill {  
        height: 100%;  
        background: linear-gradient(90deg, #10b981 0%, #0ea5e9 100%);  
        border-radius: 3px;  
        transition: width 0.5s ease;  
    }  

    .card-title {  
        font-size: 16px;  
        font-weight: 700;  
        color: #e2e8f0;  
        margin: 0 0 20px 0;  
    }  

    .skills-progress-card {  
        display: flex;  
        flex-direction: column;  
        gap: 15px;  
    }  

    .skill-progress-item {  
        display: flex;  
        flex-direction: column;  
        gap: 8px;  
        padding: 12px;  
        background: rgba(16, 185, 129, 0.05);  
        border: 1px solid rgba(16, 185, 129, 0.1);  
        border-radius: 8px;  
    }  

    .skill-header {  
        display: flex;  
        justify-content: space-between;  
        align-items: center;  
    }  

    .skill-name {  
        font-size: 13px;  
        font-weight: 700;  
        color: #e2e8f0;  
    }  

    .skill-level {  
        font-size: 11px;  
        font-weight: 700;  
        color: #86efac;  
        text-transform: uppercase;  
        letter-spacing: 0.2px;  
    }  

    .skill-bar {  
        height: 6px;  
        background: rgba(16, 185, 129, 0.1);  
        border-radius: 3px;  
        overflow: hidden;  
    }  

    .skill-fill {  
        height: 100%;  
        border-radius: 3px;  
        transition: width 0.5s ease;  
    }  

    .skill-fill.advanced {  
        background: linear-gradient(90deg, #10b981 0%, #0ea5e9 100%);  
    }  

    .skill-fill.intermediate {  
        background: linear-gradient(90deg, #f59e0b 0%, #10b981 100%);  
    }  

    .skill-fill.beginner {
        background: linear-gradient(90deg, #ef4444 0%, #f59e0b 100%);
    }

    .skill-meta {
        font-size: 11px;
        color: #94a3b8;
        margin: 0;
    }

    .evaluations-section {
        margin-bottom: 40px;
    }

    .section-title {
        font-size: 18px;
        font-weight: 700;
        color: #e2e8f0;
        margin: 0 0 25px 0;
    }

    .evaluations-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(600px, 1fr));
        gap: 20px;
    }

    .evaluation-card {
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);
        border: 1px solid rgba(16, 185, 129, 0.1);
        border-radius: 12px;
        padding: 20px;
        transition: all 0.3s ease;
    }

    .evaluation-card:hover {
        border-color: rgba(16, 185, 129, 0.3);
        box-shadow: 0 15px 40px rgba(16, 185, 129, 0.15);
    }

    .evaluation-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid rgba(16, 185, 129, 0.1);
    }

    .evaluation-project {
        flex: 1;
    }

    .project-name {
        font-size: 14px;
        font-weight: 700;
        color: #e2e8f0;
        margin: 0 0 4px 0;
    }

    .project-role {
        font-size: 12px;
        color: #94a3b8;
        margin: 0;
    }

    .evaluation-date {
        font-size: 12px;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.2px;
    }

    .evaluation-score {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        padding: 15px;
        background: rgba(16, 185, 129, 0.05);
        border: 1px solid rgba(16, 185, 129, 0.1);
        border-radius: 8px;
    }

    .score-badge {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 18px;
        font-weight: 800;
        color: #86efac;
    }

    .score-badge i {
        color: #fcd34d;
        font-size: 16px;
    }

    .evaluator {
        font-size: 11px;
        color: #94a3b8;
        margin: 0;
    }

    .evaluation-metrics {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        margin-bottom: 15px;
    }

    .metric {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
        padding: 10px;
        background: rgba(16, 185, 129, 0.05);
        border: 1px solid rgba(16, 185, 129, 0.1);
        border-radius: 6px;
    }

    .metric-name {
        font-size: 10px;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.2px;
        text-align: center;
    }

    .metric-value {
        font-size: 14px;
        font-weight: 800;
        color: #86efac;
    }

    .evaluation-feedback {
        margin-bottom: 15px;
    }

    .feedback-title {
        font-size: 12px;
        font-weight: 700;
        color: #cbd5e1;
        margin: 0 0 8px 0;
        text-transform: uppercase;
        letter-spacing: 0.2px;
    }

    .feedback-text {
        font-size: 13px;
        color: #cbd5e1;
        line-height: 1.6;
        margin: 0 0 12px 0;
    }

    .feedback-highlights {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .highlight-tag {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .highlight-tag.positive {
        background: rgba(16, 185, 129, 0.2);
        color: #86efac;
        border: 1px solid rgba(16, 185, 129, 0.3);
    }

    .highlight-tag.neutral {
        background: rgba(148, 163, 184, 0.1);
        color: #cbd5e1;
        border: 1px solid rgba(148, 163, 184, 0.2);
    }

    .highlight-tag.negative {
        background: rgba(239, 68, 68, 0.1);
        color: #fca5a5;
        border: 1px solid rgba(239, 68, 68, 0.2);
    }

    .btn-view-details {
        width: 100%;
        padding: 10px;
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.2);
        border-radius: 6px;
        color: #86efac;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        text-transform: uppercase;
        letter-spacing: 0.2px;
    }

    .btn-view-details:hover {
        background: rgba(16, 185, 129, 0.2);
        border-color: rgba(16, 185, 129, 0.4);
    }

    .goals-section {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
        margin-bottom: 40px;
    }

    .goal-item {
        display: flex;
        gap: 15px;
        padding: 15px;
        background: rgba(16, 185, 129, 0.05);
        border: 1px solid rgba(16, 185, 129, 0.1);
        border-radius: 8px;
        margin-bottom: 12px;
    }

    .goal-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-size: 18px;
        flex-shrink: 0;
    }

    .goal-item.achieved .goal-icon {
        background: rgba(16, 185, 129, 0.2);
        color: #86efac;
    }

    .goal-item.in-progress .goal-icon {
        background: rgba(59, 130, 246, 0.2);
        color: #93c5fd;
    }

    .goal-item.pending .goal-icon {
        background: rgba(107, 114, 128, 0.2);
        color: #d1d5db;
    }

    .goal-content {
        flex: 1;
    }

    .goal-title {
        font-size: 13px;
        font-weight: 700;
        color: #e2e8f0;
        margin: 0 0 4px 0;
    }

    .goal-description {
        font-size: 12px;
        color: #cbd5e1;
        margin: 0 0 8px 0;
    }

    .goal-progress {
        height: 4px;
        background: rgba(16, 185, 129, 0.1);
        border-radius: 2px;
        overflow: hidden;
        margin-bottom: 6px;
    }

    .goal-progress .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #10b981 0%, #0ea5e9 100%);
        border-radius: 2px;
    }

    .goal-status {
        display: block;
        font-size: 10px;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.2px;
    }

    .recommendations-card {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .recommendation-item {
        display: flex;
        gap: 15px;
        padding: 15px;
        background: rgba(16, 185, 129, 0.05);
        border: 1px solid rgba(16, 185, 129, 0.1);
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .recommendation-item:hover {
        background: rgba(16, 185, 129, 0.1);
        border-color: rgba(16, 185, 129, 0.3);
    }

    .rec-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: rgba(16, 185, 129, 0.2);
        border-radius: 8px;
        color: #86efac;
        font-size: 16px;
        flex-shrink: 0;
    }

    .rec-content {
        flex: 1;
    }

    .rec-title {
        font-size: 13px;
        font-weight: 700;
        color: #e2e8f0;
        margin: 0 0 4px 0;
    }

    .rec-text {
        font-size: 12px;
        color: #cbd5e1;
        margin: 0 0 8px 0;
    }

    .rec-action {
        display: inline-block;
        font-size: 11px;
        color: #86efac;
        text-decoration: none;
        font-weight: 700;
        transition: all 0.3s ease;
    }

    .rec-action:hover {
        color: #34d399;
        margin-right: -5px;
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .overall-score-section {
            grid-template-columns: 1fr;
        }

        .goals-section {
            grid-template-columns: 1fr;
        }

        .evaluations-container {
            grid-template-columns: 1fr;
        }

        .evaluation-metrics {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .score-display {
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .score-stats {
            flex-direction: row;
            justify-content: space-around;
            width: 100%;
        }

        .evaluation-metrics {
            grid-template-columns: repeat(2, 1fr);
        }

        .recommendation-item {
            flex-direction: column;
        }
    }
</style>

<script>
    function viewEvaluationDetails(button) {
        const card = button.closest('.evaluation-card');
        const projectName = card.querySelector('.project-name').textContent;
        alert(`Full review for: ${projectName}`);
    }

    function toggleFilterEvaluation() {
        console.log('Toggle filter');
    }
</script>

<?php require_once(__DIR__ . '/../templates/footer.php'); ?>