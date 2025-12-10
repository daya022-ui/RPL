<?php
/**
 * SkillSync - Validation Helper
 * Fungsi-fungsi untuk validasi data
 */

class Validation {

    // =====================================================
    // USER VALIDATION
    // =====================================================

    /**
     * Validate email
     * @param string $email
     * @return bool
     */
    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Validate password strength
     * @param string $password
     * @return array
     */
    public static function validatePassword($password) {
        $errors = [];

        if (strlen($password) < 8) {
            $errors[] = 'Password minimal 8 karakter';
        }

        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = 'Password harus mengandung minimal 1 huruf besar';
        }

        if (!preg_match('/[a-z]/', $password)) {
            $errors[] = 'Password harus mengandung minimal 1 huruf kecil';
        }

        if (!preg_match('/[0-9]/', $password)) {
            $errors[] = 'Password harus mengandung minimal 1 angka';
        }

        if (!preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password)) {
            $errors[] = 'Password harus mengandung minimal 1 karakter spesial (!@#$%^&*)';
        }

        return [
            'valid' => count($errors) === 0,
            'errors' => $errors
        ];
    }

    /**
     * Validate phone number
     * @param string $phone
     * @return bool
     */
    public static function validatePhoneNumber($phone) {
        // Indonesia phone format
        $phone = preg_replace('/\D/', '', $phone);
        
        // Check if starts with 62 or 0
        if (substr($phone, 0, 2) !== '62' && substr($phone, 0, 1) !== '0') {
            return false;
        }

        // Check length (10-12 digits)
        return strlen($phone) >= 10 && strlen($phone) <= 12;
    }

    /**
     * Validate URL
     * @param string $url
     * @return bool
     */
    public static function validateUrl($url) {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }

    /**
     * Validate registration data
     * @param array $data
     * @return array
     */
    public static function validateRegistration($data) {
        $errors = [];

        // Name
        if (empty($data['name'])) {
            $errors['name'] = 'Nama tidak boleh kosong';
        } elseif (strlen($data['name']) < 3) {
            $errors['name'] = 'Nama minimal 3 karakter';
        } elseif (strlen($data['name']) > 100) {
            $errors['name'] = 'Nama maksimal 100 karakter';
        }

        // Email
        if (empty($data['email'])) {
            $errors['email'] = 'Email tidak boleh kosong';
        } elseif (!self::validateEmail($data['email'])) {
            $errors['email'] = 'Format email tidak valid';
        }

        // Password
        if (empty($data['password'])) {
            $errors['password'] = 'Password tidak boleh kosong';
        } else {
            $password_validation = self::validatePassword($data['password']);
            if (!$password_validation['valid']) {
                $errors['password'] = implode(', ', $password_validation['errors']);
            }
        }

        // Confirm Password
        if (empty($data['confirm_password'])) {
            $errors['confirm_password'] = 'Konfirmasi password tidak boleh kosong';
        } elseif ($data['password'] !== $data['confirm_password']) {
            $errors['confirm_password'] = 'Password tidak cocok';
        }

        // Faculty
        if (empty($data['faculty'])) {
            $errors['faculty'] = 'Fakultas tidak boleh kosong';
        }

        return [
            'valid' => count($errors) === 0,
            'errors' => $errors
        ];
    }

    // =====================================================
    // PROFILE VALIDATION
    // =====================================================

    /**
     * Validate profile update
     * @param array $data
     * @return array
     */
    public static function validateProfileUpdate($data) {
        $errors = [];

        if (isset($data['bio']) && strlen($data['bio']) > 500) {
            $errors['bio'] = 'Bio maksimal 500 karakter';
        }

        if (isset($data['phone']) && !empty($data['phone'])) {
            if (!self::validatePhoneNumber($data['phone'])) {
                $errors['phone'] = 'Nomor telepon tidak valid';
            }
        }

        if (isset($data['gpa']) && !empty($data['gpa'])) {
            $gpa = floatval($data['gpa']);
            if ($gpa < 0 || $gpa > 4) {
                $errors['gpa'] = 'GPA harus antara 0-4';
            }
        }

        if (isset($data['academic_year']) && !empty($data['academic_year'])) {
            if (!is_numeric($data['academic_year']) || strlen($data['academic_year']) !== 4) {
                $errors['academic_year'] = 'Tahun akademik tidak valid';
            }
        }

        return [
            'valid' => count($errors) === 0,
            'errors' => $errors
        ];
    }

    // =====================================================
    // TEAM VALIDATION
    // =====================================================

    /**
     * Validate team creation
     * @param array $data
     * @return array
     */
    public static function validateTeamCreation($data) {
        $errors = [];

        if (empty($data['team_name'])) {
            $errors['team_name'] = 'Nama tim tidak boleh kosong';
        } elseif (strlen($data['team_name']) < 3) {
            $errors['team_name'] = 'Nama tim minimal 3 karakter';
        } elseif (strlen($data['team_name']) > 100) {
            $errors['team_name'] = 'Nama tim maksimal 100 karakter';
        }

        if (isset($data['description']) && strlen($data['description']) > 500) {
            $errors['description'] = 'Deskripsi maksimal 500 karakter';
        }

        if (isset($data['max_members']) && !empty($data['max_members'])) {
            if (!is_numeric($data['max_members']) || $data['max_members'] < 2 || $data['max_members'] > 20) {
                $errors['max_members'] = 'Jumlah anggota maksimal antara 2-20 orang';
            }
        }

        return [
            'valid' => count($errors) === 0,
            'errors' => $errors
        ];
    }

    // =====================================================
    // PROJECT VALIDATION
    // =====================================================

    /**
     * Validate project creation
     * @param array $data
     * @return array
     */
    public static function validateProjectCreation($data) {
        $errors = [];

        if (empty($data['title'])) {
            $errors['title'] = 'Judul proyek tidak boleh kosong';
        } elseif (strlen($data['title']) < 5) {
            $errors['title'] = 'Judul proyek minimal 5 karakter';
        } elseif (strlen($data['title']) > 200) {
            $errors['title'] = 'Judul proyek maksimal 200 karakter';
        }

        if (isset($data['description']) && strlen($data['description']) > 2000) {
            $errors['description'] = 'Deskripsi maksimal 2000 karakter';
        }

        if (isset($data['start_date']) && isset($data['end_date'])) {
            if (strtotime($data['start_date']) >= strtotime($data['end_date'])) {
                $errors['dates'] = 'Tanggal mulai harus sebelum tanggal selesai';
            }
        }

        return [
            'valid' => count($errors) === 0,
            'errors' => $errors
        ];
    }

    // =====================================================
    // TASK VALIDATION
    // =====================================================

    /**
     * Validate task creation
     * @param array $data
     * @return array
     */
    public static function validateTaskCreation($data) {
        $errors = [];

        if (empty($data['title'])) {
            $errors['title'] = 'Judul task tidak boleh kosong';
        } elseif (strlen($data['title']) < 3) {
            $errors['title'] = 'Judul task minimal 3 karakter';
        } elseif (strlen($data['title']) > 200) {
            $errors['title'] = 'Judul task maksimal 200 karakter';
        }

        if (isset($data['deadline']) && !empty($data['deadline'])) {
            $deadline = strtotime($data['deadline']);
            if ($deadline < time()) {
                $errors['deadline'] = 'Deadline tidak boleh di masa lalu';
            }
        }

        if (isset($data['estimated_hours']) && !empty($data['estimated_hours'])) {
            if (!is_numeric($data['estimated_hours']) || $data['estimated_hours'] <= 0) {
                $errors['estimated_hours'] = 'Estimasi jam harus angka positif';
            }
        }

        if (isset($data['priority']) && !empty($data['priority'])) {
            $valid_priorities = [PRIORITY_LOW, PRIORITY_MEDIUM, PRIORITY_HIGH, PRIORITY_URGENT];
            if (!in_array($data['priority'], $valid_priorities)) {
                $errors['priority'] = 'Prioritas tidak valid';
            }
        }

        return [
            'valid' => count($errors) === 0,
            'errors' => $errors
        ];
    }

    // =====================================================
    // CHAT VALIDATION
    // =====================================================

    /**
     * Validate message
     * @param string $message
     * @return array
     */
    public static function validateMessage($message) {
        $errors = [];

        if (empty(trim($message))) {
            $errors['message'] = 'Pesan tidak boleh kosong';
        } elseif (strlen($message) > 5000) {
            $errors['message'] = 'Pesan maksimal 5000 karakter';
        }

        return [
            'valid' => count($errors) === 0,
            'errors' => $errors
        ];
    }

    // =====================================================
    // EVALUATION VALIDATION
    // =====================================================

    /**
     * Validate evaluation
     * @param array $data
     * @return array
     */
    public static function validateEvaluation($data) {
        $errors = [];

        if (empty($data['title'])) {
            $errors['title'] = 'Judul evaluasi tidak boleh kosong';
        } elseif (strlen($data['title']) < 5) {
            $errors['title'] = 'Judul evaluasi minimal 5 karakter';
        }

        if (empty($data['evaluation_type'])) {
            $errors['evaluation_type'] = 'Tipe evaluasi tidak boleh kosong';
        }

        if (isset($data['criteria']) && !is_array($data['criteria'])) {
            $errors['criteria'] = 'Format kriteria tidak valid';
        }

        return [
            'valid' => count($errors) === 0,
            'errors' => $errors
        ];
    }

    /**
     * Validate peer review
     * @param array $data
     * @return array
     */
    public static function validatePeerReview($data) {
        $errors = [];

        if (empty($data['score'])) {
            $errors['score'] = 'Skor tidak boleh kosong';
        } elseif (!is_numeric($data['score']) || $data['score'] < 0 || $data['score'] > 100) {
            $errors['score'] = 'Skor harus antara 0-100';
        }

        if (isset($data['feedback']) && strlen($data['feedback']) > 1000) {
            $errors['feedback'] = 'Feedback maksimal 1000 karakter';
        }

        return [
            'valid' => count($errors) === 0,
            'errors' => $errors
        ];
    }

    // =====================================================
    // GENERAL VALIDATION
    // =====================================================

    /**
     * Validate pagination
     * @param int $page
     * @param int $limit
     * @return array
     */
    public static function validatePagination($page, $limit = 10) {
        $errors = [];

        if (!is_numeric($page) || $page < 1) {
            $errors['page'] = 'Halaman harus angka positif';
        }

        if (!is_numeric($limit) || $limit < 1 || $limit > 100) {
            $errors['limit'] = 'Limit harus antara 1-100';
        }

        return [
            'valid' => count($errors) === 0,
            'errors' => $errors
        ];
    }

    /**
     * Validate date range
     * @param string $start_date
     * @param string $end_date
     * @return array
     */
    public static function validateDateRange($start_date, $end_date) {
        $errors = [];

        if (!strtotime($start_date)) {
            $errors['start_date'] = 'Format tanggal mulai tidak valid';
        }

        if (!strtotime($end_date)) {
            $errors['end_date'] = 'Format tanggal selesai tidak valid';
        }

        if (strtotime($start_date) > strtotime($end_date)) {
            $errors['dates'] = 'Tanggal mulai harus sebelum tanggal selesai';
        }

        return [
            'valid' => count($errors) === 0,
            'errors' => $errors
        ];
    }

    /**
     * Validate required fields
     * @param array $data
     * @param array $required_fields
     * @return array
     */
    public static function validateRequired($data, $required_fields) {
        $errors = [];

        foreach ($required_fields as $field) {
            if (empty($data[$field])) {
                $errors[$field] = ucfirst(str_replace('_', ' ', $field)) . ' tidak boleh kosong';
            }
        }

        return [
            'valid' => count($errors) === 0,
            'errors' => $errors
        ];
    }

    /**
     * Sanitize input
     * @param string $input
     * @return string
     */
    public static function sanitizeInput($input) {
        $input = trim($input);
        $input = stripslashes($input);
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
        return $input;
    }

    /**
     * Sanitize array input
     * @param array $data
     * @return array
     */
    public static function sanitizeArray($data) {
        $sanitized = [];

        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $sanitized[$key] = self::sanitizeArray($value);
            } else {
                $sanitized[$key] = self::sanitizeInput($value);
            }
        }

        return $sanitized;
    }
}

?>