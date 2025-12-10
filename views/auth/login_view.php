<?php  
/**  
 * SkillSync - Login View  
 * Halaman login dengan tema modern  
 */  
?>  
<!DOCTYPE html>  
<html lang="id">  
<head>  
    <meta charset="UTF-8">  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <meta name="description" content="Login to SkillSync - Platform Manajemen Skill & Proyek">  
    <meta name="theme-color" content="#0f172a">  
    <title>Login - SkillSync</title>  

    <!-- Google Fonts -->  
    <link rel="preconnect" href="https://fonts.googleapis.com">  
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>  
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">  

    <!-- Bootstrap CSS -->  
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">  

    <!-- Font Awesome -->  
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">  

    <!-- Toastr CSS -->  
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">  

    <style>  
        * {  
            margin: 0;  
            padding: 0;  
            box-sizing: border-box;  
        }  

        :root {  
            --primary-dark: #0f172a;  
            --primary-light: #1e293b;  
            --secondary: #1e40af;  
            --accent: #0ea5e9;  
            --success: #10b981;  
            --success-light: #34d399;  
            --light: #f1f5f9;  
            --gray-600: #4b5563;  
        }  

        html {  
            scroll-behavior: smooth;  
        }  

        body {  
            font-family: 'Poppins', sans-serif;  
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0d3b66 100%);  
            min-height: 100vh;  
            display: flex;  
            align-items: center;  
            justify-content: center;  
            overflow-x: hidden;  
            position: relative;  
        }  

        /* Animated Background Elements */  
        body::before {  
            content: '';  
            position: fixed;  
            top: -50%;  
            right: -50%;  
            width: 800px;  
            height: 800px;  
            background: radial-gradient(circle, rgba(16, 185, 129, 0.1) 0%, transparent 70%);  
            border-radius: 50%;  
            animation: floatAnimation 15s ease-in-out infinite;  
            z-index: 0;  
        }  

        body::after {  
            content: '';  
            position: fixed;  
            bottom: -30%;  
            left: -10%;  
            width: 600px;  
            height: 600px;  
            background: radial-gradient(circle, rgba(14, 165, 233, 0.08) 0%, transparent 70%);  
            border-radius: 50%;  
            animation: floatAnimationReverse 12s ease-in-out infinite;  
            z-index: 0;  
        }  

        @keyframes floatAnimation {  
            0%, 100% {  
                transform: translate(0, 0) scale(1);  
            }  
            50% {  
                transform: translate(50px, 50px) scale(1.1);  
            }  
        }  

        @keyframes floatAnimationReverse {  
            0%, 100% {  
                transform: translate(0, 0) scale(1);  
            }  
            50% {  
                transform: translate(-30px, -30px) scale(0.9);  
            }  
        }  

        /* Main Container */  
        .login-container {  
            width: 100%;  
            max-width: 900px;  
            padding: 20px;  
            position: relative;  
            z-index: 1;  
        }  

        .login-wrapper {  
            display: grid;  
            grid-template-columns: 1fr 1fr;  
            gap: 40px;  
            align-items: center;  
        }  

        /* Left Side - Content */  
        .login-content {  
            color: #e2e8f0;  
        }  

        .login-logo {  
            display: flex;  
            align-items: center;  
            gap: 12px;  
            margin-bottom: 30px;  
            animation: fadeInDown 0.8s ease-out;  
        }  

        .logo-icon {  
            width: 50px;  
            height: 50px;  
            background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);  
            border-radius: 12px;  
            display: flex;  
            align-items: center;  
            justify-content: center;  
            font-size: 28px;  
            font-weight: 800;  
            color: white;  
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);  
        }  

        .logo-text {  
            font-size: 24px;  
            font-weight: 700;  
            background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);  
            -webkit-background-clip: text;  
            -webkit-text-fill-color: transparent;  
            background-clip: text;  
        }  

        .login-title {  
            font-size: 36px;  
            font-weight: 800;  
            margin-bottom: 15px;  
            line-height: 1.2;  
            animation: fadeInUp 0.8s ease-out 0.1s backwards;  
        }  

        .login-title span {  
            background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);  
            -webkit-background-clip: text;  
            -webkit-text-fill-color: transparent;  
            background-clip: text;  
        }  

        .login-description {  
            font-size: 16px;  
            color: #94a3b8;  
            margin-bottom: 30px;  
            line-height: 1.6;  
            animation: fadeInUp 0.8s ease-out 0.2s backwards;  
        }  

        .features-list {  
            list-style: none;  
            margin-bottom: 0;  
        }  

        .feature-item {  
            display: flex;  
            gap: 15px;  
            margin-bottom: 18px;  
            animation: fadeInLeft 0.8s ease-out backwards;  
        }  

        .feature-item:nth-child(1) { animation-delay: 0.3s; }  
        .feature-item:nth-child(2) { animation-delay: 0.4s; }  
        .feature-item:nth-child(3) { animation-delay: 0.5s; }  
        .feature-item:nth-child(4) { animation-delay: 0.6s; }  

        .feature-icon {  
            width: 40px;  
            height: 40px;  
            border-radius: 8px;  
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.2) 0%, rgba(14, 165, 233, 0.2) 100%);  
            display: flex;  
            align-items: center;  
            justify-content: center;  
            color: #10b981;  
            font-size: 18px;  
            flex-shrink: 0;  
        }  

        .feature-text {  
            display: flex;  
            flex-direction: column;  
            gap: 4px;  
        }  

        .feature-title {  
            font-weight: 600;  
            font-size: 14px;  
            color: #e2e8f0;  
        }  

        .feature-desc {  
            font-size: 13px;  
            color: #64748b;  
        }  

        /* Right Side - Form */  
        .login-form-section {  
            animation: fadeInRight 0.8s ease-out;  
        }  

        .login-form-card {  
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.95) 100%);  
            border: 1px solid rgba(16, 185, 129, 0.2);  
            border-radius: 16px;  
            padding: 40px;  
            backdrop-filter: blur(10px);  
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);  
            position: relative;  
            overflow: hidden;  
        }  

        .login-form-card::before {  
            content: '';  
            position: absolute;  
            top: -50%;  
            right: -50%;  
            width: 400px;  
            height: 400px;  
            background: radial-gradient(circle, rgba(16, 185, 129, 0.1) 0%, transparent 70%);  
            border-radius: 50%;  
            pointer-events: none;  
        }  

        .login-form-card::after {  
            content: '';  
            position: absolute;  
            bottom: -50%;  
            left: -50%;  
            width: 300px;  
            height: 300px;  
            background: radial-gradient(circle, rgba(14, 165, 233, 0.1) 0%, transparent 70%);  
            border-radius: 50%;  
            pointer-events: none;  
        }  

        .form-header {  
            margin-bottom: 30px;  
            position: relative;  
            z-index: 1;  
        }  

        .form-title {  
            font-size: 26px;  
            font-weight: 700;  
            color: #e2e8f0;  
            margin-bottom: 8px;  
        }  

        .form-subtitle {  
            font-size: 14px;  
            color: #94a3b8;  
        }  

        .login-form {  
            position: relative;  
            z-index: 1;  
        }  

        .form-group {  
            margin-bottom: 22px;  
        }  

        .form-label {  
            display: block;  
            font-size: 14px;  
            font-weight: 600;  
            color: #cbd5e1;  
            margin-bottom: 8px;  
            text-transform: uppercase;  
            letter-spacing: 0.5px;  
        }  

        .form-control {  
            background: rgba(15, 23, 42, 0.6);  
            border: 2px solid rgba(16, 185, 129, 0.2);  
            border-radius: 10px;  
            padding: 12px 16px;  
            color: #e2e8f0;  
            font-size: 14px;  
            transition: all 0.3s ease;  
            font-weight: 500;  
        }  

        .form-control::placeholder {  
            color: rgba(226, 232, 240, 0.5);  
        }  

        .form-control:focus {  
            background: rgba(15, 23, 42, 0.8);  
            border-color: #10b981;  
            color: #e2e8f0;  
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1), 0 0 15px rgba(16, 185, 129, 0.2);  
            outline: none;  
        }  

        .form-control:hover:not(:focus) {  
            border-color: rgba(16, 185, 129, 0.4);  
        }  

        /* Input Group */  
        .input-group {  
            position: relative;  
        }  

        .input-icon {  
            position: absolute;  
            right: 15px;  
            top: 50%;  
            transform: translateY(-50%);  
            color: #10b981;  
            font-size: 16px;  
            pointer-events: none;  
            transition: all 0.3s ease;  
        }  

        .form-control.has-icon {  
            padding-right: 45px;  
        }  

        .form-control:focus ~ .input-icon {  
            color: #0ea5e9;  
            transform: translateY(-50%) scale(1.1);  
        }  

        /* Remember & Forgot Password */  
        .form-options {  
            display: flex;  
            justify-content: space-between;  
            align-items: center;  
            margin-bottom: 25px;  
            font-size: 13px;  
        }  

        .remember-checkbox {  
            display: flex;  
            align-items: center;  
            gap: 8px;  
            color: #cbd5e1;  
            cursor: pointer;  
        }  

        .remember-checkbox input {  
            width: 18px;  
            height: 18px;  
            cursor: pointer;  
            accent-color: #10b981;  
        }  

        .forgot-password {  
            color: #0ea5e9;  
            text-decoration: none;  
            font-weight: 600;  
            transition: all 0.3s ease;  
        }  

        .forgot-password:hover {  
            color: #10b981;  
            text-decoration: underline;  
        }  

        /* Submit Button */  
        .btn-login {  
            width: 100%;  
            padding: 12px 20px;  
            background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);  
            border: none;  
            border-radius: 10px;  
            color: white;  
            font-weight: 600;  
            font-size: 15px;  
            cursor: pointer;  
            transition: all 0.3s ease;  
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);  
            text-transform: uppercase;  
            letter-spacing: 0.5px;  
            position: relative;  
            overflow: hidden;  
            margin-bottom: 20px;  
        }  

        .btn-login::before {  
            content: '';  
            position: absolute;  
            top: 50%;  
            left: 50%;  
            width: 0;  
            height: 0;  
            border-radius: 50%;  
            background: rgba(255, 255, 255, 0.3);  
            transform: translate(-50%, -50%);  
            transition: width 0.6s, height 0.6s;  
        }  

        .btn-login:hover {  
            background: linear-gradient(135deg, #0d9668 0%, #0284c7 100%);  
            box-shadow: 0 12px 35px rgba(16, 185, 129, 0.4);  
            transform: translateY(-2px);  
        }  

        .btn-login:active {  
            transform: translateY(0);  
        }  

        .btn-login:active::before {  
            width: 300px;  
            height: 300px;  
        }  

        .btn-login:disabled {  
            background: linear-gradient(135deg, #64748b 0%, #475569 100%);  
            box-shadow: none;  
            cursor: not-allowed;  
            transform: none;  
        }  

        .btn-login-loading {  
            display: inline-flex;  
            align-items: center;  
            gap: 8px;  
        }  

        .spinner {  
            width: 16px;  
            height: 16px;  
            border: 2px solid rgba(255, 255, 255, 0.3);  
            border-top-color: white;  
            border-radius: 50%;  
            animation: spin 0.8s linear infinite;  
        }  

        @keyframes spin {  
            to { transform: rotate(360deg); }  
        }  

        /* Divider */  
        .form-divider {  
            display: flex;  
            align-items: center;  
            gap: 12px;  
            margin-bottom: 20px;  
            color: #64748b;  
            font-size: 12px;  
        }  

        .form-divider::before,  
        .form-divider::after {  
            content: '';  
            flex: 1;  
            height: 1px;  
            background: rgba(16, 185, 129, 0.1);  
        }  

        /* Social Login */  
        .social-login {  
            display: grid;  
            grid-template-columns: 1fr 1fr;  
            gap: 12px;  
            margin-bottom: 20px;  
        }  

        .social-btn {  
            display: flex;  
            align-items: center;  
            justify-content: center;  
            gap: 8px;  
            padding: 12px;  
            background: rgba(16, 185, 129, 0.1);  
            border: 1px solid rgba(16, 185, 129, 0.2);  
            border-radius: 10px;  
            color: #cbd5e1;  
            text-decoration: none;  
            font-size: 13px;  
            font-weight: 600;  
            cursor: pointer;  
            transition: all 0.3s ease;  
        }  

        .social-btn:hover {  
            background: rgba(16, 185, 129, 0.2);  
            border-color: rgba(16, 185, 129, 0.4);  
            color: #10b981;  
        }  

        .social-btn i {  
            font-size: 16px;  
        }  

        /* Register Link */  
        .form-footer {  
            text-align: center;  
            color: #94a3b8;  
            font-size: 13px;  
        }  

        .form-footer a {  
            color: #10b981;  
            text-decoration: none;  
            font-weight: 600;  
            transition: all 0.3s ease;  
        }  

        .form-footer a:hover {  
            color: #0ea5e9;  
            text-decoration: underline;  
        }  

        /* Animations */  
        @keyframes fadeInDown {  
            from {  
                opacity: 0;  
                transform: translateY(-20px);  
            }  
            to {  
                opacity: 1;  
                transform: translateY(0);  
            }  
        }  

        @keyframes fadeInUp {  
            from {  
                opacity: 0;  
                transform: translateY(20px);  
            }  
            to {  
                opacity: 1;  
                transform: translateY(0);  
            }  
        }  

        @keyframes fadeInLeft {  
            from {  
                opacity: 0;  
                transform: translateX(-20px);  
            }  
            to {  
                opacity: 1;  
                transform: translateX(0);  
            }  
        }  

        @keyframes fadeInRight {  
            from {  
                opacity: 0;  
                transform: translateX(20px);  
            }  
            to {  
                opacity: 1;  
                transform: translateX(0);  
            }  
        }  

        /* Responsive */  
        @media (max-width: 992px) {  
            .login-wrapper {  
                grid-template-columns: 1fr;  
                gap: 30px;  
            }  

            .login-content {  
                display: none;  
            }  
        }  

        @media (max-width: 576px) {  
            .login-form-card {  
                padding: 30px 20px;  
            }  

            .form-title {  
                font-size: 22px;  
            }  

            .login-title {  
                font-size: 28px;  
            }  

            .btn-login {  
                padding: 10px 16px;  
                font-size: 13px;  
            }  

            .social-login {  
                grid-template-columns: 1fr;  
            }  
        }  

        /* Error State */  
        .form-control.is-invalid {  
            border-color: #ef4444;  
            background: rgba(15, 23, 42, 0.6);  
        }  

        .form-control.is-invalid:focus {  
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1), 0 0 15px rgba(239, 68, 68, 0.2);  
            border-color: #ef4444;  
        }  

        .invalid-feedback {  
            display: block;  
            color: #fca5a5;  
            font-size: 12px;  
            margin-top: 6px;  
            font-weight: 500;  
        }  

        /* Success State */  
        .form-control.is-valid {  
            border-color: #10b981;  
            background: rgba(15, 23, 42, 0.6);  
        }  

        .form-control.is-valid:focus {  
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1), 0 0 15px rgba(16, 185, 129, 0.2);  
            border-color: #10b981;  
        }  

        /* Scrollbar */  
        ::-webkit-scrollbar {  
            width: 10px;  
        }  

        ::-webkit-scrollbar-track {  
            background: rgba(16, 185, 129, 0.05);  
        }  

        ::-webkit-scrollbar-thumb {  
            background: linear-gradient(180deg, #10b981, #0ea5e9);  
            border-radius: 10px;  
        }  

        ::-webkit-scrollbar-thumb:hover {  
            background: linear-gradient(180deg, #0d9668, #0284c7);  
        }  
    </style>  
</head>  
<body>  
    <!-- Login Container -->  
    <div class="login-container">  
        <div class="login-wrapper">  
            <!-- Left Side - Content -->  
            <div class="login-content">  
                <div class="login-logo">  
                    <div class="logo-icon">S</div>  
                    <div class="logo-text">SkillSync</div>  
                </div>  

                <h1 class="login-title">  
                    Welcome to <span>SkillSync</span>  
                </h1>  

                <p class="login-description">  
                    Kelola skill tim Anda, kelola proyek dengan efisien, dan tingkatkan produktivitas secara keseluruhan dengan platform terpadu kami.  
                </p>  

                <form action="../../app/controllers/AuthController.php?action=login" method="POST">
                    <input type="email" name="email" required>
                    <input type="password" name="password" required>
                    <button type="submit" name="login">Login</button>
                </form>


                <ul class="features-list">  
                    <li class="feature-item">  
                        <div class="feature-icon">  
                            <i class="fas fa-chart-line"></i>  
                        </div>  
                        <div class="feature-text">  
                            <div class="feature-title">Real-time Analytics</div>  
                            <div class="feature-desc">Monitor progress proyek secara real-time</div>  
                        </div>  
                    </li>  

                    <li class="feature-item">  
                        <div class="feature-icon">  
                            <i class="fas fa-users"></i>  
                        </div>  
                        <div class="feature-text">  
                            <div class="feature-title">Kolaborasi Tim</div>  
                            <div class="feature-desc">Komunikasi yang lancar antar tim</div>  
                        </div>  
                    </li>  

                    <li class="feature-item">  
                        <div class="feature-icon">  
                            <i class="fas fa-star"></i>  
                        </div>  
                        <div class="feature-text">  
                            <div class="feature-title">Skill Management</div>  
                            <div class="feature-desc">Kelola dan kembangkan skill karyawan</div>  
                        </div>  
                    </li>  

                    <li class="feature-item">  
                        <div class="feature-icon">  
                            <i class="fas fa-shield-alt"></i>  
                        </div>  
                        <div class="feature-text">  
                            <div class="feature-title">Keamanan Terjamin</div>  
                            <div class="feature-desc">Data Anda dilindungi dengan enkripsi</div>  
                        </div>  
                    </li>  
                </ul>  
            </div>  

            <!-- Right Side - Form -->  
            <div class="login-form-section">  
                <div class="login-form-card">  
                    <div class="form-header">  
                        <h2 class="form-title">Masuk</h2>  
                        <p class="form-subtitle">Silakan login dengan akun Anda</p>  
                    </div>  

                    <form class="login-form" id="loginForm" method="POST" action="/api/auth/login">  
                        <!-- Email Field -->  
                        <div class="form-group">  
                            <label for="email" class="form-label">Email Address</label>  
                            <div class="input-group">  
                                <input   
                                    type="email"   
                                    class="form-control has-icon"   
                                    id="email"   
                                    name="email"   
                                    placeholder="nama@example.com"  
                                    required  
                                >  
                                <i class="fas fa-envelope input-icon"></i>  
                            </div>  
                            <div class="invalid-feedback" id="emailError"></div>  
                        </div>  

                        <!-- Password Field -->  
                        <div class="form-group">  
                            <label for="password" class="form-label">Password</label>  
                            <div class="input-group">  
                                <input   
                                    type="password"   
                                    class="form-control has-icon"   
                                    id="password"   
                                    name="password"   
                                    placeholder="Masukkan password"  
                                    required  
                                >  
                                <i class="fas fa-lock input-icon"></i>  
                            </div>  
                            <div class="invalid-feedback" id="passwordError"></div>  
                        </div>  

                        <!-- Remember & Forgot -->  
                        <div class="form-options">  
                            <label class="remember-checkbox">  
                                <input type="checkbox" name="remember" id="remember">  
                                <span>Remember me</span>  
                            </label>  
                            <a href="/forgot-password" class="forgot-password">  
                                Lupa password?  
                            </a>  
                        </div>  

                        <!-- Submit Button -->  
                        <button type="submit" class="btn-login" id="loginBtn">  
                            <span class="btn-text">Masuk Sekarang</span>  
                        </button>  
                    </form>  

                    <!-- Divider -->  
                    <div class="form-divider">atau lanjutkan dengan</div>  

                    <!-- Social Login -->  
                    <div class="social-login">  
                        <button type="button" class="social-btn" onclick="loginWithGoogle()">  
                            <i class="fab fa-google"></i>  
                            <span>Google</span>  
                        </button>  
                        <button type="button" class="social-btn" onclick="loginWithGithub()">  
                            <i class="fab fa-github"></i>  
                            <span>GitHub</span>  
                        </button>  
                    </div>  

                    <!-- Register Link -->  
                    <div class="form-footer">  
                        Belum punya akun?   
                        <a href="/register">Daftar di sini</a>  
                    </div>  
                </div>  
            </div>  
        </div>  
    </div>  

    <!-- Toastr JS -->  
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>  

    <!-- jQuery -->  
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>  

    <script>  
        // Initialize Toastr  
        toastr.options = {  
            closeButton: true,  
            debug: false,  
            newestOnTop: true,  
            progressBar: true,  
            positionClass: 'toast-top-right',  
            preventDuplicates: false,  
            onclick: null,  
            showDuration: '300',  
            hideDuration: '1000',  
            timeOut: '3000',  
            extendedTimeOut: '1000',  
            showEasing: 'swing',  
            hideEasing: 'linear',  
            showMethod: 'fadeIn',  
            hideMethod: 'fadeOut'  
        };  

        // Login Form Submit  
        document.getElementById('loginForm').addEventListener('submit', async (e) => {  
            e.preventDefault();  

            const email = document.getElementById('email').value.trim();  
            const password = document.getElementById('password').value;  
            const remember = document.getElementById('remember').checked;  
            const loginBtn = document.getElementById('loginBtn');  
            const btnText = loginBtn.querySelector('.btn-text');  

            // Reset errors  
            clearErrors();  

            // Validation  
            if (!email) {  
                showError('email', 'Email wajib diisi');  
                return;  
            }  

            if (!isValidEmail(email)) {  
                showError('email', 'Format email tidak valid');  
                return;  
            }  

            if (!password) {  
                showError('password', 'Password wajib diisi');  
                return;  
            }  

            if (password.length < 6) {  
                showError('password', 'Password minimal 6 karakter');  
                return;  
            }  

            // Disable button & show loading  
            loginBtn.disabled = true;  
            btnText.innerHTML = '<span class="spinner"></span> Memproses...';  

            try {  
                const response = await fetch('/api/auth/login', {  
                    method: 'POST',  
                    headers: {  
                        'Content-Type': 'application/json',  
                    },  
                    body: JSON.stringify({  
                        email,  
                        password,  
                        remember  
                    })  
                });  

                const data = await response.json();  

                if (response.ok && data.success) {  
                    // Store token  
                    localStorage.setItem('token', data.data.token);  
                    
                    // Show success message  
                    toastr.success('Login berhasil! Mengalihkan...', 'Sukses');  

                    // Redirect after delay  
                    setTimeout(() => {  
                        window.location.href = '/dashboard';  
                    }, 1500);  
                } else {  
                    toastr.error(data.message || 'Login gagal', 'Error');  
                    loginBtn.disabled = false;  
                    btnText.innerHTML = 'Masuk Sekarang';  
                }  
            } catch (error) {  
                console.error('Login error:', error);  
                toastr.error('Terjadi kesalahan, silakan coba lagi', 'Error');  
                loginBtn.disabled = false;  
                btnText.innerHTML = 'Masuk Sekarang';  
            }  
        });  

        // Validate Email  
        function isValidEmail(email) {  
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;  
            return re.test(email);  
        }  

        // Show Error  
        function showError(field, message) {  
            const input = document.getElementById(field);  
            const errorDiv = document.getElementById(field + 'Error');  
            
            input.classList.add('is-invalid');  
            if (errorDiv) {  
                errorDiv.textContent = message;  
            }  
        }  

        // Clear Errors  
        function clearErrors() {  
            document.querySelectorAll('.form-control').forEach(input => {  
                input.classList.remove('is-invalid', 'is-valid');  
            });  
            document.querySelectorAll('.invalid-feedback').forEach(error => {  
                error.textContent = '';  
            });  
        }  

        // Real-time validation  
        document.getElementById('email').addEventListener('blur', function() {  
            clearErrors();  
            if (this.value && !isValidEmail(this.value)) {  
                showError('email', 'Format email tidak valid');  
            }
                    });

        document.getElementById('password').addEventListener('blur', function() {
            const emailError = document.getElementById('emailError');
            if (emailError) emailError.textContent = '';
            
            if (this.value && this.value.length < 6) {
                showError('password', 'Password minimal 6 karakter');
            }
        });

        // Social Login Functions
        function loginWithGoogle() {
            window.location.href = '/api/auth/google';
        }

        function loginWithGithub() {
            window.location.href = '/api/auth/github';
        }

        // Show/Hide Password Toggle
        const passwordInput = document.getElementById('password');
        const passwordIcon = passwordInput.parentElement.querySelector('.input-icon');

        if (passwordIcon) {
            passwordIcon.style.cursor = 'pointer';
            passwordIcon.addEventListener('click', function() {
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    passwordIcon.classList.remove('fa-lock');
                    passwordIcon.classList.add('fa-lock-open');
                } else {
                    passwordInput.type = 'password';
                    passwordIcon.classList.remove('fa-lock-open');
                    passwordIcon.classList.add('fa-lock');
                }
            });
        }

        // Enter key submit
        document.getElementById('email').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') document.getElementById('password').focus();
        });

        document.getElementById('password').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') document.getElementById('loginForm').dispatchEvent(new Event('submit'));
        });

        // Contoh login sukses
        session_start();
        $_SESSION['user_id'] = $user['id']; // dari database
        $_SESSION['role'] = $user['role']; // 'student' atau 'mahasiswa'

    </script>
</body>
</html>