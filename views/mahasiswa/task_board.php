<?php  
/**  
 * SkillSync - Task Board  
 * Halaman task management dan project tracking  
 */  
require_once(__DIR__ . '/../templates/header.php');  
?>  

<div class="main-container">  
    <?php require_once(__DIR__ . '/../templates/sidebar.php'); ?>  

    <div class="main-wrapper">  
        <!-- Page Header -->  
        <div class="page-header">  
            <div>  
                <h1 class="page-title">Task Board</h1>  
                <p class="page-subtitle">Kelola task dan progress project</p>  
            </div>  
            <div class="header-actions">  
                <button class="btn-header-action" onclick="openAddTaskModal()">  
                    <i class="fas fa-plus"></i> Add Task  
                </button>  
            </div>  
        </div>  

        <!-- Project Selector -->  
        <div class="project-selector-section">  
            <div class="project-selector">  
                <label class="selector-label">Select Project:</label>  
                <select class="project-selector-dropdown" onchange="changeProject(this.value)">  
                    <option value="ecommerce">E-Commerce Platform - Tech Innovators Squad</option>  
                    <option value="fitness">Fitness Tracking App - Mobile Masters</option>  
                </select>  
            </div>  

            <div class="board-stats">  
                <div class="stat-item">  
                    <span class="stat-number">12</span>  
                    <span class="stat-label">Total Tasks</span>  
                </div>  
                <div class="stat-item">  
                    <span class="stat-number">7</span>  
                    <span class="stat-label">Completed</span>  
                </div>  
                <div class="stat-item">  
                    <span class="stat-number">3</span>  
                    <span class="stat-label">In Progress</span>  
                </div>  
                <div class="stat-item">  
                    <span class="stat-number">2</span>  
                    <span class="stat-label">Blocked</span>  
                </div>  
            </div>  
        </div>  

        <!-- Kanban Board -->  
        <div class="kanban-board">  
            <!-- Backlog Column -->  
            <div class="kanban-column">  
                <div class="column-header">  
                    <h3 class="column-title">  
                        <i class="fas fa-inbox"></i> Backlog  
                    </h3>  
                    <span class="column-count">3</span>  
                </div>  

                <div class="tasks-container" id="backlogTasks">  
                    <!-- Backlog Task 1 -->  
                    <div class="task-card" draggable="true" ondragstart="dragStart(event)">  
                        <div class="task-header">  
                            <span class="task-id">#TASK-001</span>  
                            <span class="task-priority high">High</span>  
                        </div>  

                        <h4 class="task-title">Setup Database Schema</h4>  
                        <p class="task-description">Design and implement PostgreSQL database schema with proper indexing and constraints.</p>  

                        <div class="task-assignees">  
                            <img src="/assets/images/avatar-1.png" alt="User" class="assignee-avatar" title="Sarah Johnson">  
                            <img src="/assets/images/avatar-2.png" alt="User" class="assignee-avatar" title="Mike Chen">  
                        </div>  

                        <div class="task-meta">  
                            <span class="meta-item">  
                                <i class="fas fa-calendar"></i> Dec 15, 2024  
                            </span>  
                            <span class="meta-item">  
                                <i class="fas fa-clock"></i> 5 days  
                            </span>  
                        </div>  

                        <div class="task-tags">  
                            <span class="tag backend">Backend</span>  
                            <span class="tag database">Database</span>  
                        </div>  

                        <div class="task-footer">  
                            <button class="task-btn" onclick="editTask(this)">  
                                <i class="fas fa-edit"></i>  
                            </button>  
                            <button class="task-btn" onclick="deleteTask(this)">  
                                <i class="fas fa-trash"></i>  
                            </button>  
                        </div>  
                    </div>  

                    <!-- Backlog Task 2 -->  
                    <div class="task-card" draggable="true" ondragstart="dragStart(event)">  
                        <div class="task-header">  
                            <span class="task-id">#TASK-005</span>  
                            <span class="task-priority medium">Medium</span>  
                        </div>  

                        <h4 class="task-title">API Documentation</h4>  
                        <p class="task-description">Write comprehensive API documentation using Swagger/OpenAPI specification.</p>  

                        <div class="task-assignees">  
                            <img src="/assets/images/avatar-3.png" alt="User" class="assignee-avatar" title="Lisa Wong">  
                        </div>  

                        <div class="task-meta">  
                            <span class="meta-item">  
                                <i class="fas fa-calendar"></i> Dec 20, 2024  
                            </span>  
                            <span class="meta-item">  
                                <i class="fas fa-clock"></i> 3 days  
                            </span>  
                        </div>  

                        <div class="task-tags">  
                            <span class="tag documentation">Documentation</span>  
                        </div>  

                        <div class="task-footer">  
                            <button class="task-btn" onclick="editTask(this)">  
                                <i class="fas fa-edit"></i>  
                            </button>  
                            <button class="task-btn" onclick="deleteTask(this)">  
                                <i class="fas fa-trash"></i>  
                            </button>  
                        </div>  
                    </div>  

                    <!-- Backlog Task 3 -->  
                    <div class="task-card" draggable="true" ondragstart="dragStart(event)">  
                        <div class="task-header">  
                            <span class="task-id">#TASK-009</span>  
                            <span class="task-priority low">Low</span>  
                        </div>  

                        <h4 class="task-title">Code Review & Optimization</h4>  
                        <p class="task-description">Review existing code for optimization opportunities and refactoring.</p>  

                        <div class="task-assignees">  
                            <img src="/assets/images/avatar-1.png" alt="User" class="assignee-avatar" title="Sarah Johnson">  
                        </div>  

                        <div class="task-meta">  
                            <span class="meta-item">  
                                <i class="fas fa-calendar"></i> Dec 25, 2024  
                            </span>  
                            <span class="meta-item">  
                                <i class="fas fa-clock"></i> 2 days  
                            </span>  
                        </div>  

                        <div class="task-tags">  
                            <span class="tag code-quality">Code Quality</span>  
                        </div>  

                        <div class="task-footer">  
                            <button class="task-btn" onclick="editTask(this)">  
                                <i class="fas fa-edit"></i>  
                            </button>  
                            <button class="task-btn" onclick="deleteTask(this)">  
                                <i class="fas fa-trash"></i>  
                            </button>  
                        </div>  
                    </div>  
                </div>  
            </div>  

            <!-- In Progress Column -->  
            <div class="kanban-column">  
                <div class="column-header">  
                    <h3 class="column-title">  
                        <i class="fas fa-spinner"></i> In Progress  
                    </h3>  
                    <span class="column-count">3</span>  
                </div>  

                <div class="tasks-container" id="inProgressTasks">  
                    <!-- In Progress Task 1 -->  
                    <div class="task-card" draggable="true" ondragstart="dragStart(event)">  
                        <div class="task-header">  
                            <span class="task-id">#TASK-002</span>  
                            <span class="task-priority high">High</span>  
                        </div>  

                        <h4 class="task-title">User Authentication System</h4>  
                        <p class="task-description">Implement JWT-based authentication with refresh token mechanism.</p>  

                        <div class="task-progress">  
                            <div class="progress-bar">  
                                <div class="progress-fill" style="width: 65%"></div>  
                            </div>  
                            <span class="progress-text">65% Complete</span>  
                        </div>  

                        <div class="task-assignees">  
                            <img src="/assets/images/avatar-2.png" alt="User" class="assignee-avatar" title="Mike Chen">  
                            <img src="/assets/images/avatar-1.png" alt="User" class="assignee-avatar" title="Sarah Johnson">  
                        </div>  

                        <div class="task-meta">  
                            <span class="meta-item">  
                                <i class="fas fa-calendar"></i> Dec 10, 2024  
                            </span>  
                            <span class="meta-item">  
                                <i class="fas fa-clock"></i> 2 days  
                            </span>  
                        </div>  

                        <div class="task-tags">  
                            <span class="tag backend">Backend</span>  
                            <span class="tag security">Security</span>  
                        </div>  

                        <div class="task-footer">  
                            <button class="task-btn" onclick="editTask(this)">  
                                <i class="fas fa-edit"></i>  
                            </button>  
                            <button class="task-btn" onclick="deleteTask(this)">  
                                <i class="fas fa-trash"></i>  
                            </button>  
                        </div>  
                    </div>  

                    <!-- In Progress Task 2 -->  
                    <div class="task-card" draggable="true" ondragstart="dragStart(event)">  
                        <div class="task-header">  
                            <span class="task-id">#TASK-003</span>  
                            <span class="task-priority high">High</span>  
                        </div>  

                        <h4 class="task-title">Payment Gateway Integration</h4>  
                        <p class="task-description">Integrate Stripe/Midtrans payment gateway with proper error handling.</p>  

                        <div class="task-progress">  
                            <div class="progress-bar">  
                                <div class="progress-fill" style="width: 45%"></div>  
                            </div>  
                            <span class="progress-text">45% Complete</span>  
                        </div>  

                        <div class="task-assignees">  
                            <img src="/assets/images/avatar-2.png" alt="User" class="assignee-avatar" title="Mike Chen">  
                        </div>  

                        <div class="task-meta">  
                            <span class="meta-item">  
                                <i class="fas fa-calendar"></i> Dec 12, 2024  
                            </span>  
                            <span class="meta-item">  
                                <i class="fas fa-clock"></i> 3 days  
                            </span>  
                        </div>  

                        <div class="task-tags">  
                            <span class="tag backend">Backend</span>  
                            <span class="tag integration">Integration</span>  
                        </div>  

                        <div class="task-footer">  
                            <button class="task-btn" onclick="editTask(this)">  
                                <i class="fas fa-edit"></i>  
                            </button>  
                            <button class="task-btn" onclick="deleteTask(this)">  
                                <i class="fas fa-trash"></i>  
                            </button>  
                        </div>  
                    </div>  

                    <!-- In Progress Task 3 -->  
                    <div class="task-card" draggable="true" ondragstart="dragStart(event)">  
                        <div class="task-header">  
                            <span class="task-id">#TASK-004</span>  
                            <span class="task-priority medium">Medium</span>  
                        </div>  

                        <h4 class="task-title">Frontend UI Components</h4>  
                        <p class="task-description">Build reusable React components for product listing and filtering.</p>  

                        <div class="task-progress">  
                            <div class="progress-bar">  
                                <div class="progress-fill" style="width: 80%"></div>  
                            </div>  
                            <span class="progress-text">80% Complete</span>  
                        </div>  

                        <div class="task-assignees">  
                            <img src="/assets/images/avatar-1.png" alt="User" class="assignee-avatar" title="Sarah Johnson">  
                        </div>  

                        <div class="task-meta">  
                            <span class="meta-item">  
                                <i class="fas fa-calendar"></i> Dec 8, 2024  
                            </span>  
                            <span class="meta-item">  
                                <i class="fas fa-clock"></i> 1 day  
                            </span>  
                        </div>  

                        <div class="task-tags">  
                            <span class="tag frontend">Frontend</span>  
                            <span class="tag ui">UI</span>  
                        </div>  

                        <div class="task-footer">  
                            <button class="task-btn" onclick="editTask(this)">  
                                <i class="fas fa-edit"></i>  
                            </button>  
                            <button class="task-btn" onclick="deleteTask(this)">  
                                <i class="fas fa-trash"></i>  
                            </button>  
                        </div>  
                    </div>  
                </div>  
            </div>  

            <!-- In Review Column -->  
            <div class="kanban-column">  
                <div class="column-header">  
                    <h3 class="column-title">  
                        <i class="fas fa-eye"></i> In Review  
                    </h3>  
                    <span class="column-count">2</span>  
                </div>  

                <div class="tasks-container" id="inReviewTasks">  
                    <!-- In Review Task 1 -->  
                    <div class="task-card" draggable="true" ondragstart="dragStart(event)">  
                        <div class="task-header">  
                            <span class="task-id">#TASK-006</span>  
                            <span class="task-priority high">High</span>  
                        </div>  

                        <h4 class="task-title">Admin Dashboard</h4>  
                        <p class="task-description">Create admin dashboard with analytics and user management features.</p>  

                        <div class="task-progress">  
                            <div class="progress-bar">  
                                <div class="progress-fill" style="width: 100%"></div>  
                            </div>  
                            <span class="progress-text">100% Complete</span>  
                        </div>  

                        <div class="task-assignees">  
                            <img src="/assets/images/avatar-1.png" alt="User" class="assignee-avatar" title="Sarah Johnson">  
                        </div>  

                        <div class="task-meta">  
                            <span class="meta-item">  
                                <i class="fas fa-calendar"></i> Dec 5, 2024  
                            </span>  
                            <span class="meta-item">  
                                <i class="fas fa-clock"></i> Pending Review  
                            </span>  
                        </div>  

                        <div class="task-tags">  
                            <span class="tag frontend">Frontend</span>  
                            <span class="tag admin">Admin</span>  
                        </div>  

                        <div class="task-footer">  
                            <button class="task-btn" onclick="approveTask(this)">  
                                <i class="fas fa-check"></i>  
                            </button>  
                            <button class="task-btn" onclick="requestChanges(this)">  
                                <i class="fas fa-times"></i>  
                            </button>  
                        </div>  
                    </div>  

                    <!-- In Review Task 2 -->  
                    <div class="task-card" draggable="true" ondragstart="dragStart(event)">  
                        <div class="task-header">  
                            <span class="task-id">#TASK-007</span>  
                            <span class="task-priority medium">Medium</span>  
                        </div>  

                        <h4 class="task-title">Email Notification System</h4>  
                        <p class="task-description">Setup email notifications for order updates and user activities.</p>  

                        <div class="task-progress">  
                            <div class="progress-bar">  
                                <div class="progress-fill" style="width: 95%"></div>  
                            </div>  
                            <span class="progress-text">95% Complete</span>  
                        </div>  

                        <div class="task-assignees">  
                            <img src="/assets/images/avatar-3.png" alt="User" class="assignee-avatar" title="Lisa Wong">  
                        </div>  

                        <div class="task-meta">  
                            <span class="meta-item">  
                                <i class="fas fa-calendar"></i> Dec 6, 2024  
                            </span>  
                            <span class="meta-item">  
                                <i class="fas fa-clock"></i> Pending Review  
                            </span>  
                        </div>  

                        <div class="task-tags">  
                            <span class="tag backend">Backend</span>  
                            <span class="tag integration">Integration</span>  
                        </div>  

                        <div class="task-footer">  
                            <button class="task-btn" onclick="approveTask(this)">  
                                <i class="fas fa-check"></i>  
                            </button>  
                            <button class="task-btn" onclick="requestChanges(this)">  
                                <i class="fas fa-times"></i>  
                            </button>  
                        </div>  
                    </div>  
                </div>  
            </div>  

            <!-- Completed Column -->  
            <div class="kanban-column">  
                <div class="column-header">  
                    <h3 class="column-title">  
                        <i class="fas fa-check-circle"></i> Completed  
                    </h3>  
                    <span class="column-count">7</span>  
                </div>  

                <div class="tasks-container" id="completedTasks">  
                    <!-- Completed Task 1 -->  
                    <div class="task-card completed" draggable="true" ondragstart="dragStart(event)">  
                        <div class="task-header">  
                            <span class="task-id">#TASK-010</span>  
                            <span class="task-priority low">Low</span>  
                        </div>  

                        <h4 class="task-title">Project Setup & Configuration</h4>  
                        <p class="task-description">Initial project setup with Git, Docker, and CI/CD pipeline.</p>  

                        <div class="task-progress">  
                            <div class="progress-bar">  
                                <div class="progress-fill" style="width: 100%"></div>  
                            </div>  
                            <span class="progress-text">Completed</span>  
                        </div>  

                        <div class="task-assignees">  
                            <img src="/assets/images/avatar-1.png" alt="User" class="assignee-avatar" title="Sarah Johnson">  
                        </div>  

                        <div class="task-meta">  
                            <span class="meta-item">  
                                <i class="fas fa-calendar"></i> Nov 28, 2024  
                            </span>  
                            <span class="meta-item">  
                                <i class="fas fa-check"></i> Completed  
                            </span>  
                        </div>  

                        <div class="task-tags">  
                            <span class="tag devops">DevOps</span>  
                        </div>  

                        <div class="task-footer">  
                            <button class="task-btn" onclick="viewTaskDetails(this)">  
                                <i class="fas fa-eye"></i>  
                            </button>  
                        </div>  
                    </div>  

                    <!-- More completed tasks... -->  
                    <div class="task-card completed" draggable="true" ondragstart="dragStart(event)">  
                        <div class="task-header">  
                            <span class="task-id">#TASK-011</span>  
                            <span class="task-priority medium">Medium</span>  
                        </div>  

                        <h4 class="task-title">Requirements Documentation</h4>  
                        <p class="task-description">Document all project requirements and technical specifications.</p>  

                        <div class="task-progress">  
                            <div class="progress-bar">  
                                <div class="progress-fill" style="width: 100%"></div>  
                            </div>  
                            <span class="progress-text">Completed</span>  
                        </div>  

                        <div class="task-assignees">  
                            <img src="/assets/images/avatar-2.png" alt="User" class="assignee-avatar" title="Mike Chen">  
                        </div>  

                        <div class="task-meta">  
                            <span class="meta-item">  
                                <i class="fas fa-calendar"></i> Nov 29, 2024  
                            </span>  
                            <span class="meta-item">  
                                <i class="fas fa-check"></i> Completed  
                            </span>  
                        </div>  

                        <div class="task-tags">  
                            <span class="tag documentation">Documentation</span>  
                        </div>  

                        <div class="task-footer">  
                            <button class="task-btn" onclick="viewTaskDetails(this)">  
                                <i class="fas fa-eye"></i>  
                            </button>  
                        </div>  
                    </div>  
                </div>  
            </div>  
        </div>  

        <!-- Timeline View -->  
        <div class="timeline-section">  
            <h2 class="section-title">Project Timeline</h2>  
            <div class="timeline">  
                <div class="timeline-item">  
                    <div class="timeline-marker"></div>  
                    <div class="timeline-content">  
                        <h4>Project Kickoff</h4>  
                        <p>Nov 25, 2024</p>  
                    </div>  
                </div>  
                <div class="timeline-item">  
                    <div class="timeline-marker"></div>  
                    <div class="timeline-content">  
                        <h4>Backend Foundation Complete</h4>  
                        <p>Dec 2, 2024</p>  
                    </div>  
                </div>  
                <div class="timeline-item">  
                    <div class="timeline-marker"></div>  
                    <div class="timeline-content">  
                        <h4>Frontend Development Phase</h4>  
                        <p>Dec 5 - Dec 15, 2024</p>  
                    </div>  
                </div>  
                <div class="timeline-item active">  
                    <div class="timeline-marker"></div>  
                    <div class="timeline-content">  
                        <h4>Integration & Testing</h4>  
                        <p>Dec 16 - Dec 28, 2024 (Current)</p>  
                    </div>  
                </div>  
                <div class="timeline-item">  
                    <div class="timeline-marker"></div>  
                    <div class="timeline-content">  
                        <h4>Final QA & Deployment</h4>  
                        <p>Dec 29, 2024 - Jan 5, 2025</p>  
                    </div>  
                </div>  
            </div>  
        </div>  
    </div>  
