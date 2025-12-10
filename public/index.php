<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


session_start();

$currentPage = basename($_SERVER['PHP_SELF']);

if ($currentPage !== 'index.php' && isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: /skillsync/public/dashboard_admin.php");
        exit;
    } else {
        header("Location: /skillsync/public/dashboard_mahasiswa.php");
        exit;
    }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillSync - Login</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Background Animation */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(16, 185, 129, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(14, 165, 233, 0.1) 0%, transparent 50%);
            animation: float 20s ease-in-out infinite;
            z-index: -1;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(30px, -30px); }
        }

        .container {
            width: 100%;
            max-width: 420px;
            padding: 20px;
            z-index: 1;
        }

        .login-wrapper {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.95) 0%, rgba(15, 23, 42, 0.95) 100%);
            border: 1px solid rgba(16, 185, 129, 0.2);
            border-radius: 16px;
            padding: 40px 30px;
            backdrop-filter: blur(10px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo-section {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);
            border-radius: 12px;
            margin-bottom: 15px;
            font-size: 28px;
            color: white;
        }

        .logo i {
            filter: drop-shadow(0 0 5px rgba(0, 0, 0, 0.3));
        }

        .brand-name {
            font-size: 28px;
            font-weight: 800;
            color: #e2e8f0;
            margin-bottom: 5px;
        }

        .brand-tagline {
            font-size: 13px;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .login-title {
            font-size: 18px;
            font-weight: 700;
            color: #e2e8f0;
            margin-bottom: 8px;
            text-align: center;
        }

        .login-subtitle {
            font-size: 12px;
            color: #94a3b8;
            text-align: center;
            margin-bottom: 30px;
        }

        /* Tab Switch */
        .login-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
            background: rgba(16, 185, 129, 0.05);
            padding: 4px;
            border-radius: 8px;
        }

        .tab-btn {
            flex: 1;
            padding: 10px;
            background: transparent;
            border: none;
            color: #94a3b8;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            border-radius: 6px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .tab-btn.active {
            background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);
            color: white;
        }

        /* Form */
        .login-form {
            display: none;
        }

        .login-form.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 20px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 700;
            color: #cbd5e1;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .form-control {
            padding: 12px 15px;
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
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }

        .form-control::placeholder {
            color: #64748b;
        }

        .form-group.register-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .form-group.register-row .form-group {
            margin-bottom: 0;
            gap: 6px;
        }

        /* Remember & Forgot */
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            font-size: 12px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .remember-me input {
            accent-color: #10b981;
            cursor: pointer;
        }

        .remember-me label {
            color: #94a3b8;
            cursor: pointer;
        }

        .forgot-password {
            color: #86efac;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .forgot-password:hover {
            color: #34d399;
        }

        /* Terms */
        .terms-agreement {
            font-size: 11px;
            color: #64748b;
            line-height: 1.6;
            margin-bottom: 20px;
            padding: 12px;
            background: rgba(16, 185, 129, 0.05);
            border: 1px solid rgba(16, 185, 129, 0.1);
            border-radius: 6px;
            display: none;
        }

        .terms-agreement.show {
            display: block;
        }

        .terms-agreement a {
            color: #86efac;
            text-decoration: none;
        }

        .terms-agreement a:hover {
            text-decoration: underline;
        }

        /* Submit Button */
        .btn-login,
        .btn-register {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-login:hover,
        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(16, 185, 129, 0.3);
        }

        .btn-login:active,
        .btn-register:active {
            transform: translateY(0);
        }

        .btn-login:disabled,
        .btn-register:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        /* Loading Spinner */
        .spinner {
            display: inline-block;
            width: 14px;
            height: 14px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Sign Up Link */
        .signup-link {
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
            margin-top: 20px;
        }

        .signup-link a {
            color: #86efac;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s ease;
        }

        .signup-link a:hover {
            color: #34d399;
        }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 20px 0;
            color: #64748b;
            font-size: 12px;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(16, 185, 129, 0.1);
        }

        /* Social Login */
        .social-login {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-social {
            padding: 10px;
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
            justify-content: center;
            gap: 6px;
        }

        .btn-social:hover {
            background: rgba(16, 185, 129, 0.2);
            border-color: rgba(16, 185, 129, 0.4);
        }

        .btn-social i {
            font-size: 14px;
        }

        /* Features Grid (on larger screens) */
        @media (min-width: 768px) {
            .container {
                max-width: 900px;
            }

            .login-wrapper {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 40px;
                padding: 50px;
                max-width: 100%;
            }

            .login-form-section {
                display: flex;
                flex-direction: column;
                justify-content: center;
            }

            .features-section {
                display: flex;
                flex-direction: column;
                justify-content: center;
                gap: 20px;
                padding-top: 20px;
            }

            .feature-item {
                display: flex;
                gap: 15px;
                padding: 15px;
                background: rgba(16, 185, 129, 0.05);
                border: 1px solid rgba(16, 185, 129, 0.1);
                border-radius: 8px;
            }

            .feature-icon {
                width: 40px;
                height: 40px;
                display: flex;
                align-items: center;
                justify-content: center;
                background: rgba(16, 185, 129, 0.2);
                border-radius: 8px;
                color: #86efac;
                font-size: 18px;
                flex-shrink: 0;
            }

            .feature-content h4 {
                font-size: 13px;
                font-weight: 700;
                color: #e2e8f0;
                margin: 0 0 4px 0;
            }

            .feature-content p {
                font-size: 11px;
                color: #94a3b8;
                margin: 0;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .login-wrapper {
                padding: 30px 25px;
                border-radius: 12px;
            }

            .logo {
                width: 50px;
                height: 50px;
                font-size: 24px;
            }

            .brand-name {
                font-size: 24px;
            }

            .features-section {
                display: none;
            }
        }

        /* Error Message */
        .error-message {
            padding: 12px;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            border-radius: 6px;
            color: #fca5a5;
            font-size: 12px;
            margin-bottom: 20px;
            display: none;
            animation: slideDown 0.3s ease;
        }

        .error-message.show {
            display: block;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Success Message */
        .success-message {
            padding: 12px;
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.2);
            border-radius: 6px;
            color: #86efac;
            font-size: 12px;
            margin-bottom: 20px;
            display: none;
            animation: slideDown 0.3s ease;
        }

        .success-message.show {
            display: block;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-wrapper">
            <!-- Left Side: Form Section -->
            <div class="login-form-section">
                <!-- Logo -->
                <div class="logo-section">
                    <div class="logo">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h1 class="brand-name">SkillSync</h1>
                    <p class="brand-tagline">Master Your Skills</p>
                </div>

                <!-- Tab Switch -->
                <div class="login-tabs">
                    <button class="tab-btn active" onclick="switchTab('login')">Login</button>
                    <button class="tab-btn" onclick="switchTab('register')">Register</button>
                </div>

                <!-- Login Form -->
                <div id="login-tab" class="login-form active">
                    <h2 class="login-title">Welcome Back</h2>
                    <p class="login-subtitle">Sign in to your account</p>

                    <div id="login-error" class="error-message"></div>

                    <form action="/skillsync/routes/web.php?route=login" method="POST">
                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <input 
                                type="email" 
                                class="form-control" 
                                name="email" 
                                placeholder="your@email.com"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <input 
                                type="password" 
                                class="form-control" 
                                name="password" 
                                placeholder="Enter your password"
                                required
                            >
                        </div>

                        <div class="form-options">
                            <label class="remember-me">
                                <input type="checkbox" name="remember">
                                <span>Remember me</span>
                            </label>
                            <a href="#" class="forgot-password">Forgot Password?</a>
                        </div>

                        <button type="submit" class="btn-login">
                            <span class="btn-text">Sign In</span>
                        </button>
                    </form>

                    <div class="signup-link">
                        Don't have an account? <a href="#" onclick="switchTab('register'); return false;">Create one</a>
                    </div>
                </div>

                <!-- Register Form -->
                <div id="register-tab" class="login-form">
                    <h2 class="login-title">Create Account</h2>
                    <p class="login-subtitle">Join our learning community</p>

                    <div id="register-error" class="error-message"></div>
                    <div id="register-success" class="success-message"></div>

                    <form id="register-form" method="POST">
                        <div class="form-group register-row">
                            <div class="form-group">
                                <label class="form-label">First Name</label>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    name="first_name" 
                                    placeholder="First name"
                                    required
                                >
                            </div>
                            <div class="form-group">
                                <label class="form-label">Last Name</label>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    name="last_name" 
                                    placeholder="Last name"
                                    required
                                >
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <input 
                                type="email" 
                                class="form-control" 
                                name="email" 
                                placeholder="your@email.com"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label">Institution</label>
                            <input 
                                type="text" 
                                class="form-control" 
                                name="institution" 
                                placeholder="Your university/school"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <input 
                                type="password" 
                                class="form-control" 
                                name="password" 
                                placeholder="At least 8 characters"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label">Confirm Password</label>
                            <input 
                                type="password" 
                                class="form-control" 
                                name="confirm_password" 
                                placeholder="Confirm password"
                                required
                            >
                        </div>

                        <div class="terms-agreement show">
                            <label style="display: flex; align-items: center; gap: 8px; cursor: pointer; margin-bottom: 10px;">
                                <input type="checkbox" name="agree_terms" required>
                                <span>I agree to the Terms of Service and Privacy Policy</span>
                            </label>
                        </div>

                        <button type="submit" class="btn-register">
                            <span class="btn-text">Create Account</span>
                        </button>
                    </form>

                    <div class="signup-link">
                        Already have an account? <a href="#" onclick="switchTab('login'); return false;">Sign in</a>
                    </div>
                </div>
            </div>

            <!-- Right Side: Features Section (visible on desktop) -->
            <div class="features-section">
                <h3 style="font-size: 16px; font-weight: 700; color: #e2e8f0; margin-bottom: 20px;">Why Choose SkillSync?</h3>

                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="feature-content">
                        <h4>Track Progress</h4>
                        <p>Monitor your skill development with detailed analytics</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="feature-content">
                        <h4>Collaborate</h4>
                        <p>Work with peers and mentors in real-time</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <div class="feature-content">
                        <h4>Get Feedback</h4>
                        <p>Receive evaluations from industry professionals</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <div class="feature-content">
                        <h4>Earn Badges</h4>
                        <p>Showcase your achievements and skills</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        // Tab switching
        function switchTab(tab) {
            document.querySelectorAll('.login-form').forEach(form => {
                form.classList.remove('active');
            });
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });

            document.getElementById(tab + '-tab').classList.add('active');
            event.target.classList.add('active');
        }

        // Login form submission
        document.getElementById('login-form').addEventListener('submit', function(e) {

            const email = this.querySelector('[name="email"]').value;
            const password = this.querySelector('[name="password"]').value;
            const button = this.querySelector('.btn-login');
            const buttonText = button.querySelector('.btn-text');
            const originalText = buttonText.textContent;

            // Show loading
            button.disabled = true;
            buttonText.innerHTML = '<span class="spinner"></span> Signing in...';

            // Simulate API call
            setTimeout(() => {
                // For demo purposes - check if email matches admin or student
                if (email === 'admin@skillsync.com' && password === 'admin123') {
                    localStorage.setItem('userRole', 'admin');
                    window.location.href = 'dashboard_admin.php';
                } else if (email === 'sarah@example.com' && password === 'password123') {
                    localStorage.setItem('userRole', 'student');
                    window.location.href = 'dashboard_mahasiswa.php';
                } else {
                    // Show error
                    const errorDiv = document.getElementById('login-error');
                    errorDiv.textContent = 'Invalid email or password';
                    errorDiv.classList.add('show');

                    button.disabled = false;
                    buttonText.textContent = originalText;

                    setTimeout(() => {
                        errorDiv.classList.remove('show');
                    }, 3000);
                }
            }, 1500);
        });

        // Register form submission
        document.getElementById('register-form').addEventListener('submit', function(e) {

            const password = this.querySelector('[name="password"]').value;
            const confirmPassword = this.querySelector('[name="confirm_password"]').value;
            const errorDiv = document.getElementById('register-error');
            const successDiv = document.getElementById('register-success');
            const button = this.querySelector('.btn-register');
            const buttonText = button.querySelector('.btn-text');
            const originalText = buttonText.textContent;

            // Validate passwords
            if (password !== confirmPassword) {
                errorDiv.textContent = 'Passwords do not match';
                errorDiv.classList.add('show');
                setTimeout(() => errorDiv.classList.remove('show'), 3000);
                return;
            }

            if (password.length < 8) {
                errorDiv.textContent = 'Password must be at least 8 characters';
                errorDiv.classList.add('show');
                setTimeout(() => errorDiv.classList.remove('show'), 3000);
                return;
            }

            // Show loading
            button.disabled = true;
            buttonText.innerHTML = '<span class="spinner"></span> Creating account...';

            // Simulate API call
            setTimeout(() => {
                errorDiv.classList.remove('show');
                successDiv.textContent = 'Account created successfully! Redirecting...';
                successDiv.classList.add('show');

                setTimeout(() => {
                    localStorage.setItem('userRole', 'student');
                    window.location.href = 'dashboard_mahasiswa.php';
                }, 1500);
            }, 1500);
        });

    </script>
</body>
</html>