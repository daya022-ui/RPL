<?php
/**
 * SkillSync - Admin Dashboard
 * Dashboard utama untuk admin
 */

session_start();

// Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../../public/index.php');
    exit();
}

// Include database
require_once __DIR__ . '/../../config/database.php';
$db = new Database();
$conn = $db->getConnection();

// Get dashboard data
try {
    // Total users
    $user_query = "SELECT COUNT(*) as total FROM users WHERE role = 'student'";
    $user_result = $conn->query($user_query);
    $total_users = $user_result->fetch(PDO::FETCH_ASSOC)['total'];

    // Total projects
    $project_query = "SELECT COUNT(*) as total FROM projects";
    $project_result = $conn->query($project_query);
    $total_projects = $project_result->fetch(PDO::FETCH_ASSOC)['total'];

    // Active projects
    $active_query = "SELECT COUNT(*) as total FROM projects WHERE status = 'in_progress'";
    $active_result = $conn->query($active_query);
    $active_projects = $active_result->fetch(PDO::FETCH_ASSOC)['total'];

    // Pending evaluations
    $eval_query = "SELECT COUNT(*) as total FROM evaluations WHERE status = 'pending'";
    $eval_result = $conn->query($eval_query);
    $pending_evaluations = $eval_result->fetch(PDO::FETCH_ASSOC)['total'];

    // Recent users
    $recent_users_query = "SELECT id, nama, email, role, created_at FROM users ORDER BY created_at DESC LIMIT 5";
    $recent_users = $conn->query($recent_users_query)->fetchAll(PDO::FETCH_ASSOC);

    // Recent projects
    $recent_projects_query = "SELECT id, nama, status, created_at FROM projects ORDER BY created_at DESC LIMIT 5";
    $recent_projects = $conn->query($recent_projects_query)->fetchAll(PDO::FETCH_ASSOC);

    // Chart data - Users by month
    $users_by_month = "SELECT MONTH(created_at) as month, COUNT(*) as count FROM users 
                       WHERE YEAR(created_at) = YEAR(CURDATE()) 
                       GROUP BY MONTH(created_at) ORDER BY month";
    $users_chart = $conn->query($users_by_month)->fetchAll(PDO::FETCH_ASSOC);

    // Project status distribution
    $project_status_query = "SELECT status, COUNT(*) as count FROM projects GROUP BY status";
    $project_status = $conn->query($project_status_query)->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log("Dashboard query error: " . $e->getMessage());
    $total_users = 0;
    $total_projects = 0;
    $active_projects = 0;
    $pending_evaluations = 0;
    $recent_users = [];
    $recent_projects = [];
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillSync - Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.css">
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
            padding: 16px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            color: inherit;
            font-weight: 700;
            font-size: 18px;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);
            border-radius: 8px;
            color: white;
            font-size: 18px;
        }

        .header-title {
            font-size: 13px;
            color: #94a3b8;
            padding-left: 20px;
            border-left: 1px solid rgba(16, 185, 129, 0.1);
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 15px;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(16, 185, 129, 0.2);
            border-radius: 8px;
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
            position: relative;
        }

        .user-avatar {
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

        /* Main Container */
        .container {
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

        .sidebar-section {
            padding: 15px 0;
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
        .content {
            flex: 1;
            overflow-y: auto;
            padding: 30px;
        }

        /* Page Header */
        .page-header {
            margin-bottom: 30px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 800;
            color: #e2e8f0;
            margin-bottom: 8px;
        }

        .page-subtitle {
            font-size: 13px;
            color: #94a3b8;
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
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            border-color: rgba(16, 185, 129, 0.3);
            box-shadow: 0 10px 30px rgba(16, 185, 129, 0.15);
            transform: translateY(-5px);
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
            font-size: 16px;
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

        /* Charts */
        .charts-section {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .chart-card {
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

        .chart-container {
            position: relative;
            height: 300px;
        }

        /* Table */
        .table-section {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);
            border: 1px solid rgba(16, 185, 129, 0.1);
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 20px;
        }

        .table-header {
            padding: 20px 25px;
            border-bottom: 1px solid rgba(16, 185, 129, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-title {
            font-size: 16px;
            font-weight: 700;
            color: #e2e8f0;
        }

        .view-all-btn {
            padding: 6px 12px;
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.2);
            border-radius: 6px;
            color: #86efac;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-transform: uppercase;
        }

        .view-all-btn:hover {
            background: rgba(16, 185, 129, 0.2);
            border-color: rgba(16, 185, 129, 0.4);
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

        .status-badge.in_progress {
            background: rgba(59, 130, 246, 0.2);
            color: #93c5fd;
        }

        .status-badge.completed {
            background: rgba(16, 185, 129, 0.2);
            color: #86efac;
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
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .btn-action:hover {
            background: rgba(16, 185, 129, 0.2);
            border-color: rgba(16, 185, 129, 0.4);
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .charts-section {
                grid-template-columns: 1fr;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .sidebar {
                width: 200px;
            }

            .search-box {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .container {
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

            .content {
                padding: 20px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .header-left {
                gap: 10px;
            }

            .header-title {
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
        <div class="header-left">
            <a href="#" class="logo">
                <div class="logo-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <span>SkillSync</span>
            </a>
            <span class="header-title">Admin Dashboard</span>
        </div>

        <div class="header-right">
            <div class="search-box">
                <i class="fas fa-search" style="color: #86efac;"></i>
                <input type="text" placeholder="Search...">
            </div>

            <button class="icon-btn">
                <i class="fas fa-bell"></i>
                <span class="badge">3</span>
            </button>

            <div class="user-menu">
                <div class="user-avatar">A</div>
                <span style="font-size: 12px;">Admin</span>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <div class="container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-section">
                <div class="sidebar-title">Main Menu</div>
                <a href="dashboard.php" class="sidebar-link active">
                    <i class="fas fa-chart-line"></i> Dashboard
                </a>
                <a href="manage_users.php" class="sidebar-link">
                    <i class="fas fa-users"></i> Users
                </a>
                <a href="manage_projects.php" class="sidebar-link">
                    <i class="fas fa-project-diagram"></i> Projects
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
            </div>

            <div class="sidebar-section">
                <div class="sidebar-title">Account</div>
                <a href="../../public/logout.php" class="sidebar-link">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </aside>

        <!-- Content -->
        <main class="content">
            <!-- Page Header -->
            <div class="page-header">
                <h1 class="page-title">Dashboard</h1>
                <p class="page-subtitle">Welcome back! Here's what's happening with your platform today.</p>
            </div>

            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">
                        <i class="fas fa-users"></i> Total Students
                    </div>
                    <div class="stat-value"><?php echo $total_users; ?></div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> +12 this month
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">
                        <i class="fas fa-project-diagram"></i> Total Projects
                    </div>
                    <div class="stat-value"><?php echo $total_projects; ?></div>
                    <div class="stat-change positive">
                        <i class="fas fa-arrow-up"></i> +5 this month
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">
                        <i class="fas fa-spinner"></i> Active Projects
                    </div>
                    <div class="stat-value"><?php echo $active_projects; ?></div>
                    <div class="stat-change">Currently running</div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">
                        <i class="fas fa-star"></i> Pending Evaluations
                    </div>
                    <div class="stat-value"><?php echo $pending_evaluations; ?></div>
                    <div class="stat-change">Awaiting review</div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="charts-section">
                <div class="chart-card">
                    <h3 class="chart-title">Users Growth</h3>
                    <div class="chart-container">
                        <canvas id="usersChart"></canvas>
                    </div>
                </div>

                <div class="chart-card">
                    <h3 class="chart-title">Project Status</h3>
                    <div class="chart-container">
                        <canvas id="projectChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Recent Users -->
            <div class="table-section">
                <div class="table-header">
                    <h2 class="table-title">Recent Users</h2>
                    <a href="manage_users.php" class="view-all-btn">
                        <i class="fas fa-arrow-right"></i> View All
                    </a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Joined</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_users as $user): ?>
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <div style="width: 32px; height: 32px; border-radius: 6px; background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 11px;">
                                        <?php echo strtoupper(substr($user['nama'], 0, 2)); ?>
                                    </div>
                                    <span><?php echo htmlspecialchars($user['nama']); ?></span>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><span class="status-badge active"><?php echo ucfirst($user['role']); ?></span></td>
                            <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="user_detail.php?id=<?php echo $user['id']; ?>" class="btn-action">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Recent Projects -->
            <div class="table-section">
                <div class="table-header">
                    <h2 class="table-title">Recent Projects</h2>
                    <a href="manage_projects.php" class="view-all-btn">
                        <i class="fas fa-arrow-right"></i> View All
                    </a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Project Name</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_projects as $project): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($project['nama']); ?></td>
                            <td>
                                <span class="status-badge <?php echo $project['status']; ?>">
                                    <i class="fas fa-circle"></i> <?php echo ucfirst(str_replace('_', ' ', $project['status'])); ?>
                                </span>
                            </td>
                            <td><?php echo date('M d, Y', strtotime($project['created_at'])); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="manage_projects.php?id=<?php echo $project['id']; ?>" class="btn-action">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>
    <script>
        // Users Chart
        const usersCtx = document.getElementById('usersChart').getContext('2d');
        new Chart(usersCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [{
                    label: 'New Users',
                    data: [12, 19, 3, 5, 2, 3, 15, 18, 12, 8, 14, 20],
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointBackgroundColor: '#10b981',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(16, 185, 129, 0.1)',
                            drawBorder: false
                        },
                        ticks: {
                            color: '#94a3b8'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#94a3b8'
                        }
                    }
                }
            }
        });

        // Project Status Chart
        const projectCtx = document.getElementById('projectChart').getContext('2d');
        new Chart(projectCtx, {
            type: 'doughnut',
            data: {
                labels: ['In Progress', 'Completed', 'Planned'],
                datasets: [{
                    data: [<?php echo $active_projects; ?>, 15, 8],
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.6)',
                        'rgba(16, 185, 129, 0.6)',
                        'rgba(245, 158, 11, 0.6)'
                    ],
                    borderColor: [
                        'rgba(59, 130, 246, 1)',
                        'rgba(16, 185, 129, 1)',
                        'rgba(245, 158, 11, 1)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#94a3b8',
                            padding: 15
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>