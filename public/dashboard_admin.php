<?php
session_start();

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: /skillsync/public/index.php");
    exit;
}

// Pastikan role admin
if ($_SESSION['role'] !== 'admin') {
    header("Location: /skillsync/public/index.php");
    exit;
}


// Dummy data  
$admin_data = [  
    'total_students' => 245,  
    'active_projects' => 32,  
    'pending_evaluations' => 18,  
    'completion_rate' => 85.5  
];  

$recent_students = [  
    ['id' => 1, 'name' => 'Sarah Johnson', 'email' => 'sarah@example.com', 'status' => 'active', 'joined' => '2024-11-15'],  
    ['id' => 2, 'name' => 'John Doe', 'email' => 'john@example.com', 'status' => 'active', 'joined' => '2024-11-14'],  
    ['id' => 3, 'name' => 'Emily Chen', 'email' => 'emily@example.com', 'status' => 'inactive', 'joined' => '2024-11-13'],  
    ['id' => 4, 'name' => 'Mike Smith', 'email' => 'mike@example.com', 'status' => 'active', 'joined' => '2024-11-12'],  
    ['id' => 5, 'name' => 'Lisa Garcia', 'email' => 'lisa@example.com', 'status' => 'active', 'joined' => '2024-11-11'],  
];  

$projects_overview = [  
    ['id' => 1, 'name' => 'E-Commerce Platform', 'status' => 'in_progress', 'progress' => 65, 'students' => 4],  
    ['id' => 2, 'name' => 'Mobile App Dev', 'status' => 'in_progress', 'progress' => 40, 'students' => 3],  
    ['id' => 3, 'name' => 'Data Dashboard', 'status' => 'completed', 'progress' => 100, 'students' => 5],  
    ['id' => 4, 'name' => 'ML Pipeline', 'status' => 'planned', 'progress' => 0, 'students' => 0],  
];  

$pending_evaluations = [  
    ['id' => 1, 'student' => 'Sarah Johnson', 'project' => 'E-Commerce Platform', 'status' => 'pending', 'due' => '2024-12-05'],  
    ['id' => 2, 'student' => 'John Doe', 'project' => 'Mobile App Dev', 'status' => 'pending', 'due' => '2024-12-08'],  
    ['id' => 3, 'student' => 'Emily Chen', 'project' => 'Data Dashboard', 'status' => 'submitted', 'due' => '2024-12-10'],  
];  
?>  

