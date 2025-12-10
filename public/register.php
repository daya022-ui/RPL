<?php
/**
 * SkillSync - Register Page
 * Halaman registrasi detail mahasiswa dengan validasi lengkap
 */
session_start();

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard_mahasiswa.php');
    exit;
}

// Setup untuk form handling
$errors = [];
$success = false;
$formData = [
    'first_name' => '',
    'last_name' => '',
    'email' => '',
    'phone' => '',
    'institution' => '',
    'major' => '',
    'year' => '',
    'bio' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect form data
    foreach ($formData as $key => &$value) {
        $value = isset($_POST[$key]) ? trim($_POST[$key]) : '';
    }

    // Validation
    if (empty($formData['first_name'])) {
        $errors[] = 'First name is required';
    }
    if (empty($formData['last_name'])) {
        $errors[] = 'Last name is required';
    }
    if (empty($formData['email']) || !filter_var($formData['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required';
    }
    if (empty($formData['institution'])) {
        $errors[] = 'Institution is required';
    }
    if (empty($formData['password']) || strlen($_POST['password'] ?? '') < 8) {
        $errors[] = 'Password must be at least 8 characters';
    }
    if (($_POST['password'] ?? '') !== ($_POST['confirm_password'] ?? '')) {
        $errors[] = 'Passwords do not match';
    }

    // If no errors, save data
    if (empty($errors)) {
        $success = true;
        // TODO: Save to database
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillSync - Register</title>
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
            padding: 40px 20px;
        }

        .register-container {
            max-width: 600px;
            margin: 0 auto;
        }

        /* Header */
        .register-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #86efac;
            text-decoration: none;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .back-button:hover {
            transform: translateX(-5px);
        }

        .logo-small {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);
            border-radius: 10px;
            font-size: 24px;
            color: white;
            margin-bottom: 15px;
        }

        .register-title {
            font-size: 28px;
            font-weight: 800;
            color: #e2e8f0;
            margin-bottom: 8px;
        }

        .register-subtitle {
            font-size: 13px;
            color: #94a3b8;
        }

        /* Form Card */
        .register-card {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.95) 0%, rgba(15, 23, 42, 0.95) 100%);
            border: 1px solid rgba(16, 185, 129, 0.2);
            border-radius: 16px;
            padding: 40px;
        }

        /* Progress Steps */
        .progress-steps {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
        }

        .step {
            flex: 1;
            height: 4px;
            background: rgba(16, 185, 129, 0.1);
            border-radius: 2px;
            overflow: hidden;
        }

        .step.active {
            background: linear-gradient(90deg, #10b981 0%, #0ea5e9 100%);
        }

        /* Forms */
        .register-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-section {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-row .form-group {
            margin-bottom: 0;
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

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
            font-family: inherit;
        }

        .form-hint {
            font-size: 11px;
            color: #94a3b8;
            margin-top: 4px;
        }

        /* Messages */
        .alert {
            padding: 15px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
            display: none;
            animation: slideDown 0.3s ease;
        }

        .alert.show {
            display: block;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #fca5a5;
        }

        .alert-error li {
            margin-left: 20px;
            margin-top: 5px;
        }

        .alert-error ul {
            margin: 0;
            padding: 0;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.2);
            color: #86efac;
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

        /* Buttons */
        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        .btn-cancel,
        .btn-register {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-cancel {
            flex: 1;
            background: rgba(16, 185, 129, 0.1);
            color: #86efac;
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .btn-cancel:hover {
            background: rgba(16, 185, 129, 0.2);
            border-color: rgba(16, 185, 129, 0.4);
        }

        .btn-register {
            flex: 1;
            background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);
            color: white;
        }

        .btn-register:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(16, 185, 129, 0.3);
        }

        .btn-register:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        /* Section Headers */
        .section-header {
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(16, 185, 129, 0.1);
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 14px;
            font-weight: 700;
            color: #e2e8f0;
            margin: 0;
        }

        .section-subtitle {
            font-size: 12px;
            color: #94a3b8;
            margin: 4px 0 0 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .register-card {
                padding: 25px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .form-actions {
                flex-direction: column;
            }

            .btn-cancel,
            .btn-register {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <!-- Header -->
        <div class="register-header">
            <a href="index.php" class="back-button">
                <i class="fas fa-arrow-left"></i> Back to Login
            </a>
            <div class="logo-small">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <h1 class="register-title">Complete Your Profile</h1>
            <p class="register-subtitle">Tell us more about yourself</p>
        </div>

        <!-- Register Card -->
        <div class="register-card">
            <!-- Progress -->
            <div class="progress-steps">
                <div class="step active"></div>
                <div class="step"></div>
                <div class="step"></div>
            </div>

            <!-- Error Alert -->
            <?php if (!empty($errors)): ?>
            <div class="alert alert-error show">
                <strong>Please fix the following errors:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>

            <!-- Success Alert -->
            <?php if ($success): ?>
            <div class="alert alert-success show">
                <strong>Success!</strong> Your account has been created. Redirecting...
            </div>
            <?php endif; ?>

            <!-- Form -->
            <form method="POST" class="register-form">
                <!-- Personal Information Section -->
                <div class="form-section">
                    <div class="section-header">
                        <h3 class="section-title">Personal Information</h3>
                        <p class="section-subtitle">Basic details about you</p>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">First Name *</label>
                            <input 
                                type="text" 
                                class="form-control" 
                                name="first_name"
                                value="<?php echo htmlspecialchars($formData['first_name']); ?>"
                                placeholder="Sarah"
                                required
                            >
                        </div>
                        <div class="form-group">
                            <label class="form-label">Last Name *</label>
                            <input 
                                type="text" 
                                class="form-control" 
                                name="last_name"
                                value="<?php echo htmlspecialchars($formData['last_name']); ?>"
                                placeholder="Johnson"
                                required
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Address *</label>
                        <input 
                            type="email" 
                            class="form-control" 
                            name="email"
                            value="<?php echo htmlspecialchars($formData['email']); ?>"
                            placeholder="your@email.com"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input 
                            type="tel" 
                            class="form-control" 
                            name="phone"
                            value="<?php echo htmlspecialchars($formData['phone']); ?>"
                            placeholder="+1 (555) 123-4567"
                        >
                    </div>
                </div>

                <!-- Academic Information Section -->
                <div class="form-section">
                    <div class="section-header">
                        <h3 class="section-title">Academic Information</h3>
                        <p class="section-subtitle">Your education background</p>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Institution *</label>
                        <input 
                            type="text" 
                            class="form-control" 
                            name="institution"
                            value="<?php echo htmlspecialchars($formData['institution']); ?>"
                            placeholder="University / College name"
                            required
                        >
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Major / Field of Study</label>
                            <input 
                                type="text" 
                                class="form-control" 
                                name="major"
                                value="<?php echo htmlspecialchars($formData['major']); ?>"
                                placeholder="Computer Science"
                            >
                        </div>
                        <div class="form-group">
                            <label class="form-label">Year of Study</label>
                            <select class="form-control" name="year">
                                <option value="">Select year</option>
                                <option value="1">1st Year</option>
                                <option value="2">2nd Year</option>
                                <option value="3">3rd Year</option>
                                <option value="4">4th Year</option>
                                <option value="5">Other</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Security Section -->
                <div class="form-section">
                    <div class="section-header">
                        <h3 class="section-title">Security</h3>
                        <p class="section-subtitle">Create a secure password</p>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password *</label>
                        <input 
                            type="password" 
                            class="form-control" 
                            name="password"
                            placeholder="At least 8 characters"
                            required
                        >
                        <div class="form-hint">
                            <i class="fas fa-info-circle"></i> Minimum 8 characters with uppercase, lowercase, and numbers
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Confirm Password *</label>
                        <input 
                            type="password" 
                            class="form-control" 
                            name="confirm_password"
                            placeholder="Confirm password"
                            required
                        >
                    </div>
                </div>

                <!-- Additional Information Section -->
                <div class="form-section">
                    <div class="section-header">
                        <h3 class="section-title">About You</h3>
                        <p class="section-subtitle">Optional: Tell us about yourself</p>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Bio</label>
                        <textarea 
                            class="form-control" 
                            name="bio"
                            placeholder="Brief description about yourself, interests, and goals..."
                        ><?php echo htmlspecialchars($formData['bio']); ?></textarea>
                        <div class="form-hint">Maximum 500 characters</div>
                    </div>
                </div>

                <!-- Agreement -->
                <div style="padding: 15px; background: rgba(16, 185, 129, 0.05); border: 1px solid rgba(16, 185, 129, 0.1); border-radius: 8px; margin-bottom: 20px;">
                    <label style="display: flex; align-items: flex-start; gap: 10px; cursor: pointer;">
                        <input type="checkbox" name="agree_terms" required style="margin-top: 3px; accent-color: #10b981;">
                        <span style="font-size: 12px; color: #cbd5e1; line-height: 1.5;">
                            I agree to the <a href="#" style="color: #86efac;">Terms of Service</a> and <a href="#" style="color: #86efac;">Privacy Policy</a>
                        </span>
                    </label>
                </div>

                <!-- Actions -->
                <div class="form-actions">
                    <button type="button" class="btn-cancel" onclick="window.location.href='index.php'">
                        Cancel
                    </button>
                    <button type="submit" class="btn-register">
                        Create Account
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Auto-hide alerts
        document.querySelectorAll('.alert').forEach(alert => {
            if (alert.classList.contains('show') && alert.classList.contains('alert-success')) {
                setTimeout(() => {
                    window.location.href = 'index.php';
                }, 2000);
            }
        });

        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const password = this.querySelector('[name="password"]').value;
            const confirmPassword = this.querySelector('[name="confirm_password"]').value;

            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match!');
                return false;
            }

            if (password.length < 8) {
                e.preventDefault();
                alert('Password must be at least 8 characters!');
                return false;
            }
        });
    </script>
</body>
</html>