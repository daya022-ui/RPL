<?php  
/**  
 * SkillSync - Manage Projects  
 * Halaman untuk mengelola semua project  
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

// Get filter parameters  
$search = isset($_GET['search']) ? $_GET['search'] : '';  
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';  

// Build query  
$query = "SELECT * FROM projects WHERE 1=1";  

if (!empty($search)) {  
    $query .= " AND nama LIKE :search";  
}  

if (!empty($status_filter)) {  
    $query .= " AND status = :status";  
}  

$query .= " ORDER BY created_at DESC";  

try {  
    $stmt = $conn->prepare($query);  

    if (!empty($search)) {  
        $search_param = "%{$search}%";  
        $stmt->bindParam(':search', $search_param);  
    }  

    if (!empty($status_filter)) {  
        $stmt->bindParam(':status', $status_filter);  
    }  

    $stmt->execute();  
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);  

} catch (PDOException $e) {  
    error_log("Project query error: " . $e->getMessage());  
    $projects = [];  
}  

?>  

<!DOCTYPE html>  
<html lang="en">  
<head>  
    <meta charset="UTF-8">  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <title>SkillSync - Manage Projects</title>  
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">  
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

        .icon-btn {  
            background: transparent;  
            border: none;  
            color: #94a3b8;  
            font-size: 16px;  
            cursor: pointer;  
            transition: all 0.3s ease;  
        }  

        .icon-btn:hover {  
            color: #86efac;  
        }  

                .user-menu {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 12px;
            background: rgba(16, 185, 129, 0.1);
            border-radius: 8px;
            border: 1px solid rgba(16, 185, 129, 0.2);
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
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-title {
            font-size: 28px;
            font-weight: 800;
            color: #e2e8f0;
        }

        .btn-primary {
            padding: 10px 16px;
            background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);
            color: white;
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

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
        }

        /* Filters */
        .filters-section {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin-bottom: 25px;
        }

        .filter-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-label {
            font-size: 12px;
            color: #94a3b8;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.2px;
        }

        .filter-input,
        .filter-select {
            padding: 8px 12px;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(16, 185, 129, 0.2);
            border-radius: 6px;
            color: #e2e8f0;
            font-size: 12px;
        }

        .filter-input:focus,
        .filter-select:focus {
            outline: none;
            border-color: #10b981;
            background: rgba(15, 23, 42, 0.8);
        }

        /* Projects Grid */
        .projects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .project-card {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);
            border: 1px solid rgba(16, 185, 129, 0.1);
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .project-card:hover {
            border-color: rgba(16, 185, 129, 0.3);
            box-shadow: 0 10px 30px rgba(16, 185, 129, 0.15);
            transform: translateY(-5px);
        }

        .project-header {
            padding: 20px;
            background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);
            color: white;
        }

        .project-name {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .project-description {
            font-size: 12px;
            opacity: 0.9;
            line-height: 1.4;
        }

        .project-body {
            padding: 20px;
        }

        .project-meta {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(16, 185, 129, 0.1);
        }

        .meta-item {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .meta-label {
            font-size: 11px;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.2px;
            font-weight: 700;
        }

        .meta-value {
            font-size: 13px;
            color: #e2e8f0;
            font-weight: 600;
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
            margin-bottom: 15px;
        }

        .status-badge.in_progress {
            background: rgba(59, 130, 246, 0.2);
            color: #93c5fd;
        }

        .status-badge.completed {
            background: rgba(16, 185, 129, 0.2);
            color: #86efac;
        }

        .status-badge.planned {
            background: rgba(245, 158, 11, 0.2);
            color: #fcd34d;
        }

        .project-actions {
            display: flex;
            gap: 8px;
        }

        .btn-action {
            flex: 1;
            padding: 8px;
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.2);
            border-radius: 4px;
            color: #86efac;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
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

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #94a3b8;
        }

        .empty-icon {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        .empty-title {
            font-size: 16px;
            font-weight: 700;
            color: #cbd5e1;
            margin-bottom: 8px;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .sidebar {
                width: 200px;
            }

            .projects-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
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

            .page-header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            .projects-grid {
                grid-template-columns: 1fr;
            }

            .filters-section {
                flex-direction: column;
            }

            .filter-group {
                width: 100%;
            }

            .filter-input,
            .filter-select {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="admin-header">
        <div class="header-left">
            <a href="dashboard.php" class="logo">
                <div class="logo-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <span>SkillSync</span>
            </a>
            <span class="header-title">Manage Projects</span>
        </div>

        <div class="header-right">
            <button class="icon-btn">
                <i class="fas fa-bell"></i>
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
                <a href="dashboard.php" class="sidebar-link">
                    <i class="fas fa-chart-line"></i> Dashboard
                </a>
                <a href="manage_users.php" class="sidebar-link">
                    <i class="fas fa-users"></i> Users
                </a>
                <a href="manage_projects.php" class="sidebar-link active">
                    <i class="fas fa-project-diagram"></i> Projects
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
                <h1 class="page-title">Manage Projects</h1>
                <button class="btn-primary">
                    <i class="fas fa-plus"></i> New Project
                </button>
            </div>

            <!-- Filters -->
            <div class="filters-section">
                <div class="filter-group">
                    <label class="filter-label">Search:</label>
                    <input type="text" class="filter-input" placeholder="Project name..." value="<?php echo htmlspecialchars($search); ?>" id="searchInput">
                </div>

                <div class="filter-group">
                    <label class="filter-label">Status:</label>
                    <select class="filter-select" id="statusFilter">
                        <option value="">All Status</option>
                        <option value="in_progress" <?php echo $status_filter === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                        <option value="completed" <?php echo $status_filter === 'completed' ? 'selected' : ''; ?>>Completed</option>
                        <option value="planned" <?php echo $status_filter === 'planned' ? 'selected' : ''; ?>>Planned</option>
                    </select>
                </div>
            </div>

            <!-- Projects Grid -->
            <div class="projects-grid">
                <?php if (count($projects) > 0): ?>
                    <?php foreach ($projects as $project): ?>
                    <div class="project-card">
                        <div class="project-header">
                            <div class="project-name"><?php echo htmlspecialchars($project['nama']); ?></div>
                            <div class="project-description">
                                <?php echo htmlspecialchars(substr($project['deskripsi'], 0, 80)) . (strlen($project['deskripsi']) > 80 ? '...' : ''); ?>
                            </div>
                        </div>

                        <div class="project-body">
                            <span class="status-badge <?php echo $project['status']; ?>">
                                <i class="fas fa-circle"></i> <?php echo ucfirst(str_replace('_', ' ', $project['status'])); ?>
                            </span>

                            <div class="project-meta">
                                <div class="meta-item">
                                    <span class="meta-label">Created</span>
                                    <span class="meta-value"><?php echo date('M d, Y', strtotime($project['created_at'])); ?></span>
                                </div>
                                <div class="meta-item">
                                    <span class="meta-label">Members</span>
                                    <span class="meta-value">
                                        <?php
                                        $member_query = "SELECT COUNT(*) as count FROM project_members WHERE project_id = ?";
                                        $member_stmt = $conn->prepare($member_query);
                                        $member_stmt->execute([$project['id']]);
                                        echo $member_stmt->fetch(PDO::FETCH_ASSOC)['count'];
                                        ?>
                                    </span>
                                </div>
                            </div>

                            <div class="project-actions">
                                <button class="btn-action">
                                    <i class="fas fa-eye"></i> View
                                </button>
                                <button class="btn-action">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button class="btn-action btn-delete">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state" style="grid-column: 1 / -1;">
                        <div class="empty-icon">
                            <i class="fas fa-inbox"></i>
                        </div>
                        <div class="empty-title">No projects found</div>
                        <div style="font-size: 13px;">Try adjusting your filters or create a new project</div>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script>
        // Filter handling
        const searchInput = document.getElementById('searchInput');
        const statusFilter = document.getElementById('statusFilter');

        function updateFilters() {
            const search = searchInput.value;
            const status = statusFilter.value;

            let url = '?';
            if (search) url += `search=${encodeURIComponent(search)}&`;
            if (status) url += `status=${encodeURIComponent(status)}&`;

            window.location.href = url;
        }

        searchInput.addEventListener('keyup', updateFilters);
        statusFilter.addEventListener('change', updateFilters);
    </script>
</body>
</html>