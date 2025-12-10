<?php
/**
 * SkillSync - User Model
 * Model untuk mengelola data pengguna dan profil
 */

class User {
    private $conn;
    private $table = 'users';
    private $profile_table = 'user_profiles';
    private $skills_table = 'skills';
    private $interests_table = 'interests';

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // =====================================================
    // REGISTER & LOGIN
    // =====================================================

    /**
     * Register pengguna baru
     * @param array $data
     * @return array
     */
    public function register($data) {
        try {
            $this->conn->begin_transaction();

            // Insert ke tabel users
            $stmt = $this->conn->prepare(
                "INSERT INTO {$this->table} (name, email, password, role, faculty, status) 
                 VALUES (?, ?, ?, ?, ?, ?)"
            );

            if (!$stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $hashed_password = password_hash($data['password'], PASSWORD_BCRYPT);
            $role = $data['role'] ?? ROLE_MAHASISWA;
            $status = STATUS_ACTIVE;

            $stmt->bind_param(
                'ssssss',
                $data['name'],
                $data['email'],
                $hashed_password,
                $role,
                $data['faculty'],
                $status
            );

            if (!$stmt->execute()) {
                throw new Exception("Register gagal: " . $stmt->error);
            }

            $user_id = $this->conn->insert_id;

            // Insert ke tabel user_profiles
            $profile_stmt = $this->conn->prepare(
                "INSERT INTO {$this->profile_table} (user_id, availability_status, academic_year) 
                 VALUES (?, ?, ?)"
            );

            if (!$profile_stmt) {
                throw new Exception("Prepare profile statement error: " . $this->conn->error);
            }

            $availability = AVAILABILITY_AVAILABLE;
            $academic_year = $data['academic_year'] ?? date('Y');

            $profile_stmt->bind_param('isi', $user_id, $availability, $academic_year);

            if (!$profile_stmt->execute()) {
                throw new Exception("Gagal membuat profil: " . $profile_stmt->error);
            }

            // Add skills jika ada
            if (!empty($data['skills']) && is_array($data['skills'])) {
                foreach ($data['skills'] as $skill) {
                    $this->addSkill($user_id, $skill['skill_name'], $skill['proficiency_level'] ?? PROFICIENCY_BEGINNER);
                }
            }

            // Add interests jika ada
            if (!empty($data['interests']) && is_array($data['interests'])) {
                foreach ($data['interests'] as $interest) {
                    $this->addInterest($user_id, $interest['interest_name'], $interest['category'] ?? '');
                }
            }

            $this->conn->commit();

            return [
                'success' => true,
                'user_id' => $user_id,
                'message' => 'Registrasi berhasil!'
            ];

        } catch (Exception $e) {
            $this->conn->rollback();
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Login pengguna
     * @param string $email
     * @param string $password
     * @return array
     */
    public function login($email, $password) {
        try {
            $stmt = $this->conn->prepare(
                "SELECT id, name, email, password, role, faculty, status 
                 FROM {$this->table} 
                 WHERE email = ?"
            );

            if (!$stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $stmt->bind_param('s', $email);

            if (!$stmt->execute()) {
                throw new Exception("Login gagal: " . $stmt->error);
            }

            $result = $stmt->get_result();

            if ($result->num_rows === 0) {
                return [
                    'success' => false,
                    'message' => 'Email atau password salah!'
                ];
            }

            $user = $result->fetch_assoc();

            // Verify password
            if (!password_verify($password, $user['password'])) {
                return [
                    'success' => false,
                    'message' => 'Email atau password salah!'
                ];
            }

            // Check account status
            if ($user['status'] === STATUS_SUSPENDED) {
                return [
                    'success' => false,
                    'message' => 'Akun Anda telah ditangguhkan. Hubungi admin untuk informasi lebih lanjut.'
                ];
            }

            if ($user['status'] !== STATUS_ACTIVE) {
                return [
                    'success' => false,
                    'message' => 'Akun Anda tidak aktif!'
                ];
            }

            // Remove password from result
            unset($user['password']);

            return [
                'success' => true,
                'user' => $user,
                'message' => 'Login berhasil!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    // =====================================================
    // GET USER DATA
    // =====================================================

    /**
     * Get user by ID
     * @param int $id
     * @return array|null
     */
    public function getUserById($id) {
        $stmt = $this->conn->prepare(
            "SELECT u.*, up.bio, up.phone, up.address, up.city, up.profile_photo, 
                    up.availability_status, up.availability_hours, up.academic_year, up.gpa, up.gender
             FROM {$this->table} u
             LEFT JOIN {$this->profile_table} up ON u.id = up.user_id
             WHERE u.id = ?"
        );

        if (!$stmt) {
            return null;
        }

        $stmt->bind_param('i', $id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            return null;
        }

        return $result->fetch_assoc();
    }

    /**
     * Get user by email
     * @param string $email
     * @return array|null
     */
    public function getUserByEmail($email) {
        $stmt = $this->conn->prepare(
            "SELECT u.*, up.bio, up.phone, up.address, up.city, up.profile_photo,
                    up.availability_status, up.availability_hours, up.academic_year, up.gpa
             FROM {$this->table} u
             LEFT JOIN {$this->profile_table} up ON u.id = up.user_id
             WHERE u.email = ?"
        );

        if (!$stmt) {
            return null;
        }

        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            return null;
        }

        return $result->fetch_assoc();
    }

    /**
     * Get all users dengan filter
     * @param string $role
     * @param string $status
     * @param string $faculty
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getAllUsers($role = '', $status = STATUS_ACTIVE, $faculty = '', $limit = 10, $offset = 0) {
        $query = "SELECT u.*, up.profile_photo, up.availability_status, up.gpa
                  FROM {$this->table} u
                  LEFT JOIN {$this->profile_table} up ON u.id = up.user_id
                  WHERE 1=1";

        if (!empty($role)) {
            $query .= " AND u.role = '" . $this->conn->real_escape_string($role) . "'";
        }

        if (!empty($status)) {
            $query .= " AND u.status = '" . $this->conn->real_escape_string($status) . "'";
        }

        if (!empty($faculty)) {
            $query .= " AND u.faculty = '" . $this->conn->real_escape_string($faculty) . "'";
        }

        $query .= " ORDER BY u.created_at DESC LIMIT {$limit} OFFSET {$offset}";

        $result = $this->conn->query($query);

        if (!$result) {
            return [];
        }

        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }

        return $users;
    }

    /**
     * Count users dengan filter
     * @param string $role
     * @param string $status
     * @return int
     */
    public function countUsers($role = '', $status = STATUS_ACTIVE) {
        $query = "SELECT COUNT(*) as total FROM {$this->table} WHERE 1=1";

        if (!empty($role)) {
            $query .= " AND role = '" . $this->conn->real_escape_string($role) . "'";
        }

        if (!empty($status)) {
            $query .= " AND status = '" . $this->conn->real_escape_string($status) . "'";
        }

        $result = $this->conn->query($query);

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['total'];
        }

        return 0;
    }

    /**
     * Check if email exists
     * @param string $email
     * @param int $exclude_id (optional)
     * @return bool
     */
    public function emailExists($email, $exclude_id = null) {
        $query = "SELECT id FROM {$this->table} WHERE email = '" . $this->conn->real_escape_string($email) . "'";

        if ($exclude_id) {
            $query .= " AND id != {$exclude_id}";
        }

        $result = $this->conn->query($query);

        return $result && $result->num_rows > 0;
    }

    // =====================================================
    // UPDATE USER PROFILE
    // =====================================================

    /**
     * Update profile user
     * @param int $user_id
     * @param array $data
     * @return array
     */
    public function updateProfile($user_id, $data) {
        try {
            $this->conn->begin_transaction();

            // Update tabel users
            if (isset($data['name']) || isset($data['faculty'])) {
                $updates = [];
                $params = [];
                $types = '';

                if (isset($data['name'])) {
                    $updates[] = "name = ?";
                    $params[] = $data['name'];
                    $types .= 's';
                }

                if (isset($data['faculty'])) {
                    $updates[] = "faculty = ?";
                    $params[] = $data['faculty'];
                    $types .= 's';
                }

                if (!empty($updates)) {
                    $updates[] = "updated_at = NOW()";
                    $query = "UPDATE {$this->table} SET " . implode(", ", $updates) . " WHERE id = ?";
                    $params[] = $user_id;
                    $types .= 'i';

                    $stmt = $this->conn->prepare($query);
                    $stmt->bind_param($types, ...$params);

                    if (!$stmt->execute()) {
                        throw new Exception("Update user gagal: " . $stmt->error);
                    }
                }
            }

            // Update profile
            if (isset($data['bio']) || isset($data['phone']) || isset($data['address']) || 
                isset($data['city']) || isset($data['gender']) || isset($data['profile_photo']) ||
                isset($data['availability_status']) || isset($data['availability_hours']) ||
                isset($data['academic_year']) || isset($data['gpa'])) {

                $updates = [];
                $params = [];
                $types = '';

                if (isset($data['bio'])) {
                    $updates[] = "bio = ?";
                    $params[] = $data['bio'];
                    $types .= 's';
                }

                if (isset($data['phone'])) {
                    $updates[] = "phone = ?";
                    $params[] = $data['phone'];
                    $types .= 's';
                }

                if (isset($data['address'])) {
                    $updates[] = "address = ?";
                    $params[] = $data['address'];
                    $types .= 's';
                }

                if (isset($data['city'])) {
                    $updates[] = "city = ?";
                    $params[] = $data['city'];
                    $types .= 's';
                }

                if (isset($data['gender'])) {
                    $updates[] = "gender = ?";
                    $params[] = $data['gender'];
                    $types .= 's';
                }

                if (isset($data['profile_photo'])) {
                    $updates[] = "profile_photo = ?";
                    $params[] = $data['profile_photo'];
                    $types .= 's';
                }

                if (isset($data['availability_status'])) {
                    $updates[] = "availability_status = ?";
                    $params[] = $data['availability_status'];
                    $types .= 's';
                }

                if (isset($data['availability_hours'])) {
                    $updates[] = "availability_hours = ?";
                    $params[] = $data['availability_hours'];
                    $types .= 'i';
                }

                if (isset($data['academic_year'])) {
                    $updates[] = "academic_year = ?";
                    $params[] = $data['academic_year'];
                    $types .= 'i';
                }

                if (isset($data['gpa'])) {
                    $updates[] = "gpa = ?";
                    $params[] = $data['gpa'];
                    $types .= 'd';
                }

                if (!empty($updates)) {
                    $updates[] = "updated_at = NOW()";
                    $query = "UPDATE {$this->profile_table} SET " . implode(", ", $updates) . " WHERE user_id = ?";
                    $params[] = $user_id;
                    $types .= 'i';

                    $stmt = $this->conn->prepare($query);
                    $stmt->bind_param($types, ...$params);

                    if (!$stmt->execute()) {
                        throw new Exception("Update profile gagal: " . $stmt->error);
                    }
                }
            }

            $this->conn->commit();

            return [
                'success' => true,
                'message' => 'Profil berhasil diperbarui!'
            ];

        } catch (Exception $e) {
            $this->conn->rollback();
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Change password
     * @param int $user_id
     * @param string $old_password
     * @param string $new_password
     * @return array
     */
    public function changePassword($user_id, $old_password, $new_password) {
        try {
            // Get current password
            $stmt = $this->conn->prepare("SELECT password FROM {$this->table} WHERE id = ?");
            $stmt->bind_param('i', $user_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows === 0) {
                return [
                    'success' => false,
                    'message' => 'User tidak ditemukan!'
                ];
            }

            $user = $result->fetch_assoc();

            // Verify old password
            if (!password_verify($old_password, $user['password'])) {
                return [
                    'success' => false,
                    'message' => 'Password lama salah!'
                ];
            }

            // Hash new password
            $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);

            // Update password
            $update_stmt = $this->conn->prepare(
                "UPDATE {$this->table} SET password = ?, updated_at = NOW() WHERE id = ?"
            );
            $update_stmt->bind_param('si', $hashed_password, $user_id);

            if (!$update_stmt->execute()) {
                throw new Exception("Gagal mengubah password: " . $update_stmt->error);
            }

            return [
                'success' => true,
                'message' => 'Password berhasil diubah!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    // =====================================================
    // SKILLS MANAGEMENT
    // =====================================================

    /**
     * Add skill untuk user
     * @param int $user_id
     * @param string $skill_name
     * @param string $proficiency_level
     * @param float $years_of_experience
     * @return array
     */
    public function addSkill($user_id, $skill_name, $proficiency_level = PROFICIENCY_BEGINNER, $years_of_experience = 0) {
        try {
            $stmt = $this->conn->prepare(
                "INSERT INTO {$this->skills_table} (user_id, skill_name, proficiency_level, years_of_experience)
                 VALUES (?, ?, ?, ?)"
            );

            if (!$stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $stmt->bind_param('issd', $user_id, $skill_name, $proficiency_level, $years_of_experience);

            if (!$stmt->execute()) {
                throw new Exception("Gagal menambah skill: " . $stmt->error);
            }

            return [
                'success' => true,
                'skill_id' => $this->conn->insert_id,
                'message' => 'Skill berhasil ditambahkan!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Get skills user
     * @param int $user_id
     * @return array
     */
    public function getSkills($user_id) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM {$this->skills_table} WHERE user_id = ? ORDER BY proficiency_level DESC"
        );

        if (!$stmt) {
            return [];
        }

        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $skills = [];
        while ($row = $result->fetch_assoc()) {
            $skills[] = $row;
        }

        return $skills;
    }

    /**
     * Update skill
     * @param int $skill_id
     * @param array $data
     * @return array
     */
    public function updateSkill($skill_id, $data) {
        try {
            $updates = [];
            $params = [];
            $types = '';

            if (isset($data['skill_name'])) {
                $updates[] = "skill_name = ?";
                $params[] = $data['skill_name'];
                $types .= 's';
            }

            if (isset($data['proficiency_level'])) {
                $updates[] = "proficiency_level = ?";
                $params[] = $data['proficiency_level'];
                $types .= 's';
            }

            if (isset($data['years_of_experience'])) {
                $updates[] = "years_of_experience = ?";
                $params[] = $data['years_of_experience'];
                $types .= 'd';
            }

            if (empty($updates)) {
                return [
                    'success' => false,
                    'message' => 'Tidak ada data untuk diupdate!'
                ];
            }

            $params[] = $skill_id;
            $types .= 'i';

            $query = "UPDATE {$this->skills_table} SET " . implode(", ", $updates) . " WHERE id = ?";

            $stmt = $this->conn->prepare($query);
            $stmt->bind_param($types, ...$params);

            if (!$stmt->execute()) {
                throw new Exception("Gagal update skill: " . $stmt->error);
            }

            return [
                'success' => true,
                'message' => 'Skill berhasil diupdate!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Delete skill
     * @param int $skill_id
     * @return array
     */
    public function deleteSkill($skill_id) {
        try {
            $stmt = $this->conn->prepare("DELETE FROM {$this->skills_table} WHERE id = ?");

            if (!$stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $stmt->bind_param('i', $skill_id);

            if (!$stmt->execute()) {
                throw new Exception("Gagal menghapus skill: " . $stmt->error);
            }

            return [
                'success' => true,
                'message' => 'Skill berhasil dihapus!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    // =====================================================
    // INTERESTS MANAGEMENT
    // =====================================================

    /**
     * Add interest untuk user
     * @param int $user_id
     * @param string $interest_name
     * @param string $category
     * @return array
     */
    public function addInterest($user_id, $interest_name, $category = '') {
        try {
            $stmt = $this->conn->prepare(
                "INSERT INTO {$this->interests_table} (user_id, interest_name, category)
                 VALUES (?, ?, ?)"
            );

            if (!$stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $stmt->bind_param('iss', $user_id, $interest_name, $category);

            if (!$stmt->execute()) {
                throw new Exception("Gagal menambah interest: " . $stmt->error);
            }

            return [
                'success' => true,
                'interest_id' => $this->conn->insert_id,
                'message' => 'Interest berhasil ditambahkan!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Get interests user
     * @param int $user_id
     * @return array
     */
    public function getInterests($user_id) {
        $stmt = $this->conn->prepare(
            "SELECT * FROM {$this->interests_table} WHERE user_id = ? ORDER BY created_at DESC"
        );

        if (!$stmt) {
            return [];
        }

        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $interests = [];
        while ($row = $result->fetch_assoc()) {
            $interests[] = $row;
        }

        return $interests;
    }

    /**
     * Delete interest
     * @param int $interest_id
     * @return array
     */
    public function deleteInterest($interest_id) {
        try {
            $stmt = $this->conn->prepare("DELETE FROM {$this->interests_table} WHERE id = ?");

            if (!$stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $stmt->bind_param('i', $interest_id);

            if (!$stmt->execute()) {
                throw new Exception("Gagal menghapus interest: " . $stmt->error);
            }

            return [
                'success' => true,
                'message' => 'Interest berhasil dihapus!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    // =====================================================
    // USER STATUS MANAGEMENT (ADMIN)
    // =====================================================

    /**
     * Change user status
     * @param int $user_id
     * @param string $status
     * @return array
     */
    public function changeStatus($user_id, $status) {
        try {
            $stmt = $this->conn->prepare(
                "UPDATE {$this->table} SET status = ?, updated_at = NOW() WHERE id = ?"
            );

            if (!$stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $stmt->bind_param('si', $status, $user_id);

            if (!$stmt->execute()) {
                throw new Exception("Gagal mengubah status: " . $stmt->error);
            }

            return [
                'success' => true,
                'message' => 'Status berhasil diubah!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Delete user (soft delete)
     * @param int $user_id
     * @return array
     */
    public function deleteUser($user_id) {
        return $this->changeStatus($user_id, STATUS_INACTIVE);
    }

    /**
     * Get user statistics (untuk dashboard admin)
     * @return array
     */
    public function getUserStats() {
        $stats = [
            'total_users' => 0,
            'total_mahasiswa' => 0,
            'total_admin' => 0,
            'active_users' => 0,
            'inactive_users' => 0
        ];

        // Total users
        $result = $this->conn->query("SELECT COUNT(*) as total FROM {$this->table}");
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['total_users'] = $row['total'];
        }

        // Total mahasiswa
        $result = $this->conn->query("SELECT COUNT(*) as total FROM {$this->table} WHERE role = 'mahasiswa'");
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['total_mahasiswa'] = $row['total'];
        }

        // Total admin
        $result = $this->conn->query("SELECT COUNT(*) as total FROM {$this->table} WHERE role = 'admin'");
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['total_admin'] = $row['total'];
        }

        // Active users
        $result = $this->conn->query("SELECT COUNT(*) as total FROM {$this->table} WHERE status = 'active'");
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['active_users'] = $row['total'];
        }

        // Inactive users
        $result = $this->conn->query("SELECT COUNT(*) as total FROM {$this->table} WHERE status = 'inactive'");
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['inactive_users'] = $row['total'];
        }

        return $stats;
    }
}

?>