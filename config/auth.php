<?php
/**
 * SkillSync - Authentication Middleware
 * File untuk mengelola session dan authentikasi pengguna
 */

// Mulai session jika belum dimulai
if (!isset($_SESSION['logged_in'])) {
   header("Location: /skillsync/public/index.php");
   exit;
}

// =====================================================
// AUTHENTICATION CHECK FUNCTIONS
// =====================================================

/**
 * Check if user is logged in
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']) && !empty($_SESSION['user_id']);
}

/**
 * Get current logged in user ID
 * @return int|null
 */
function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current user role
 * @return string|null
 */
function getCurrentUserRole() {
    return $_SESSION['user_role'] ?? null;
}

/**
 * Get current user data from session
 * @return array|null
 */
function getCurrentUser() {
    return $_SESSION['user'] ?? null;
}

/**
 * Get current user name
 * @return string|null
 */
function getCurrentUserName() {
    return $_SESSION['user']['name'] ?? null;
}

/**
 * Get current user email
 * @return string|null
 */
function getCurrentUserEmail() {
    return $_SESSION['user']['email'] ?? null;
}

// =====================================================
// ROLE & PERMISSION CHECK
// =====================================================

/**
 * Check if user has specific role
 * @param string $role Role to check
 * @return bool
 */
function hasRole($role) {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === $role;
}

/**
 * Check if user is admin
 * @return bool
 */
function isAdmin() {
    return hasRole(ROLE_ADMIN);
}

/**
 * Check if user is mahasiswa
 * @return bool
 */
function isMahasiswa() {
    return hasRole(ROLE_MAHASISWA);
}

/**
 * Check if user has multiple roles
 * @param array $roles Array of roles to check
 * @return bool
 */
function hasAnyRole($roles = []) {
    foreach ($roles as $role) {
        if (hasRole($role)) {
            return true;
        }
    }
    return false;
}

// =====================================================
// LOGIN FUNCTION
// =====================================================

/**
 * Set user session after login
 * @param array $user User data from database
 * @return void
 */
function setUserSession($user)
{
    $_SESSION['user'] = [
        'id'    => $user['id'],
        'name'  => $user['name'],
        'email' => $user['email'],
        'role'  => $user['role'],
    ];

    $_SESSION['user_role'] = $user['role'];
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['logged_in'] = true;
}

/**
 * Clear user session
 * @return void
 */
function clearUserSession() {
    unset($_SESSION['user_id']);
    unset($_SESSION['user_role']);
    unset($_SESSION['user']);
    unset($_SESSION['login_time']);
}

// =====================================================
// REQUIRE LOGIN FUNCTIONS
// =====================================================

/**
 * Require user to be logged in
 * Redirect to login page if not logged in
 * @return void
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . APP_URL . '/public/index.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }
}

/**
 * Require user to be admin
 * Redirect to dashboard if not admin
 * @return void
 */
function requireAdmin() {
    requireLogin();
    
    if (!isAdmin()) {
        header('Location: ' . APP_URL . '/public/dashboard_mahasiswa.php');
        exit;
    }
}

/**
 * Require user to be mahasiswa
 * Redirect to admin dashboard if not mahasiswa
 * @return void
 */
function requireMahasiswa() {
    requireLogin();
    
    if (!isMahasiswa()) {
        header('Location: ' . APP_URL . '/public/dashboard_admin.php');
        exit;
    }
}

/**
 * Require user to have specific role
 * @param string $role
 * @return void
 */
function requireRole($role) {
    requireLogin();
    
    if (!hasRole($role)) {
        header('Location: ' . APP_URL . '/public/index.php');
        exit;
    }
}

/**
 * Require user to have any of specific roles
 * @param array $roles
 * @return void
 */
function requireAnyRole($roles = []) {
    requireLogin();
    
    if (!hasAnyRole($roles)) {
        header('Location: ' . APP_URL . '/public/index.php');
        exit;
    }
}

// =====================================================
// LOGOUT FUNCTION
// =====================================================

/**
 * Logout user
 * @return void
 */
function logout() {
    clearUserSession();
    session_destroy();
    header('Location: ' . APP_URL . '/public/index.php');
    exit;
}

// =====================================================
// SESSION TIMEOUT CHECK
// =====================================================

/**
 * Check if session has expired
 * @return bool
 */
function isSessionExpired() {
    if (!isset($_SESSION['login_time'])) {
        return false;
    }
    
    $session_duration = time() - $_SESSION['login_time'];
    
    if ($session_duration > SESSION_TIMEOUT) {
        clearUserSession();
        return true;
    }
    
    // Update login time untuk reset timeout
    $_SESSION['login_time'] = time();
    return false;
}

/**
 * Get session remaining time in minutes
 * @return int|false
 */
function getSessionRemainingTime() {
    if (!isset($_SESSION['login_time'])) {
        return false;
    }
    
    $elapsed = time() - $_SESSION['login_time'];
    $remaining = SESSION_TIMEOUT - $elapsed;
    
    return max(0, intval($remaining / 60));
}

// =====================================================
// PASSWORD HASHING & VERIFICATION
// =====================================================

/**
 * Hash password using bcrypt
 * @param string $password
 * @return string
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
}

/**
 * Verify password against hash
 * @param string $password
 * @param string $hash
 * @return bool
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

/**
 * Check if password needs rehashing (e.g., after PHP update)
 * @param string $hash
 * @return bool
 */
function passwordNeedsRehash($hash) {
    return password_needs_rehash($hash, PASSWORD_BCRYPT, ['cost' => 10]);
}

// =====================================================
// TOKEN GENERATION (Optional - untuk password reset, dll)
// =====================================================

/**
 * Generate secure random token
 * @param int $length
 * @return string
 */
function generateToken($length = 32) {
    return bin2hex(random_bytes($length / 2));
}

/**
 * Generate verification code
 * @param int $length
 * @return string
 */
function generateVerificationCode($length = 6) {
    return str_pad(random_int(0, pow(10, $length) - 1), $length, '0', STR_PAD_LEFT);
}

// =====================================================
// CSRF TOKEN (Cross-Site Request Forgery Protection)
// =====================================================

/**
 * Generate CSRF token
 * @return string
 */
function generateCSRFToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = generateToken();
    }
    return $_SESSION['csrf_token'];
}

/**
 * Get CSRF token
 * @return string
 */
function getCSRFToken() {
    return $_SESSION['csrf_token'] ?? '';
}

/**
 * Verify CSRF token
 * @param string $token
 * @return bool
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Create CSRF token input field
 * @return string
 */
function csrfTokenField() {
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(generateCSRFToken()) . '">';
}

// =====================================================
// API TOKEN (Optional - untuk API authentication)
// =====================================================

/**
 * Verify API token
 * @param string $token
 * @return array|false
 */
function verifyAPIToken($token) {
    global $conn;
    
    if (empty($token)) {
        return false;
    }
    
    $stmt = prepareStatement(
        "SELECT u.id, u.name, u.email, u.role 
         FROM users u 
         WHERE u.api_token = ? AND u.status = ?",
        [$token, STATUS_ACTIVE]
    );
    
    if (!$stmt || !executeStatement($stmt)) {
        return false;
    }
    
    return getRow($stmt);
}

// =====================================================
// USER STATUS CHECK
// =====================================================

/**
 * Check if user account is active
 * @param string $status
 * @return bool
 */
function isAccountActive($status) {
    return $status === STATUS_ACTIVE;
}

/**
 * Check if user account is suspended
 * @param string $status
 * @return bool
 */
function isAccountSuspended($status) {
    return $status === STATUS_SUSPENDED;
}

?>