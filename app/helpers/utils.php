<?php
/**
 * SkillSync - Utils Helper
 * Fungsi-fungsi umum dan utility
 */

class Utils {

    // =====================================================
    // DATE & TIME UTILITIES
    // =====================================================

    /**
     * Format date to Indonesian format
     * @param string $date
     * @param string $format
     * @return string
     */
    public static function formatDate($date, $format = 'd M Y') {
        $timestamps = strtotime($date);
        
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $month = $months[date('n', $timestamps)];

        switch ($format) {
            case 'd M Y':
                return date('d', $timestamps) . ' ' . $month . ' ' . date('Y', $timestamps);
            case 'd/m/Y':
                return date('d/m/Y', $timestamps);
            case 'Y-m-d':
                return date('Y-m-d', $timestamps);
            case 'H:i':
                return date('H:i', $timestamps);
            case 'd M Y H:i':
                return date('d', $timestamps) . ' ' . $month . ' ' . date('Y H:i', $timestamps);
            default:
                return date($format, $timestamps);
        }
    }

    /**
     * Format time to readable format (e.g., "2 jam yang lalu")
     * @param string $date
     * @return string
     */
    public static function formatTimeAgo($date) {
        $timestamp = strtotime($date);
        $now = time();
        $diff = $now - $timestamp;

        if ($diff < 0) {
            return 'Baru saja';
        }

        if ($diff < 60) {
            return 'Baru saja';
        }

        if ($diff < 3600) {
            $minutes = floor($diff / 60);
            return $minutes . ' menit yang lalu';
        }

        if ($diff < 86400) {
            $hours = floor($diff / 3600);
            return $hours . ' jam yang lalu';
        }

        if ($diff < 604800) {
            $days = floor($diff / 86400);
            return $days . ' hari yang lalu';
        }

        if ($diff < 2592000) {
            $weeks = floor($diff / 604800);
            return $weeks . ' minggu yang lalu';
        }

        if ($diff < 31536000) {
            $months = floor($diff / 2592000);
            return $months . ' bulan yang lalu';
        }

        $years = floor($diff / 31536000);
        return $years . ' tahun yang lalu';
    }

    /**
     * Get remaining time (e.g., "2 hari lagi")
     * @param string $deadline
     * @return string
     */
    public static function getTimeRemaining($deadline) {
        $timestamp = strtotime($deadline);
        $now = time();
        $diff = $timestamp - $now;

        if ($diff < 0) {
            return 'Sudah terlewat';
        }

        if ($diff < 60) {
            return 'Kurang dari 1 menit';
        }

        if ($diff < 3600) {
            $minutes = ceil($diff / 60);
            return $minutes . ' menit lagi';
        }

        if ($diff < 86400) {
            $hours = ceil($diff / 3600);
            return $hours . ' jam lagi';
        }

        if ($diff < 604800) {
            $days = ceil($diff / 86400);
            return $days . ' hari lagi';
        }

        $weeks = ceil($diff / 604800);
        return $weeks . ' minggu lagi';
    }

    // =====================================================
    // STRING UTILITIES
    // =====================================================

    /**
     * Truncate string
     * @param string $string
     * @param int $length
     * @param string $suffix
     * @return string
     */
    public static function truncate($string, $length = 100, $suffix = '...') {
        if (strlen($string) <= $length) {
            return $string;
        }

        return substr($string, 0, $length) . $suffix;
    }

    /**
     * Generate slug from string
     * @param string $string
     * @return string
     */
    public static function generateSlug($string) {
        $string = strtolower(trim($string));
        $string = preg_replace('/[^a-z0-9-]/', '-', $string);
        $string = preg_replace('/-+/', '-', $string);
        $string = trim($string, '-');

        return $string;
    }

    /**
     * Generate random string
     * @param int $length
     * @return string
     */
    public static function generateRandomString($length = 32) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $string = '';

        for ($i = 0; $i < $length; $i++) {
            $string .= $characters[rand(0, strlen($characters) - 1)];
        }

