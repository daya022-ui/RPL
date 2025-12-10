<?php  
/**  
 * SkillSync - Evaluation Controller  
 * Controller untuk mengelola evaluasi kinerja dan penilaian karyawan  
 */  

class EvaluationController {  
    private $conn;  
    private $evaluationModel;  
    private $userModel;  
    private $projectModel;  
    private $taskModel;  
    private $authController;  
    private $notificationService;  

    public function __construct($conn) {  
        $this->conn = $conn;  
        $this->evaluationModel = new Evaluation($conn);  
        $this->userModel = new User($conn);  
        $this->projectModel = new Project($conn);  
        $this->taskModel = new Task($conn);  
        $this->authController = new AuthController($conn);  
        $this->notificationService = new NotificationService($conn);  
    }  

    // =====================================================  
    // EVALUATION CYCLES  
    // =====================================================  

    /**  
     * Create evaluation cycle  
     * @return void  
     */  
    public function createEvaluationCycle() {  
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

            // Validate  
            $validation = Validation::validateRequired($data, ['cycle_name', 'start_date', 'end_date']);  
            if (!$validation['valid']) {  
                Utils::sendValidationError($validation['errors']);  
            }  

            // Check if user is admin/manager  
            $user = $this->userModel->getUserById($user_id);  
            if (!in_array($user['role'], [ROLE_ADMIN, ROLE_MANAGER])) {  
                Utils::sendError('Hanya admin/manager yang bisa membuat evaluation cycle', 403);  
            }  

            // Validate dates  
            if (!strtotime($data['start_date']) || !strtotime($data['end_date'])) {  
                Utils::sendValidationError(['start_date' => 'Invalid date', 'end_date' => 'Invalid date']);  
            }  

            $start_date = new DateTime($data['start_date']);  
            $end_date = new DateTime($data['end_date']);  

            if ($end_date <= $start_date) {  
                Utils::sendValidationError(['end_date' => 'End date must be after start date']);  
            }  

            // Create cycle  
            $cycle_data = [  
                'cycle_name' => $data['cycle_name'],  
                'description' => $data['description'] ?? null,  
                'start_date' => $data['start_date'],  
                'end_date' => $data['end_date'],  
                'status' => EVAL_CYCLE_PLANNING,  
                'created_by' => $user_id,  
                'created_at' => date('Y-m-d H:i:s')  
            ];  

            $result = $this->evaluationModel->createEvaluationCycle($cycle_data);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            $cycle_id = $result['cycle_id'];  

            Utils::logActivity("User ID {$user_id} created evaluation cycle ID {$cycle_id}");  

            Utils::sendSuccess('Evaluation cycle berhasil dibuat', [  
                'cycle_id' => $cycle_id,  
                'cycle_name' => $data['cycle_name']  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Create evaluation cycle error', $e);  
            Utils::sendError('Gagal membuat evaluation cycle', 500);  
        }  
    }  

    /**  
     * Get evaluation cycles  
     * @return void  
     */  
    public function getEvaluationCycles() {  
        try {  
            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            $status = $_GET['status'] ?? '';  
            $page = $_GET['page'] ?? 1;  
            $limit = $_GET['limit'] ?? 10;  

            // Validate pagination  
            $pagination_validation = Validation::validatePagination($page, $limit);  
            if (!$pagination_validation['valid']) {  
                Utils::sendValidationError($pagination_validation['errors']);  
            }  

            $offset = ($page - 1) * $limit;  

            // Get cycles  
            $cycles = $this->evaluationModel->getEvaluationCycles($status, $limit, $offset);  
            $total = $this->evaluationModel->countEvaluationCycles($status);  

            // Enhance cycle data  
            foreach ($cycles as &$cycle) {  
                $cycle['created_by_user'] = $this->userModel->getUserById($cycle['created_by']);  
                $cycle['evaluation_count'] = $this->evaluationModel->countCycleEvaluations($cycle['id']);  
                $cycle['completion_rate'] = $this->evaluationModel->getCycleCompletionRate($cycle['id']);  
            }  

            Utils::sendSuccess('Evaluation cycles retrieved', [  
                'cycles' => $cycles,  
                'total' => $total,  
                'page' => $page,  
                'limit' => $limit,  
                'pages' => ceil($total / $limit)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get evaluation cycles error', $e);  
            Utils::sendError('Gagal mengambil evaluation cycles', 500);  
        }  
    }  

    /**  
     * Get evaluation cycle details  
     * @return void  
     */  
    public function getEvaluationCycleDetails() {  
        try {  
            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            $cycle_id = $_GET['cycle_id'] ?? null;  
            if (!$cycle_id) {  
                Utils::sendValidationError(['cycle_id' => 'Cycle ID tidak valid']);  
            }  

            // Get cycle  
            $cycle = $this->evaluationModel->getEvaluationCycleById($cycle_id);  
            if (!$cycle) {  
                Utils::sendError('Evaluation cycle tidak ditemukan', 404);  
            }  

            // Get cycle evaluations  
            $evaluations = $this->evaluationModel->getCycleEvaluations($cycle_id);  

            // Get statistics  
            $stats = [  
                'total_evaluations' => count($evaluations),  
                'completed' => $this->evaluationModel->countCompletedEvaluations($cycle_id),  
                'pending' => $this->evaluationModel->countPendingEvaluations($cycle_id),  
                'in_progress' => $this->evaluationModel->countInProgressEvaluations($cycle_id),  
                'average_score' => $this->evaluationModel->getAverageScore($cycle_id),  
                'completion_rate' => $this->evaluationModel->getCycleCompletionRate($cycle_id)  
            ];  

            Utils::sendSuccess('Evaluation cycle details retrieved', [  
                'cycle' => $cycle,  
                'evaluations' => $evaluations,  
                'statistics' => $stats  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get evaluation cycle details error', $e);  
            Utils::sendError('Gagal mengambil evaluation cycle details', 500);  
        }  
    }  

    /**  
     * Update evaluation cycle  
     * @return void  
     */  
    public function updateEvaluationCycle() {  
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

            // Validate  
            if (empty($data['cycle_id'])) {  
                Utils::sendValidationError(['cycle_id' => 'Cycle ID tidak valid']);  
            }  

            // Get cycle  
            $cycle = $this->evaluationModel->getEvaluationCycleById($data['cycle_id']);  
            if (!$cycle) {  
                Utils::sendError('Evaluation cycle tidak ditemukan', 404);  
            }  

            // Check if user is creator or admin  
            $user = $this->userModel->getUserById($user_id);  
            if ($cycle['created_by'] !== $user_id && $user['role'] !== ROLE_ADMIN) {  
                Utils::sendError('Anda tidak memiliki izin mengupdate cycle ini', 403);  
            }  

            // Update cycle  
            $update_data = [];  
            if (isset($data['cycle_name'])) {  
                $update_data['cycle_name'] = $data['cycle_name'];  
            }  
            if (isset($data['description'])) {  
                $update_data['description'] = $data['description'];  
            }  
            if (isset($data['status'])) {  
                $update_data['status'] = $data['status'];  
            }  

            $result = $this->evaluationModel->updateEvaluationCycle($data['cycle_id'], $update_data);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} updated evaluation cycle ID {$data['cycle_id']}");  

            Utils::sendSuccess('Evaluation cycle berhasil diupdate');  

        } catch (Exception $e) {  
            Utils::logError('Update evaluation cycle error', $e);  
            Utils::sendError('Gagal mengupdate evaluation cycle', 500);  
        }  
    }  

    /**  
     * Delete evaluation cycle  
     * @return void  
     */  
    public function deleteEvaluationCycle() {  
        try {  
            if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {  
                Utils::sendError('Method tidak diizinkan', 405);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            $cycle_id = $_GET['cycle_id'] ?? null;  
            if (!$cycle_id) {  
                Utils::sendValidationError(['cycle_id' => 'Cycle ID tidak valid']);  
            }  

            // Get cycle  
            $cycle = $this->evaluationModel->getEvaluationCycleById($cycle_id);  
            if (!$cycle) {  
                Utils::sendError('Evaluation cycle tidak ditemukan', 404);  
            }  

            // Check if user is admin  
            $user = $this->userModel->getUserById($user_id);  
            if ($user['role'] !== ROLE_ADMIN) {  
                Utils::sendError('Hanya admin yang bisa delete cycle', 403);  
            }  

            // Check if cycle has evaluations  
            $eval_count = $this->evaluationModel->countCycleEvaluations($cycle_id);  
            if ($eval_count > 0) {  
                Utils::sendError('Tidak bisa delete cycle yang sudah punya evaluations', 400);  
            }  

            // Delete cycle  
            $result = $this->evaluationModel->deleteEvaluationCycle($cycle_id);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} deleted evaluation cycle ID {$cycle_id}");  

            Utils::sendSuccess('Evaluation cycle berhasil dihapus');  

        } catch (Exception $e) {  
            Utils::logError('Delete evaluation cycle error', $e);  
            Utils::sendError('Gagal menghapus evaluation cycle', 500);  
        }  
    }  

    // =====================================================  
    // EVALUATIONS  
    // =====================================================  

    /**  
     * Create evaluation  
     * @return void  
     */  
    public function createEvaluation() {  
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

            // Validate  
            $validation = Validation::validateRequired($data, ['cycle_id', 'employee_id']);  
            if (!$validation['valid']) {  
                Utils::sendValidationError($validation['errors']);  
            }  

            // Check if cycle exists  
            $cycle = $this->evaluationModel->getEvaluationCycleById($data['cycle_id']);  
            if (!$cycle) {  
                Utils::sendError('Evaluation cycle tidak ditemukan', 404);  
            }  

            // Check if employee exists  
            $employee = $this->userModel->getUserById($data['employee_id']);  
            if (!$employee) {  
                Utils::sendError('Employee tidak ditemukan', 404);  
            }  

            // Check if user is manager/admin  
            $user = $this->userModel->getUserById($user_id);  
            if (!in_array($user['role'], [ROLE_ADMIN, ROLE_MANAGER])) {  
                Utils::sendError('Hanya manager/admin yang bisa membuat evaluation', 403);  
            }  

            // Check if evaluation already exists  
            $existing = $this->evaluationModel->getEvaluation($data['cycle_id'], $data['employee_id']);  
            if ($existing) {  
                Utils::sendError('Evaluation sudah ada untuk employee ini di cycle ini', 400);  
            }  

            // Create evaluation  
            $eval_data = [  
                'cycle_id' => $data['cycle_id'],  
                'employee_id' => $data['employee_id'],  
                'evaluator_id' => $user_id,  
                'status' => EVAL_STATUS_PENDING,  
                'overall_score' => null,  
                'comments' => $data['comments'] ?? null,  
                'created_at' => date('Y-m-d H:i:s')  
            ];  

            $result = $this->evaluationModel->createEvaluation($eval_data);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            $evaluation_id = $result['evaluation_id'];  

            // Send notification to employee  
            $this->sendEvaluationNotification($data['employee_id'], $evaluation_id, 'created');  

            Utils::logActivity("User ID {$user_id} created evaluation ID {$evaluation_id}");  

            Utils::sendSuccess('Evaluation berhasil dibuat', [  
                'evaluation_id' => $evaluation_id  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Create evaluation error', $e);  
            Utils::sendError('Gagal membuat evaluation', 500);  
        }  
    }  

    /**  
     * Get evaluation  
     * @return void  
     */  
    public function getEvaluation() {  
        try {  
            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            $evaluation_id = $_GET['evaluation_id'] ?? null;  
            if (!$evaluation_id) {  
                Utils::sendValidationError(['evaluation_id' => 'Evaluation ID tidak valid']);  
            }  

            // Get evaluation  
            $evaluation = $this->evaluationModel->getEvaluationById($evaluation_id);  
            if (!$evaluation) {  
                Utils::sendError('Evaluation tidak ditemukan', 404);  
            }  

            // Check permission  
            if ($evaluation['evaluator_id'] !== $user_id &&   
                $evaluation['employee_id'] !== $user_id &&   
                $this->userModel->getUserById($user_id)['role'] !== ROLE_ADMIN) {  
                Utils::sendError('Anda tidak memiliki izin akses evaluation ini', 403);  
            }  

            // Get evaluation details  
            $evaluation['evaluator'] = $this->userModel->getUserById($evaluation['evaluator_id']);  
            $evaluation['employee'] = $this->userModel->getUserById($evaluation['employee_id']);  
            $evaluation['cycle'] = $this->evaluationModel->getEvaluationCycleById($evaluation['cycle_id']);  

            // Get evaluation criteria scores  
            $evaluation['criteria_scores'] = $this->evaluationModel->getEvaluationCriteriaScores($evaluation_id);  

            Utils::sendSuccess('Evaluation retrieved', [  
                'evaluation' => $evaluation  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get evaluation error', $e);  
            Utils::sendError('Gagal mengambil evaluation', 500);  
        }  
    }  

    /**  
     * Get user evaluations  
     * @return void  
     */  
    public function getUserEvaluations() {  
        try {  
            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            $eval_type = $_GET['type'] ?? 'received'; // received, given  
            $status = $_GET['status'] ?? '';  
            $page = $_GET['page'] ?? 1;  
            $limit = $_GET['limit'] ?? 10;  

            // Validate pagination  
            $pagination_validation = Validation::validatePagination($page, $limit);  
            if (!$pagination_validation['valid']) {  
                Utils::sendValidationError($pagination_validation['errors']);  
            }  

            $offset = ($page - 1) * $limit;  

            // Get evaluations  
            if ($eval_type === 'received') {  
                $evaluations = $this->evaluationModel->getReceivedEvaluations($user_id, $status, $limit, $offset);  
                $total = $this->evaluationModel->countReceivedEvaluations($user_id, $status);  
            } else {  
                $evaluations = $this->evaluationModel->getGivenEvaluations($user_id, $status, $limit, $offset);  
                $total = $this->evaluationModel->countGivenEvaluations($user_id, $status);  
            }  

            // Enhance evaluation data  
            foreach ($evaluations as &$evaluation) {  
                $evaluation['evaluator'] = $this->userModel->getUserById($evaluation['evaluator_id']);  
                $evaluation['employee'] = $this->userModel->getUserById($evaluation['employee_id']);  
            }  

            Utils::sendSuccess('User evaluations retrieved', [  
                'evaluations' => $evaluations,  
                'total' => $total,  
                'page' => $page,  
                'limit' => $limit,  
                'pages' => ceil($total / $limit)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get user evaluations error', $e);  
            Utils::sendError('Gagal mengambil user evaluations', 500);  
        }  
    }  

    /**  
     * Submit evaluation  
     * @return void  
     */  
    public function submitEvaluation() {  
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

            // Validate  
            if (empty($data['evaluation_id']) || empty($data['criteria_scores'])) {  
                Utils::sendValidationError(['evaluation_id' => 'Evaluation ID tidak valid', 'criteria_scores' => 'Criteria scores tidak valid']);  
            }  

            if (!is_array($data['criteria_scores'])) {  
                Utils::sendValidationError(['criteria_scores' => 'Criteria scores harus array']);  
            }  

            // Get evaluation  
            $evaluation = $this->evaluationModel->getEvaluationById($data['evaluation_id']);  
            if (!$evaluation) {  
                Utils::sendError('Evaluation tidak ditemukan', 404);  
            }  

            // Check if user is evaluator  
            if ($evaluation['evaluator_id'] !== $user_id) {  
                Utils::sendError('Anda bukan evaluator untuk evaluation ini', 403);  
            }  

            // Save criteria scores  
            $total_score = 0;  
            $score_count = 0;  

            foreach ($data['criteria_scores'] as $criteria_id => $score) {  
                // Validate score  
                if (!is_numeric($score) || $score < 0 || $score > 100) {  
                    Utils::sendValidationError(['criteria_scores' => "Score untuk criteria {$criteria_id} harus antara 0-100"]);  
                }  

                $this->evaluationModel->saveCriteriaScore($data['evaluation_id'], $criteria_id, $score);  
                $total_score += $score;  
                $score_count++;  
            }  

            // Calculate overall score  
            $overall_score = $score_count > 0 ? ($total_score / $score_count) : 0;  

            // Update evaluation  
            $update_data = [  
                'status' => EVAL_STATUS_SUBMITTED,  
                'overall_score' => round($overall_score, 2),  
                'comments' => $data['comments'] ?? null,  
                'submitted_at' => date('Y-m-d H:i:s')  
            ];  

            $result = $this->evaluationModel->updateEvaluation($data['evaluation_id'], $update_data);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            // Send notification to employee  
            $this->sendEvaluationNotification($evaluation['employee_id'], $data['evaluation_id'], 'submitted');  

            Utils::logActivity("User ID {$user_id} submitted evaluation ID {$data['evaluation_id']}");  

            Utils::sendSuccess('Evaluation berhasil disubmit', [  
                'overall_score' => $overall_score  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Submit evaluation error', $e);  
            Utils::sendError('Gagal submit evaluation', 500);  
        }  
    }  

    /**  
     * Review evaluation (for HR/Admin)  
     * @return void  
     */  
    public function reviewEvaluation() {  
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

            // Validate  
            if (empty($data['evaluation_id']) || empty($data['review_status'])) {  
                Utils::sendValidationError(['evaluation_id' => 'Evaluation ID tidak valid', 'review_status' => 'Review status tidak valid']);  
            }  

            // Check if user is admin/HR  
            $user = $this->userModel->getUserById($user_id);  
            if (!in_array($user['role'], [ROLE_ADMIN, ROLE_HR])) {  
                Utils::sendError('Hanya admin/HR yang bisa review evaluation', 403);  
            }  

            // Get evaluation  
            $evaluation = $this->evaluationModel->getEvaluationById($data['evaluation_id']);  
            if (!$evaluation) {  
                Utils::sendError('Evaluation tidak ditemukan', 404);  
            }  

            // Validate review status  
            $valid_statuses = [EVAL_STATUS_APPROVED, EVAL_STATUS_REJECTED];  
            if (!in_array($data['review_status'], $valid_statuses)) {  
                Utils::sendValidationError(['review_status' => 'Review status tidak valid']);  
            }  

            // Update evaluation  
            $update_data = [  
                'status' => $data['review_status'],  
                'reviewer_id' => $user_id,  
                'review_comments' => $data['review_comments'] ?? null,  
                'reviewed_at' => date('Y-m-d H:i:s')  
            ];  

            $result = $this->evaluationModel->updateEvaluation($data['evaluation_id'], $update_data);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            // Send notification  
            $notification_type = $data['review_status'] === EVAL_STATUS_APPROVED ? 'approved' : 'rejected';  
            $this->sendEvaluationNotification($evaluation['evaluator_id'], $data['evaluation_id'], $notification_type);  
            $this->sendEvaluationNotification($evaluation['employee_id'], $data['evaluation_id'], $notification_type);  

            Utils::logActivity("User ID {$user_id} reviewed evaluation ID {$data['evaluation_id']}");  

            Utils::sendSuccess('Evaluation berhasil di-review');  

        } catch (Exception $e) {  
            Utils::logError('Review evaluation error', $e);  
            Utils::sendError('Gagal me-review evaluation', 500);  
        }  
    }  

    // =====================================================  
    // EVALUATION CRITERIA  
    // =====================================================  

    /**  
     * Create evaluation criteria  
     * @return void  
     */  
    public function createEvaluationCriteria() {  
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

            // Validate  
            $validation = Validation::validateRequired($data, ['criteria_name', 'weight']);  
            if (!$validation['valid']) {  
                Utils::sendValidationError($validation['errors']);  
            }  

            // Check if user is admin  
            $user = $this->userModel->getUserById($user_id);  
            if ($user['role'] !== ROLE_ADMIN) {  
                Utils::sendError('Hanya admin yang bisa membuat criteria', 403);  
            }  

            // Validate weight  
            if (!is_numeric($data['weight']) || $data['weight'] < 0 || $data['weight'] > 100) {  
                Utils::sendValidationError(['weight' => 'Weight harus antara 0-100']);  
            }  

            // Create criteria  
            $criteria_data = [  
                'criteria_name' => $data['criteria_name'],  
                'description' => $data['description'] ?? null,  
                'weight' => $data['weight'],  
                'is_active' => true,  
                'created_by' => $user_id,  
                'created_at' => date('Y-m-d H:i:s')  
            ];  

            $result = $this->evaluationModel->createEvaluationCriteria($criteria_data);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            $criteria_id = $result['criteria_id'];  

            Utils::logActivity("User ID {$user_id} created evaluation criteria ID {$criteria_id}");  

            Utils::sendSuccess('Evaluation criteria berhasil dibuat', [  
                'criteria_id' => $criteria_id  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Create evaluation criteria error', $e);  
            Utils::sendError('Gagal membuat evaluation criteria', 500);  
        }  
    }  

    /**  
     * Get evaluation criteria  
     * @return void  
     */  
    public function getEvaluationCriteria() {  
        try {  
            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Get all active criteria  
            $criteria = $this->evaluationModel->getEvaluationCriteria();  

            Utils::sendSuccess('Evaluation criteria retrieved', [  
                'criteria' => $criteria,  
                'total' => count($criteria)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get evaluation criteria error', $e);  
            Utils::sendError('Gagal mengambil evaluation criteria', 500);  
        }  
    }  

    /**  
     * Update evaluation criteria  
     * @return void  
     */  
    public function updateEvaluationCriteria() {  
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

            // Validate  
            if (empty($data['criteria_id'])) {  
                Utils::sendValidationError(['criteria_id' => 'Criteria ID tidak valid']);  
            }  

            // Check if user is admin  
            $user = $this->userModel->getUserById($user_id);  
            if ($user['role'] !== ROLE_ADMIN) {  
                Utils::sendError('Hanya admin yang bisa update criteria', 403);  
            }  

            // Update criteria  
            $update_data = [];  
            if (isset($data['criteria_name'])) {  
                $update_data['criteria_name'] = $data['criteria_name'];  
            }  
            if (isset($data['description'])) {  
                $update_data['description'] = $data['description'];  
            }  
            if (isset($data['weight'])) {  
                if (!is_numeric($data['weight']) || $data['weight'] < 0 || $data['weight'] > 100) {  
                    Utils::sendValidationError(['weight' => 'Weight harus antara 0-100']);  
                }  
                $update_data['weight'] = $data['weight'];  
            }  

            $result = $this->evaluationModel->updateEvaluationCriteria($data['criteria_id'], $update_data);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} updated evaluation criteria ID {$data['criteria_id']}");  

            Utils::sendSuccess('Evaluation criteria berhasil diupdate');  

        } catch (Exception $e) {  
            Utils::logError('Update evaluation criteria error', $e);  
            Utils::sendError('Gagal mengupdate evaluation criteria', 500);  
        }  
    }  

    /**  
     * Delete evaluation criteria  
     * @return void  
     */  
    public function deleteEvaluationCriteria() {  
        try {  
            if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {  
                Utils::sendError('Method tidak diizinkan', 405);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            $criteria_id = $_GET['criteria_id'] ?? null;  
            if (!$criteria_id) {  
                Utils::sendValidationError(['criteria_id' => 'Criteria ID tidak valid']);  
            }  

                        // Check if user is admin  
            $user = $this->userModel->getUserById($user_id);  
            if ($user['role'] !== ROLE_ADMIN) {  
                Utils::sendError('Hanya admin yang bisa delete criteria', 403);  
            }  

            // Delete criteria  
            $result = $this->evaluationModel->deleteEvaluationCriteria($criteria_id);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} deleted evaluation criteria ID {$criteria_id}");  

            Utils::sendSuccess('Evaluation criteria berhasil dihapus');  

        } catch (Exception $e) {  
            Utils::logError('Delete evaluation criteria error', $e);  
            Utils::sendError('Gagal menghapus evaluation criteria', 500);  
        }  
    }  

    // =====================================================  
    // PERFORMANCE RATINGS  
    // =====================================================  

    /**  
     * Create performance rating  
     * @return void  
     */  
    public function createPerformanceRating() {  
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

            // Validate  
            $validation = Validation::validateRequired($data, ['employee_id', 'rating_period', 'performance_score']);  
            if (!$validation['valid']) {  
                Utils::sendValidationError($validation['errors']);  
            }  

            // Check if employee exists  
            $employee = $this->userModel->getUserById($data['employee_id']);  
            if (!$employee) {  
                Utils::sendError('Employee tidak ditemukan', 404);  
            }  

            // Check if user is manager/admin  
            $user = $this->userModel->getUserById($user_id);  
            if (!in_array($user['role'], [ROLE_ADMIN, ROLE_MANAGER])) {  
                Utils::sendError('Hanya manager/admin yang bisa membuat performance rating', 403);  
            }  

            // Validate score  
            if (!is_numeric($data['performance_score']) || $data['performance_score'] < 0 || $data['performance_score'] > 100) {  
                Utils::sendValidationError(['performance_score' => 'Score harus antara 0-100']);  
            }  

            // Create rating  
            $rating_data = [  
                'employee_id' => $data['employee_id'],  
                'rating_period' => $data['rating_period'],  
                'performance_score' => $data['performance_score'],  
                'rating_level' => $this->getRatingLevel($data['performance_score']),  
                'feedback' => $data['feedback'] ?? null,  
                'rated_by' => $user_id,  
                'rating_date' => date('Y-m-d'),  
                'created_at' => date('Y-m-d H:i:s')  
            ];  

            $result = $this->evaluationModel->createPerformanceRating($rating_data);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            $rating_id = $result['rating_id'];  

            // Send notification  
            $this->sendPerformanceNotification($data['employee_id'], $rating_id);  

            Utils::logActivity("User ID {$user_id} created performance rating ID {$rating_id}");  

            Utils::sendSuccess('Performance rating berhasil dibuat', [  
                'rating_id' => $rating_id,  
                'performance_score' => $data['performance_score']  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Create performance rating error', $e);  
            Utils::sendError('Gagal membuat performance rating', 500);  
        }  
    }  

    /**  
     * Get performance ratings  
     * @return void  
     */  
    public function getPerformanceRatings() {  
        try {  
            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            $employee_id = $_GET['employee_id'] ?? $user_id;  
            $period = $_GET['period'] ?? '';  
            $page = $_GET['page'] ?? 1;  
            $limit = $_GET['limit'] ?? 10;  

            // Validate pagination  
            $pagination_validation = Validation::validatePagination($page, $limit);  
            if (!$pagination_validation['valid']) {  
                Utils::sendValidationError($pagination_validation['errors']);  
            }  

            // Check permission (can only view own or if admin)  
            $user = $this->userModel->getUserById($user_id);  
            if ($employee_id !== $user_id && $user['role'] !== ROLE_ADMIN) {  
                Utils::sendError('Anda hanya bisa lihat performance rating sendiri', 403);  
            }  

            $offset = ($page - 1) * $limit;  

            // Get ratings  
            $ratings = $this->evaluationModel->getPerformanceRatings($employee_id, $period, $limit, $offset);  
            $total = $this->evaluationModel->countPerformanceRatings($employee_id, $period);  

            // Enhance rating data  
            foreach ($ratings as &$rating) {  
                $rating['rater'] = $this->userModel->getUserById($rating['rated_by']);  
            }  

            Utils::sendSuccess('Performance ratings retrieved', [  
                'ratings' => $ratings,  
                'total' => $total,  
                'page' => $page,  
                'limit' => $limit,  
                'pages' => ceil($total / $limit)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get performance ratings error', $e);  
            Utils::sendError('Gagal mengambil performance ratings', 500);  
        }  
    }  

    /**  
     * Get employee performance summary  
     * @return void  
     */  
    public function getEmployeePerformanceSummary() {  
        try {  
            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            $employee_id = $_GET['employee_id'] ?? $user_id;  

            // Check permission  
            $user = $this->userModel->getUserById($user_id);  
            if ($employee_id !== $user_id && $user['role'] !== ROLE_ADMIN && $user['role'] !== ROLE_MANAGER) {  
                Utils::sendError('Anda tidak memiliki akses', 403);  
            }  

            // Get employee  
            $employee = $this->userModel->getUserById($employee_id);  
            if (!$employee) {  
                Utils::sendError('Employee tidak ditemukan', 404);  
            }  

            // Get performance summary  
            $summary = [  
                'average_performance_score' => $this->evaluationModel->getAveragePerformanceScore($employee_id),  
                'latest_rating' => $this->evaluationModel->getLatestPerformanceRating($employee_id),  
                'total_evaluations' => $this->evaluationModel->countEmployeeEvaluations($employee_id),  
                'average_evaluation_score' => $this->evaluationModel->getAverageEvaluationScore($employee_id),  
                'rating_distribution' => $this->evaluationModel->getRatingDistribution($employee_id),  
                'performance_trend' => $this->evaluationModel->getPerformanceTrend($employee_id, 6), // last 6 months  
                'skills_assessment' => $this->evaluationModel->getEmployeeSkillsAssessment($employee_id),  
                'improvement_areas' => $this->evaluationModel->getImprovementAreas($employee_id),  
                'strengths' => $this->evaluationModel->getEmployeeStrengths($employee_id)  
            ];  

            Utils::sendSuccess('Employee performance summary retrieved', [  
                'employee' => $employee,  
                'summary' => $summary  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get employee performance summary error', $e);  
            Utils::sendError('Gagal mengambil employee performance summary', 500);  
        }  
    }  

    // =====================================================  
    // 360 DEGREE FEEDBACK  
    // =====================================================  

    /**  
     * Create 360 feedback  
     * @return void  
     */  
    public function create360Feedback() {  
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

            // Validate  
            $validation = Validation::validateRequired($data, ['employee_id', 'feedback_text', 'category']);  
            if (!$validation['valid']) {  
                Utils::sendValidationError($validation['errors']);  
            }  

            // Check if employee exists  
            $employee = $this->userModel->getUserById($data['employee_id']);  
            if (!$employee) {  
                Utils::sendError('Employee tidak ditemukan', 404);  
            }  

            // Can't give feedback to yourself  
            if ($user_id === $data['employee_id']) {  
                Utils::sendError('Anda tidak bisa memberikan feedback untuk diri sendiri', 400);  
            }  

            // Create feedback  
            $feedback_data = [  
                'employee_id' => $data['employee_id'],  
                'feedback_from' => $user_id,  
                'feedback_text' => $data['feedback_text'],  
                'category' => $data['category'],  
                'is_anonymous' => $data['is_anonymous'] ?? false,  
                'rating' => $data['rating'] ?? null,  
                'status' => FEEDBACK_STATUS_PENDING,  
                'created_at' => date('Y-m-d H:i:s')  
            ];  

            $result = $this->evaluationModel->create360Feedback($feedback_data);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            $feedback_id = $result['feedback_id'];  

            // Send notification to employee (if not anonymous)  
            if (!$data['is_anonymous']) {  
                $this->sendFeedbackNotification($data['employee_id'], $feedback_id);  
            }  

            Utils::logActivity("User ID {$user_id} created 360 feedback ID {$feedback_id}");  

            Utils::sendSuccess('360 Feedback berhasil dibuat', [  
                'feedback_id' => $feedback_id  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Create 360 feedback error', $e);  
            Utils::sendError('Gagal membuat 360 feedback', 500);  
        }  
    }  

    /**  
     * Get 360 feedback for employee  
     * @return void  
     */  
    public function get360Feedback() {  
        try {  
            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            $employee_id = $_GET['employee_id'] ?? $user_id;  
            $category = $_GET['category'] ?? '';  
            $page = $_GET['page'] ?? 1;  
            $limit = $_GET['limit'] ?? 10;  

            // Check permission  
            $user = $this->userModel->getUserById($user_id);  
            if ($employee_id !== $user_id && $user['role'] !== ROLE_ADMIN) {  
                Utils::sendError('Anda hanya bisa lihat feedback sendiri', 403);  
            }  

            // Validate pagination  
            $pagination_validation = Validation::validatePagination($page, $limit);  
            if (!$pagination_validation['valid']) {  
                Utils::sendValidationError($pagination_validation['errors']);  
            }  

            $offset = ($page - 1) * $limit;  

            // Get feedbacks  
            $feedbacks = $this->evaluationModel->get360Feedback($employee_id, $category, $limit, $offset);  
            $total = $this->evaluationModel->count360Feedback($employee_id, $category);  

            // Enhance feedback data  
            foreach ($feedbacks as &$feedback) {  
                if (!$feedback['is_anonymous']) {  
                    $feedback['from_user'] = $this->userModel->getUserById($feedback['feedback_from']);  
                }  
            }  

            Utils::sendSuccess('360 Feedback retrieved', [  
                'feedbacks' => $feedbacks,  
                'total' => $total,  
                'page' => $page,  
                'limit' => $limit,  
                'pages' => ceil($total / $limit)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get 360 feedback error', $e);  
            Utils::sendError('Gagal mengambil 360 feedback', 500);  
        }  
    }  

    /**  
     * Acknowledge 360 feedback  
     * @return void  
     */  
    public function acknowledge360Feedback() {  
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

            // Validate  
            if (empty($data['feedback_id'])) {  
                Utils::sendValidationError(['feedback_id' => 'Feedback ID tidak valid']);  
            }  

            // Get feedback  
            $feedback = $this->evaluationModel->get360FeedbackById($data['feedback_id']);  
            if (!$feedback) {  
                Utils::sendError('Feedback tidak ditemukan', 404);  
            }  

            // Check if user is employee  
            if ($feedback['employee_id'] !== $user_id) {  
                Utils::sendError('Anda hanya bisa acknowledge feedback untuk diri sendiri', 403);  
            }  

            // Update feedback status  
            $result = $this->evaluationModel->update360Feedback($data['feedback_id'], [  
                'status' => FEEDBACK_STATUS_ACKNOWLEDGED,  
                'acknowledged_at' => date('Y-m-d H:i:s'),  
                'acknowledgement_comment' => $data['comment'] ?? null  
            ]);  

            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} acknowledged 360 feedback ID {$data['feedback_id']}");  

            Utils::sendSuccess('Feedback berhasil di-acknowledge');  

        } catch (Exception $e) {  
            Utils::logError('Acknowledge 360 feedback error', $e);  
            Utils::sendError('Gagal acknowledge feedback', 500);  
        }  
    }  

    /**  
     * Get 360 feedback summary  
     * @return void  
     */  
    public function get360FeedbackSummary() {  
        try {  
            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            $employee_id = $_GET['employee_id'] ?? $user_id;  

            // Check permission  
            $user = $this->userModel->getUserById($user_id);  
            if ($employee_id !== $user_id && $user['role'] !== ROLE_ADMIN) {  
                Utils::sendError('Anda tidak memiliki akses', 403);  
            }  

            // Get feedback summary  
            $summary = [  
                'total_feedback_count' => $this->evaluationModel->count360Feedback($employee_id),  
                'average_rating' => $this->evaluationModel->getAverage360Rating($employee_id),  
                'feedback_by_category' => $this->evaluationModel->get360FeedbackByCategory($employee_id),  
                'feedback_by_source' => $this->evaluationModel->get360FeedbackBySource($employee_id),  
                'top_strengths' => $this->evaluationModel->getTop360Strengths($employee_id),  
                'development_areas' => $this->evaluationModel->get360DevelopmentAreas($employee_id),  
                'recent_feedbacks' => $this->evaluationModel->get360Feedback($employee_id, '', 5, 0)  
            ];  

            Utils::sendSuccess('360 Feedback summary retrieved', [  
                'summary' => $summary  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get 360 feedback summary error', $e);  
            Utils::sendError('Gagal mengambil 360 feedback summary', 500);  
        }  
    }  

    // =====================================================  
    // GOAL SETTING & TRACKING  
    // =====================================================  

    /**  
     * Create performance goal  
     * @return void  
     */  
    public function createPerformanceGoal() {  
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

            // Validate  
            $validation = Validation::validateRequired($data, ['goal_title', 'description', 'target_date', 'goal_type']);  
            if (!$validation['valid']) {  
                Utils::sendValidationError($validation['errors']);  
            }  

            // Validate target date  
            if (!strtotime($data['target_date'])) {  
                Utils::sendValidationError(['target_date' => 'Invalid date']);  
            }  

            $target_date = new DateTime($data['target_date']);  
            $now = new DateTime();  
            if ($target_date <= $now) {  
                Utils::sendValidationError(['target_date' => 'Target date must be in the future']);  
            }  

            // Create goal  
            $goal_data = [  
                'employee_id' => $user_id,  
                'goal_title' => $data['goal_title'],  
                'description' => $data['description'],  
                'target_date' => $data['target_date'],  
                'goal_type' => $data['goal_type'],  
                'status' => GOAL_STATUS_ACTIVE,  
                'progress' => 0,  
                'created_at' => date('Y-m-d H:i:s')  
            ];  

            $result = $this->evaluationModel->createPerformanceGoal($goal_data);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            $goal_id = $result['goal_id'];  

            Utils::logActivity("User ID {$user_id} created performance goal ID {$goal_id}");  

            Utils::sendSuccess('Performance goal berhasil dibuat', [  
                'goal_id' => $goal_id  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Create performance goal error', $e);  
            Utils::sendError('Gagal membuat performance goal', 500);  
        }  
    }  

    /**  
     * Get performance goals  
     * @return void  
     */  
    public function getPerformanceGoals() {  
        try {  
            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            $employee_id = $_GET['employee_id'] ?? $user_id;  
            $status = $_GET['status'] ?? '';  
            $page = $_GET['page'] ?? 1;  
            $limit = $_GET['limit'] ?? 10;  

            // Check permission  
            $user = $this->userModel->getUserById($user_id);  
            if ($employee_id !== $user_id && $user['role'] !== ROLE_ADMIN && $user['role'] !== ROLE_MANAGER) {  
                Utils::sendError('Anda tidak memiliki akses', 403);  
            }  

            // Validate pagination  
            $pagination_validation = Validation::validatePagination($page, $limit);  
            if (!$pagination_validation['valid']) {  
                Utils::sendValidationError($pagination_validation['errors']);  
            }  

            $offset = ($page - 1) * $limit;  

            // Get goals  
            $goals = $this->evaluationModel->getPerformanceGoals($employee_id, $status, $limit, $offset);  
            $total = $this->evaluationModel->countPerformanceGoals($employee_id, $status);  

            // Enhance goal data  
            foreach ($goals as &$goal) {  
                $goal['milestones'] = $this->evaluationModel->getGoalMilestones($goal['id']);  
                $goal['days_remaining'] = $this->getDaysRemaining($goal['target_date']);  
            }  

            Utils::sendSuccess('Performance goals retrieved', [  
                'goals' => $goals,  
                'total' => $total,  
                'page' => $page,  
                'limit' => $limit,  
                'pages' => ceil($total / $limit)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get performance goals error', $e);  
            Utils::sendError('Gagal mengambil performance goals', 500);  
        }  
    }  

    /**  
     * Update goal progress  
     * @return void  
     */  
    public function updateGoalProgress() {  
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

            // Validate  
            if (empty($data['goal_id']) || !isset($data['progress'])) {  
                Utils::sendValidationError(['goal_id' => 'Goal ID tidak valid', 'progress' => 'Progress tidak valid']);  
            }  

            // Validate progress  
            if (!is_numeric($data['progress']) || $data['progress'] < 0 || $data['progress'] > 100) {  
                Utils::sendValidationError(['progress' => 'Progress harus antara 0-100']);  
            }  

            // Get goal  
            $goal = $this->evaluationModel->getPerformanceGoalById($data['goal_id']);  
            if (!$goal) {  
                Utils::sendError('Performance goal tidak ditemukan', 404);  
            }  

            // Check if user is goal owner  
            if ($goal['employee_id'] !== $user_id) {  
                Utils::sendError('Anda hanya bisa update goal sendiri', 403);  
            }  

            // Update goal progress  
            $update_data = [  
                'progress' => $data['progress'],  
                'notes' => $data['notes'] ?? null,  
                'updated_at' => date('Y-m-d H:i:s')  
            ];  

            // Auto-complete goal if progress is 100%  
            if ($data['progress'] === 100) {  
                $update_data['status'] = GOAL_STATUS_COMPLETED;  
                $update_data['completed_at'] = date('Y-m-d H:i:s');  
            }  

            $result = $this->evaluationModel->updatePerformanceGoal($data['goal_id'], $update_data);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} updated goal progress for goal ID {$data['goal_id']}");  

            Utils::sendSuccess('Goal progress berhasil diupdate', [  
                'progress' => $data['progress']  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Update goal progress error', $e);  
            Utils::sendError('Gagal mengupdate goal progress', 500);  
        }  
    }  

    /**  
     * Add goal milestone  
     * @return void  
     */  
    public function addGoalMilestone() {  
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

            // Validate  
            $validation = Validation::validateRequired($data, ['goal_id', 'milestone_title', 'milestone_date']);  
            if (!$validation['valid']) {  
                Utils::sendValidationError($validation['errors']);  
            }  

            // Get goal  
            $goal = $this->evaluationModel->getPerformanceGoalById($data['goal_id']);  
            if (!$goal) {  
                Utils::sendError('Performance goal tidak ditemukan', 404);  
            }  

            // Check if user is goal owner  
            if ($goal['employee_id'] !== $user_id) {  
                Utils::sendError('Anda hanya bisa menambah milestone untuk goal sendiri', 403);  
            }  

            // Validate date  
            if (!strtotime($data['milestone_date'])) {  
                Utils::sendValidationError(['milestone_date' => 'Invalid date']);  
            }  

            // Add milestone  
            $milestone_data = [  
                'goal_id' => $data['goal_id'],  
                'milestone_title' => $data['milestone_title'],  
                'description' => $data['description'] ?? null,  
                'milestone_date' => $data['milestone_date'],  
                'status' => MILESTONE_STATUS_PENDING,  
                'created_at' => date('Y-m-d H:i:s')  
            ];  

            $result = $this->evaluationModel->addGoalMilestone($milestone_data);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            $milestone_id = $result['milestone_id'];  

            Utils::logActivity("User ID {$user_id} added milestone to goal ID {$data['goal_id']}");  

            Utils::sendSuccess('Goal milestone berhasil ditambahkan', [  
                'milestone_id' => $milestone_id  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Add goal milestone error', $e);  
            Utils::sendError('Gagal menambah goal milestone', 500);  
        }  
    }  

    /**  
     * Update milestone status  
     * @return void  
     */  
    public function updateMilestoneStatus() {  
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

            // Validate  
            if (empty($data['milestone_id']) || empty($data['status'])) {  
                Utils::sendValidationError(['milestone_id' => 'Milestone ID tidak valid', 'status' => 'Status tidak valid']);  
            }  

            // Get milestone  
            $milestone = $this->evaluationModel->getGoalMilestoneById($data['milestone_id']);  
            if (!$milestone) {  
                Utils::sendError('Goal milestone tidak ditemukan', 404);  
            }  

            // Get goal  
            $goal = $this->evaluationModel->getPerformanceGoalById($milestone['goal_id']);  
            if ($goal['employee_id'] !== $user_id) {  
                Utils::sendError('Anda tidak memiliki akses', 403);  
            }  

            // Update milestone  
            $update_data = [  
                'status' => $data['status'],  
                'completed_at' => $data['status'] === MILESTONE_STATUS_COMPLETED ? date('Y-m-d H:i:s') : null  
            ];  

            $result = $this->evaluationModel->updateGoalMilestone($data['milestone_id'], $update_data);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::sendSuccess('Milestone status berhasil diupdate');  

        } catch (Exception $e) {  
            Utils::logError('Update milestone status error', $e);  
            Utils::sendError('Gagal mengupdate milestone status', 500);  
        }  
    }  

    // =====================================================  
    // COMPETENCY ASSESSMENT  
    // =====================================================  

    /**  
     * Create competency assessment  
     * @return void  
     */  
    public function createCompetencyAssessment() {  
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

            // Validate  
            $validation = Validation::validateRequired($data, ['employee_id', 'competency_id', 'assessment_score']);  
            if (!$validation['valid']) {  
                Utils::sendValidationError($validation['errors']);  
            }  

            // Check if employee exists  
            $employee = $this->userModel->getUserById($data['employee_id']);  
            if (!$employee) {  
                Utils::sendError('Employee tidak ditemukan', 404);  
            }  

            // Check if user is manager/admin  
            $user = $this->userModel->getUserById($user_id);  
            if (!in_array($user['role'], [ROLE_ADMIN, ROLE_MANAGER])) {  
                Utils::sendError('Hanya manager/admin yang bisa membuat competency assessment', 403);  
            }  

            // Validate score  
            if (!is_numeric($data['assessment_score']) || $data['assessment_score'] < 0 || $data['assessment_score'] > 5) {  
                Utils::sendValidationError(['assessment_score' => 'Score harus antara 0-5']);  
            }  

            // Create assessment  
            $assessment_data = [  
                'employee_id' => $data['employee_id'],  
                'competency_id' => $data['competency_id'],  
                'assessed_by' => $user_id,  
                'assessment_score' => $data['assessment_score'],  
                'assessment_level' => $this->getCompetencyLevel($data['assessment_score']),  
                'observations' => $data['observations'] ?? null,  
                'assessment_date' => date('Y-m-d'),  
                'created_at' => date('Y-m-d H:i:s')  
            ];  

            $result = $this->evaluationModel->createCompetencyAssessment($assessment_data);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            $assessment_id = $result['assessment_id'];  

            Utils::logActivity("User ID {$user_id} created competency assessment ID {$assessment_id}");  

                        Utils::sendSuccess('Competency assessment berhasil dibuat', [
                'assessment_id' => $assessment_id
            ]);

        } catch (Exception $e) {
            Utils::logError('Create competency assessment error', $e);
            Utils::sendError('Gagal membuat competency assessment', 500);
        }
    }

    /**
     * Get competency assessments
     * @return void
     */
    public function getCompetencyAssessments() {
        try {
            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            $employee_id = $_GET['employee_id'] ?? $user_id;
            $page = $_GET['page'] ?? 1;
            $limit = $_GET['limit'] ?? 10;

            // Check permission
            $user = $this->userModel->getUserById($user_id);
            if ($employee_id !== $user_id && $user['role'] !== ROLE_ADMIN) {
                Utils::sendError('Anda hanya bisa lihat assessment sendiri', 403);
            }

            // Validate pagination
            $pagination_validation = Validation::validatePagination($page, $limit);
            if (!$pagination_validation['valid']) {
                Utils::sendValidationError($pagination_validation['errors']);
            }

            $offset = ($page - 1) * $limit;

            // Get assessments
            $assessments = $this->evaluationModel->getCompetencyAssessments($employee_id, $limit, $offset);
            $total = $this->evaluationModel->countCompetencyAssessments($employee_id);

            // Enhance assessment data
            foreach ($assessments as &$assessment) {
                $assessment['assessor'] = $this->userModel->getUserById($assessment['assessed_by']);
                $assessment['competency'] = $this->evaluationModel->getCompetencyById($assessment['competency_id']);
            }

            Utils::sendSuccess('Competency assessments retrieved', [
                'assessments' => $assessments,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'pages' => ceil($total / $limit)
            ]);

        } catch (Exception $e) {
            Utils::logError('Get competency assessments error', $e);
            Utils::sendError('Gagal mengambil competency assessments', 500);
        }
    }

    /**
     * Get employee competency profile
     * @return void
     */
    public function getEmployeeCompetencyProfile() {
        try {
            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            $employee_id = $_GET['employee_id'] ?? $user_id;

            // Check permission
            $user = $this->userModel->getUserById($user_id);
            if ($employee_id !== $user_id && $user['role'] !== ROLE_ADMIN) {
                Utils::sendError('Anda tidak memiliki akses', 403);
            }

            // Get employee
            $employee = $this->userModel->getUserById($employee_id);
            if (!$employee) {
                Utils::sendError('Employee tidak ditemukan', 404);
            }

            // Get competency profile
            $profile = [
                'total_competencies' => $this->evaluationModel->countCompetencies(),
                'assessed_competencies' => $this->evaluationModel->countAssessedCompetencies($employee_id),
                'average_score' => $this->evaluationModel->getAverageCompetencyScore($employee_id),
                'competency_details' => $this->evaluationModel->getEmployeeCompetencyDetails($employee_id),
                'strengths' => $this->evaluationModel->getCompetencyStrengths($employee_id, 3),
                'development_areas' => $this->evaluationModel->getCompetencyGaps($employee_id, 3)
            ];

            Utils::sendSuccess('Employee competency profile retrieved', [
                'employee' => $employee,
                'profile' => $profile
            ]);

        } catch (Exception $e) {
            Utils::logError('Get employee competency profile error', $e);
            Utils::sendError('Gagal mengambil employee competency profile', 500);
        }
    }

    // =====================================================
    // TRAINING & DEVELOPMENT
    // =====================================================

    /**
     * Create training plan
     * @return void
     */
    public function createTrainingPlan() {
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

            // Validate
            $validation = Validation::validateRequired($data, ['employee_id', 'training_title', 'start_date', 'end_date']);
            if (!$validation['valid']) {
                Utils::sendValidationError($validation['errors']);
            }

            // Check if employee exists
            $employee = $this->userModel->getUserById($data['employee_id']);
            if (!$employee) {
                Utils::sendError('Employee tidak ditemukan', 404);
            }

            // Check if user is manager/admin
            $user = $this->userModel->getUserById($user_id);
            if (!in_array($user['role'], [ROLE_ADMIN, ROLE_MANAGER])) {
                Utils::sendError('Hanya manager/admin yang bisa membuat training plan', 403);
            }

            // Validate dates
            if (!strtotime($data['start_date']) || !strtotime($data['end_date'])) {
                Utils::sendValidationError(['start_date' => 'Invalid date', 'end_date' => 'Invalid date']);
            }

            // Create training plan
            $plan_data = [
                'employee_id' => $data['employee_id'],
                'training_title' => $data['training_title'],
                'description' => $data['description'] ?? null,
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'training_type' => $data['training_type'] ?? 'internal',
                'cost' => $data['cost'] ?? null,
                'status' => TRAINING_STATUS_PLANNED,
                'created_by' => $user_id,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $result = $this->evaluationModel->createTrainingPlan($plan_data);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            $plan_id = $result['plan_id'];

            // Send notification to employee
            $this->sendTrainingNotification($data['employee_id'], $plan_id);

            Utils::logActivity("User ID {$user_id} created training plan ID {$plan_id}");

            Utils::sendSuccess('Training plan berhasil dibuat', [
                'plan_id' => $plan_id
            ]);

        } catch (Exception $e) {
            Utils::logError('Create training plan error', $e);
            Utils::sendError('Gagal membuat training plan', 500);
        }
    }

    /**
     * Get training plans
     * @return void
     */
    public function getTrainingPlans() {
        try {
            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            $employee_id = $_GET['employee_id'] ?? $user_id;
            $status = $_GET['status'] ?? '';
            $page = $_GET['page'] ?? 1;
            $limit = $_GET['limit'] ?? 10;

            // Check permission
            $user = $this->userModel->getUserById($user_id);
            if ($employee_id !== $user_id && $user['role'] !== ROLE_ADMIN && $user['role'] !== ROLE_MANAGER) {
                Utils::sendError('Anda tidak memiliki akses', 403);
            }

            // Validate pagination
            $pagination_validation = Validation::validatePagination($page, $limit);
            if (!$pagination_validation['valid']) {
                Utils::sendValidationError($pagination_validation['errors']);
            }

            $offset = ($page - 1) * $limit;

            // Get training plans
            $plans = $this->evaluationModel->getTrainingPlans($employee_id, $status, $limit, $offset);
            $total = $this->evaluationModel->countTrainingPlans($employee_id, $status);

            // Enhance plan data
            foreach ($plans as &$plan) {
                $plan['created_by_user'] = $this->userModel->getUserById($plan['created_by']);
            }

            Utils::sendSuccess('Training plans retrieved', [
                'plans' => $plans,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'pages' => ceil($total / $limit)
            ]);

        } catch (Exception $e) {
            Utils::logError('Get training plans error', $e);
            Utils::sendError('Gagal mengambil training plans', 500);
        }
    }

    /**
     * Complete training
     * @return void
     */
    public function completeTraining() {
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

            // Validate
            if (empty($data['plan_id'])) {
                Utils::sendValidationError(['plan_id' => 'Plan ID tidak valid']);
            }

            // Get training plan
            $plan = $this->evaluationModel->getTrainingPlanById($data['plan_id']);
            if (!$plan) {
                Utils::sendError('Training plan tidak ditemukan', 404);
            }

            // Check if user is employee or manager/admin
            $user = $this->userModel->getUserById($user_id);
            if ($plan['employee_id'] !== $user_id && !in_array($user['role'], [ROLE_ADMIN, ROLE_MANAGER])) {
                Utils::sendError('Anda tidak memiliki akses', 403);
            }

            // Update training plan
            $update_data = [
                'status' => TRAINING_STATUS_COMPLETED,
                'completion_date' => date('Y-m-d'),
                'completion_feedback' => $data['feedback'] ?? null,
                'completion_rating' => $data['rating'] ?? null
            ];

            $result = $this->evaluationModel->updateTrainingPlan($data['plan_id'], $update_data);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::logActivity("User ID {$user_id} completed training plan ID {$data['plan_id']}");

            Utils::sendSuccess('Training berhasil diselesaikan');

        } catch (Exception $e) {
            Utils::logError('Complete training error', $e);
            Utils::sendError('Gagal menyelesaikan training', 500);
        }
    }

    // =====================================================
    // PERFORMANCE IMPROVEMENT PLAN (PIP)
    // =====================================================

    /**
     * Create performance improvement plan
     * @return void
     */
    public function createPIP() {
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

            // Validate
            $validation = Validation::validateRequired($data, ['employee_id', 'issues', 'start_date', 'end_date']);
            if (!$validation['valid']) {
                Utils::sendValidationError($validation['errors']);
            }

            // Check if employee exists
            $employee = $this->userModel->getUserById($data['employee_id']);
            if (!$employee) {
                Utils::sendError('Employee tidak ditemukan', 404);
            }

            // Check if user is manager/admin
            $user = $this->userModel->getUserById($user_id);
            if (!in_array($user['role'], [ROLE_ADMIN, ROLE_MANAGER])) {
                Utils::sendError('Hanya manager/admin yang bisa membuat PIP', 403);
            }

            // Create PIP
            $pip_data = [
                'employee_id' => $data['employee_id'],
                'issues' => $data['issues'],
                'objectives' => $data['objectives'] ?? null,
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'status' => PIP_STATUS_ACTIVE,
                'created_by' => $user_id,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $result = $this->evaluationModel->createPIP($pip_data);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            $pip_id = $result['pip_id'];

            // Send notification to employee
            $this->sendPIPNotification($data['employee_id'], $pip_id);

            Utils::logActivity("User ID {$user_id} created PIP ID {$pip_id}");

            Utils::sendSuccess('Performance Improvement Plan berhasil dibuat', [
                'pip_id' => $pip_id
            ]);

        } catch (Exception $e) {
            Utils::logError('Create PIP error', $e);
            Utils::sendError('Gagal membuat Performance Improvement Plan', 500);
        }
    }

    /**
     * Get PIPs
     * @return void
     */
    public function getPIPs() {
        try {
            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            $employee_id = $_GET['employee_id'] ?? null;
            $status = $_GET['status'] ?? '';
            $page = $_GET['page'] ?? 1;
            $limit = $_GET['limit'] ?? 10;

            // Check permission
            $user = $this->userModel->getUserById($user_id);
            if ($employee_id && $employee_id !== $user_id && $user['role'] !== ROLE_ADMIN) {
                Utils::sendError('Anda tidak memiliki akses', 403);
            }

            // Validate pagination
            $pagination_validation = Validation::validatePagination($page, $limit);
            if (!$pagination_validation['valid']) {
                Utils::sendValidationError($pagination_validation['errors']);
            }

            $offset = ($page - 1) * $limit;

            // Get PIPs
            if ($employee_id) {
                $pips = $this->evaluationModel->getEmployeePIPs($employee_id, $status, $limit, $offset);
                $total = $this->evaluationModel->countEmployeePIPs($employee_id, $status);
            } else {
                $pips = $this->evaluationModel->getAllPIPs($status, $limit, $offset);
                $total = $this->evaluationModel->countAllPIPs($status);
            }

            // Enhance PIP data
            foreach ($pips as &$pip) {
                $pip['employee'] = $this->userModel->getUserById($pip['employee_id']);
                $pip['created_by_user'] = $this->userModel->getUserById($pip['created_by']);
                $pip['check_ins'] = $this->evaluationModel->getPIPCheckIns($pip['id']);
            }

            Utils::sendSuccess('Performance Improvement Plans retrieved', [
                'pips' => $pips,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'pages' => ceil($total / $limit)
            ]);

        } catch (Exception $e) {
            Utils::logError('Get PIPs error', $e);
            Utils::sendError('Gagal mengambil Performance Improvement Plans', 500);
        }
    }

    /**
     * Add PIP check-in
     * @return void
     */
    public function addPIPCheckIn() {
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

            // Validate
            $validation = Validation::validateRequired($data, ['pip_id', 'check_in_date', 'status']);
            if (!$validation['valid']) {
                Utils::sendValidationError($validation['errors']);
            }

            // Get PIP
            $pip = $this->evaluationModel->getPIPById($data['pip_id']);
            if (!$pip) {
                Utils::sendError('PIP tidak ditemukan', 404);
            }

            // Check if user is manager/admin
            $user = $this->userModel->getUserById($user_id);
            if (!in_array($user['role'], [ROLE_ADMIN, ROLE_MANAGER])) {
                Utils::sendError('Hanya manager/admin yang bisa add check-in', 403);
            }

            // Add check-in
            $checkin_data = [
                'pip_id' => $data['pip_id'],
                'check_in_date' => $data['check_in_date'],
                'status' => $data['status'],
                'notes' => $data['notes'] ?? null,
                'conducted_by' => $user_id,
                'created_at' => date('Y-m-d H:i:s')
            ];

            $result = $this->evaluationModel->addPIPCheckIn($checkin_data);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            $checkin_id = $result['checkin_id'];

            Utils::logActivity("User ID {$user_id} added PIP check-in to PIP ID {$data['pip_id']}");

            Utils::sendSuccess('PIP check-in berhasil ditambahkan', [
                'checkin_id' => $checkin_id
            ]);

        } catch (Exception $e) {
            Utils::logError('Add PIP check-in error', $e);
            Utils::sendError('Gagal menambah PIP check-in', 500);
        }
    }

    /**
     * Complete PIP
     * @return void
     */
    public function completePIP() {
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

            // Validate
            if (empty($data['pip_id']) || empty($data['completion_status'])) {
                Utils::sendValidationError(['pip_id' => 'PIP ID tidak valid', 'completion_status' => 'Completion status tidak valid']);
            }

            // Get PIP
            $pip = $this->evaluationModel->getPIPById($data['pip_id']);
            if (!$pip) {
                Utils::sendError('PIP tidak ditemukan', 404);
            }

            // Check if user is manager/admin
            $user = $this->userModel->getUserById($user_id);
            if (!in_array($user['role'], [ROLE_ADMIN, ROLE_MANAGER])) {
                Utils::sendError('Hanya manager/admin yang bisa complete PIP', 403);
            }

            // Validate completion status
            $valid_statuses = [PIP_STATUS_SUCCESSFUL, PIP_STATUS_UNSUCCESSFUL];
            if (!in_array($data['completion_status'], $valid_statuses)) {
                Utils::sendValidationError(['completion_status' => 'Completion status tidak valid']);
            }

            // Update PIP
            $update_data = [
                'status' => $data['completion_status'],
                'completion_date' => date('Y-m-d'),
                'final_comments' => $data['comments'] ?? null
            ];

            $result = $this->evaluationModel->updatePIP($data['pip_id'], $update_data);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            // Send notification to employee
            $this->sendPIPNotification($pip['employee_id'], $data['pip_id'], 'completed');

            Utils::logActivity("User ID {$user_id} completed PIP ID {$data['pip_id']}");

            Utils::sendSuccess('PIP berhasil diselesaikan');

        } catch (Exception $e) {
            Utils::logError('Complete PIP error', $e);
            Utils::sendError('Gagal menyelesaikan PIP', 500);
        }
    }

    // =====================================================
    // REPORTS & ANALYTICS
    // =====================================================

    /**
     * Get evaluation report
     * @return void
     */
    public function getEvaluationReport() {
        try {
            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            $cycle_id = $_GET['cycle_id'] ?? null;
            $report_type = $_GET['report_type'] ?? 'summary'; // summary, detailed, comparative

            if (!$cycle_id) {
                Utils::sendValidationError(['cycle_id' => 'Cycle ID tidak valid']);
            }

            // Get cycle
            $cycle = $this->evaluationModel->getEvaluationCycleById($cycle_id);
            if (!$cycle) {
                Utils::sendError('Evaluation cycle tidak ditemukan', 404);
            }

            // Check permission (admin/manager only)
            $user = $this->userModel->getUserById($user_id);
            if (!in_array($user['role'], [ROLE_ADMIN, ROLE_MANAGER])) {
                Utils::sendError('Hanya manager/admin yang bisa lihat report', 403);
            }

            // Get report data based on type
            $report_data = [];

            if ($report_type === 'summary') {
                $report_data = $this->generateEvaluationSummaryReport($cycle_id);
            } elseif ($report_type === 'detailed') {
                $report_data = $this->generateDetailedEvaluationReport($cycle_id);
            } elseif ($report_type === 'comparative') {
                $report_data = $this->generateComparativeEvaluationReport($cycle_id);
            }

            Utils::sendSuccess('Evaluation report retrieved', [
                'cycle' => $cycle,
                'report_type' => $report_type,
                'report_data' => $report_data,
                'generated_at' => date('Y-m-d H:i:s')
            ]);

        } catch (Exception $e) {
            Utils::logError('Get evaluation report error', $e);
            Utils::sendError('Gagal mengambil evaluation report', 500);
        }
    }

    /**
     * Get department performance report
     * @return void
     */
    public function getDepartmentPerformanceReport() {
        try {
            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            $department_id = $_GET['department_id'] ?? null;
            $period = $_GET['period'] ?? 'quarterly'; // monthly, quarterly, annual

            if (!$department_id) {
                Utils::sendValidationError(['department_id' => 'Department ID tidak valid']);
            }

            // Check permission
            $user = $this->userModel->getUserById($user_id);
            if (!in_array($user['role'], [ROLE_ADMIN, ROLE_MANAGER])) {
                Utils::sendError('Hanya manager/admin yang bisa lihat report', 403);
            }

            // Get department performance data
            $report = [
                'department_id' => $department_id,
                'period' => $period,
                'total_employees' => $this->evaluationModel->getDepartmentEmployeeCount($department_id),
                'average_performance_score' => $this->evaluationModel->getDepartmentAverageScore($department_id, $period),
                'performance_distribution' => $this->evaluationModel->getDepartmentPerformanceDistribution($department_id, $period),
                'top_performers' => $this->evaluationModel->getDepartmentTopPerformers($department_id, $period, 5),
                'improvement_needed' => $this->evaluationModel->getDepartmentImprovementNeeded($department_id, $period, 5),
                'trends' => $this->evaluationModel->getDepartmentPerformanceTrends($department_id, $period)
            ];

            Utils::sendSuccess('Department performance report retrieved', [
                'report' => $report
            ]);

        } catch (Exception $e) {
            Utils::logError('Get department performance report error', $e);
            Utils::sendError('Gagal mengambil department performance report', 500);
        }
    }

    /**
     * Export evaluation data
     * @return void
     */
    public function exportEvaluationData() {
        try {
            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            $cycle_id = $_GET['cycle_id'] ?? null;
            $format = $_GET['format'] ?? 'excel'; // excel, pdf, csv

            if (!$cycle_id) {
                Utils::sendValidationError(['cycle_id' => 'Cycle ID tidak valid']);
            }

            // Check permission
            $user = $this->userModel->getUserById($user_id);
            if (!in_array($user['role'], [ROLE_ADMIN, ROLE_MANAGER])) {
                Utils::sendError('Hanya manager/admin yang bisa export data', 403);
            }

            // Get evaluation data
            $evaluations = $this->evaluationModel->getCycleEvaluations($cycle_id);

            if ($format === 'excel') {
                $this->exportToExcel($evaluations, 'evaluations');
            } elseif ($format === 'csv') {
                $this->exportToCSV($evaluations, 'evaluations');
            } elseif ($format === 'pdf') {
                $this->exportToPDF($evaluations, 'evaluations');
            }

            Utils::logActivity("User ID {$user_id} exported evaluation data from cycle ID {$cycle_id}");
            exit;

        } catch (Exception $e) {
            Utils::logError('Export evaluation data error', $e);
            Utils::sendError('Gagal export data', 500);
        }
    }

    // =====================================================
    // HELPER FUNCTIONS
    // =====================================================

    /**
     * Get rating level based on score
     * @param float $score
     * @return string
     */
    private function getRatingLevel($score) {
        if ($score >= 90) {
            return 'excellent';
        } elseif ($score >= 75) {
            return 'good';
        } elseif ($score >= 60) {
            return 'satisfactory';
        } elseif ($score >= 45) {
            return 'needs_improvement';
        } else {
            return 'unsatisfactory';
        }
    }

    /**
     * Get competency level based on score
     * @param float $score
     * @return string
     */
    private function getCompetencyLevel($score) {
        if ($score >= 4.5) {
            return 'expert';
        } elseif ($score >= 3.5) {
            return 'proficient';
        } elseif ($score >= 2.5) {
            return 'intermediate';
        } elseif ($score >= 1.5) {
            return 'beginner';
        } else {
            return 'novice';
        }
    }

    /**
     * Get days remaining until target date
     * @param string $target_date
     * @return int
     */
    private function getDaysRemaining($target_date) {
        $target = new DateTime($target_date);
        $now = new DateTime();
        $interval = $now->diff($target);
        return $interval->days;
    }

    /**
     * Send evaluation notification
     * @param int $user_id
     * @param int $evaluation_id
     * @param string $action
     * @return void
     */
    private function sendEvaluationNotification($user_id, $evaluation_id, $action = 'created') {
        try {
            $evaluation = $this->evaluationModel->getEvaluationById($evaluation_id);
            $user = $this->userModel->getUserById($user_id);

            if (!$evaluation || !$user || !$user['email']) {
                return;
            }

            $subject = '';
            $message = '';

            if ($action === 'created') {
                $subject = 'New Evaluation Created';
                $message = "You have a new evaluation for the cycle period.";
            } elseif ($action === 'submitted') {
                $subject = 'Evaluation Submitted';
                $message = "Your evaluation has been submitted and is pending review.";
            } elseif ($action === 'approved') {
                $subject = 'Evaluation Approved';
                $message = "Your evaluation has been approved.";
            } elseif ($action === 'rejected') {
                $subject = 'Evaluation Rejected';
                $message = "Your evaluation has been rejected. Please review and resubmit.";
            }

            // Send email
            Utils::sendEmail($user['email'], $subject, $message);

            // Send in-app notification
            $this->notificationService->sendNotification($user_id, [
                'type' => 'evaluation_' . $action,
                'evaluation_id' => $evaluation_id,
                'title' => $subject,
                'body' => $message
            ]);

        } catch (Exception $e) {
            Utils::logError('Send evaluation notification error', $e);
        }
    }

    /**
     * Send performance notification
     * @param int $user_id
     * @param int $rating_id
     * @return void
     */
    private function sendPerformanceNotification($user_id, $rating_id) {
        try {
            $rating = $this->evaluationModel->getPerformanceRatingById($rating_id);
            $user = $this->userModel->getUserById($user_id);

            if (!$rating || !$user || !$user['email']) {
                return;
            }

            $subject = 'New Performance Rating';
            $message = "You have received a new performance rating for period: " . $rating['rating_period'];

            // Send email
            Utils::sendEmail($user['email'], $subject, $message);

            // Send in-app notification
            $this->notificationService->sendNotification($user_id, [
                'type' => 'performance_rating',
                'rating_id' => $rating_id,
                'score' => $rating['performance_score'],
                'title' => $subject,
                'body' => $message
            ]);

        } catch (Exception $e) {
            Utils::logError('Send performance notification error', $e);
        }
    }

    /**
     * Send feedback notification
     * @param int $user_id
     * @param int $feedback_id
     * @return void
     */
    private function sendFeedbackNotification($user_id, $feedback_id) {
        try {
            $feedback = $this->evaluationModel->get360FeedbackById($feedback_id);
            $user = $this->userModel->getUserById($user_id);

            if (!$feedback || !$user || !$user['email']) {
                return;
            }

            $subject = 'New 360 Feedback Received';
            $message = "You have received new feedback from your team.";

            // Send email
            Utils::sendEmail($user['email'], $subject, $message);

            // Send in-app notification
            $this->notificationService->sendNotification($user_id, [
                'type' => 'feedback_received',
                'feedback_id' => $feedback_id,
                'category' => $feedback['category'],
                'title' => $subject,
                'body' => $message
            ]);

        } catch (Exception $e) {
            Utils::logError('Send feedback notification error', $e);
        }
    }

    /**
     * Send training notification
     * @param int $user_id
     * @param int $plan_id
     * @return void
     */
    private function sendTrainingNotification($user_id, $plan_id) {
        try {
            $plan = $this->evaluationModel->getTrainingPlanById($plan_id);
            $user = $this->userModel->getUserById($user_id);

            if (!$plan || !$user || !$user['email']) {
                return;
            }

            $subject = 'New Training Plan Assigned';
            $message = "You have been assigned a new training: " . $plan['training_title'];

            // Send email
            Utils::sendEmail($user['email'], $subject, $message);

            // Send in-app notification
            $this->notificationService->sendNotification($user_id, [
                'type' => 'training_assigned',
                'plan_id' => $plan_id,
                'title' => $subject,
                'body' => $message
            ]);

        } catch (Exception $e) {
            Utils::logError('Send training notification error', $e);
        }
    }

    /**
     * Send PIP notification
     * @param int $user_id
     * @param int $pip_id
     * @param string $action
     * @return void
     */
    private function sendPIPNotification($user_id, $pip_id, $action = 'created') {
        try {
            $pip = $this->evaluationModel->getPIPById($pip_id);
            $user = $this->userModel->getUserById($user_id);

            if (!$pip || !$user || !$user['email']) {
                return;
            }

            $subject = '';
            $message = '';

            if ($action === 'created') {
                $subject = 'Performance Improvement Plan Created';
                $message = "A Performance Improvement Plan has been created for you.";
            } elseif ($action === 'completed') {
                $subject = 'Performance Improvement Plan Completed';
                $message = "Your Performance Improvement Plan has been completed.";
            }

            // Send email
            Utils::sendEmail($user['email'], $subject, $message);

            // Send in-app notification
            $this->notificationService->sendNotification($user_id, [
                'type' => 'pip_' . $action,
                'pip_id' => $pip_id,
                'title' => $subject,
                'body' => $message
            ]);

        } catch (Exception $e) {
            Utils::logError('Send PIP notification error', $e);
        }
    }

    /**
     * Generate evaluation summary report
     * @param int $cycle_id
     * @return array
     */
    private function generateEvaluationSummaryReport($cycle_id) {
        return [
            'total_evaluations' => $this->evaluationModel->countCycleEvaluations($cycle_id),
            'completed_evaluations' => $this->evaluationModel->countCompletedEvaluations($cycle_id),
            'pending_evaluations' => $this->evaluationModel->countPendingEvaluations($cycle_id),
            'average_score' => $this->evaluationModel->getAverageScore($cycle_id),
            'score_distribution' => $this->evaluationModel->getScoreDistribution($cycle_id),
            'completion_percentage' => $this->evaluationModel->getCycleCompletionRate($cycle_id)
        ];
    }

    /**
     * Generate detailed evaluation report
     * @param int $cycle_id
     * @return array
     */
    private function generateDetailedEvaluationReport($cycle_id) {
        $evaluations = $this->evaluationModel->getCycleEvaluations($cycle_id);
        $detailed = [];

        foreach ($evaluations as $evaluation) {
            $detailed[] = [
                'employee' => $this->userModel->getUserById($evaluation['employee_id']),
                'evaluator' => $this->userModel->getUserById($evaluation['evaluator_id']),
                'overall_score' => $evaluation['overall_score'],
                'status' => $evaluation['status'],
                'criteria_scores' => $this->evaluationModel->getEvaluationCriteriaScores($evaluation['id'])
            ];
        }

        return $detailed;
    }

    /**
     * Generate comparative evaluation report
     * @param int $cycle_id
     * @return array
     */
    private function generateComparativeEvaluationReport($cycle_id) {
        return [
            'department_comparison' => $this->evaluationModel->getDepartmentComparison($cycle_id),
            'role_comparison' => $this->evaluationModel->getRoleComparison($cycle_id),
            'performance_rankings' => $this->evaluationModel->getPerformanceRankings($cycle_id)
        ];
    }

    /**
     * Export to Excel
     * @param array $data
     * @param string $filename
     * @return void
     */
    private function exportToExcel($data, $filename) {
        // Implementation using PHPExcel or similar
        $excel_helper = new ExcelHelper();
        $excel_helper->createFromArray($data);
        $excel_helper->download($filename . '_' . date('Y-m-d') . '.xlsx');
    }

    /**
     * Export to CSV
     * @param array $data
     * @param string $filename
     * @return void
     */
    private function exportToCSV($data, $filename) {
        $output = fopen('php://output', 'w');
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=' . $filename . '_' . date('Y-m-d') . '.csv');

        // Write headers
        if (!empty($data)) {
            fputcsv($output, array_keys($data[0]));
            foreach ($data as $row) {
                fputcsv($output, $row);
            }
        }

        fclose($output);
    }

    /**
     * Export to PDF
     * @param array $data
     * @param string $filename
     * @return void
     */
    private function exportToPDF($data, $filename) {
        $pdf_helper = new PDFHelper();
        $pdf_helper->setTitle(ucfirst($filename));
        $pdf_helper->addText(ucfirst($filename));
        $pdf_helper->addText('Generated: ' . date('Y-m-d H:i:s'));
        $pdf_helper->addText('');

        if (!empty($data)) {
            foreach ($data as $row) {
                foreach ($row as $key => $value) {
                    $pdf_helper->addText($key . ': ' . $value);
                }
                $pdf_helper->addText('');
            }
        }

        $pdf_helper->download($filename . '_' . date('Y-m-d') . '.pdf');
    }
}

?>