<?php  
/**  
 * SkillSync - Register View  
 * Halaman registrasi dengan tema modern  
 */  
?>  
<!DOCTYPE html>  
<html lang="id">  
<head>  
    <meta charset="UTF-8">  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <meta name="description" content="Register to SkillSync - Platform Manajemen Skill & Proyek">  
    <meta name="theme-color" content="#0f172a">  
    <title>Register - SkillSync</title>  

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

    <!-- Password Strength Meter CSS -->  
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/zxcvbn/4.4.2/zxcvbn.min.css">  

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
            --warning: #f59e0b;  
            --danger: #ef4444;  
            --light: #f1f5f9;  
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
            padding: 20px;  
        }  

        /* Animated Background */  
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
            0%, 100% { transform: translate(0, 0) scale(1); }  
            50% { transform: translate(50px, 50px) scale(1.1); }  
        }  

        @keyframes floatAnimationReverse {  
            0%, 100% { transform: translate(0, 0) scale(1); }  
            50% { transform: translate(-30px, -30px) scale(0.9); }  
        }  

        /* Main Container */  
        .register-container {  
            width: 100%;  
            max-width: 500px;  
            position: relative;  
            z-index: 1;  
            animation: fadeInUp 0.8s ease-out;  
        }  

        /* Form Card */  
        .register-card {  
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.95) 100%);  
            border: 1px solid rgba(16, 185, 129, 0.2);  
            border-radius: 16px;  
            padding: 40px;  
            backdrop-filter: blur(10px);  
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);  
            position: relative;  
            overflow: hidden;  
        }  

        .register-card::before {  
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

        .register-card::after {  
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

        /* Header */  
        .register-header {  
            display: flex;  
            align-items: center;  
            gap: 12px;  
            margin-bottom: 30px;  
            position: relative;  
            z-index: 1;  
        }  

        .logo-icon {  
            width: 45px;  
            height: 45px;  
            background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);  
            border-radius: 10px;  
            display: flex;  
            align-items: center;  
            justify-content: center;  
            font-size: 24px;  
            font-weight: 800;  
            color: white;  
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.3);  
        }  

        .logo-text {  
            font-size: 20px;  
            font-weight: 700;  
            background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);  
            -webkit-background-clip: text;  
            -webkit-text-fill-color: transparent;  
            background-clip: text;  
        }  

        .form-header {  
            margin-bottom: 30px;  
            position: relative;  
            z-index: 1;  
        }  

        .form-title {  
            font-size: 28px;  
            font-weight: 700;  
            color: #e2e8f0;  
            margin-bottom: 8px;  
        }  

        .form-subtitle {  
            font-size: 14px;  
            color: #94a3b8;  
        }  

        /* Form */  
        .register-form {  
            position: relative;  
            z-index: 1;  
        }  

        .form-row {  
            display: grid;  
            grid-template-columns: 1fr 1fr;  
            gap: 15px;  
            margin-bottom: 15px;  
        }  

        .form-row.full {  
            grid-template-columns: 1fr;  
        }  

        .form-group {  
            margin-bottom: 20px;  
        }  

        .form-label {  
            display: block;  
            font-size: 13px;  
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
            width: 100%;  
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

        .form-control.is-invalid {  
            border-color: #ef4444;  
        }  

        .form-control.is-invalid:focus {  
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1), 0 0 15px rgba(239, 68, 68, 0.2);  
            border-color: #ef4444;  
        }  

        .form-control.is-valid {  
            border-color: #10b981;  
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

        /* Feedback */  
        .invalid-feedback,  
        .valid-feedback {  
            display: block;  
            font-size: 12px;  
            margin-top: 6px;  
            font-weight: 500;  
        }  

        .invalid-feedback {  
            color: #fca5a5;  
        }  

        .valid-feedback {  
            color: #86efac;  
        }  

        /* Password Strength */  
        .password-strength {  
            margin-top: 10px;  
        }  

        .strength-meter {  
            height: 6px;  
            background: rgba(16, 185, 129, 0.1);  
            border-radius: 3px;  
            overflow: hidden;  
            margin-bottom: 8px;  
        }  

        .strength-meter-fill {  
            height: 100%;  
            width: 0%;  
            border-radius: 3px;  
            transition: all 0.3s ease;  
            background: linear-gradient(90deg, #10b981, #0ea5e9);  
        }  

        .strength-text {  
            font-size: 11px;  
            color: #94a3b8;  
            font-weight: 500;  
        }  

        .strength-text.weak {  
            color: #fca5a5;  
        }  

        .strength-text.fair {  
            color: #fcd34d;  
        }  

        .strength-text.good {  
            color: #86efac;  
        }  

        .strength-text.strong {  
            color: #7dd3fc;  
        }  

        /* Checkbox */  
        .checkbox-group {  
            display: flex;  
            align-items: flex-start;  
            gap: 10px;  
            margin-bottom: 20px;  
        }  

        .checkbox-input {  
            width: 18px;  
            height: 18px;  
            cursor: pointer;  
            accent-color: #10b981;  
            margin-top: 2px;  
            flex-shrink: 0;  
        }  

        .checkbox-label {  
            font-size: 13px;  
            color: #cbd5e1;  
            cursor: pointer;  
            line-height: 1.5;  
        }  

        .checkbox-label a {  
            color: #0ea5e9;  
            text-decoration: none;  
            font-weight: 600;  
            transition: all 0.3s ease;  
        }  

        .checkbox-label a:hover {  
            color: #10b981;  
            text-decoration: underline;  
        }  

        /* Submit Button */  
        .btn-register {  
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

        .btn-register::before {  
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

        .btn-register:hover {  
            background: linear-gradient(135deg, #0d9668 0%, #0284c7 100%);  
            box-shadow: 0 12px 35px rgba(16, 185, 129, 0.4);  
            transform: translateY(-2px);  
        }  

        .btn-register:active {  
            transform: translateY(0);  
        }  

        .btn-register:active::before {  
            width: 300px;  
            height: 300px;  
        }  

        .btn-register:disabled {  
            background: linear-gradient(135deg, #64748b 0%, #475569 100%);  
            box-shadow: none;  
            cursor: not-allowed;  
            transform: none;  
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

        /* Social Register */  
        .social-register {  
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

        /* Login Link */  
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

        /* Progress Bar */  
        .form-progress {  
            display: flex;  
            gap: 6px;  
            margin-bottom: 25px;  
            position: relative;  
            z-index: 1;  
        }  

        .progress-step {  
            flex: 1;  
            height: 4px;  
            background: rgba(16, 185, 129, 0.1);  
            border-radius: 2px;  
            overflow: hidden;  
        }  

        .progress-step.active {  
            background: linear-gradient(90deg, #10b981, #0ea5e9);  
        }  

        /* Animations */  
        @keyframes fadeInUp {  
            from {  
                opacity: 0;  
                transform: translateY(30px);  
            }  
            to {  
                opacity: 1;  
                transform: translateY(0);  
            }  
        }  

        @keyframes slideIn {  
            from {  
                opacity: 0;  
                transform: translateX(-20px);  
            }  
            to {  
                opacity: 1;  
                transform: translateX(0);  
            }  
        }  

        /* Responsive */  
        @media (max-width: 576px) {  
            .register-card {  
                padding: 30px 20px;  
            }  

            .form-title {  
                font-size: 24px;  
            }  

            .form-row {  
                grid-template-columns: 1fr;  
                gap: 15px;  
            }  

            .btn-register {  
                padding: 10px 16px;  
                font-size: 13px;  
            }  

            .social-register {  
                grid-template-columns: 1fr;  
            }  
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
    <!-- Register Container -->  
    <div class="register-container">  
        <div class="register-card">  
            <!-- Header -->  
            <div class="register-header">  
                <div class="logo-icon">S</div>  
                <div class="logo-text">SkillSync</div>  
            </div>  

            <!-- Form Header -->  
            <div class="form-header">  
                <h1 class="form-title">Buat Akun</h1>  
                <p class="form-subtitle">Mulai kelola skill dan proyek Anda hari ini</p>  
            </div>  

            <!-- Progress Bar -->  
            <div class="form-progress">  
                <div class="progress-step active" id="progressStep1"></div>  
                <div class="progress-step" id="progressStep2"></div>  
                <div class="progress-step" id="progressStep3"></div>  
            </div>  

            <!-- Register Form -->  
            <form class="register-form" id="registerForm" method="POST" action="/api/auth/register">  
                <!-- Personal Information -->  
                <div id="step1" class="form-step">  
                    <div class="form-row">  
                        <!-- First Name -->  
                        <div class="form-group">  
                            <label for="firstName" class="form-label">Nama Depan</label>  
                            <div class="input-group">  
                                <input   
                                    type="text"   
                                    class="form-control has-icon"   
                                    id="firstName"   
                                    name="first_name"   
                                    placeholder="John"  
                                    required  
                                >  
                                <i class="fas fa-user input-icon"></i>  
                            </div>  
                            <div class="invalid-feedback" id="firstNameError"></div>  
                        </div>  

                        <!-- Last Name -->  
                        <div class="form-group">  
                            <label for="lastName" class="form-label">Nama Belakang</label>  
                            <div class="input-group">  
                                <input   
                                    type="text"   
                                    class="form-control has-icon"   
                                    id="lastName"   
                                    name="last_name"   
                                    placeholder="Doe"  
                                    required  
                                >  
                                <i class="fas fa-user input-icon"></i>  
                            </div>  
                            <div class="invalid-feedback" id="lastNameError"></div>  
                        </div>  
                    </div>  

                    <!-- Email -->  
                    <div class="form-group">  
                        <label for="email" class="form-label">Email Address</label>  
                        <div class="input-group">  
                            <input   
                                type="email"   
                                class="form-control has-icon"   
                                id="email"   
                                name="email"   
                                placeholder="john.doe@example.com"  
                                required  
                            >  
                            <i class="fas fa-envelope input-icon"></i>  
                        </div>  
                        <div class="invalid-feedback" id="emailError"></div>  
                    </div>  

                    <!-- Phone -->  
                    <div class="form-group">  
                        <label for="phone" class="form-label">Nomor Telepon</label>  
                        <div class="input-group">  
                            <input   
                                type="tel"   
                                class="form-control has-icon"   
                                id="phone"   
                                name="phone"   
                                placeholder="+62 812 3456 7890"  
                            >  
                            <i class="fas fa-phone input-icon"></i>  
                        </div>  
                        <div class="invalid-feedback" id="phoneError"></div>  
                    </div>  
                </div>  

                <!-- Account Information -->  
                <div id="step2" class="form-step" style="display: none;">  
                    <!-- Password -->  
                    <div class="form-group">  
                        <label for="password" class="form-label">Password</label>  
                        <div class="input-group">  
                            <input   
                                type="password"   
                                class="form-control has-icon"   
                                id="password"   
                                name="password"   
                                placeholder="Masukkan password yang kuat"  
                                required  
                            >  
                            <i class="fas fa-lock input-icon"></i>  
                        </div>  
                        <div class="invalid-feedback" id="passwordError"></div>  
                        <div class="password-strength">  
                            <div class="strength-meter">  
                                <div class="strength-meter-fill" id="strengthMeter"></div>  
                            </div>  
                            <div class="strength-text" id="strengthText">Masukkan password</div>  
                        </div>  
                    </div>  

                    <!-- Confirm Password -->  
                    <div class="form-group">  
                        <label for="confirmPassword" class="form-label">Konfirmasi Password</label>  
                        <div class="input-group">  
                            <input   
                                type="password"   
                                class="form-control has-icon"   
                                id="confirmPassword"   
                                name="confirm_password"   
                                placeholder="Ulangi password"  
                                required  
                            >  
                            <i class="fas fa-lock input-icon"></i>  
                        </div>  
                        <div class="invalid-feedback" id="confirmPasswordError"></div>  
                    </div>  

                    <!-- Department -->  
                    <div class="form-group">  
                        <label for="department" class="form-label">Departemen</label>  
                        <select class="form-control" id="department" name="department" required>  
                            <option value="">Pilih Departemen</option>  
                            <option value="engineering">Engineering</option>  
                            <option value="design">Design</option>  
                            <option value="marketing">Marketing</option>  
                            <option value="sales">Sales</option>  
                            <option value="hr">Human Resources</option>  
                            <option value="finance">Finance</option>  
                            <option value="operations">Operations</option>  
                        </select>  
                        <div class="invalid-feedback" id="departmentError"></div>  
                    </div>  
                </div>  

                <!-- Agreement -->  
                <div id="step3" class="form-step" style="display: none;">  
                    <!-- Terms & Conditions -->  
                    <div class="checkbox-group">  
                        <input   
                            type="checkbox"   
                            class="checkbox-input"   
                            id="agreeTerms"   
                            name="agree_terms"   
                            required  
                        >  
                        <label for="agreeTerms" class="checkbox-label">  
                            Saya menyetujui <a href="/terms" target="_blank">Syarat dan Ketentuan</a>  
                        </label>  
                    </div>  

                    <!-- Privacy Policy -->  
                    <div class="checkbox-group">  
                        <input   
                            type="checkbox"   
                            class="checkbox-input"   
                            id="agreePrivacy"   
                            name="agree_privacy"   
                            required  
                        >  
                        <label for="agreePrivacy" class="checkbox-label">  
                            Saya menyetujui <a href="/privacy" target="_blank">Kebijakan Privasi</a>  
                        </label>  
                    </div>  

                    <!-- Marketing -->  
                    <div class="checkbox-group">  
                        <input   
                            type="checkbox"   
                            class="checkbox-input"   
                            id="agreeMarketing"   
                            name="agree_marketing"  
                        >  
                        <label for="agreeMarketing" class="checkbox-label">  
                            Kirimkan tips dan update tentang SkillSync kepada saya  
                        </label>  
                    </div>  

                    <div class="invalid-feedback" id="agreementError" style="display: block; margin-bottom: 15px;"></div>  
                </div>  

                <!-- Navigation Buttons -->  
                <div style="display: flex; gap: 12px; margin-bottom: 20px; position: relative; z-index: 1;">  
                    <button type="button" class="btn btn-outline-light" id="prevBtn" style="display: none; flex: 1; padding: 10px; border-radius: 8px;" onclick="previousStep()">  
                        <i class="fas fa-arrow-left me-2"></i> Kembali  
                    </button>  
                    <button type="button" class="btn-register" id="nextBtn" style="flex: 1;" onclick="nextStep()">  
                        Lanjut <i class="fas fa-arrow-right ms-2"></i>  
                    </button>  
                    <button type="submit" class="btn-register" id="submitBtn" style="display: none; flex: 1;">  
                        <span class="btn-text">Daftar</span>  
                    </button>  
                </div>  
            </form>  

            <!-- Divider -->  
            <div class="form-divider">atau daftar dengan</div>  

            <!-- Social Register -->  
            <div class="social-register">  
                <button type="button" class="social-btn" onclick="registerWithGoogle()">  
                    <i class="fab fa-google"></i>  
                    <span>Google</span>  
                </button>  
                <button type="button" class="social-btn" onclick="registerWithGithub()">  
                    <i class="fab fa-github"></i>  
                    <span>GitHub</span>  
                </button>  
            </div>  

            <!-- Login Link -->  
            <div class="form-footer">  
                Sudah punya akun?   
                <a href="/login">Masuk di sini</a>  
            </div>  
        </div>  
    </div>  

    <!-- Toastr JS -->  
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>  

    <!-- jQuery -->  
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>  

    <!-- zxcvbn for Password Strength -->  
    <script src="https://cdnjs.cloudflare.com/ajax/libs/zxcvbn/4.4.2/zxcvbn.min.js"></script>  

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

        // Multi-step form variables
        let currentStep = 1;
        const totalSteps = 3;

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            updateProgress();
            setupEventListeners();
        });

        /**
         * Setup Event Listeners
         */
        function setupEventListeners() {
            // Real-time validation
            document.getElementById('firstName').addEventListener('blur', validateFirstName);
            document.getElementById('lastName').addEventListener('blur', validateLastName);
            document.getElementById('email').addEventListener('blur', validateEmail);
            document.getElementById('phone').addEventListener('blur', validatePhone);
            document.getElementById('password').addEventListener('input', validatePassword);
            document.getElementById('confirmPassword').addEventListener('blur', validateConfirmPassword);
            document.getElementById('department').addEventListener('change', validateDepartment);

            // Enter key navigation
            document.getElementById('email').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') document.getElementById('phone').focus();
            });

            // Show/Hide Password Toggle
            setupPasswordToggle('password');
            setupPasswordToggle('confirmPassword');

            // Form Submit
            document.getElementById('registerForm').addEventListener('submit', handleSubmit);
        }

        /**
         * Setup Password Toggle
         */
        function setupPasswordToggle(fieldId) {
            const input = document.getElementById(fieldId);
            const icon = input.parentElement.querySelector('.input-icon');

            if (icon) {
                icon.style.cursor = 'pointer';
                icon.addEventListener('click', function() {
                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.remove('fa-lock');
                        icon.classList.add('fa-lock-open');
                    } else {
                        input.type = 'password';
                        icon.classList.remove('fa-lock-open');
                        icon.classList.add('fa-lock');
                    }
                });
            }
        }

        /**
         * Next Step
         */
        function nextStep() {
            // Validate current step
            if (!validateCurrentStep()) {
                return;
            }

            if (currentStep < totalSteps) {
                document.getElementById('step' + currentStep).style.display = 'none';
                currentStep++;
                document.getElementById('step' + currentStep).style.display = 'block';
                updateProgress();
            }
        }

        /**
         * Previous Step
         */
        function previousStep() {
            if (currentStep > 1) {
                document.getElementById('step' + currentStep).style.display = 'none';
                currentStep--;
                document.getElementById('step' + currentStep).style.display = 'block';
                updateProgress();
            }
        }

        /**
         * Update Progress
         */
        function updateProgress() {
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            const submitBtn = document.getElementById('submitBtn');

            // Update progress steps
            for (let i = 1; i <= totalSteps; i++) {
                const step = document.getElementById('progressStep' + i);
                if (i <= currentStep) {
                    step.classList.add('active');
                } else {
                    step.classList.remove('active');
                }
            }

            // Update buttons
            if (currentStep === 1) {
                prevBtn.style.display = 'none';
            } else {
                prevBtn.style.display = 'flex';
            }

            if (currentStep === totalSteps) {
                nextBtn.style.display = 'none';
                submitBtn.style.display = 'flex';
            } else {
                nextBtn.style.display = 'flex';
                submitBtn.style.display = 'none';
            }
        }

        /**
         * Validate Current Step
         */
        function validateCurrentStep() {
            clearErrors();

            if (currentStep === 1) {
                return validateFirstName() && 
                       validateLastName() && 
                       validateEmail() && 
                       validatePhone();
            } else if (currentStep === 2) {
                return validatePassword() && 
                       validateConfirmPassword() && 
                       validateDepartment();
            } else if (currentStep === 3) {
                return validateAgreements();
            }

            return true;
        }

        /**
         * Validations
         */
        function validateFirstName() {
            const value = document.getElementById('firstName').value.trim();
            if (!value) {
                showError('firstName', 'Nama depan wajib diisi');
                return false;
            }
            if (value.length < 2) {
                showError('firstName', 'Nama depan minimal 2 karakter');
                return false;
            }
            if (!/^[a-zA-Z\s-]+$/.test(value)) {
                showError('firstName', 'Nama depan hanya boleh berisi huruf');
                return false;
            }
            return true;
        }

        function validateLastName() {
            const value = document.getElementById('lastName').value.trim();
            if (!value) {
                showError('lastName', 'Nama belakang wajib diisi');
                return false;
            }
            if (value.length < 2) {
                showError('lastName', 'Nama belakang minimal 2 karakter');
                return false;
            }
            if (!/^[a-zA-Z\s-]+$/.test(value)) {
                showError('lastName', 'Nama belakang hanya boleh berisi huruf');
                return false;
            }
            return true;
        }

        function isValidEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        }

        function validateEmail() {
            const value = document.getElementById('email').value.trim();
            if (!value) {
                showError('email', 'Email wajib diisi');
                return false;
            }
            if (!isValidEmail(value)) {
                showError('email', 'Format email tidak valid');
                return false;
            }
            return true;
        }

        function validatePhone() {
            const value = document.getElementById('phone').value.trim();
            if (value && !/^(\+62|0)[0-9]{9,12}$/.test(value.replace(/\s/g, ''))) {
                showError('phone', 'Format nomor telepon tidak valid');
                return false;
            }
            return true;
        }

        function validatePassword() {
            const value = document.getElementById('password').value;
            if (!value) {
                showError('password', 'Password wajib diisi');
                return false;
            }
            if (value.length < 8) {
                showError('password', 'Password minimal 8 karakter');
                return false;
            }
            if (!/[A-Z]/.test(value) || !/[0-9]/.test(value) || !/[!@#$%^&*]/.test(value)) {
                showError('password', 'Password harus mengandung huruf besar, angka, dan simbol');
                return false;
            }
            return true;
        }

        function validateConfirmPassword() {
            const password = document.getElementById('password').value;
            const confirm = document.getElementById('confirmPassword').value;
            
            if (!confirm) {
                showError('confirmPassword', 'Konfirmasi password wajib diisi');
                return false;
            }
            if (password !== confirm) {
                showError('confirmPassword', 'Password tidak cocok');
                return false;
            }
            return true;
        }

        function validateDepartment() {
            const value = document.getElementById('department').value;
            if (!value) {
                showError('department', 'Departemen wajib dipilih');
                return false;
            }
            return true;
        }

        function validateAgreements() {
            const terms = document.getElementById('agreeTerms').checked;
            const privacy = document.getElementById('agreePrivacy').checked;

            if (!terms || !privacy) {
                document.getElementById('agreementError').textContent = 'Anda harus menyetujui syarat dan kebijakan privasi';
                return false;
            }
            return true;
        }

        /**
         * Show Error
         */
        function showError(field, message) {
            const input = document.getElementById(field);
            const errorDiv = document.getElementById(field + 'Error');
            
            if (input) {
                input.classList.add('is-invalid');
            }
            if (errorDiv) {
                errorDiv.textContent = message;
                errorDiv.style.display = 'block';
            }
        }

        /**
         * Clear Errors
         */
        function clearErrors() {
            document.querySelectorAll('.form-control, .checkbox-input').forEach(input => {
                input.classList.remove('is-invalid', 'is-valid');
            });
            document.querySelectorAll('.invalid-feedback').forEach(error => {
                error.textContent = '';
                error.style.display = 'none';
            });
        }

        /**
         * Password Strength Meter
         */
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const meter = document.getElementById('strengthMeter');
            const text = document.getElementById('strengthText');

            if (!password) {
                meter.style.width = '0%';
                text.textContent = 'Masukkan password';
                text.className = 'strength-text';
                return;
            }

            const result = zxcvbn(password);
            const score = result.score;
            const strength = ['Sangat Lemah', 'Lemah', 'Adil', 'Baik', 'Kuat'];
            const strengthClass = ['weak', 'weak', 'fair', 'good', 'strong'];
            const percentage = ((score + 1) / 5) * 100;

            meter.style.width = percentage + '%';
            text.textContent = 'Kekuatan: ' + strength[score];
            text.className = 'strength-text ' + strengthClass[score];
        });

        /**
         * Handle Submit
         */
        async function handleSubmit(e) {
            e.preventDefault();

            clearErrors();

            // Final validation
            if (!validateCurrentStep()) {
                return;
            }

            const submitBtn = document.getElementById('submitBtn');
            const btnText = submitBtn.querySelector('.btn-text');

            // Get form data
            const formData = {
                first_name: document.getElementById('firstName').value.trim(),
                last_name: document.getElementById('lastName').value.trim(),
                email: document.getElementById('email').value.trim(),
                phone: document.getElementById('phone').value.trim(),
                password: document.getElementById('password').value,
                confirm_password: document.getElementById('confirmPassword').value,
                department: document.getElementById('department').value,
                agree_terms: document.getElementById('agreeTerms').checked,
                agree_privacy: document.getElementById('agreePrivacy').checked,
                agree_marketing: document.getElementById('agreeMarketing').checked
            };

            // Disable button & show loading
            submitBtn.disabled = true;
            btnText.innerHTML = '<span class="spinner"></span> Mendaftar...';

            try {
                const response = await fetch('/api/auth/register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(formData)
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    toastr.success('Pendaftaran berhasil! Silakan cek email Anda untuk verifikasi.', 'Sukses');
                    
                    // Redirect to login after delay
                    setTimeout(() => {
                        window.location.href = '/login';
                    }, 2000);
                } else {
                    const errorMessage = data.message || 'Pendaftaran gagal';
                    
                    // Handle specific field errors
                    if (data.errors) {
                        Object.keys(data.errors).forEach(field => {
                            showError(field, data.errors[field]);
                        });
                    } else {
                        toastr.error(errorMessage, 'Error');
                    }

                    submitBtn.disabled = false;
                    btnText.innerHTML = 'Daftar';
                }
            } catch (error) {
                console.error('Register error:', error);
                toastr.error('Terjadi kesalahan, silakan coba lagi', 'Error');
                submitBtn.disabled = false;
                btnText.innerHTML = 'Daftar';
            }
        }

        /**
         * Social Register Functions
         */
        function registerWithGoogle() {
            window.location.href = '/api/auth/google/register';
        }

        function registerWithGithub() {
            window.location.href = '/api/auth/github/register';
        }
    </script>
</body>
</html>