<!DOCTYPE html>  
<html lang="en">  
<head>  
    <meta charset="UTF-8">  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <title>SkillSync - Admin Dashboard</title>  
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
                .admin-header {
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

        .header-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: inherit;
            font-weight: 700;
            font-size: 18px;
        }

        .header-logo-icon {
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

        .header-title {
            font-size: 14px;
            color: #94a3b8;
            margin-left: 20px;
            padding-left: 20px;
            border-left: 1px solid rgba(16, 185, 129, 0.1);
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 15px;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(16, 185, 129, 0.2);
            border-radius: 8px;
            color: #e2e8f0;
        }

        .search-box input {
            background: transparent;
            border: none;
            color: #e2e8f0;
            font-size: 13px;
            outline: none;
            width: 200px;
        }

        .search-box input::placeholder {
            color: #64748b;
        }

        .header-icons {
            display: flex;
            gap: 15px;
        }

        .icon-btn {
            background: transparent;
            border: none;
            color: #94a3b8;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }

        .icon-btn:hover {
            color: #86efac;
        }

        .badge {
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

        .user-menu {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 12px;
            background: rgba(16, 185, 129, 0.1);
            border-radius: 8px;
            border: 1px solid rgba(16, 185, 129, 0.2);
            cursor: pointer;
        }

        .user-avatar-admin {
            width: 36px;
            height: 36px;
            border-radius: 6px;
            background: linear-gradient(135deg, #ef4444 0%, #f97316 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 14px;
        }

        /* Main Layout */
        .admin-container {
            display: flex;
            height: calc(100vh - 70px);
        }

        /* Sidebar */
        .admin-sidebar {
            width: 250px;
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);
            border-right: 1px solid rgba(16, 185, 129, 0.1);
            overflow-y: auto;
            padding: 20px 0;
        }

        .sidebar-section {
            padding: 15px 0;
        }

        .sidebar-section:first-child {
            padding-top: 0;
        }

        .sidebar-title {
            font-size: 11px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 0 20px;
            margin-bottom: 10px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            color: #94a3b8;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            border-left: 3px solid transparent;
            transition: all 0.3s ease;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            background: rgba(16, 185, 129, 0.1);
            color: #86efac;
            border-left-color: #10b981;
        }

        .sidebar-link i {
            width: 18px;
            text-align: center;
        }

        /* Content */
        .admin-content {
            flex: 1;
            overflow-y: auto;
            padding: 30px;
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 800;
            color: #e2e8f0;
        }

        .page-subtitle {
            font-size: 13px;
            color: #94a3b8;
            margin-top: 5px;
        }

        .header-actions-page {
            display: flex;
            gap: 12px;
        }

        .btn-primary,
        .btn-secondary {
            padding: 10px 16px;
            border: none;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
            text-transform: uppercase;
            letter-spacing: 0.2px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
        }

        .btn-secondary {
            background: rgba(16, 185, 129, 0.1);
            color: #86efac;
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .btn-secondary:hover {
            background: rgba(16, 185, 129, 0.2);
            border-color: rgba(16, 185, 129, 0.4);
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);
            border: 1px solid rgba(16, 185, 129, 0.1);
            border-radius: 12px;
            padding: 25px;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.1) 0%, transparent 70%);
            border-radius: 50%;
        }

        .stat-label {
            font-size: 12px;
            font-weight: 700;
            color: #cbd5e1;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .stat-label i {
            color: #86efac;
        }

        .stat-value {
            font-size: 36px;
            font-weight: 800;
            color: #86efac;
            margin-bottom: 8px;
        }

        .stat-change {
            font-size: 11px;
            color: #94a3b8;
        }

        .stat-change.positive {
            color: #86efac;
        }

        .stat-change.negative {
            color: #fca5a5;
        }

        /* Tables */
        .section {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);
            border: 1px solid rgba(16, 185, 129, 0.1);
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .section-header {
            padding: 20px 25px;
            border-bottom: 1px solid rgba(16, 185, 129, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .section-title {
            font-size: 16px;
            font-weight: 700;
            color: #e2e8f0;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: rgba(16, 185, 129, 0.05);
        }

        th {
            padding: 15px 25px;
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            color: #cbd5e1;
            text-transform: uppercase;
            letter-spacing: 0.2px;
            border-bottom: 1px solid rgba(16, 185, 129, 0.1);
        }

        td {
            padding: 15px 25px;
            border-bottom: 1px solid rgba(16, 185, 129, 0.05);
            font-size: 13px;
            color: #cbd5e1;
        }

        tbody tr:hover {
            background: rgba(16, 185, 129, 0.05);
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.2px;
        }

        .status-badge.active {
            background: rgba(16, 185, 129, 0.2);
            color: #86efac;
        }

        .status-badge.inactive {
            background: rgba(107, 114, 128, 0.2);
            color: #d1d5db;
        }

        .status-badge.pending {
            background: rgba(245, 158, 11, 0.2);
            color: #fcd34d;
        }

        .status-badge.completed {
            background: rgba(16, 185, 129, 0.2);
            color: #86efac;
        }

        .status-badge.in_progress {
            background: rgba(59, 130, 246, 0.2);
            color: #93c5fd;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn-action {
            padding: 6px 10px;
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.2);
            border-radius: 4px;
            color: #86efac;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.2px;
        }

        .btn-action:hover {
            background: rgba(16, 185, 129, 0.2);
            border-color: rgba(16, 185, 129, 0.4);
        }

        .btn-delete {
            background: rgba(239, 68, 68, 0.1);
            border-color: rgba(239, 68, 68, 0.2);
            color: #fca5a5;
        }

        .btn-delete:hover {
            background: rgba(239, 68, 68, 0.2);
            border-color: rgba(239, 68, 68, 0.4);
        }

        /* Charts Grid */
        .charts-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .chart-container {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);
            border: 1px solid rgba(16, 185, 129, 0.1);
            border-radius: 12px;
            padding: 25px;
        }

        .chart-title {
            font-size: 14px;
            font-weight: 700;
            color: #e2e8f0;
            margin-bottom: 20px;
        }

        .chart-placeholder {
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(16, 185, 129, 0.05);
            border-radius: 8px;
            color: #94a3b8;
            font-size: 13px;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state-icon {
            font-size: 64px;
            color: #94a3b8;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        .empty-state-text {
            font-size: 14px;
            color: #cbd5e1;
            margin-bottom: 20px;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .charts-grid {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .admin-sidebar {
                width: 200px;
            }

            .search-box input {
                width: 150px;
            }
        }

        @media (max-width: 768px) {
            .admin-container {
                flex-direction: column;
                height: auto;
            }

            .admin-sidebar {
                width: 100%;
                display: none;
                border-right: none;
                border-bottom: 1px solid rgba(16, 185, 129, 0.1);
            }

            .admin-sidebar.active {
                display: block;
            }

            .admin-content {
                padding: 20px;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .header-actions-page {
                width: 100%;
            }

            .header-actions-page button {
                flex: 1;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .search-box {
                display: none;
            }

            table {
                font-size: 12px;
            }

            th, td {
                padding: 10px 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="admin-header">
        <div style="display: flex; align-items: center; gap: 20px;">
            <a href="#" class="header-logo">
                <div class="header-logo-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <span>SkillSync</span>
            </a>
            <span class="header-title">Admin Dashboard</span>
        </div>

        <div class="header-actions">
            <div class="search-box">
                <i class="fas fa-search" style="color: #86efac;"></i>
                <input type="text" placeholder="Search students, projects...">
            </div>

            <div class="header-icons">
                <button class="icon-btn">
                    <i class="fas fa-bell"></i>
                    <span class="badge">5</span>
                </button>
                <button class="icon-btn">
                    <i class="fas fa-envelope"></i>
                    <span class="badge">3</span>
                </button>
            </div>

            <div class="user-menu">
                <div class="user-avatar-admin">AD</div>
                <span style="font-size: 12px;">Admin</span>
                <i class="fas fa-chevron-down" style="font-size: 11px;"></i>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="sidebar-section">
                <div class="sidebar-title">Main Menu</div>
                <a href="#" class="sidebar-link active">
                    <i class="fas fa-chart-line"></i> Dashboard
                </a>
                <a href="#" class="sidebar-link">
                    <i class="fas fa-users"></i> Students
                </a>
                <a href="#" class="sidebar-link">
                    <i class="fas fa-project-diagram"></i> Projects
                </a>
                <a href="#" class="sidebar-link">
                    <i class="fas fa-star"></i> Evaluations
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-title">Management</div>
                <a href="#" class="sidebar-link">
                    <i class="fas fa-cog"></i> Settings
                </a>
                <a href="#" class="sidebar-link">
                    <i class="fas fa-file-alt"></i> Reports
                </a>
                <a href="#" class="sidebar-link">
                    <i class="fas fa-lock"></i> Permissions
                </a>
            </div>

            <div class="sidebar-section">
                <div class="sidebar-title">Account</div>
                <a href="#" class="sidebar-link">
                    <i class="fas fa-user"></i> Profile
                </a>
                <a href="logout.php" class="sidebar-link">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </aside>

        <!-- Content -->
        <main class="admin-content">
            <!-- Page Header -->
            <div class="page-header">
                <div>
                    <h1 class="page-title">Dashboard</h1>
                    <p class="page-subtitle">Welcome to SkillSync Admin Panel</p>
                </div>
                <div class="header-actions-page">
                    <button class="btn-primary">
                        <i class="fas fa-plus"></i> New Project
                    </button>
                    <button class="btn-secondary">
                        <i class="fas fa-download"></i> Export Report
                    </button>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">
                        <i class="fas fa-users"></i> Total Students
                    </div>
                    <div class="stat-value"><?php echo $admin_data['total_students']; ?></div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> +12 this month
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">
                        <i class="fas fa-project-diagram"></i> Active Projects
                    </div>
                    <div class="stat-value"><?php echo $admin_data['active_projects']; ?></div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> +5 ongoing
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">
                        <i class="fas fa-star"></i> Pending Evaluations
                    </div>
                    <div class="stat-value"><?php echo $admin_data['pending_evaluations']; ?></div>
                    <div class="stat-change negative">
                        <i class="fas fa-arrow-up"></i> -3 from last week
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">
                        <i class="fas fa-check-circle"></i> Completion Rate
                    </div>
                    <div class="stat-value"><?php echo $admin_data['completion_rate']; ?>%</div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> +2.3% increase
                    </div>
                </div>
            </div>

            <!-- Charts Grid -->
            <div class="charts-grid">
                <div class="chart-container">
                    <h3 class="chart-title">Student Progress Overview</h3>
                    <div class="chart-placeholder">
                        <p><i class="fas fa-chart-bar"></i> Chart will be displayed here</p>
                    </div>
                </div>

                <div class="chart-container">
                    <h3 class="chart-title">Project Status Distribution</h3>
                    <div class="chart-placeholder">
                        <p><i class="fas fa-pie-chart"></i> Chart will be displayed here</p>
                    </div>
                </div>
            </div>

            <!-- Recent Students Section -->
            <div class="section">
                <div class="section-header">
                    <h2 class="section-title">Recent Students</h2>
                    <button class="btn-secondary" style="padding: 6px 12px; font-size: 11px;">
                        <i class="fas fa-arrow-right"></i> View All
                    </button>
                </div>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Status</th>
                                <th>Joined Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_students as $student): ?>
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div style="width: 32px; height: 32px; border-radius: 6px; background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 11px;">
                                            <?php echo substr($student['name'], 0, 2); ?>
                                        </div>
                                        <span><?php echo htmlspecialchars($student['name']); ?></span>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($student['email']); ?></td>
                                <td>
                                    <span class="status-badge <?php echo $student['status']; ?>">
                                        <i class="fas fa-circle"></i> <?php echo ucfirst($student['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($student['joined'])); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action">View</button>
                                        <button class="btn-action">Edit</button>
                                        <button class="btn-action btn-delete">Delete</button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Projects Overview -->
            <div class="section">
                <div class="section-header">
                    <h2 class="section-title">Projects Overview</h2>
                    <button class="btn-secondary" style="padding: 6px 12px; font-size: 11px;">
                        <i class="fas fa-arrow-right"></i> View All
                    </button>
                </div>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Project Name</th>
                                <th>Status</th>
                                <th>Progress</th>
                                <th>Students</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($projects_overview as $project): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($project['name']); ?></td>
                                <td>
                                    <span class="status-badge <?php echo $project['status']; ?>">
                                        <i class="fas fa-circle"></i> <?php echo ucfirst(str_replace('_', ' ', $project['status'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 10px;">
                                        <div style="flex: 1; max-width: 150px;">
                                            <div style="height: 6px; background: rgba(16, 185, 129, 0.1); border-radius: 3px; overflow: hidden;">
                                                <div style="height: 100%; width: <?php echo $project['progress']; ?>%; background: linear-gradient(90deg, #10b981 0%, #0ea5e9 100%); border-radius: 3px;"></div>
                                            </div>
                                        </div>
                                        <span style="font-size: 11px; color: #94a3b8; min-width: 30px;"><?php echo $project['progress']; ?>%</span>
                                    </div>
                                </td>
                                <td><?php echo $project['students']; ?> members</td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action">View</button>
                                        <button class="btn-action">Edit</button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pending Evaluations -->
            <div class="section">
                <div class="section-header">
                    <h2 class="section-title">Pending Evaluations</h2>
                    <button class="btn-secondary" style="padding: 6px 12px; font-size: 11px;">
                        <i class="fas fa-arrow-right"></i> View All
                    </button>
                </div>
                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Project</th>
                                <th>Status</th>
                                <th>Due Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pending_evaluations as $eval): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($eval['student']); ?></td>
                                <td><?php echo htmlspecialchars($eval['project']); ?></td>
                                <td>
                                    <span class="status-badge <?php echo $eval['status']; ?>">
                                        <i class="fas fa-circle"></i> <?php echo ucfirst($eval['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M d, Y', strtotime($eval['due'])); ?></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn-action">Review</button>
                                        <button class="btn-action">Evaluate</button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script>
        // Check role
        const userRole = localStorage.getItem('userRole');
        if (userRole !== 'admin') {
            window.location.href = 'index.php';
        }

        // Logout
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