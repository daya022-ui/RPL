<?php
/**
 * SkillSync - Sidebar Template
 * Template sidebar untuk navigasi sekunder
 */
?>

<!-- Sidebar -->
<aside class="sidebar" style="background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%); min-height: calc(100vh - 60px); position: fixed; left: 0; top: 60px; width: 250px; border-right: 1px solid rgba(14, 165, 233, 0.1); z-index: 100; overflow-y: auto; transition: all 0.3s ease;">
    
    <!-- Search Box -->
    <div class="p-3">
        <div class="input-group" style="background: rgba(14, 165, 233, 0.1); border: 1px solid rgba(14, 165, 233, 0.2); border-radius: 8px; overflow: hidden;">
            <input type="text" class="form-control border-0 bg-transparent text-light" placeholder="Search..." id="sidebarSearch">
            <span class="input-group-text border-0 bg-transparent text-info" style="cursor: pointer;">
                <i class="fas fa-search"></i>
            </span>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="sidebar-nav px-2">
        
        <!-- Dashboard -->
        <div class="sidebar-section mb-4">
            <h6 class="text-uppercase text-muted px-3 mb-3" style="font-size: 11px; letter-spacing: 1px; font-weight: 600;">Dashboard</h6>
            <a href="/dashboard" class="sidebar-link active" style="display: flex; align-items: center; gap: 12px; padding: 12px 15px; margin-bottom: 8px; border-radius: 8px; color: #0ea5e9; background: rgba(14, 165, 233, 0.1); border-left: 3px solid #0ea5e9; transition: all 0.3s ease; text-decoration: none;">
                <i class="fas fa-chart-line"></i>
                <span>Overview</span>
            </a>
            <a href="/dashboard/statistics" class="sidebar-link" style="display: flex; align-items: center; gap: 12px; padding: 12px 15px; margin-bottom: 8px; border-radius: 8px; color: #cbd5e1; border-left: 3px solid transparent; transition: all 0.3s ease; text-decoration: none;">
                <i class="fas fa-chart-bar"></i>
                <span>Statistics</span>
            </a>
        </div>

        <!-- Projects -->
        <div class="sidebar-section mb-4">
            <h6 class="text-uppercase text-muted px-3 mb-3" style="font-size: 11px; letter-spacing: 1px; font-weight: 600;">Projects</h6>
            <a href="/projects" class="sidebar-link" style="display: flex; align-items: center; gap: 12px; padding: 12px 15px; margin-bottom: 8px; border-radius: 8px; color: #cbd5e1; border-left: 3px solid transparent; transition: all 0.3s ease; text-decoration: none;">
                <i class="fas fa-folder-open"></i>
                <span>All Projects</span>
            </a>
            <a href="/projects/create" class="sidebar-link" style="display: flex; align-items: center; gap: 12px; padding: 12px 15px; margin-bottom: 8px; border-radius: 8px; color: #cbd5e1; border-left: 3px solid transparent; transition: all 0.3s ease; text-decoration: none;">
                <i class="fas fa-plus-circle"></i>
                <span>New Project</span>
            </a>
            <a href="/projects/archived" class="sidebar-link" style="display: flex; align-items: center; gap: 12px; padding: 12px 15px; margin-bottom: 8px; border-radius: 8px; color: #cbd5e1; border-left: 3px solid transparent; transition: all 0.3s ease; text-decoration: none;">
                <i class="fas fa-archive"></i>
                <span>Archived</span>
            </a>
        </div>

        <!-- Tasks -->
        <div class="sidebar-section mb-4">
            <h6 class="text-uppercase text-muted px-3 mb-3" style="font-size: 11px; letter-spacing: 1px; font-weight: 600;">Tasks</h6>
            <a href="/tasks" class="sidebar-link" style="display: flex; align-items: center; gap: 12px; padding: 12px 15px; margin-bottom: 8px; border-radius: 8px; color: #cbd5e1; border-left: 3px solid transparent; transition: all 0.3s ease; text-decoration: none;">
                <i class="fas fa-list-check"></i>
                <span>My Tasks</span>
            </a>
            <a href="/tasks/assigned" class="sidebar-link" style="display: flex; align-items: center; gap: 12px; padding: 12px 15px; margin-bottom: 8px; border-radius: 8px; color: #cbd5e1; border-left: 3px solid transparent; transition: all 0.3s ease; text-decoration: none;">
                <i class="fas fa-tasks"></i>
                <span>Assigned to me</span>
            </a>
            <a href="/tasks/in-progress" class="sidebar-link" style="display: flex; align-items: center; gap: 12px; padding: 12px 15px; margin-bottom: 8px; border-radius: 8px; color: #cbd5e1; border-left: 3px solid transparent; transition: all 0.3s ease; text-decoration: none;">
                <i class="fas fa-spinner"></i>
                <span>In Progress</span>
                <span class="badge bg-warning text-dark ms-auto" style="font-size: 10px;">5</span>
            </a>
            <a href="/tasks/completed" class="sidebar-link" style="display: flex; align-items: center; gap: 12px; padding: 12px 15px; margin-bottom: 8px; border-radius: 8px; color: #cbd5e1; border-left: 3px solid transparent; transition: all 0.3s ease; text-decoration: none;">
                <i class="fas fa-check-circle"></i>
                <span>Completed</span>
            </a>
        </div>

        <!-- Team & Collaboration -->
        <div class="sidebar-section mb-4">
            <h6 class="text-uppercase text-muted px-3 mb-3" style="font-size: 11px; letter-spacing: 1px; font-weight: 600;">Collaboration</h6>
            <a href="/chat" class="sidebar-link" style="display: flex; align-items: center; gap: 12px; padding: 12px 15px; margin-bottom: 8px; border-radius: 8px; color: #cbd5e1; border-left: 3px solid transparent; transition: all 0.3s ease; text-decoration: none;">
                <i class="fas fa-comments"></i>
                <span>Messages</span>
                <span class="badge bg-danger text-white ms-auto" style="font-size: 10px;">3</span>
            </a>
            <a href="/team" class="sidebar-link" style="display: flex; align-items: center; gap: 12px; padding: 12px 15px; margin-bottom: 8px; border-radius: 8px; color: #cbd5e1; border-left: 3px solid transparent; transition: all 0.3s ease; text-decoration: none;">
                <i class="fas fa-users"></i>
                <span>Team</span>
            </a>
        </div>

        <!-- Performance & Growth -->
        <div class="sidebar-section mb-4">
            <h6 class="text-uppercase text-muted px-3 mb-3" style="font-size: 11px; letter-spacing: 1px; font-weight: 600;">Growth</h6>
            <a href="/evaluations" class="sidebar-link" style="display: flex; align-items: center; gap: 12px; padding: 12px 15px; margin-bottom: 8px; border-radius: 8px; color: #cbd5e1; border-left: 3px solid transparent; transition: all 0.3s ease; text-decoration: none;">
                <i class="fas fa-star"></i>
                <span>Evaluations</span>
            </a>
            <a href="/skills" class="sidebar-link" style="display: flex; align-items: center; gap: 12px; padding: 12px 15px; margin-bottom: 8px; border-radius: 8px; color: #cbd5e1; border-left: 3px solid transparent; transition: all 0.3s ease; text-decoration: none;">
                <i class="fas fa-graduation-cap"></i>
                <span>Skills</span>
            </a>
            <a href="/learning" class="sidebar-link" style="display: flex; align-items: center; gap: 12px; padding: 12px 15px; margin-bottom: 8px; border-radius: 8px; color: #cbd5e1; border-left: 3px solid transparent; transition: all 0.3s ease; text-decoration: none;">
                <i class="fas fa-book"></i>
                <span>Learning</span>
            </a>
        </div>

        <!-- Admin Section -->
        <div class="sidebar-section mb-4" id="adminSection" style="display: none;">
            <h6 class="text-uppercase text-muted px-3 mb-3" style="font-size: 11px; letter-spacing: 1px; font-weight: 600;">Administration</h6>
            <a href="/admin/users" class="sidebar-link" style="display: flex; align-items: center; gap: 12px; padding: 12px 15px; margin-bottom: 8px; border-radius: 8px; color: #cbd5e1; border-left: 3px solid transparent; transition: all 0.3s ease; text-decoration: none;">
                <i class="fas fa-user-shield"></i>
                <span>Users</span>
            </a>
            <a href="/admin/settings" class="sidebar-link" style="display: flex; align-items: center; gap: 12px; padding: 12px 15px; margin-bottom: 8px; border-radius: 8px; color: #cbd5e1; border-left: 3px solid transparent; transition: all 0.3s ease; text-decoration: none;">
                <i class="fas fa-sliders-h"></i>
                <span>Settings</span>
            </a>
            <a href="/admin/reports" class="sidebar-link" style="display: flex; align-items: center; gap: 12px; padding: 12px 15px; margin-bottom: 8px; border-radius: 8px; color: #cbd5e1; border-left: 3px solid transparent; transition: all 0.3s ease; text-decoration: none;">
                <i class="fas fa-file-alt"></i>
                <span>Reports</span>
            </a>
        </div>

    </nav>

    <!-- Sidebar Toggle Button (Mobile) -->
    <button class="btn btn-sm btn-outline-light d-lg-none position-fixed" style="bottom: 20px; right: 20px; z-index: 101;" onclick="toggleSidebar()">
        <i class="fas fa-chevron-right"></i>
    </button>
</aside>

<!-- Main Content Wrapper -->
<div class="main-wrapper" style="margin-left: 250px; min-height: calc(100vh - 60px); padding: 20px; transition: all 0.3s ease;">
    <!-- Content will be inserted here -->