<?php  
/**  
 * SkillSync - User Detail  
 * Halaman detail user untuk admin  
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

// Get user ID from URL  
$user_id = isset($_GET['id']) ? intval($_GET['id']) : 0;  

if ($user_id === 0) {  
    header('Location: manage_users.php');  
    exit();  
}  

// Get user data  
try {  
    $user_query = "SELECT * FROM users WHERE id = ?";  
    $user_stmt = $conn->prepare($user_query);  
    $user_stmt->execute([$user_id]);  
    $user = $user_stmt->fetch(PDO::FETCH_ASSOC);  

    if (!$user) {  
        header('Location: manage_users.php');  
        exit();  
    }  

    // Get user projects  
    $projects_query = "SELECT p.* FROM projects p   
                       INNER JOIN project_members pm ON p.id = pm.project_id   
                       WHERE pm.user_id = ?   
                       ORDER BY p.created_at DESC LIMIT 5";  
    $projects_stmt = $conn->prepare($projects_query);  
    $projects_stmt->execute([$user_id]);  
    $user_projects = $projects_stmt->fetchAll(PDO::FETCH_ASSOC);  

    // Get user activity  
    $activity_query = "SELECT * FROM activity_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT 10";  
    $activity_stmt = $conn->prepare($activity_query);  
    $activity_stmt->execute([$user_id]);  
    $activities = $activity_stmt->fetchAll(PDO::FETCH_ASSOC);  

    // Get user stats  
    $stats_query = "SELECT   
                        COUNT(DISTINCT pm.project_id) as total_projects,  
                        COUNT(DISTINCT t.id) as total_tasks  
                    FROM project_members pm  
                    LEFT JOIN tasks t ON pm.project_id = t.project_id  
                    WHERE pm.user_id = ?";  
    $stats_stmt = $conn->prepare($stats_query);  
    $stats_stmt->execute([$user_id]);  
    $stats = $stats_stmt->fetch(PDO::FETCH_ASSOC);  

} catch (PDOException $e) {  
    error_log("User detail query error: " . $e->getMessage());  
    header('Location: manage_users.php');  
    exit();  
}  

// Handle update user  
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_user'])) {  
    try {  
        $nama = $_POST['nama'];  
        $email = $_POST['email'];  
        $role = $_POST['role'];  
        $status = $_POST['status'];  

        $update_query = "UPDATE users SET nama = ?, email = ?, role = ?, status = ? WHERE id = ?";  
        $update_stmt = $conn->prepare($update_query);  
        $update_stmt->execute([$nama, $email, $role, $status, $user_id]);  

        $_SESSION['message'] = 'User updated successfully';  
        header("Location: user_detail.php?id={$user_id}");  
        exit();  
    } catch (PDOException $e) {  
        $_SESSION['error'] = 'Failed to update user';  
        error_log("Update user error: " . $e->getMessage());  
    }  
}  

?>  

<!DOCTYPE html>  
<html lang="en">  
<head>  
    <meta charset="UTF-8">  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <title>SkillSync - User Detail</title>  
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

        /* Breadcrumb */  
        .breadcrumb {  
            display: flex;  
            align-items: center;  
            gap: 8px;  
            margin-bottom: 25px;  
            font-size: 13px;  
        }  

        .breadcrumb-link {  
            color: #86efac;  
            text-decoration: none;  
            transition: color 0.3s ease;  
        }  

        .breadcrumb-link:hover {  
            color: #10b981;  
        }  

        .breadcrumb-separator {  
            color: #64748b;  
        }  

        .breadcrumb-current {  
            color: #94a3b8;  
        }  

        /* Page Header */  
        .page-header {  
            display: flex;  
            justify-content: space-between;  
            align-items: flex-start;  
            margin-bottom: 30px;  
        }  

        .header-title-section {  
            display: flex;  
            align-items: center;  
            gap: 15px;  
        }  

        .user-large-avatar {  
            width: 80px;  
            height: 80px;  
            border-radius: 12px;  
            background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);  
            display: flex;  
            align-items: center;  
            justify-content: center;  
            color: white;  
            font-weight: 700;  
            font-size: 32px;  
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.2);  
        }  

        .header-info {  
            display: flex;  
            flex-direction: column;  
            gap: 5px;  
        }  

        .header-name {  
            font-size: 24px;  
            font-weight: 800;  
            color: #e2e8f0;  
        }  

        .header-email {  
            font-size: 13px;  
            color: #94a3b8;  
        }  

        .header-role {  
            display: inline-flex;  
            align-items: center;  
            gap: 6px;  
            padding: 4px 10px;  
            background: rgba(16, 185, 129, 0.1);  
            border-radius: 6px;  
            width: fit-content;  
            margin-top: 5px;  
            font-size: 11px;  
            color: #86efac;  
            font-weight: 700;  
            text-transform: uppercase;  
        }  

        .action-buttons {  
            display: flex;  
            gap: 8px;  
        }  

        .btn-action {  
            padding: 10px 16px;  
            background: rgba(16, 185, 129, 0.1);  
            border: 1px solid rgba(16, 185, 129, 0.2);  
            border-radius: 8px;  
            color: #86efac;  
            font-size: 12px;  
            font-weight: 700;  
            cursor: pointer;  
            transition: all 0.3s ease;  
            display: flex;  
            align-items: center;  
            gap: 6px;  
            text-transform: uppercase;  
        }  

        .btn-action:hover {  
            background: rgba(16, 185, 129, 0.2);  
            border-color: rgba(16, 185, 129, 0.4);  
        }  

        /* Grid Layout */  
        .detail-grid {  
            display: grid;  
            grid-template-columns: 1fr 1fr;  
            gap: 20px;  
            margin-bottom: 30px;  
        }  

        /* Cards */  
        .card {  
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.9) 100%);  
            border: 1px solid rgba(16, 185, 129, 0.1);  
            border-radius: 12px;  
            overflow: hidden;  
        }  

        .card-header {  
            padding: 20px;  
            border-bottom: 1px solid rgba(16, 185, 129, 0.1);  
            display: flex;  
            align-items: center;  
            gap: 10px;  
        }  

        .card-icon {  
            width: 40px;  
            height: 40px;  
            border-radius: 8px;  
            background: rgba(16, 185, 129, 0.1);  
            display: flex;  
            align-items: center;  
            justify-content: center;  
            color: #86efac;  
            font-size: 18px;  
        }  

                .card-title {
            font-size: 16px;
            font-weight: 700;
            color: #e2e8f0;
        }

        .card-body {
            padding: 20px;
        }

        /* Form Group */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group:last-child {
            margin-bottom: 0;
        }

        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #cbd5e1;
            text-transform: uppercase;
            letter-spacing: 0.2px;
            margin-bottom: 8px;
        }

        .form-input,
        .form-select {
            width: 100%;
            padding: 10px 12px;
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(16, 185, 129, 0.2);
            border-radius: 6px;
            color: #e2e8f0;
            font-size: 13px;
            font-family: inherit;
            transition: all 0.3s ease;
        }

        .form-input:focus,
        .form-select:focus {
            outline: none;
            border-color: #10b981;
            background: rgba(15, 23, 42, 0.8);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }

        .form-input:disabled {
            background: rgba(15, 23, 42, 0.4);
            color: #64748b;
            cursor: not-allowed;
        }

        .form-help {
            font-size: 11px;
            color: #64748b;
            margin-top: 5px;
        }

        /* Stats */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 20px;
        }

        .stat {
            padding: 15px;
            background: rgba(16, 185, 129, 0.05);
            border: 1px solid rgba(16, 185, 129, 0.1);
            border-radius: 8px;
            text-align: center;
        }

        .stat-label {
            font-size: 11px;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.2px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stat-value {
            font-size: 24px;
            font-weight: 800;
            color: #86efac;
        }

        /* Table */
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
            padding: 15px 20px;
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            color: #cbd5e1;
            text-transform: uppercase;
            letter-spacing: 0.2px;
            border-bottom: 1px solid rgba(16, 185, 129, 0.1);
        }

        td {
            padding: 15px 20px;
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

        /* Messages */
        .message {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .message.success {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.2);
            color: #86efac;
        }

        .message.error {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #fca5a5;
        }

        /* Buttons */
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-save {
            flex: 1;
            padding: 12px 20px;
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
            justify-content: center;
            gap: 6px;
            text-transform: uppercase;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3);
        }

        .btn-cancel {
            flex: 1;
            padding: 12px 20px;
            background: rgba(16, 185, 129, 0.1);
            color: #86efac;
            border: 1px solid rgba(16, 185, 129, 0.2);
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            text-transform: uppercase;
        }

        .btn-cancel:hover {
            background: rgba(16, 185, 129, 0.2);
            border-color: rgba(16, 185, 129, 0.4);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #94a3b8;
        }

        .empty-icon {
            font-size: 32px;
            margin-bottom: 10px;
            opacity: 0.5;
        }

        .empty-title {
            font-size: 14px;
            font-weight: 700;
            color: #cbd5e1;
            margin-bottom: 5px;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .detail-grid {
                grid-template-columns: 1fr;
            }

            .sidebar {
                width: 200px;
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

            .header-title-section {
                flex-direction: column;
                gap: 10px;
            }

            .action-buttons {
                width: 100%;
                flex-direction: column;
            }

            .btn-action {
                width: 100%;
                justify-content: center;
            }

            .detail-grid {
                grid-template-columns: 1fr;
            }

            .stats-row {
                grid-template-columns: 1fr;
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
            <a href="dashboard.php" class="logo">
                <div class="logo-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <span>SkillSync</span>
            </a>
            <span class="header-title">User Detail</span>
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
                <a href="manage_users.php" class="sidebar-link active">
                    <i class="fas fa-users"></i> Users
                </a>
                <a href="manage_projects.php" class="sidebar-link">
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
            <!-- Breadcrumb -->
            <div class="breadcrumb">
                <a href="manage_users.php" class="breadcrumb-link">Users</a>
                <span class="breadcrumb-separator">/</span>
                <span class="breadcrumb-current"><?php echo htmlspecialchars($user['nama']); ?></span>
            </div>

            <!-- Messages -->
            <?php if (isset($_SESSION['message'])): ?>
            <div class="message success">
                <i class="fas fa-check-circle"></i> <?php echo $_SESSION['message']; unset($_SESSION['message']); ?>
            </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['error'])): ?>
            <div class="message error">
                <i class="fas fa-times-circle"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
            <?php endif; ?>

            <!-- Page Header -->
            <div class="page-header">
                <div class="header-title-section">
                    <div class="user-large-avatar">
                        <?php echo strtoupper(substr($user['nama'], 0, 2)); ?>
                    </div>
                    <div class="header-info">
                        <div class="header-name"><?php echo htmlspecialchars($user['nama']); ?></div>
                        <div class="header-email"><?php echo htmlspecialchars($user['email']); ?></div>
                        <div class="header-role">
                            <i class="fas fa-user-tag"></i> <?php echo ucfirst($user['role']); ?>
                        </div>
                    </div>
                </div>

                <div class="action-buttons">
                    <button class="btn-action" onclick="toggleEditMode()">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                    <button class="btn-action" style="background: rgba(239, 68, 68, 0.1); border-color: rgba(239, 68, 68, 0.2); color: #fca5a5;">
                        <i class="fas fa-ban"></i> Disable
                    </button>
                </div>
            </div>

            <!-- Detail Grid -->
            <div class="detail-grid">
                <!-- User Information -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-info-circle"></i>
                        </div>
                        <div class="card-title">User Information</div>
                    </div>
                    <div class="card-body">
                        <form method="POST" id="editForm" style="display: none;">
                            <div class="form-group">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="nama" class="form-input" value="<?php echo htmlspecialchars($user['nama']); ?>" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-input" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Role</label>
                                <select name="role" class="form-select" required>
                                    <option value="student" <?php echo $user['role'] === 'student' ? 'selected' : ''; ?>>Student</option>
                                    <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="active" <?php echo (isset($user['status']) && $user['status'] === 'inactive') ? '' : 'selected'; ?>>Active</option>
                                    <option value="inactive" <?php echo (isset($user['status']) && $user['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                                </select>
                            </div>

                            <div class="button-group">
                                <button type="submit" name="update_user" class="btn-save">
                                    <i class="fas fa-save"></i> Save Changes
                                </button>
                                <button type="button" class="btn-cancel" onclick="toggleEditMode()">
                                    <i class="fas fa-times"></i> Cancel
                                </button>
                            </div>
                        </form>

                        <div id="viewMode">
                            <div class="form-group">
                                <label class="form-label">Full Name</label>
                                <input type="text" class="form-input" value="<?php echo htmlspecialchars($user['nama']); ?>" disabled>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-input" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Role</label>
                                <div style="padding: 10px 12px; background: rgba(15, 23, 42, 0.6); border-radius: 6px; border: 1px solid rgba(16, 185, 129, 0.2); color: #e2e8f0;">
                                    <?php echo ucfirst($user['role']); ?>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Status</label>
                                <div style="padding: 10px 12px; background: rgba(15, 23, 42, 0.6); border-radius: 6px; border: 1px solid rgba(16, 185, 129, 0.2);">
                                    <span class="status-badge <?php echo (isset($user['status']) && $user['status'] === 'inactive') ? 'inactive' : 'active'; ?>">
                                        <i class="fas fa-circle"></i> <?php echo isset($user['status']) ? ucfirst($user['status']) : 'Active'; ?>
                                    </span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Member Since</label>
                                <input type="text" class="form-input" value="<?php echo date('F d, Y \a\t H:i', strtotime($user['created_at'])); ?>" disabled>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistics -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-icon">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <div class="card-title">Statistics</div>
                    </div>
                    <div class="card-body">
                        <div class="stats-row">
                            <div class="stat">
                                <div class="stat-label">Projects</div>
                                <div class="stat-value"><?php echo $stats['total_projects']; ?></div>
                            </div>
                            <div class="stat">
                                <div class="stat-label">Tasks</div>
                                <div class="stat-value"><?php echo $stats['total_tasks']; ?></div>
                            </div>
                            <div class="stat">
                                <div class="stat-label">Score</div>
                                <div class="stat-value">85</div>
                            </div>
                        </div>

                        <div style="padding-top: 15px; border-top: 1px solid rgba(16, 185, 129, 0.1);">
                            <div class="form-group">
                                <label class="form-label">Account Status</label>
                                <div style="display: flex; align-items: center; gap: 8px; padding: 10px 12px; background: rgba(16, 185, 129, 0.1); border-radius: 6px; border: 1px solid rgba(16, 185, 129, 0.2);">
                                    <span style="width: 8px; height: 8px; background: #86efac; border-radius: 50%; display: block;"></span>
                                    <span style="color: #86efac; font-size: 13px; font-weight: 600;">Active</span>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Last Activity</label>
                                <input type="text" class="form-input" value="2 hours ago" disabled>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Projects -->
            <div class="card" style="margin-bottom: 20px;">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="fas fa-project-diagram"></i>
                    </div>
                    <div class="card-title">Active Projects</div>
                </div>
                <div class="card-body">
                    <?php if (count($user_projects) > 0): ?>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Project Name</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($user_projects as $project): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($project['nama']); ?></td>
                                    <td>
                                        <span class="status-badge <?php echo $project['status']; ?>">
                                            <i class="fas fa-circle"></i> <?php echo ucfirst(str_replace('_', ' ', $project['status'])); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($project['created_at'])); ?></td>
                                    <td>
                                        <button class="btn-action" style="background: transparent; border: none; padding: 0; cursor: pointer;">
                                            <i class="fas fa-arrow-right"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-inbox"></i>
                        </div>
                        <div class="empty-title">No Projects</div>
                        <div style="font-size: 12px; color: #94a3b8;">This user hasn't joined any projects yet</div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Activity Log -->
            <div class="card">
                <div class="card-header">
                    <div class="card-icon">
                        <i class="fas fa-history"></i>
                    </div>
                    <div class="card-title">Recent Activity</div>
                </div>
                <div class="card-body">
                    <?php if (count($activities) > 0): ?>
                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>Action</th>
                                    <th>Details</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($activities as $activity): ?>
                                <tr>
                                    <td><?php echo ucfirst($activity['action']); ?></td>
                                    <td><?php echo htmlspecialchars($activity['details']); ?></td>
                                    <td><?php echo date('M d, Y H:i', strtotime($activity['created_at'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-inbox"></i>
                        </div>
                        <div class="empty-title">No Activity</div>
                        <div style="font-size: 12px; color: #94a3b8;">No recent activity logged</div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script>
        function toggleEditMode() {
            const editForm = document.getElementById('editForm');
            const viewMode = document.getElementById('viewMode');

            editForm.style.display = editForm.style.display === 'none' ? 'block' : 'none';
            viewMode.style.display = viewMode.style.display === 'none' ? 'block' : 'none';
        }
    </script>
</body>
</html>