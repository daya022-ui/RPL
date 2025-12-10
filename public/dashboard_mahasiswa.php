<?php

session_start();
var_dump($_SESSION);
exit;

/**  
 * SkillSync - Student Dashboard  
 * Dashboard utama untuk mahasiswa dengan overview projects, tasks, dan progress  
 */  
session_start();

session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: /skillsync/public/index.php");
    exit;
}

if ($_SESSION['role'] !== 'mahasiswa') {
    header("Location: /skillsync/public/index.php");
    exit;
}


// Cek apakah user sudah login  
if (!isset($_SESSION['user_id']) && !isset($_COOKIE['user_role'])) {  
    // Cek localStorage dari JavaScript  
    $user_role = isset($_COOKIE['user_role']) ? $_COOKIE['user_role'] : '';  
    
    if ($user_role !== 'student') {  
        header('Location: index.php');  
        exit;  
    }  
}  

// Data dummy untuk demo  
$student_data = [  
    'name' => 'Sarah Johnson',  
    'email' => 'sarah@example.com',  
    'avatar' => 'https://via.placeholder.com/150',  
    'overall_score' => 4.6,  
    'total_projects' => 7,  
    'active_projects' => 3,  
    'completed_projects' => 4,  
    'skill_level' => 'Advanced'  
];  

$current_projects = [  
    [  
        'id' => 1,  
        'name' => 'E-Commerce Platform',  
        'status' => 'in_progress',  
        'progress' => 65,  
        'team_size' => 4,  
        'deadline' => '2024-12-15',  
        'color' => '#10b981'  
    ],  
    [  
        'id' => 2,  
        'name' => 'Mobile App Development',  
        'status' => 'in_progress',  
        'progress' => 40,  
        'team_size' => 3,  
        'deadline' => '2024-12-20',  
        'color' => '#0ea5e9'  
    ],  
    [  
        'id' => 3,  
        'name' => 'Data Analytics Dashboard',  
        'status' => 'in_progress',  
        'progress' => 85,  
        'team_size' => 5,  
        'deadline' => '2024-12-10',  
        'color' => '#f59e0b'  
    ]  
];  

$recent_tasks = [  
    [  
        'id' => 1,  
        'title' => 'Complete API Integration',  
        'project' => 'E-Commerce Platform',  
        'priority' => 'high',  
        'due_date' => '2024-12-05',  
        'assigned_by' => 'Project Lead'  
    ],  
    [  
        'id' => 2,  
        'title' => 'UI/UX Improvements',  
        'project' => 'Mobile App Development',  
        'priority' => 'medium',  
        'due_date' => '2024-12-08',  
        'assigned_by' => 'Design Lead'  
    ],  
    [  
        'id' => 3,  
        'title' => 'Database Optimization',  
        'project' => 'Data Analytics Dashboard',  
        'priority' => 'high',  
        'due_date' => '2024-12-06',  
        'assigned_by' => 'Tech Lead'  
    ]  
];  

$upcoming_evaluations = [  
    [  
        'id' => 1,  
        'project' => 'E-Commerce Platform',  
        'evaluator' => 'PT. TechStore Indonesia',  
        'date' => '2024-12-15',  
        'status' => 'scheduled'  
    ],  
    [  
        'id' => 2,  
        'project' => 'Mobile App Development',  
        'evaluator' => 'MobileFirst Inc',  
        'date' => '2024-12-22',  
        'status' => 'scheduled'  
    ]  
];  

$achievements = [  
    [  
        'id' => 1,  
        'name' => 'Code Master',  
        'description' => 'Completed 5 code reviews',  
        'icon' => 'fa-code',  
        'earned' => true  
    ],  
    [  
        'id' => 2,  
        'name' => 'Team Player',  
        'description' => 'Completed 3 team projects',  
        'icon' => 'fa-users',  
        'earned' => true  
    ],  
    [  
        'id' => 3,  
        'name' => 'Quick Learner',  
        'description' => 'Master 3 new technologies',  
        'icon' => 'fa-brain',  
        'earned' => true  
    ],  
    [  
        'id' => 4,  
        'name' => 'Perfect Score',  
        'description' => 'Get 5.0 rating in evaluation',  
        'icon' => 'fa-star',  
        'earned' => false  
    ]  
];  
?>  

