<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

/**
 * SkillSync - Auth Controller
 * Controller untuk mengelola autentikasi
 */

session_start();

// Load semua dependency
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../helpers/Utils.php';
require_once __DIR__ . '/../helpers/Validation.php';


class AuthController {
    private $conn;
    private $userModel;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->userModel = new User($conn);
    }
    // =====================================================
    // REGISTER
    // =====================================================

    /**
     * Register new user
     * @return void
     */
    public function register() {
        try {
            // Check request method
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                Utils::sendError('Method tidak diizinkan', 405);
            }

            // Get input
            $input = json_decode(file_get_contents("php://input"), true);

            // Sanitize input
            $data = Validation::sanitizeArray($input);

            // Validate input
            $validation = Validation::validateRegistration($data);
            if (!$validation['valid']) {
                Utils::sendValidationError($validation['errors']);
            }

            // Check if email already exists
            $existing_user = $this->userModel->getUserByEmail($data['email']);
            if ($existing_user) {
                Utils::sendError('Email sudah terdaftar', 400);
            }
            
            // Prepare registration data
            $registration_data = [
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $hashed_password,
                'faculty' => $data['faculty'],
                'academic_year' => $data['academic_year'] ?? null,
                'phone' => $data['phone'] ?? null
            ];

            // Register user
            $result = $this->userModel->registerUser($registration_data);

            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            // Send welcome email
            Utils::sendWelcomeEmail($data['email'], $data['name']);

            // Log activity
            Utils::logActivity("User '{$data['email']}' registered successfully");

            // Return success response
            Utils::sendSuccess('Registrasi berhasil! Silakan login.', [
                'user_id' => $result['user_id']
            ]);

        } catch (Exception $e) {
            Utils::logError('Register error', $e);
            Utils::sendError('Terjadi kesalahan saat registrasi', 500);
        }
    }