</div>  

<!-- Add/Edit Task Modal -->  
<div id="taskModal" class="modal" style="display: none;">  
    <div class="modal-content modal-lg">  
        <div class="modal-header">  
            <h2 class="modal-title">Add New Task</h2>  
            <button class="modal-close" onclick="closeTaskModal()">  
                <i class="fas fa-times"></i>  
            </button>  
        </div>  

        <form id="taskForm" class="modal-body">  
            <div class="form-row">  
                <div class="form-group">  
                    <label class="form-label">Task Title *</label>  
                    <input type="text" class="form-control" placeholder="Enter task title" required>  
                </div>  

                <div class="form-group">  
                    <label class="form-label">Priority *</label>  
                    <select class="form-control" required>  
                        <option value="">Select Priority</option>  
                        <option value="low">Low</option>  
                        <option value="medium">Medium</option>  
                        <option value="high">High</option>  
                        <option value="urgent">Urgent</option>  
                    </select>  
                </div>  
            </div>  

            <div class="form-group">  
                <label class="form-label">Description</label>  
                <textarea class="form-control" placeholder="Enter task description..." rows="4"></textarea>  
            </div>  

            <div class="form-row">  
                <div class="form-group">  
                    <label class="form-label">Assign To</label>  
                    <select class="form-control" multiple>  
                        <option value="">Select Team Members</option>  
                        <option value="sarah">Sarah Johnson</option>  
                        <option value="mike">Mike Chen</option>  
                        <option value="lisa">Lisa Wong</option>  
                    </select>  
                </div>  

                <div class="form-group">  
                    <label class="form-label">Due Date</label>  
                    <input type="date" class="form-control">  
                </div>  
            </div>  

            <div class="form-row">  
                <div class="form-group">  
                    <label class="form-label">Estimated Time</label>  
                    <input type="text" class="form-control" placeholder="e.g., 3 days, 5 hours">  
                </div>  

                <div class="form-group">  
                    <label class="form-label">Status</label>  
                    <select class="form-control">  
                        <option value="backlog">Backlog</option>  
                        <option value="in-progress">In Progress</option>  
                        <option value="in-review">In Review</option>  
                        <option value="completed">Completed</option>  
                    </select>  
                </div>  
            </div>  

            <div class="form-group">  
                <label class="form-label">Tags</label>  
                <div class="tags-input">  
                    <button type="button" class="tag-btn" onclick="addTag(this)">Backend</button>  
                    <button type="button" class="tag-btn" onclick="addTag(this)">Frontend</button>  
                    <button type="button" class="tag-btn" onclick="addTag(this)">Database</button>  
                    <button type="button" class="tag-btn" onclick="addTag(this)">Security</button>  
                    <button type="button" class="tag-btn" onclick="addTag(this)">Documentation</button>  
                </div>  
            </div>  

            <div class="form-actions">  
                <button type="button" class="btn-secondary" onclick="closeTaskModal()">Cancel</button>  
                <button type="submit" class="btn-primary">Create Task</button>  
            </div>  
        </form>  
    </div>  
