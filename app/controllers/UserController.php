<?php
/**
 * SkillSync - User Controller
 * Controller untuk mengelola data user
 */

class UserController {
    private $conn;
    private $userModel;
    private $authController;

    public function __construct($conn) {
        $this->conn = $conn;
        $this->userModel = new User($conn);
        $this->authController = new AuthController($conn);
    }

    // =====================================================
    // GET PROFILE
    // =====================================================

    /**
     * Get current user profile
     * @return void
     */
    public function getProfile() {
        try {
            $user_id = $this->authController->getUserIdFromToken();
            
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            $user = $this->userModel->getUserById($user_id);
            if (!$user) {
                Utils::sendError('User tidak ditemukan', 404);
            }

            Utils::sendSuccess('Profile retrieved', [
                'user' => $user,
                'profile' => $this->userModel->getUserProfile($user_id),
                'skills' => $this->userModel->getUserSkills($user_id),
                'interests' => $this->userModel->getUserInterests($user_id),
                'stats' => $this->userModel->getUserStats($user_id)
            ]);

        } catch (Exception $e) {
            Utils::logError('Get profile error', $e);
            Utils::sendError('Gagal mengambil profil', 500);
        }
    }

    /**
     * Get user profile by ID
     * @return void
     */
    public function getUserProfile() {
        try {
            // Get user_id from query parameter
            $user_id = $_GET['user_id'] ?? null;

            if (!$user_id || !is_numeric($user_id)) {
                Utils::sendValidationError(['user_id' => 'User ID tidak valid']);
            }

            $user = $this->userModel->getUserById($user_id);
            if (!$user) {
                Utils::sendError('User tidak ditemukan', 404);
            }

            Utils::sendSuccess('Profile retrieved', [
                'user' => $user,
                'profile' => $this->userModel->getUserProfile($user_id),
                'skills' => $this->userModel->getUserSkills($user_id),
                'interests' => $this->userModel->getUserInterests($user_id),
                'stats' => $this->userModel->getUserStats($user_id)
            ]);

        } catch (Exception $e) {
            Utils::logError('Get user profile error', $e);
            Utils::sendError('Gagal mengambil profil user', 500);
        }
    }

    // =====================================================
    // UPDATE PROFILE
    // =====================================================

    /**
     * Update user profile
     * @return void
     */
    public function updateProfile() {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                Utils::sendError('Method tidak diizinkan', 405);
            }

            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Get input
            $input = json_decode(file_get_contents("php://input"), true);
            $data = Validation::sanitizeArray($input);

            // Validate profile data
            $validation = Validation::validateProfileUpdate($data);
            if (!$validation['valid']) {
                Utils::sendValidationError($validation['errors']);
            }

            // Update user profile
            $result = $this->userModel->updateUserProfile($user_id, $data);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::logActivity("User ID {$user_id} updated profile");