        return $string;
    }

    /**
     * Generate unique ID
     * @param string $prefix
     * @return string
     */
    public static function generateUniqueId($prefix = '') {
        $prefix = $prefix ? $prefix . '_' : '';
        return $prefix . time() . '_' . rand(10000, 99999);
    }

    /**
     * Highlight keywords in text
     * @param string $text
     * @param string $keyword
     * @return string
     */
    public static function highlightKeyword($text, $keyword) {
        return preg_replace(
            '/(' . preg_quote($keyword, '/') . ')/i',
            '<mark>$1</mark>',
            $text
        );
    }

    // =====================================================
    // NUMBER UTILITIES
    // =====================================================

    /**
     * Format number to Indonesian format
     * @param float $number
     * @param int $decimals
     * @return string
     */
    public static function formatNumber($number, $decimals = 0) {
        return number_format($number, $decimals, ',', '.');
    }

    /**
     * Format currency
     * @param float $amount
     * @return string
     */
    public static function formatCurrency($amount) {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }

    /**
     * Calculate percentage
     * @param float $value
     * @param float $total
     * @return float
     */
    public static function calculatePercentage($value, $total) {
        if ($total == 0) {
            return 0;
        }

        return round(($value / $total) * 100, 2);
    }

    /**
     * Get progress bar color based on percentage
     * @param float $percentage
     * @return string
     */
    public static function getProgressColor($percentage) {
        if ($percentage >= 75) {
            return 'success';
        } elseif ($percentage >= 50) {
            return 'info';
        } elseif ($percentage >= 25) {
            return 'warning';
        } else {
            return 'danger';
        }
    }

    // =====================================================
    // ARRAY UTILITIES
    // =====================================================

    /**
     * Sort array by key
     * @param array $array
     * @param string $key
     * @param string $order
     * @return array
     */
    public static function sortByKey($array, $key, $order = 'ASC') {
        usort($array, function($a, $b) use ($key, $order) {
            $order = strtoupper($order);
            
            if (!isset($a[$key]) || !isset($b[$key])) {
                return 0;
            }

            $comparison = strcmp($a[$key], $b[$key]);

            return ($order === 'DESC') ? -$comparison : $comparison;
        });

        return $array;
    }

    /**
     * Group array by key
     * @param array $array
     * @param string $key
     * @return array
     */
    public static function groupByKey($array, $key) {
        $grouped = [];

        foreach ($array as $item) {
            if (isset($item[$key])) {
                $group_key = $item[$key];
                if (!isset($grouped[$group_key])) {
                    $grouped[$group_key] = [];
                }
                $grouped[$group_key][] = $item;
            }
        }

        return $grouped;
    }

    /**
     * Filter array by condition
     * @param array $array
     * @param string $key
     * @param mixed $value
     * @return array
     */
    public static function filterByValue($array, $key, $value) {
        return array_filter($array, function($item) use ($key, $value) {
            return isset($item[$key]) && $item[$key] === $value;
        });
    }

    /**
     * Extract column from array
     * @param array $array
     * @param string $column
     * @return array
     */
    public static function extractColumn($array, $column) {
        return array_map(function($item) use ($column) {
            return $item[$column] ?? null;
        }, $array);
    }

    // =====================================================
    // EMAIL UTILITIES
    // =====================================================

    /**
     * Send email
     * @param string $to
     * @param string $subject
     * @param string $message
     * @param string $from
     * @param array $attachments
     * @return bool
     */
    public static function sendEmail($to, $subject, $message, $from = null, $attachments = []) {
        try {
            $from = $from ?? APP_EMAIL;
            
            $headers = "MIME-Version: 1.0" . "\r\n";
            $headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
            $headers .= "From: " . $from . "\r\n";

            return mail($to, $subject, $message, $headers);
        } catch (Exception $e) {
            error_log("Email send error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send welcome email
     * @param string $email
     * @param string $name
     * @return bool
     */
    public static function sendWelcomeEmail($email, $name) {
        $subject = 'Selamat Datang di SkillSync!';
        
        $message = "
        <html>
            <head>
                <title>Selamat Datang</title>
            </head>
            <body>
                <h2>Selamat Datang, {$name}!</h2>
                <p>Terima kasih telah mendaftar di SkillSync. Kami senang memiliki Anda dalam komunitas kami.</p>
                <p>Mari mulai membuat proyek tim yang hebat dan mengembangkan keterampilan Anda bersama rekan-rekan seperjuangan.</p>
                <p>Jika Anda memiliki pertanyaan, jangan ragu untuk menghubungi kami.</p>
                <br>
                <p>Salam,</p>
                <p>Tim SkillSync</p>
            </body>
        </html>";

        return self::sendEmail($email, $subject, $message);
    }

    /**
     * Send notification email
     * @param string $email
     * @param string $subject
     * @param string $message
     * @return bool
     */
    public static function sendNotificationEmail($email, $subject, $message) {
        $html_message = "
        <html>
            <head>
                <title>{$subject}</title>
            </head>
            <body>
                <p>{$message}</p>
            </body>
        </html>";

        return self::sendEmail($email, $subject, $html_message);
    }

    // =====================================================
    // LOGGING UTILITIES
    // =====================================================

    /**
     * Log activity
     * @param string $activity
     * @param string $level
     * @return void
     */
    public static function logActivity($activity, $level = 'info') {
        $log_file = LOG_PATH . date('Y-m-d') . '.log';
        $timestamp = date('Y-m-d H:i:s');
        $log_message = "[{$timestamp}] [{$level}] {$activity}" . PHP_EOL;

        if (!file_exists(LOG_PATH)) {
            mkdir(LOG_PATH, 0755, true);
        }

        file_put_contents($log_file, $log_message, FILE_APPEND);
    }

    /**
     * Log error
     * @param string $error
     * @param Exception $exception
     * @return void
     */
    public static function logError($error, $exception = null) {
        $message = $error;
        if ($exception) {
            $message .= " | " . $exception->getMessage() . " | " . $exception->getFile() . ":" . $exception->getLine();
        }

        self::logActivity($message, 'error');
    }

    /**
     * Get logs
     * @param string $date
     * @return array
     */
    public static function getLogs($date = null) {
        $date = $date ?? date('Y-m-d');
        $log_file = LOG_PATH . $date . '.log';

        if (!file_exists($log_file)) {
            return [];
        }

        $lines = file($log_file);
        $logs = [];

        foreach ($lines as $line) {
            if (!empty(trim($line))) {
                $logs[] = trim($line);
            }
        }

        return $logs;
    }

    // =====================================================
    // RESPONSE UTILITIES
    // =====================================================

    /**
     * Send JSON response
     * @param bool $success
     * @param string $message
     * @param array $data
     * @param int $status_code
     * @return void
     */
    public static function sendResponse($success, $message = '', $data = [], $status_code = 200) {
        header('Content-Type: application/json');
        http_response_code($status_code);

        $response = [
            'success' => $success,
            'message' => $message,
            'data' => $data
        ];

        echo json_encode($response);
        exit;
    }

    /**
     * Send success response
     * @param string $message
     * @param array $data
     * @return void
     */
    public static function sendSuccess($message = 'Berhasil', $data = []) {
        self::sendResponse(true, $message, $data, 200);
    }

    /**
     * Send error response
     * @param string $message
     * @param int $status_code
     * @return void
     */
    public static function sendError($message = 'Gagal', $status_code = 400) {
        self::sendResponse(false, $message, [], $status_code);
    }

    /**
     * Send validation error response
     * @param array $errors
     * @return void
     */
    public static function sendValidationError($errors) {
        self::sendResponse(false, 'Validasi gagal', $errors, 422);
    }

    // =====================================================
    // SECURITY UTILITIES
    // =====================================================

    /**
     * Hash string
     * @param string $string
     * @return string
     */
    public static function hash($string) {
        return hash('sha256', $string);
    }

    /**
     * Generate CSRF token
     * @return string
     */
    public static function generateCSRFToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    /**
     * Verify CSRF token
     * @param string $token
     * @return bool
     */
    public static function verifyCSRFToken($token) {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * Encrypt string
     * @param string $string
     * @param string $key
     * @return string
     */
    public static function encrypt($string, $key = ENCRYPTION_KEY) {
        $cipher = 'AES-256-CBC';
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length($cipher));
        $encrypted = openssl_encrypt($string, $cipher, $key, 0, $iv);

        return base64_encode($iv . $encrypted);
    }

    /**
     * Decrypt string
     * @param string $string
     * @param string $key
     * @return string
     */
    public static function decrypt($string, $key = ENCRYPTION_KEY) {
        $cipher = 'AES-256-CBC';
        $data = base64_decode($string);
        $iv_length = openssl_cipher_iv_length($cipher);
        $iv = substr($data, 0, $iv_length);
        $encrypted = substr($data, $iv_length);

        return openssl_decrypt($encrypted, $cipher, $key, 0, $iv);
    }

    // =====================================================
    // MISC UTILITIES
    // =====================================================

    /**
     * Get client IP
     * @return string
     */
    public static function getClientIP() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            return $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ips = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
            return trim($ips[0]);
        } else {
            return $_SERVER['REMOTE_ADDR'];
        }
    }

    /**
     * Get user agent
     * @return string
     */
    public static function getUserAgent() {
        return $_SERVER['HTTP_USER_AGENT'] ?? '';
    }

    /**
     * Check if mobile
     * @return bool
     */
    public static function isMobile() {
        return preg_match('/Mobile|Android|iPhone/', $_SERVER['HTTP_USER_AGENT'] ?? '');
    }

    /**
     * Get request method
     * @return string
     */
    public static function getRequestMethod() {
        return strtoupper($_SERVER['REQUEST_METHOD']);
    }

    /**
     * Redirect to URL
     * @param string $url
     * @return void
     */
    public static function redirect($url) {
        header("Location: {$url}");
        exit;
    }

    /**
     * Get current URL
     * @return string
     */
    public static function getCurrentURL() {
        return $_SERVER['REQUEST_URI'];
    }

    /**
     * Get base URL
     * @return string
     */
    public static function getBaseURL() {
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
        $domain = $_SERVER['HTTP_HOST'];
        return $protocol . $domain;
    }
}

?>