</div>  

<style>  
    .project-selector-section {  
        display: flex;  
        justify-content: space-between;  
        align-items: center;  
        padding: 20px;  
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.6) 0%, rgba(15, 23, 42, 0.7) 100%);  
        border: 1px solid rgba(16, 185, 129, 0.1);  
        border-radius: 12px;  
        margin-bottom: 25px;  
        flex-wrap: wrap;  
        gap: 20px;  
    }  

    .project-selector {  
        display: flex;  
        align-items: center;  
        gap: 12px;  
    }  

    .selector-label {  
        font-weight: 600;  
        color: #cbd5e1;  
        font-size: 13px;  
    }  

    .project-selector-dropdown {  
        padding: 10px 12px;  
        background: rgba(15, 23, 42, 0.6);  
        border: 1px solid rgba(16, 185, 129, 0.2);  
        border-radius: 8px;  
        color: #e2e8f0;  
        font-size: 13px;  
        cursor: pointer;  
        min-width: 300px;  
    }  

    .board-stats {  
        display: flex;  
        gap: 20px;  
    }  

    .stat-item {  
        display: flex;  
        flex-direction: column;  
        align-items: center;  
        gap: 5px;  
    }  

    .stat-number {  
        font-size: 24px;  
        font-weight: 800;  
        color: #86efac;  
    }  

    .stat-label {  
        font-size: 11px;  
        color: #94a3b8;  
        text-transform: uppercase;  
        letter-spacing: 0.3px;  
    }  

    .kanban-board {  
        display: grid;  
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));  
        gap: 20px;  
        margin-bottom: 40px;  
        min-height: 600px;  
    }  

    .kanban-column {  
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.5) 0%, rgba(15, 23, 42, 0.6) 100%);  
        border: 1px solid rgba(16, 185, 129, 0.1);  
        border-radius: 12px;  
        overflow: hidden;  
        display: flex;  
        flex-direction: column;  
    }  

    .column-header {  
        padding: 20px;  
        border-bottom: 1px solid rgba(16, 185, 129, 0.1);  
        display: flex;  
        justify-content: space-between;  
        align-items: center;  
    }  

    .column-title {  
        font-size: 16px;  
        font-weight: 700;  
        color: #e2e8f0;  
        margin: 0;  
        display: flex;  
        align-items: center;  
        gap: 10px;  
    }  

    .column-title i {  
        color: #10b981;  
        font-size: 16px;  
    }  

    .column-count {  
        display: inline-flex;  
        align-items: center;  
        justify-content: center;  
        width: 28px;  
        height: 28px;  
        background: rgba(16, 185, 129, 0.2);  
        border: 1px solid rgba(16, 185, 129, 0.3);  
        border-radius: 50%;  
        font-size: 12px;  
        font-weight: 700;  
        color: #86efac;  
    }  

    .tasks-container {  
        flex: 1;  
        padding: 15px;  
        display: flex;  
        flex-direction: column;  
        gap: 12px;  
        overflow-y: auto;  
        min-height: 400px;  
    }  

    .task-card {  
        background: linear-gradient(135deg, rgba(15, 23, 42, 0.8) 0%, rgba(30, 41, 59, 0.7) 100%);  
        border: 1px solid rgba(16, 185, 129, 0.15);
        border-radius: 10px;
        padding: 15px;
        cursor: move;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .task-card:hover {
        border-color: rgba(16, 185, 129, 0.3);
        box-shadow: 0 10px 30px rgba(16, 185, 129, 0.1);
        transform: translateY(-3px);
    }

    .task-card.completed {
        opacity: 0.7;
    }

    .task-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .task-id {
        font-size: 11px;
        font-weight: 700;
        color: #86efac;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .task-priority {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.2px;
    }

    .task-priority.urgent {
        background: rgba(239, 68, 68, 0.2);
        color: #fca5a5;
    }

    .task-priority.high {
        background: rgba(245, 158, 11, 0.2);
        color: #fcd34d;
    }

    .task-priority.medium {
        background: rgba(59, 130, 246, 0.2);
        color: #93c5fd;
    }

    .task-priority.low {
        background: rgba(16, 185, 129, 0.2);
        color: #86efac;
    }

    .task-title {
        font-size: 14px;
        font-weight: 700;
        color: #e2e8f0;
        margin: 0;
        line-height: 1.3;
    }

    .task-card.completed .task-title {
        text-decoration: line-through;
        color: #94a3b8;
    }

    .task-description {
        font-size: 12px;
        color: #cbd5e1;
        margin: 0;
        line-height: 1.4;
    }

    .task-progress {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .progress-bar {
        height: 6px;
        background: rgba(16, 185, 129, 0.1);
        border-radius: 3px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #10b981 0%, #0ea5e9 100%);
        border-radius: 3px;
        transition: width 0.3s ease;
    }

    .progress-text {
        font-size: 11px;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.2px;
    }

    .task-assignees {
        display: flex;
        margin: -8px 0;
    }

    .assignee-avatar {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid rgba(15, 23, 42, 1);
        margin-right: -10px;
    }

    .assignee-avatar:last-child {
        margin-right: 0;
    }

    .task-meta {
        display: flex;
        gap: 12px;
        font-size: 11px;
        color: #94a3b8;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .meta-item i {
        color: #10b981;
        font-size: 10px;
    }

    .task-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .tag {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.2px;
    }

    .tag.backend {
        background: rgba(59, 130, 246, 0.2);
        color: #93c5fd;
    }

    .tag.frontend {
        background: rgba(168, 85, 247, 0.2);
        color: #d8b4fe;
    }

    .tag.database {
        background: rgba(34, 197, 94, 0.2);
        color: #86efac;
    }

    .tag.security {
        background: rgba(245, 158, 11, 0.2);
        color: #fcd34d;
    }

    .tag.documentation {
        background: rgba(14, 165, 233, 0.2);
        color: #7dd3fc;
    }

    .tag.integration {
        background: rgba(236, 72, 153, 0.2);
        color: #f472b6;
    }

    .tag.ui {
        background: rgba(168, 85, 247, 0.2);
        color: #d8b4fe;
    }

    .tag.code-quality {
        background: rgba(59, 130, 246, 0.2);
        color: #93c5fd;
    }

    .tag.devops {
        background: rgba(6, 182, 212, 0.2);
        color: #67e8f9;
    }

    .tag.admin {
        background: rgba(139, 92, 246, 0.2);
        color: #ddd6fe;
    }

    .task-footer {
        display: flex;
        gap: 8px;
        justify-content: flex-end;
    }

    .task-btn {
        padding: 6px 10px;
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.2);
        border-radius: 6px;
        color: #86efac;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .task-btn:hover {
        background: rgba(16, 185, 129, 0.2);
        border-color: rgba(16, 185, 129, 0.4);
        color: #34d399;
    }

    .timeline-section {
        background: linear-gradient(135deg, rgba(30, 41, 59, 0.6) 0%, rgba(15, 23, 42, 0.7) 100%);
        border: 1px solid rgba(16, 185, 129, 0.1);
        border-radius: 12px;
        padding: 30px;
        margin-bottom: 30px;
    }

    .section-title {
        font-size: 18px;
        font-weight: 700;
        color: #e2e8f0;
        margin: 0 0 25px 0;
    }

    .timeline {
        position: relative;
        padding: 20px 0;
    }

    .timeline::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: linear-gradient(180deg, rgba(16, 185, 129, 0.3) 0%, transparent 100%);
    }

    .timeline-item {
        position: relative;
        padding-left: 60px;
        margin-bottom: 25px;
    }

    .timeline-marker {
        position: absolute;
        left: -2px;
        top: 5px;
        width: 32px;
        height: 32px;
        background: rgba(16, 185, 129, 0.1);
        border: 2px solid rgba(16, 185, 129, 0.3);
        border-radius: 50%;
        transition: all 0.3s ease;
    }

    .timeline-item.active .timeline-marker {
        background: #10b981;
        border-color: #10b981;
        box-shadow: 0 0 0 6px rgba(16, 185, 129, 0.2);
    }

    .timeline-content {
        background: rgba(16, 185, 129, 0.05);
        border: 1px solid rgba(16, 185, 129, 0.1);
        border-left: 3px solid #10b981;
        border-radius: 8px;
        padding: 12px 15px;
    }

    .timeline-content h4 {
        font-size: 14px;
        font-weight: 700;
        color: #e2e8f0;
        margin: 0 0 4px 0;
    }

    .timeline-content p {
        font-size: 12px;
        color: #94a3b8;
        margin: 0;
    }

    .timeline-item.active .timeline-content h4 {
        color: #86efac;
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

    .tags-input {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .tag-btn {
        padding: 8px 12px;
        background: rgba(16, 185, 129, 0.1);
        border: 1px solid rgba(16, 185, 129, 0.2);
        border-radius: 6px;
        color: #86efac;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .tag-btn:hover,
    .tag-btn.active {
        background: rgba(16, 185, 129, 0.3);
        border-color: rgba(16, 185, 129, 0.4);
        color: #34d399;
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

    /* Drag and Drop */
    .tasks-container.drag-over {
        background: rgba(16, 185, 129, 0.1);
        border: 2px dashed #10b981;
    }

    .task-card.dragging {
        opacity: 0.5;
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .kanban-board {
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        }
    }

    @media (max-width: 768px) {
        .project-selector-section {
            flex-direction: column;
            align-items: stretch;
        }

        .project-selector {
            flex-direction: column;
        }

        .project-selector-dropdown {
            min-width: 100%;
        }

        .board-stats {
            justify-content: space-around;
        }

        .kanban-board {
            grid-template-columns: 1fr;
        }

        .form-row {
            grid-template-columns: 1fr;
        }
    }

    /* Scrollbar */
    .tasks-container::-webkit-scrollbar {
        width: 6px;
    }

    .tasks-container::-webkit-scrollbar-track {
        background: rgba(16, 185, 129, 0.05);
        border-radius: 3px;
    }

    .tasks-container::-webkit-scrollbar-thumb {
        background: rgba(16, 185, 129, 0.2);
        border-radius: 3px;
    }

    .tasks-container::-webkit-scrollbar-thumb:hover {
        background: rgba(16, 185, 129, 0.3);
    }
</style>

<script>
    let draggedTask = null;

    // Open Add Task Modal
    function openAddTaskModal() {
        document.getElementById('taskForm').reset();
        document.querySelector('.modal-title').textContent = 'Add New Task';
        document.getElementById('taskModal').style.display = 'flex';
    }

    // Close Task Modal
    function closeTaskModal() {
        document.getElementById('taskModal').style.display = 'none';
    }

    // Drag Start
    function dragStart(e) {
        draggedTask = e.target.closest('.task-card');
        draggedTask.classList.add('dragging');
    }

    // Drag Over
    function dragOver(e) {
        e.preventDefault();
        const container = e.target.closest('.tasks-container');
        if (container) {
            container.classList.add('drag-over');
        }
    }

    // Drag Leave
    function dragLeave(e) {
        const container = e.target.closest('.tasks-container');
        if (container && e.target === container) {
            container.classList.remove('drag-over');
        }
    }

    // Drop
    function drop(e) {
        e.preventDefault();
        const container = e.target.closest('.tasks-container');
        if (container && draggedTask) {
            container.appendChild(draggedTask);
            draggedTask.classList.remove('dragging');
            container.classList.remove('drag-over');
            draggedTask = null;
            toastr.success('Task moved successfully');
        }
    }

    // Add drag and drop listeners to all containers
    document.querySelectorAll('.tasks-container').forEach(container => {
        container.addEventListener('dragover', dragOver);
        container.addEventListener('dragleave', dragLeave);
        container.addEventListener('drop', drop);
    });

    // Edit Task
    function editTask(button) {
        const card = button.closest('.task-card');
        const title = card.querySelector('.task-title').textContent;
        document.querySelector('.modal-title').textContent = 'Edit Task';
        document.querySelector('.form-control').value = title;
        document.getElementById('taskModal').style.display = 'flex';
    }

    // Delete Task
    function deleteTask(button) {
        if (confirm('Are you sure you want to delete this task?')) {
            button.closest('.task-card').remove();
            toastr.warning('Task deleted');
        }
    }

    // Approve Task
    function approveTask(button) {
        const card = button.closest('.task-card');
        card.classList.add('completed');
        card.parentElement.id === 'inReviewTasks' && 
            document.getElementById('completedTasks').appendChild(card);
        toastr.success('Task approved and moved to completed');
    }

    // Request Changes
    function requestChanges(button) {
        if (confirm('Request changes for this task?')) {
            toastr.info('Changes requested from task owner');
        }
    }

    // View Task Details
    function viewTaskDetails(button) {
        alert('View task details');
    }

    // Change Project
    function changeProject(value) {
        toastr.info(`Switched to project: ${value}`);
    }

    // Add Tag
    function addTag(button) {
        button.classList.toggle('active');
    }

    // Form Submission
    document.getElementById('taskForm')?.addEventListener('submit', function(e) {
        e.preventDefault();
        closeTaskModal();
        toastr.success('Task created successfully');
    });

    // Modal Click Outside
    document.getElementById('taskModal')?.addEventListener('click', function(e) {
        if (e.target === this) {
            closeTaskModal();
        }
    });
</script>


<?php require_once(__DIR__ . '/../templates/footer.php'); ?>