            Utils::sendSuccess('Profil berhasil diupdate');

        } catch (Exception $e) {
            Utils::logError('Update profile error', $e);
            Utils::sendError('Gagal mengupdate profil', 500);
        }
    }

    /**
     * Upload profile photo
     * @return void
     */
    public function uploadProfilePhoto() {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                Utils::sendError('Method tidak diizinkan', 405);
            }

            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Check if file is uploaded
            if (!isset($_FILES['profile_photo'])) {
                Utils::sendValidationError(['profile_photo' => 'File tidak ditemukan']);
            }

            // Upload file
            $upload_result = UploadHelper::uploadProfilePhoto($_FILES['profile_photo'], $user_id);
            if (!$upload_result['success']) {
                Utils::sendError($upload_result['message'], 400);
            }

            // Update profile photo in database
            $update_result = $this->userModel->updateProfilePhoto($user_id, $upload_result['file_path']);
            if (!$update_result['success']) {
                Utils::sendError($update_result['message'], 400);
            }

            Utils::logActivity("User ID {$user_id} uploaded profile photo");

            Utils::sendSuccess('Foto profil berhasil diupload', [
                'profile_photo' => $upload_result['file_path']
            ]);

        } catch (Exception $e) {
            Utils::logError('Upload profile photo error', $e);
            Utils::sendError('Gagal mengupload foto profil', 500);
        }
    }

    // =====================================================
    // SKILLS MANAGEMENT
    // =====================================================

    /**
     * Add user skill
     * @return void
     */
    public function addSkill() {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                Utils::sendError('Method tidak diizinkan', 405);
            }

            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Get input
            $input = json_decode(file_get_contents("php://input"), true);
            $data = Validation::sanitizeArray($input);

            // Validate required fields
            $validation = Validation::validateRequired($data, ['skill_name', 'proficiency_level']);
            if (!$validation['valid']) {
                Utils::sendValidationError($validation['errors']);
            }

            // Validate proficiency level
            $valid_levels = [PROFICIENCY_BEGINNER, PROFICIENCY_INTERMEDIATE, PROFICIENCY_ADVANCED, PROFICIENCY_EXPERT];
            if (!in_array($data['proficiency_level'], $valid_levels)) {
                Utils::sendValidationError(['proficiency_level' => 'Level keahlian tidak valid']);
            }

            // Add skill
            $result = $this->userModel->addUserSkill(
                $user_id,
                $data['skill_name'],
                $data['proficiency_level']
            );

            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::logActivity("User ID {$user_id} added skill: {$data['skill_name']}");

            Utils::sendSuccess('Skill berhasil ditambahkan', [
                'skill_id' => $result['skill_id']
            ]);

        } catch (Exception $e) {
            Utils::logError('Add skill error', $e);
            Utils::sendError('Gagal menambahkan skill', 500);
        }
    }

    /**
     * Update user skill
     * @return void
     */
    public function updateSkill() {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                Utils::sendError('Method tidak diizinkan', 405);
            }

            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Get input
            $input = json_decode(file_get_contents("php://input"), true);
            $data = Validation::sanitizeArray($input);

            // Validate required fields
            $validation = Validation::validateRequired($data, ['skill_id', 'proficiency_level']);
            if (!$validation['valid']) {
                Utils::sendValidationError($validation['errors']);
            }

            // Validate proficiency level
            $valid_levels = [PROFICIENCY_BEGINNER, PROFICIENCY_INTERMEDIATE, PROFICIENCY_ADVANCED, PROFICIENCY_EXPERT];
            if (!in_array($data['proficiency_level'], $valid_levels)) {
                Utils::sendValidationError(['proficiency_level' => 'Level keahlian tidak valid']);
            }

            // Update skill
            $result = $this->userModel->updateUserSkill(
                $data['skill_id'],
                $data['proficiency_level']
            );

            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::logActivity("User ID {$user_id} updated skill ID {$data['skill_id']}");

            Utils::sendSuccess('Skill berhasil diupdate');

        } catch (Exception $e) {
            Utils::logError('Update skill error', $e);
            Utils::sendError('Gagal mengupdate skill', 500);
        }
    }

    /**
     * Delete user skill
     * @return void
     */
    public function deleteSkill() {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
                Utils::sendError('Method tidak diizinkan', 405);
            }

            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Get skill ID from query parameter
            $skill_id = $_GET['skill_id'] ?? null;
            if (!$skill_id) {
                Utils::sendValidationError(['skill_id' => 'Skill ID tidak valid']);
            }

            // Delete skill
            $result = $this->userModel->deleteUserSkill($skill_id);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::logActivity("User ID {$user_id} deleted skill ID {$skill_id}");

            Utils::sendSuccess('Skill berhasil dihapus');

        } catch (Exception $e) {
            Utils::logError('Delete skill error', $e);
            Utils::sendError('Gagal menghapus skill', 500);
        }
    }

    /**
     * Get user skills
     * @return void
     */
    public function getSkills() {
        try {
            $user_id = $_GET['user_id'] ?? null;

            if (!$user_id) {
                $user_id = $this->authController->getUserIdFromToken();
            }

            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            $skills = $this->userModel->getUserSkills($user_id);

            Utils::sendSuccess('Skills retrieved', [
                'skills' => $skills,
                'total' => count($skills)
            ]);

        } catch (Exception $e) {
            Utils::logError('Get skills error', $e);
            Utils::sendError('Gagal mengambil skills', 500);
        }
    }

    // =====================================================
    // INTERESTS MANAGEMENT
    // =====================================================

    /**
     * Add user interest
     * @return void
     */
    public function addInterest() {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                Utils::sendError('Method tidak diizinkan', 405);
            }

            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Get input
            $input = json_decode(file_get_contents("php://input"), true);
            $data = Validation::sanitizeArray($input);

            // Validate required fields
            if (empty($data['interest_name'])) {
                Utils::sendValidationError(['interest_name' => 'Nama minat tidak boleh kosong']);
            }

            if (strlen($data['interest_name']) > 100) {
                Utils::sendValidationError(['interest_name' => 'Nama minat maksimal 100 karakter']);
            }

            // Add interest
            $result = $this->userModel->addUserInterest($user_id, $data['interest_name']);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::logActivity("User ID {$user_id} added interest: {$data['interest_name']}");

            Utils::sendSuccess('Minat berhasil ditambahkan', [
                'interest_id' => $result['interest_id']
            ]);

        } catch (Exception $e) {
            Utils::logError('Add interest error', $e);
            Utils::sendError('Gagal menambahkan minat', 500);
        }
    }

    /**
     * Delete user interest
     * @return void
     */
    public function deleteInterest() {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
                Utils::sendError('Method tidak diizinkan', 405);
            }

            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Get interest ID from query parameter
            $interest_id = $_GET['interest_id'] ?? null;
            if (!$interest_id) {
                Utils::sendValidationError(['interest_id' => 'Interest ID tidak valid']);
            }

            // Delete interest
            $result = $this->userModel->deleteUserInterest($interest_id);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::logActivity("User ID {$user_id} deleted interest ID {$interest_id}");

            Utils::sendSuccess('Minat berhasil dihapus');

        } catch (Exception $e) {
            Utils::logError('Delete interest error', $e);
            Utils::sendError('Gagal menghapus minat', 500);
        }
    }

    /**
     * Get user interests
     * @return void
     */
    public function getInterests() {
        try {
            $user_id = $_GET['user_id'] ?? null;

            if (!$user_id) {
                $user_id = $this->authController->getUserIdFromToken();
            }

            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            $interests = $this->userModel->getUserInterests($user_id);

            Utils::sendSuccess('Interests retrieved', [
                'interests' => $interests,
                'total' => count($interests)
            ]);

        } catch (Exception $e) {
            Utils::logError('Get interests error', $e);
            Utils::sendError('Gagal mengambil minat', 500);
        }
    }

    // =====================================================
    // SEARCH & FILTER
    // =====================================================

    /**
     * Search users
     * @return void
     */
    public function searchUsers() {
        try {
            $keyword = $_GET['keyword'] ?? '';
            $faculty = $_GET['faculty'] ?? '';
            $skill = $_GET['skill'] ?? '';
            $page = $_GET['page'] ?? 1;
            $limit = $_GET['limit'] ?? 10;

            // Validate pagination
            $pagination_validation = Validation::validatePagination($page, $limit);
            if (!$pagination_validation['valid']) {
                Utils::sendValidationError($pagination_validation['errors']);
            }

            $offset = ($page - 1) * $limit;

            // Build search criteria
            $criteria = [];
            if (!empty($keyword)) {
                $criteria['keyword'] = $keyword;
            }
            if (!empty($faculty)) {
                $criteria['faculty'] = $faculty;
            }
            if (!empty($skill)) {
                $criteria['skill'] = $skill;
            }

            // Search users
            $users = $this->userModel->searchUsers($criteria, $limit, $offset);
            $total = $this->userModel->countSearchUsers($criteria);

            Utils::sendSuccess('Users found', [
                'users' => $users,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'pages' => ceil($total / $limit)
            ]);

        } catch (Exception $e) {
            Utils::logError('Search users error', $e);
            Utils::sendError('Gagal mencari users', 500);
        }
    }

    /**
     * Get all users with pagination
     * @return void
     */
    public function getAllUsers() {
        try {
            $page = $_GET['page'] ?? 1;
            $limit = $_GET['limit'] ?? 10;
            $faculty = $_GET['faculty'] ?? '';
            $status = $_GET['status'] ?? 'active';

            // Validate pagination
            $pagination_validation = Validation::validatePagination($page, $limit);
            if (!$pagination_validation['valid']) {
                Utils::sendValidationError($pagination_validation['errors']);
            }

            $offset = ($page - 1) * $limit;

            // Get users
            $users = $this->userModel->getAllUsers($faculty, $status, $limit, $offset);
            $total = $this->userModel->countAllUsers($faculty, $status);

            Utils::sendSuccess('Users retrieved', [
                'users' => $users,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'pages' => ceil($total / $limit)
            ]);

        } catch (Exception $e) {
            Utils::logError('Get all users error', $e);
            Utils::sendError('Gagal mengambil daftar users', 500);
        }
    }

    // =====================================================
    // GET RECOMMENDATIONS
    // =====================================================

    /**
     * Get user recommendations based on skills and interests
     * @return void
     */
    public function getRecommendations() {
        try {
            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            $limit = $_GET['limit'] ?? 10;

            // Get user data
            $user = $this->userModel->getUserById($user_id);
            if (!$user) {
                Utils::sendError('User tidak ditemukan', 404);
            }

            // Get user skills
            $skills = $this->userModel->getUserSkills($user_id);
            $skill_names = Utils::extractColumn($skills, 'skill_name');

            // Get recommendations
            $recommendations = $this->userModel->getUserRecommendations($user_id, $skill_names, $limit);

            Utils::sendSuccess('Recommendations retrieved', [
                'recommendations' => $recommendations,
                'total' => count($recommendations)
            ]);

        } catch (Exception $e) {
            Utils::logError('Get recommendations error', $e);
            Utils::sendError('Gagal mengambil rekomendasi', 500);
        }
    }

    // =====================================================
    // USER STATISTICS
    // =====================================================

    /**
     * Get user statistics
     * @return void
     */
    public function getUserStats() {
        try {
            $user_id = $_GET['user_id'] ?? null;

            if (!$user_id) {
                $user_id = $this->authController->getUserIdFromToken();
            }

            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            $stats = $this->userModel->getUserStats($user_id);

            Utils::sendSuccess('User statistics retrieved', $stats);

        } catch (Exception $e) {
            Utils::logError('Get user stats error', $e);
            Utils::sendError('Gagal mengambil statistik user', 500);
        }
    }

    // =====================================================
    // TEAM HISTORY
    // =====================================================

    /**
     * Get user team history
     * @return void
     */
    public function getTeamHistory() {
        try {
            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            $page = $_GET['page'] ?? 1;
            $limit = $_GET['limit'] ?? 10;

            // Validate pagination
            $pagination_validation = Validation::validatePagination($page, $limit);
            if (!$pagination_validation['valid']) {
                Utils::sendValidationError($pagination_validation['errors']);
            }

            $offset = ($page - 1) * $limit;

            // Get team history
            $teams = $this->userModel->getUserTeamHistory($user_id, $limit, $offset);
            $total = $this->userModel->countUserTeams($user_id);

            Utils::sendSuccess('Team history retrieved', [
                'teams' => $teams,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'pages' => ceil($total / $limit)
            ]);

        } catch (Exception $e) {
            Utils::logError('Get team history error', $e);
            Utils::sendError('Gagal mengambil riwayat tim', 500);
        }
    }

    /**
     * Get user project history
     * @return void
     */
    public function getProjectHistory() {
        try {
            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            $page = $_GET['page'] ?? 1;
            $limit = $_GET['limit'] ?? 10;

            // Validate pagination
            $pagination_validation = Validation::validatePagination($page, $limit);
            if (!$pagination_validation['valid']) {
                Utils::sendValidationError($pagination_validation['errors']);
            }

            $offset = ($page - 1) * $limit;

            // Get project history
            $projects = $this->userModel->getUserProjectHistory($user_id, $limit, $offset);
            $total = $this->userModel->countUserProjects($user_id);

            Utils::sendSuccess('Project history retrieved', [
                'projects' => $projects,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'pages' => ceil($total / $limit)
            ]);

        } catch (Exception $e) {
            Utils::logError('Get project history error', $e);
            Utils::sendError('Gagal mengambil riwayat proyek', 500);
        }
    }

    // =====================================================
    // RATING & REVIEW
    // =====================================================

    /**
     * Get user ratings and reviews
     * @return void
     */
    public function getUserRatings() {
        try {
            $user_id = $_GET['user_id'] ?? null;

            if (!$user_id) {
                $user_id = $this->authController->getUserIdFromToken();
            }

            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            $page = $_GET['page'] ?? 1;
            $limit = $_GET['limit'] ?? 10;

            // Validate pagination
            $pagination_validation = Validation::validatePagination($page, $limit);
            if (!$pagination_validation['valid']) {
                Utils::sendValidationError($pagination_validation['errors']);
            }

            $offset = ($page - 1) * $limit;

            // Get ratings
            $ratings = $this->userModel->getUserRatings($user_id, $limit, $offset);
            $average_rating = $this->userModel->getUserAverageRating($user_id);
            $total = $this->userModel->countUserRatings($user_id);

            Utils::sendSuccess('User ratings retrieved', [
                'ratings' => $ratings,
                'average_rating' => $average_rating,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'pages' => ceil($total / $limit)
            ]);

        } catch (Exception $e) {
            Utils::logError('Get user ratings error', $e);
            Utils::sendError('Gagal mengambil rating user', 500);
        }
    }

    /**
     * Add user rating
     * @return void
     */
    public function addRating() {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                Utils::sendError('Method tidak diizinkan', 405);
            }

            $reviewer_id = $this->authController->getUserIdFromToken();
            if (!$reviewer_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Get input
            $input = json_decode(file_get_contents("php://input"), true);
            $data = Validation::sanitizeArray($input);

            // Validate required fields
            $validation = Validation::validateRequired($data, ['user_id', 'rating', 'review']);
            if (!$validation['valid']) {
                Utils::sendValidationError($validation['errors']);
            }

            // Validate rating
            if (!is_numeric($data['rating']) || $data['rating'] < 1 || $data['rating'] > 5) {
                Utils::sendValidationError(['rating' => 'Rating harus antara 1-5']);
            }

            // Check if review already exists
            $existing = $this->userModel->getUserRatingByReviewer($data['user_id'], $reviewer_id);
            if ($existing) {
                Utils::sendError('Anda sudah memberikan rating untuk user ini', 400);
            }

            // Add rating
            $result = $this->userModel->addUserRating(
                $data['user_id'],
                $reviewer_id,
                $data['rating'],
                $data['review']
            );

            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::logActivity("User ID {$reviewer_id} added rating for user ID {$data['user_id']}");

            Utils::sendSuccess('Rating berhasil ditambahkan', [
                'rating_id' => $result['rating_id']
            ]);

        } catch (Exception $e) {
            Utils::logError('Add rating error', $e);
            Utils::sendError('Gagal menambahkan rating', 500);
        }
    }

    // =====================================================
    // USER SETTINGS
    // =====================================================

    /**
     * Get user settings
     * @return void
     */
    public function getSettings() {
        try {
            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            $settings = $this->userModel->getUserSettings($user_id);

            Utils::sendSuccess('Settings retrieved', [
                'settings' => $settings
            ]);

        } catch (Exception $e) {
            Utils::logError('Get settings error', $e);
            Utils::sendError('Gagal mengambil pengaturan', 500);
        }
    }

    /**
     * Update user settings
     * @return void
     */
    public function updateSettings() {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                Utils::sendError('Method tidak diizinkan', 405);
            }

            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Get input
            $input = json_decode(file_get_contents("php://input"), true);
            $data = Validation::sanitizeArray($input);

            // Update settings
            $result = $this->userModel->updateUserSettings($user_id, $data);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::logActivity("User ID {$user_id} updated settings");

            Utils::sendSuccess('Pengaturan berhasil diupdate');

        } catch (Exception $e) {
            Utils::logError('Update settings error', $e);
            Utils::sendError('Gagal mengupdate pengaturan', 500);
        }
    }

    // =====================================================
    // FOLLOW/UNFOLLOW
    // =====================================================

    /**
     * Follow user
     * @return void
     */
    public function followUser() {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                Utils::sendError('Method tidak diizinkan', 405);
            }

            $follower_id = $this->authController->getUserIdFromToken();
            if (!$follower_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Get input
            $input = json_decode(file_get_contents("php://input"), true);
            $data = Validation::sanitizeArray($input);

            // Validate
            if (empty($data['user_id']) || !is_numeric($data['user_id'])) {
                Utils::sendValidationError(['user_id' => 'User ID tidak valid']);
            }

            // Check if trying to follow self
            if ($follower_id == $data['user_id']) {
                Utils::sendError('Anda tidak bisa follow diri sendiri', 400);
            }

            // Follow user
            $result = $this->userModel->followUser($follower_id, $data['user_id']);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::logActivity("User ID {$follower_id} followed user ID {$data['user_id']}");

            Utils::sendSuccess('User berhasil difollow');

        } catch (Exception $e) {
            Utils::logError('Follow user error', $e);
            Utils::sendError('Gagal follow user', 500);
        }
    }

    /**
     * Unfollow user
     * @return void
     */
    public function unfollowUser() {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
                Utils::sendError('Method tidak diizinkan', 405);
            }

            $follower_id = $this->authController->getUserIdFromToken();
            if (!$follower_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Get user_id from query parameter
            $user_id = $_GET['user_id'] ?? null;
            if (!$user_id || !is_numeric($user_id)) {
                Utils::sendValidationError(['user_id' => 'User ID tidak valid']);
            }

            // Unfollow user
            $result = $this->userModel->unfollowUser($follower_id, $user_id);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::logActivity("User ID {$follower_id} unfollowed user ID {$user_id}");

            Utils::sendSuccess('User berhasil diunfollow');

        } catch (Exception $e) {
            Utils::logError('Unfollow user error', $e);
            Utils::sendError('Gagal unfollow user', 500);
        }
    }

    /**
     * Get followers
     * @return void
     */
    public function getFollowers() {
        try {
            $user_id = $_GET['user_id'] ?? null;

            if (!$user_id) {
                $user_id = $this->authController->getUserIdFromToken();
            }

            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            $page = $_GET['page'] ?? 1;
            $limit = $_GET['limit'] ?? 10;

            // Validate pagination
            $pagination_validation = Validation::validatePagination($page, $limit);
            if (!$pagination_validation['valid']) {
                Utils::sendValidationError($pagination_validation['errors']);
            }

            $offset = ($page - 1) * $limit;

            // Get followers
            $followers = $this->userModel->getUserFollowers($user_id, $limit, $offset);
            $total = $this->userModel->countUserFollowers($user_id);

            Utils::sendSuccess('Followers retrieved', [
                'followers' => $followers,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'pages' => ceil($total / $limit)
            ]);

        } catch (Exception $e) {
            Utils::logError('Get followers error', $e);
            Utils::sendError('Gagal mengambil daftar followers', 500);
        }
    }

    /**
     * Get following
     * @return void
     */
    public function getFollowing() {
        try {
            $user_id = $_GET['user_id'] ?? null;

            if (!$user_id) {
                $user_id = $this->authController->getUserIdFromToken();
            }

            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            $page = $_GET['page'] ?? 1;
            $limit = $_GET['limit'] ?? 10;

            // Validate pagination
            $pagination_validation = Validation::validatePagination($page, $limit);
            if (!$pagination_validation['valid']) {
                Utils::sendValidationError($pagination_validation['errors']);
            }

            $offset = ($page - 1) * $limit;

            // Get following
            $following = $this->userModel->getUserFollowing($user_id, $limit, $offset);
            $total = $this->userModel->countUserFollowing($user_id);

            Utils::sendSuccess('Following retrieved', [
                'following' => $following,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'pages' => ceil($total / $limit)
            ]);

        } catch (Exception $e) {
            Utils::logError('Get following error', $e);
            Utils::sendError('Gagal mengambil daftar following', 500);
        }
    }

    // =====================================================
    // DELETE ACCOUNT
    // =====================================================

    /**
     * Deactivate account
     * @return void
     */
    public function deactivateAccount() {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                Utils::sendError('Method tidak diizinkan', 405);
            }

            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Deactivate account
            $result = $this->userModel->deactivateAccount($user_id);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::logActivity("User ID {$user_id} deactivated account");

            Utils::sendSuccess('Akun berhasil dinonaktifkan');

        } catch (Exception $e) {
            Utils::logError('Deactivate account error', $e);
            Utils::sendError('Gagal menonaktifkan akun', 500);
        }
    }

    /**
     * Delete account permanently
     * @return void
     */
    public function deleteAccount() {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
                Utils::sendError('Method tidak diizinkan', 405);
            }

            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Get input for password confirmation
            $input = json_decode(file_get_contents("php://input"), true);
            $data = Validation::sanitizeArray($input);

            if (empty($data['password'])) {
                Utils::sendValidationError(['password' => 'Password diperlukan untuk menghapus akun']);
            }

            // Verify password
            $user = $this->userModel->getUserById($user_id);
            if (!password_verify($data['password'], $user['password'])) {
                Utils::sendError('Password tidak sesuai', 401);
            }

            // Delete account
            $result = $this->userModel->deleteAccount($user_id);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::logActivity("User ID {$user_id} deleted account permanently");

            Utils::sendSuccess('Akun berhasil dihapus selamanya');

        } catch (Exception $e) {
            Utils::logError('Delete account error', $e);
            Utils::sendError('Gagal menghapus akun', 500);
        }
    }
}

?>