/**
     * Login user
     * @return void
     */
    public function login() {
        try {
            // PENTING: JANGAN tambah session_start() di sini
            // Karena sudah ada di baris 8 file ini
            
            // Validasi request method
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                echo "Method tidak diizinkan";
                return;
            }

            // Ambil data dari POST
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            // Validasi input kosong
            if (empty($email) || empty($password)) {
                $_SESSION['login_error'] = "Email dan password harus diisi";
                header("Location: /skillsync/public/index.php");
                exit;
            }

            // Query user dari database
            $sql = "SELECT * FROM users WHERE email = ?";
            $stmt = $this->conn->prepare($sql);
            
            if (!$stmt) {
                $_SESSION['login_error'] = "Terjadi kesalahan sistem";
                header("Location: /skillsync/public/index.php");
                exit;
            }

            $stmt->bind_param('s', $email);
            $stmt->execute();
            $result = $stmt->get_result();

            // Cek apakah user ditemukan
            if ($result->num_rows == 0) {
                $_SESSION['login_error'] = "Email atau password salah";
                header("Location: /skillsync/public/index.php");
                exit;
            }

            $user = $result->fetch_assoc();

            // Verifikasi password
            // Jika password di database sudah di-hash dengan password_hash()
            if (password_verify($password, $user['password'])) {
                $password_valid = true;
            } 
            // Jika password di database masih plain text
            elseif ($password === $user['password']) {
                $password_valid = true;
            } else {
                $password_valid = false;
            }

            if (!$password_valid) {
                $_SESSION['login_error'] = "Email atau password salah";
                header("Location: /skillsync/public/index.php");
                exit;
            }

            // Set session berhasil login
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['name'] = $user['name'] ?? $user['email'];
            $_SESSION['logged_in'] = true;

            // Log untuk debugging (hapus setelah berhasil)
            error_log("Login success - User ID: " . $user['id'] . ", Role: " . $user['role']);

            // Redirect berdasarkan role
            if ($user['role'] === 'admin') {
                header("Location: /skillsync/public/dashboard_admin.php");
            } else {
                header("Location: /skillsync/public/dashboard_mahasiswa.php");
            }
            exit;

        } catch (Exception $e) {
            error_log("Login error: " . $e->getMessage());
            $_SESSION['login_error'] = "Terjadi kesalahan saat login";
            header("Location: /skillsync/public/index.php");
            exit;
        }
    }
    
    // =====================================================
    // FORGOT PASSWORD
    // =====================================================

    /**
     * Request password reset
     * @return void
     */
    public function forgotPassword() {
        try {
            // Check request method
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                Utils::sendError('Method tidak diizinkan', 405);
            }

            // Get input
            $input = json_decode(file_get_contents("php://input"), true);

            // Sanitize input
            $data = Validation::sanitizeArray($input);

            // Validate email
            if (empty($data['email']) || !Validation::validateEmail($data['email'])) {
                Utils::sendValidationError(['email' => 'Email tidak valid']);
            }

            // Get user by email
            $user = $this->userModel->getUserByEmail($data['email']);
            if (!$user) {
                Utils::sendError('Email tidak terdaftar', 404);
            }

            // Generate reset token
            $reset_token = Utils::generateRandomString(32);
            $token_hash = hash('sha256', $reset_token);

            // Save reset token to database
            $result = $this->userModel->savePasswordResetToken($user['id'], $token_hash);
            if (!$result) {
                Utils::sendError('Gagal membuat token reset', 500);
            }

            // Send reset email
            $reset_url = BASE_URL . "/reset-password?token=" . $reset_token;
            $email_subject = 'Reset Password - SkillSync';
            $email_message = "
            <html>
                <head>
                    <title>Reset Password</title>
                </head>
                <body>
                    <h2>Reset Password</h2>
                    <p>Anda telah meminta reset password. Klik link di bawah untuk melanjutkan:</p>
                    <a href='{$reset_url}'>{$reset_url}</a>
                    <p>Link ini berlaku selama 1 jam.</p>
                    <p>Jika Anda tidak meminta reset ini, abaikan email ini.</p>
                </body>
            </html>";

            Utils::sendEmail($data['email'], $email_subject, $email_message);

            // Log activity
            Utils::logActivity("Password reset requested for email '{$data['email']}'");

            // Return success response
            Utils::sendSuccess('Link reset password telah dikirim ke email Anda');

        } catch (Exception $e) {
            Utils::logError('Forgot password error', $e);
            Utils::sendError('Terjadi kesalahan saat memproses permintaan', 500);
        }
    }

    /**
     * Reset password
     * @return void
     */
    public function resetPassword() {
        try {
            // Check request method
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                Utils::sendError('Method tidak diizinkan', 405);
            }

            // Get input
            $input = json_decode(file_get_contents("php://input"), true);

            // Sanitize input
            $data = Validation::sanitizeArray($input);

            // Validate required fields
            $validation = Validation::validateRequired($data, ['token', 'password', 'confirm_password']);
            if (!$validation['valid']) {
                Utils::sendValidationError($validation['errors']);
            }

            // Validate password
            $password_validation = Validation::validatePassword($data['password']);
            if (!$password_validation['valid']) {
                Utils::sendValidationError(['password' => implode(', ', $password_validation['errors'])]);
            }

            // Check if passwords match
            if ($data['password'] !== $data['confirm_password']) {
                Utils::sendValidationError(['confirm_password' => 'Password tidak cocok']);
            }

            // Verify token
            $token_hash = hash('sha256', $data['token']);
            $user = $this->userModel->getUserByResetToken($token_hash);

            if (!$user) {
                Utils::sendError('Token tidak valid atau sudah kadaluarsa', 400);
            }

            // Hash new password
            $hashed_password = $data['password']; // tanpa hash

            // Update password
            $result = $this->userModel->resetPassword($user['id'], $hashed_password);
            if (!$result) {
                Utils::sendError('Gagal mereset password', 500);
            }

            // Log activity
            Utils::logActivity("Password reset successful for user ID {$user['id']}");

            // Return success response
            Utils::sendSuccess('Password berhasil direset. Silakan login dengan password baru Anda.');

        } catch (Exception $e) {
            Utils::logError('Reset password error', $e);
            Utils::sendError('Terjadi kesalahan saat mereset password', 500);
        }
    }

    // =====================================================
    // VERIFY TOKEN
    // =====================================================

    /**
     * Verify JWT token
     * @return void
     */
    public function verifyToken() {
        try {
            $user_id = $this->getUserIdFromToken();

            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            $user = $this->userModel->getUserById($user_id);
            if (!$user) {
                Utils::sendError('User tidak ditemukan', 404);
            }

            Utils::sendSuccess('Token valid', [
                'user_id' => $user['id'],
                'name' => $user['name'],
                'email' => $user['email'],
                'role' => $user['role']
            ]);

        } catch (Exception $e) {
            Utils::logError('Verify token error', $e);
            Utils::sendError('Token tidak valid', 401);
        }
    }

    // =====================================================
    // CHANGE PASSWORD
    // =====================================================

    /**
     * Change password
     * @return void
     */
    public function changePassword() {
        try {
            // Check request method
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                Utils::sendError('Method tidak diizinkan', 405);
            }

            // Get user ID from JWT
            $user_id = $this->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Get input
            $input = json_decode(file_get_contents("php://input"), true);

            // Sanitize input
            $data = Validation::sanitizeArray($input);

            // Validate required fields
            $validation = Validation::validateRequired($data, ['old_password', 'new_password', 'confirm_password']);
            if (!$validation['valid']) {
                Utils::sendValidationError($validation['errors']);
            }

            // Get user
            $user = $this->userModel->getUserById($user_id);
            if (!$user) {
                Utils::sendError('User tidak ditemukan', 404);
            }

            // Verify old password
            if (!password_verify($data['old_password'], $user['password'])) {
                Utils::sendError('Password lama tidak sesuai', 400);
            }

            // Validate new password
            $password_validation = Validation::validatePassword($data['new_password']);
            if (!$password_validation['valid']) {
                Utils::sendValidationError(['new_password' => implode(', ', $password_validation['errors'])]);
            }

            // Check if passwords match
            if ($data['new_password'] !== $data['confirm_password']) {
                Utils::sendValidationError(['confirm_password' => 'Password baru tidak cocok']);
            }

            // Hash new password
            $hashed_password = $data['password']; // tanpa hash

            // Update password
            $result = $this->userModel->updatePassword($user_id, $hashed_password);
            if (!$result) {
                Utils::sendError('Gagal mengubah password', 500);
            }

            // Log activity
            Utils::logActivity("Password changed for user ID {$user_id}");

            Utils::sendSuccess('Password berhasil diubah');

        } catch (Exception $e) {
            Utils::logError('Change password error', $e);
            Utils::sendError('Terjadi kesalahan saat mengubah password', 500);
        }
    }

    // =====================================================
    // JWT UTILITIES
    // =====================================================

    /**
     * Generate JWT token
     * @param int $user_id
     * @return string
     */
    private function generateJWT($user_id) {
        $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
        $payload = json_encode([
            'user_id' => $user_id,
            'iat' => time(),
            'exp' => time() + (24 * 60 * 60) // 24 hours
        ]);

        $header_encoded = rtrim(strtr(base64_encode($header), '+/', '-_'), '=');
        $payload_encoded = rtrim(strtr(base64_encode($payload), '+/', '-_'), '=');

        $signature = hash_hmac(
            'sha256',
            $header_encoded . '.' . $payload_encoded,
            JWT_SECRET,
            true
        );
        $signature_encoded = rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');

        return $header_encoded . '.' . $payload_encoded . '.' . $signature_encoded;
    }

    /**
     * Verify JWT token
     * @param string $token
     * @return bool
     */
    private function verifyJWT($token) {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return false;
        }

        list($header_encoded, $payload_encoded, $signature_encoded) = $parts;

        $signature = hash_hmac(
            'sha256',
            $header_encoded . '.' . $payload_encoded,
            JWT_SECRET,
            true
        );
        $signature_expected = rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');

        return hash_equals($signature_expected, $signature_encoded);
    }

    /**
     * Get user ID from JWT token
     * @return int|null
     */
    public function getUserIdFromToken() {
        $token = $this->getTokenFromHeader();

        if (!$token || !$this->verifyJWT($token)) {
            return null;
        }

        $parts = explode('.', $token);
        $payload_encoded = $parts[1];

        // Add padding if needed
        $padding = 4 - (strlen($payload_encoded) % 4);
        if ($padding !== 4) {
            $payload_encoded .= str_repeat('=', $padding);
        }

        $payload_json = base64_decode(strtr($payload_encoded, '-_', '+/'));
        $payload = json_decode($payload_json, true);

        // Check if token is expired
        if (isset($payload['exp']) && $payload['exp'] < time()) {
            return null;
        }

        return $payload['user_id'] ?? null;
    }

    /**
     * Get token from Authorization header
     * @return string|null
     */
    private function getTokenFromHeader() {
        $headers = getallheaders();
        
        if (!isset($headers['Authorization'])) {
            return null;
        }

        $auth_header = $headers['Authorization'];
        
        if (!preg_match('/Bearer\s+(.+)/i', $auth_header, $matches)) {
            return null;
        }

        return $matches[1];
    }
}
?>