<!DOCTYPE html>  
<html lang="en">  
<head>  
    <meta charset="UTF-8">  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <title>SkillSync - Student Dashboard</title>  
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">  
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">  
    <style>  
        * {  
            margin: 0;  
            padding: 0;  
            box-sizing: border-box;  
        }  

        body {  
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;  
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);  
            min-height: 100vh;  
            color: #e2e8f0;  
        }  

        /* Header */  
        .top-navbar {  
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.95) 0%, rgba(15, 23, 42, 0.95) 100%);  
            border-bottom: 1px solid rgba(16, 185, 129, 0.1);  
            padding: 15px 30px;  
            display: flex;  
            justify-content: space-between;  
            align-items: center;  
            position: sticky;  
            top: 0;  
            z-index: 100;  
        }  

        .navbar-logo {  
            display: flex;  
            align-items: center;  
            gap: 12px;  
            text-decoration: none;  
            color: inherit;  
            font-weight: 700;  
            font-size: 18px;  
        }  

        .navbar-logo-icon {  
            width: 40px;  
            height: 40px;  
            display: flex;  
            align-items: center;  
            justify-content: center;  
            background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);  
            border-radius: 8px;  
            font-size: 18px;  
            color: white;  
        }  

        .navbar-center {  
            display: flex;  
            align-items: center;  
            gap: 30px;  
            flex: 1;  
            justify-content: center;  
        }  

        .navbar-link {  
            color: #94a3b8;  
            text-decoration: none;  
            font-size: 13px;  
            font-weight: 600;  
            transition: all 0.3s ease;  
            display: flex;  
            align-items: center;  
            gap: 6px;  
        }  

        .navbar-link:hover,  
        .navbar-link.active {  
            color: #86efac;  
        }  

        .navbar-right {  
            display: flex;  
            align-items: center;  
            gap: 20px;  
        }  

        .navbar-icons {  
            display: flex;  
            gap: 15px;  
        }  

        .navbar-icon-btn {  
            background: transparent;  
            border: none;  
            color: #94a3b8;  
            font-size: 16px;  
            cursor: pointer;  
            transition: all 0.3s ease;  
            position: relative;  
        }  

        .navbar-icon-btn:hover {  
            color: #86efac;  
        }  

        .notification-badge {  
            position: absolute;  
            top: -5px;  
            right: -5px;  
            background: #ef4444;  
            color: white;  
            width: 18px;  
            height: 18px;  
            border-radius: 50%;  
            display: flex;  
            align-items: center;  
            justify-content: center;  
            font-size: 10px;  
            font-weight: 700;  
        }  

        .user-profile {  
            display: flex;  
            align-items: center;  
            gap: 12px;  
            cursor: pointer;  
            padding: 8px 12px;  
            background: rgba(16, 185, 129, 0.1);  
            border-radius: 8px;  
            border: 1px solid rgba(16, 185, 129, 0.2);  
            transition: all 0.3s ease;  
        }  

        .user-profile:hover {  
            background: rgba(16, 185, 129, 0.15);  
            border-color: rgba(16, 185, 129, 0.3);  
        }  

        .user-avatar {  
            width: 36px;  
            height: 36px;  
            border-radius: 6px;  
            background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);  
            display: flex;  
            align-items: center;  
            justify-content: center;  
            color: white;  
            font-weight: 700;  
        }  

        .user-info {  
            display: none;  
        }  

        @media (min-width: 768px) {  
            .user-info {  
                display: flex;  
                flex-direction: column;  
            }  

            .user-name {  
                font-size: 12px;  
                font-weight: 700;  
                color: #e2e8f0;  
            }  

            .user-role {  
                font-size: 10px;  
                color: #94a3b8;  
            }  
        }  

        /* Main Container */  
        .main-container {  
            display: flex;  
            height: calc(100vh - 70px);  
        }  

        /* Sidebar */  
        .sidebar {  
            width: 250px;  
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);  
            border-right: 1px solid rgba(16, 185, 129, 0.1);  
            overflow-y: auto;  
            padding: 20px 0;  
        }  

        .sidebar-menu {  
            display: flex;  
            flex-direction: column;  
            gap: 0;  
        }  

        .menu-item {  
            padding: 12px 20px;  
            color: #94a3b8;  
            text-decoration: none;  
            display: flex;  
            align-items: center;  
            gap: 12px;  
            font-size: 13px;  
            font-weight: 600;  
            border-left: 3px solid transparent;  
            transition: all 0.3s ease;  
            cursor: pointer;  
            background: transparent;  
            border: none;  
            width: 100%;  
            text-align: left;  
        }  

        .menu-item:hover,  
        .menu-item.active {  
            background: rgba(16, 185, 129, 0.1);  
            color: #86efac;  
            border-left-color: #10b981;  
        }  

        .menu-item i {  
            width: 20px;  
            text-align: center;  
        }  

        .menu-divider {  
            height: 1px;  
            background: rgba(16, 185, 129, 0.1);  
            margin: 15px 0;  
        }  

        /* Content Area */  
        .content-area {  
            flex: 1;  
            overflow-y: auto;  
            padding: 30px;  
        }  

        /* Page Title */  
        .page-title-section {  
            margin-bottom: 30px;  
        }  

        .page-title {  
            font-size: 28px;  
            font-weight: 800;  
            margin-bottom: 8px;  
        }  

        .page-subtitle {  
            font-size: 13px;  
            color: #94a3b8;  
        }  

        /* Dashboard Grid */  
        .dashboard-grid {  
            display: grid;  
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));  
            gap: 20px;  
            margin-bottom: 30px;  
        }  

        /* Cards */  
        .card {  
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);  
            border: 1px solid rgba(16, 185, 129, 0.1);  
            border-radius: 12px;  
            padding: 20px;  
            transition: all 0.3s ease;  
        }  

        .card:hover {  
            border-color: rgba(16, 185, 129, 0.3);  
            box-shadow: 0 10px 30px rgba(16, 185, 129, 0.15);  
        }  

                .card-title {
            font-size: 12px;
            font-weight: 700;
            color: #cbd5e1;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin-bottom: 12px;
        }

        .card-value {
            font-size: 32px;
            font-weight: 800;
            color: #86efac;
            margin-bottom: 8px;
        }

        .card-subtitle {
            font-size: 12px;
            color: #94a3b8;
        }

        .card-icon {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(16, 185, 129, 0.1);
            border-radius: 8px;
            font-size: 18px;
            color: #86efac;
        }

        .stat-card {
            position: relative;
        }

        /* Project Cards */
        .projects-section {
            margin-bottom: 30px;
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
        }

        .view-all-btn {
            padding: 8px 15px;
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

        .view-all-btn:hover {
            background: rgba(16, 185, 129, 0.2);
            border-color: rgba(16, 185, 129, 0.4);
        }

        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .project-card {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);
            border: 1px solid rgba(16, 185, 129, 0.1);
            border-radius: 12px;
            padding: 20px;
            transition: all 0.3s ease;
        }

        .project-card:hover {
            border-color: rgba(16, 185, 129, 0.3);
            box-shadow: 0 10px 30px rgba(16, 185, 129, 0.15);
            transform: translateY(-5px);
        }

        .project-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .project-name {
            font-size: 14px;
            font-weight: 700;
            color: #e2e8f0;
            margin-bottom: 4px;
        }

        .project-status {
            font-size: 11px;
            padding: 4px 8px;
            border-radius: 4px;
            text-transform: uppercase;
            letter-spacing: 0.2px;
            font-weight: 700;
        }

        .project-status.in_progress {
            background: rgba(59, 130, 246, 0.2);
            color: #93c5fd;
        }

        .project-status.completed {
            background: rgba(16, 185, 129, 0.2);
            color: #86efac;
        }

        .project-status.on_hold {
            background: rgba(217, 119, 6, 0.2);
            color: #fed7aa;
        }

        .project-progress {
            margin-bottom: 15px;
        }

        .progress-label {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            color: #94a3b8;
            margin-bottom: 6px;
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

        .project-meta {
            display: flex;
            gap: 15px;
            padding: 15px 0;
            border-top: 1px solid rgba(16, 185, 129, 0.1);
            border-bottom: 1px solid rgba(16, 185, 129, 0.1);
            margin-bottom: 15px;
        }

        .meta-item {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 11px;
            color: #94a3b8;
        }

        .meta-item i {
            color: #86efac;
        }

        .project-team {
            display: flex;
            margin-bottom: 15px;
        }

        .team-avatar {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 10px;
            font-weight: 700;
            margin-right: -8px;
            border: 2px solid rgba(15, 23, 42, 0.9);
        }

        .team-avatar:last-child {
            margin-right: 0;
        }

        .project-actions {
            display: flex;
            gap: 8px;
        }

        .btn-small {
            flex: 1;
            padding: 8px;
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.2);
            border-radius: 6px;
            color: #86efac;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.2px;
        }

        .btn-small:hover {
            background: rgba(16, 185, 129, 0.2);
            border-color: rgba(16, 185, 129, 0.4);
        }

        /* Tasks Section */
        .tasks-section {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .tasks-list {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);
            border: 1px solid rgba(16, 185, 129, 0.1);
            border-radius: 12px;
            overflow: hidden;
        }

        .tasks-header {
            padding: 20px;
            border-bottom: 1px solid rgba(16, 185, 129, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .task-item {
            padding: 15px 20px;
            border-bottom: 1px solid rgba(16, 185, 129, 0.05);
            display: flex;
            gap: 15px;
            align-items: flex-start;
            transition: all 0.3s ease;
        }

        .task-item:last-child {
            border-bottom: none;
        }

        .task-item:hover {
            background: rgba(16, 185, 129, 0.05);
        }

        .task-checkbox {
            width: 20px;
            height: 20px;
            accent-color: #10b981;
            cursor: pointer;
            margin-top: 2px;
        }

        .task-content {
            flex: 1;
        }

        .task-title {
            font-size: 13px;
            font-weight: 700;
            color: #e2e8f0;
            margin-bottom: 4px;
        }

        .task-meta {
            display: flex;
            gap: 12px;
            font-size: 11px;
            color: #94a3b8;
        }

        .task-priority {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .task-priority.high {
            background: rgba(239, 68, 68, 0.2);
            color: #fca5a5;
        }

        .task-priority.medium {
            background: rgba(245, 158, 11, 0.2);
            color: #fcd34d;
        }

        .task-priority.low {
            background: rgba(16, 185, 129, 0.2);
            color: #86efac;
        }

        /* Achievements Section */
        .achievements-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 15px;
        }

        .achievement-badge {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);
            border: 1px solid rgba(16, 185, 129, 0.1);
            border-radius: 12px;
            padding: 15px;
            text-align: center;
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }

        .achievement-badge:hover {
            border-color: rgba(16, 185, 129, 0.3);
            transform: translateY(-5px);
        }

        .achievement-badge.locked {
            opacity: 0.5;
        }

        .achievement-icon {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);
            border-radius: 8px;
            font-size: 24px;
            color: white;
        }

        .achievement-badge.locked .achievement-icon {
            background: rgba(16, 185, 129, 0.1);
            color: #94a3b8;
        }

        .achievement-name {
            font-size: 12px;
            font-weight: 700;
            color: #e2e8f0;
            margin: 0;
        }

        .achievement-desc {
            font-size: 10px;
            color: #94a3b8;
            margin: 0;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #94a3b8;
        }

        .empty-state-icon {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        .empty-state-title {
            font-size: 16px;
            font-weight: 700;
            color: #cbd5e1;
            margin-bottom: 8px;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .tasks-section {
                grid-template-columns: 1fr;
            }

            .dashboard-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .sidebar {
                width: 200px;
            }
        }

        @media (max-width: 768px) {
            .main-container {
                flex-direction: column;
                height: auto;
            }

            .sidebar {
                width: 100%;
                display: none;
                border-right: none;
                border-bottom: 1px solid rgba(16, 185, 129, 0.1);
            }

            .sidebar.active {
                display: block;
            }

            .content-area {
                padding: 20px;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .projects-grid {
                grid-template-columns: 1fr;
            }

            .navbar-center {
                display: none;
            }

            .navbar-link {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Top Navigation -->
    <nav class="top-navbar">
        <a href="#" class="navbar-logo">
            <div class="navbar-logo-icon">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <span>SkillSync</span>
        </a>

        <div class="navbar-center">
            <a href="#" class="navbar-link active">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <a href="projects.php" class="navbar-link">
                <i class="fas fa-project-diagram"></i> Projects
            </a>
            <a href="tasks.php" class="navbar-link">
                <i class="fas fa-tasks"></i> Tasks
            </a>
            <a href="evaluations.php" class="navbar-link">
                <i class="fas fa-star"></i> Evaluations
            </a>
            <a href="chat.php" class="navbar-link">
                <i class="fas fa-comments"></i> Messages
            </a>
        </div>

        <div class="navbar-right">
            <div class="navbar-icons">
                <button class="navbar-icon-btn">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge">3</span>
                </button>
                <button class="navbar-icon-btn">
                    <i class="fas fa-search"></i>
                </button>
            </div>

            <div class="user-profile">
                <div class="user-avatar">SJ</div>
                <div class="user-info">
                    <div class="user-name"><?php echo $student_data['name']; ?></div>
                    <div class="user-role">Student</div>
                </div>
                <i class="fas fa-chevron-down" style="font-size: 12px;"></i>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="main-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-menu">
                <a href="#" class="menu-item active">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-project-diagram"></i> Projects
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-tasks"></i> Tasks
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-star"></i> Evaluations
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-comments"></i> Messages
                </a>

                <div class="menu-divider"></div>

                <a href="#" class="menu-item">
                    <i class="fas fa-chart-line"></i> Analytics
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-certificate"></i> Certificates
                </a>
                <a href="#" class="menu-item">
                    <i class="fas fa-book"></i> Resources
                </a>

                <div class="menu-divider"></div>

                <a href="#" class="menu-item">
                    <i class="fas fa-cog"></i> Settings
                </a>
                <a href="logout.php" class="menu-item">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </aside>

        <!-- Content Area -->
        <div class="content-area">
            <!-- Page Title -->
            <div class="page-title-section">
                <h1 class="page-title">Welcome back, <?php echo explode(' ', $student_data['name'])[0]; ?>!</h1>
                <p class="page-subtitle">Here's your learning progress overview</p>
            </div>

            <!-- Stats Grid -->
            <div class="dashboard-grid">
                <div class="card stat-card">
                    <div class="card-title">Overall Score</div>
                    <div class="card-value"><?php echo $student_data['overall_score']; ?>/5</div>
                    <div class="card-subtitle">Excellent performance</div>
                    <div class="card-icon">
                        <i class="fas fa-star"></i>
                    </div>
                </div>

                <div class="card stat-card">
                    <div class="card-title">Active Projects</div>
                    <div class="card-value"><?php echo $student_data['active_projects']; ?></div>
                    <div class="card-subtitle">Of <?php echo $student_data['total_projects']; ?> total projects</div>
                    <div class="card-icon">
                        <i class="fas fa-project-diagram"></i>
                    </div>
                </div>

                <div class="card stat-card">
                    <div class="card-title">Completed</div>
                    <div class="card-value"><?php echo $student_data['completed_projects']; ?></div>
                    <div class="card-subtitle">Projects finished</div>
                    <div class="card-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>

                <div class="card stat-card">
                    <div class="card-title">Skill Level</div>
                    <div class="card-value" style="font-size: 18px;"><?php echo $student_data['skill_level']; ?></div>
                    <div class="card-subtitle">Keep improving</div>
                    <div class="card-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                </div>
            </div>

            <!-- Current Projects Section -->
            <div class="projects-section">
                <div class="section-header">
                    <h2 class="section-title">Your Active Projects</h2>
                    <button class="view-all-btn">View All</button>
                </div>

                <div class="projects-grid">
                    <?php foreach ($current_projects as $project): ?>
                    <div class="project-card">
                        <div class="project-header">
                            <div>
                                <div class="project-name"><?php echo htmlspecialchars($project['name']); ?></div>
                            </div>
                            <span class="project-status <?php echo $project['status']; ?>">
                                <?php echo ucfirst(str_replace('_', ' ', $project['status'])); ?>
                            </span>
                        </div>

                        <div class="project-progress">
                            <div class="progress-label">
                                <span>Progress</span>
                                <span><?php echo $project['progress']; ?>%</span>
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: <?php echo $project['progress']; ?>%"></div>
                            </div>
                        </div>

                        <div class="project-meta">
                            <div class="meta-item">
                                <i class="fas fa-users"></i>
                                <span><?php echo $project['team_size']; ?> Members</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-calendar"></i>
                                <span><?php echo date('M d', strtotime($project['deadline'])); ?></span>
                            </div>
                        </div>

                        <div class="project-team">
                            <?php for ($i = 0; $i < min(3, $project['team_size']); $i++): ?>
                            <div class="team-avatar"><?php echo chr(65 + $i); ?></div>
                            <?php endfor; ?>
                            <?php if ($project['team_size'] > 3): ?>
                            <div class="team-avatar" style="background: rgba(16, 185, 129, 0.2); color: #86efac;">
                                +<?php echo $project['team_size'] - 3; ?>
                            </div>
                            <?php endif; ?>
                        </div>

                        <div class="project-actions">
                            <button class="btn-small">View</button>
                            <button class="btn-small">Update</button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Tasks & Evaluations Section -->
            <div class="tasks-section">
                <!-- Tasks -->
                <div class="tasks-list">
                    <div class="tasks-header">
                        <h3 class="section-title">Pending Tasks</h3>
                        <span style="font-size: 12px; color: #94a3b8;"><?php echo count($recent_tasks); ?> tasks</span>
                    </div>

                    <?php foreach ($recent_tasks as $task): ?>
                    <div class="task-item">
                        <input type="checkbox" class="task-checkbox">
                        <div class="task-content">
                            <div class="task-title"><?php echo htmlspecialchars($task['title']); ?></div>
                            <div class="task-meta">
                                <span><?php echo htmlspecialchars($task['project']); ?></span>
                                <span class="task-priority <?php echo $task['priority']; ?>">
                                    <?php echo ucfirst($task['priority']); ?>
                                </span>
                                <span><?php echo date('M d', strtotime($task['due_date'])); ?></span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <?php if (empty($recent_tasks)): ?>
                    <div class="empty-state">
                        <div class="empty-state-icon"><i class="fas fa-check-circle"></i></div>
                        <div class="empty-state-title">All caught up!</div>
                        <p>No pending tasks</p>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Evaluations -->
                <div style="background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%); border: 1px solid rgba(16, 185, 129, 0.1); border-radius: 12px; overflow: hidden;">
                    <div class="tasks-header">
                        <h3 class="section-title">Upcoming Evaluations</h3>
                    </div>

                    <?php foreach ($upcoming_evaluations as $eval): ?>
                    <div class="task-item" style="flex-direction: column; align-items: flex-start;">
                        <div style="width: 100%;">
                            <div class="task-title"><?php echo htmlspecialchars($eval['project']); ?></div>
                            <div class="task-meta">
                                <span><i class="fas fa-building"></i> <?php echo htmlspecialchars($eval['evaluator']); ?></span>
                                <span style="color: #86efac;"><i class="fas fa-calendar"></i> <?php echo date('M d, Y', strtotime($eval['date'])); ?></span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>

                    <?php if (empty($upcoming_evaluations)): ?>
                    <div class="empty-state">
                        <div class="empty-state-icon"><i class="fas fa-star"></i></div>
                        <div class="empty-state-title">No upcoming evaluations</div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Achievements Section -->
            <div class="projects-section" style="margin-bottom: 0;">
                <div class="section-header">
                    <h2 class="section-title">Your Achievements</h2>
                </div>

                <div class="achievements-grid">
                    <?php foreach ($achievements as $achievement): ?>
                    <div class="achievement-badge <?php echo !$achievement['earned'] ? 'locked' : ''; ?>">
                        <div class="achievement-icon">
                            <i class="fas <?php echo $achievement['icon']; ?>"></i>
                        </div>
                        <h4 class="achievement-name"><?php echo htmlspecialchars($achievement['name']); ?></h4>
                        <p class="achievement-desc"><?php echo htmlspecialchars($achievement['description']); ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        // Check role
        const userRole = localStorage.getItem('userRole');
        if (userRole !== 'student') {
            window.location.href = 'index.php';
        }

        // Mobile menu toggle
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.querySelector('.sidebar');
            const hamburger = document.querySelector('.navbar-icon-btn');
            
            // Add responsive behavior if needed
        });

        // Logout functionality
        document.querySelectorAll('a[href="logout.php"]').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                localStorage.removeItem('userRole');
                window.location.href = 'logout.php';
            });
        });
    </script>
</body>
</html>

