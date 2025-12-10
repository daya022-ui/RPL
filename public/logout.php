<?php
/**
 * SkillSync - Logout Page
 * Halaman logout dengan animasi dan redirect otomatis
 */

session_start();

// Destroy session
session_destroy();

// Clear cookies
if (isset($_COOKIE)) {
    foreach ($_COOKIE as $key => $value) {
        setcookie($key, "", time() - 3600, "/");
    }
}

$_SESSION = [];

// Set logout success flag
$logout_success = true;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillSync - Logout</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Animated Background */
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

        .logout-container {
            width: 100%;
            max-width: 500px;
            padding: 20px;
            z-index: 1;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logout-card {
            background: linear-gradient(135deg, rgba(30, 41, 59, 0.95) 0%, rgba(15, 23, 42, 0.95) 100%);
            border: 1px solid rgba(16, 185, 129, 0.2);
            border-radius: 16px;
            padding: 50px 40px;
            backdrop-filter: blur(10px);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            text-align: center;
        }

        /* Success Icon */
        .logout-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 30px;
            background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: white;
            animation: popIn 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
            box-shadow: 0 10px 30px rgba(16, 185, 129, 0.4);
        }

        @keyframes popIn {
            0% {
                opacity: 0;
                transform: scale(0);
            }
            70% {
                transform: scale(1.1);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        .logout-title {
            font-size: 28px;
            font-weight: 800;
            color: #e2e8f0;
            margin-bottom: 12px;
            animation: fadeInDown 0.6s ease-out 0.2s both;
        }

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

        .logout-message {
            font-size: 14px;
            color: #94a3b8;
            line-height: 1.6;
            margin-bottom: 30px;
            animation: fadeInDown 0.6s ease-out 0.3s both;
        }

        .logout-details {
            background: rgba(16, 185, 129, 0.05);
            border: 1px solid rgba(16, 185, 129, 0.1);
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
            animation: fadeInDown 0.6s ease-out 0.4s both;
        }

        .detail-item {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
            color: #cbd5e1;
            margin-bottom: 10px;
        }

        .detail-item:last-child {
            margin-bottom: 0;
        }

        .detail-item i {
            color: #86efac;
            font-size: 16px;
            width: 20px;
            text-align: center;
        }

        /* Countdown Timer */
        .countdown-section {
            margin-bottom: 30px;
            animation: fadeInDown 0.6s ease-out 0.5s both;
        }

        .countdown-text {
            font-size: 12px;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .countdown-timer {
            font-size: 36px;
            font-weight: 800;
            color: #86efac;
            font-family: 'Courier New', monospace;
            letter-spacing: 2px;
        }

        /* Buttons */
        .button-group {
            display: flex;
            gap: 12px;
            animation: fadeInDown 0.6s ease-out 0.6s both;
        }

        .btn-login,
        .btn-home {
            flex: 1;
            padding: 14px 20px;
            border: none;
            border-radius: 8px;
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
            text-decoration: none;
        }

        .btn-login {
            background: linear-gradient(135deg, #10b981 0%, #0ea5e9 100%);
            color: white;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(16, 185, 129, 0.3);
        }

        .btn-home {
            background: rgba(16, 185, 129, 0.1);
            color: #86efac;
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .btn-home:hover {
            background: rgba(16, 185, 129, 0.2);
            border-color: rgba(16, 185, 129, 0.4);
        }

        /* Info Box */
        .info-box {
            background: rgba(14, 165, 233, 0.05);
            border: 1px solid rgba(14, 165, 233, 0.2);
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
            font-size: 12px;
            color: #93c5fd;
            line-height: 1.6;
            animation: fadeInDown 0.6s ease-out 0.7s both;
        }

        .info-box i {
            margin-right: 8px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .logout-card {
                padding: 40px 25px;
            }

            .logout-title {
                font-size: 24px;
            }

            .button-group {
                flex-direction: column;
            }

            .countdown-timer {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <div class="logout-container">
        <div class="logout-card">
            <!-- Success Icon -->
            <div class="logout-icon">
                <i class="fas fa-sign-out-alt"></i>
            </div>

            <!-- Title -->
            <h1 class="logout-title">Successfully Logged Out</h1>

            <!-- Message -->
            <p class="logout-message">
                Your session has been securely terminated. You will be redirected to the login page shortly.
            </p>

            <!-- Details -->
            <div class="logout-details">
                <div class="detail-item">
                    <i class="fas fa-check-circle"></i>
                    <span>Session cleared</span>
                </div>
                <div class="detail-item">
                    <i class="fas fa-check-circle"></i>
                    <span>Cookies removed</span>
                </div>
                <div class="detail-item">
                    <i class="fas fa-check-circle"></i>
                    <span>Secure logout completed</span>
                </div>
            </div>

            <!-- Countdown -->
            <div class="countdown-section">
                <div class="countdown-text">Redirecting in</div>
                <div class="countdown-timer" id="countdown">5</div>
            </div>

            <!-- Buttons -->
            <div class="button-group">
                <a href="index.php" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Login Again
                </a>
                <a href="index.php" class="btn-home">
                    <i class="fas fa-home"></i> Back to Home
                </a>
            </div>

            <!-- Info Box -->
            <div class="info-box">
                <i class="fas fa-shield-alt"></i>
                <span>For security reasons, please close your browser or log in again if using a public computer.</span>
            </div>
        </div>
    </div>

    <script>
        // Countdown timer
        let countdownValue = 5;
        const countdownElement = document.getElementById('countdown');

        const countdownInterval = setInterval(() => {
            countdownValue--;
            countdownElement.textContent = countdownValue;

            if (countdownValue <= 0) {
                clearInterval(countdownInterval);
                // Redirect to login page
                window.location.href = 'index.php';
            }
        }, 1000);

        // Allow user to click button to redirect immediately
        document.querySelectorAll('.btn-login, .btn-home').forEach(btn => {
            btn.addEventListener('click', function(e) {
                clearInterval(countdownInterval);
            });
        });

        // Disable browser back button
        history.pushState(null, null, location.href);
        window.onpopstate = function() {
            history.go(1);
        };
    </script>
</body>
</html>