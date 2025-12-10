<?php
/**
 * SkillSync - Header Template
 * Template header untuk semua halaman
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SkillSync - Platform Manajemen Skill & Proyek Terintegrasi">
    <meta name="theme-color" content="#0f172a">
    <title><?php echo isset($page_title) ? $page_title . ' - SkillSync' : 'SkillSync'; ?></title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- AOS Animation -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">

    <!-- Chart.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.9.1/chart.min.js"></script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/assets/css/main.css">
    <link rel="stylesheet" href="/assets/css/theme.css">
    <link rel="stylesheet" href="/assets/css/animations.css">

    <!-- Toast Notifications -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #1e293b;
            --primary-dark: #0f172a;
            --primary-light: #334155;
            --secondary: #1e40af;
            --secondary-dark: #1e3a8a;
            --secondary-light: #3b82f6;
            --accent: #0ea5e9;
            --accent-light: #06b6d4;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #06b6d4;
            --light: #f1f5f9;
            --dark: #0f172a;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #e2e8f0;
            min-height: 100vh;
            overflow-x: hidden;
        }

        code, pre {
            font-family: 'JetBrains Mono', monospace;
        }

        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #1e293b;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #0ea5e9, #1e40af);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #06b6d4, #3b82f6);
        }

        /* Selection */
        ::selection {
            background: #0ea5e9;
            color: #0f172a;
        }
    </style>
</head>
<body>
    <!-- Header Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top shadow-sm" style="background: linear-gradient(90deg, #0f172a 0%, #1e293b 50%, #1e40af 100%);">
        <div class="container-fluid px-4">
            <!-- Logo & Brand -->
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="/">
                <div class="logo-icon" style="width: 35px; height: 35px; background: linear-gradient(135deg, #0ea5e9 0%, #1e40af 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 18px; font-weight: 700;">
                    S
                </div>
                <span style="background: linear-gradient(135deg, #0ea5e9, #1e40af); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                    SkillSync
                </span>
            </a>

            <!-- Navbar Toggler -->
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Navbar Content -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gap-2">
                    <!-- Main Navigation -->
                    <li class="nav-item">
                        <a class="nav-link text-light" href="/dashboard">
                            <i class="fas fa-home me-2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-light" href="/projects">
                            <i class="fas fa-project-diagram me-2"></i>Projects
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-light" href="/tasks">
                            <i class="fas fa-tasks me-2"></i>Tasks
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-light" href="/chat">
                            <i class="fas fa-comments me-2"></i>Chat
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-light" href="/evaluations">
                            <i class="fas fa-star me-2"></i>Evaluations
                        </a>
                    </li>

                    <!-- Divider -->
                    <li class="nav-item">
                        <div style="width: 1px; height: 30px; background: rgba(255,255,255,0.2); margin: 0 10px;"></div>
                    </li>

                    <!-- Notifications -->
                    <li class="nav-item">
                        <a class="nav-link text-light position-relative" href="#" id="notificationBell">
                            <i class="fas fa-bell"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="notificationBadge" style="font-size: 10px; display: none;">
                                0
                            </span>
                        </a>
                    </li>

                    <!-- User Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2 text-light" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <img id="userAvatar" src="/assets/images/default-avatar.png" alt="Avatar" class="rounded-circle" style="width: 30px; height: 30px; object-fit: cover; border: 2px solid #0ea5e9;">
                            <span id="userName" class="d-none d-lg-inline"></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end border-0" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
                            <li><a class="dropdown-item" href="/profile"><i class="fas fa-user me-2"></i>Profile</a></li>
                            <li><a class="dropdown-item" href="/settings"><i class="fas fa-cog me-2"></i>Settings</a></li>
                            <li><a class="dropdown-item" href="/preferences"><i class="fas fa-sliders-h me-2"></i>Preferences</a></li>
                            <li><hr class="dropdown-divider" style="opacity: 0.2;"></li>
                            <li><a class="dropdown-item" href="#" onclick="logout()"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Notification Toast Container -->
    <div id="toastContainer" style="position: fixed; top: 20px; right: 20px; z-index: 9999;"></div>

    <!-- Notification Modal -->
    <div class="modal fade" id="notificationModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 400px;">
            <div class="modal-content border-0" style="background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: #e2e8f0;">
                <div class="modal-header border-0">
                    <h5 class="modal-title">
                        <i class="fas fa-bell text-info me-2"></i>Notifications
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="notificationList" style="max-height: 400px; overflow-y: auto;">
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-inbox fa-2x mb-2 opacity-50"></i>
                            <p>No notifications</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-sm btn-outline-light" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-sm btn-info" onclick="markAllNotificationsAsRead()">Mark all as read</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Container -->
    <div class="main-container">