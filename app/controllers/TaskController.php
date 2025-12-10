<?php  
/**  
 * SkillSync - Task Controller  
 * Controller untuk mengelola task management dengan detail  
 */  

class TaskController {  
    private $conn;  
    private $taskModel;  
    private $projectModel;  
    private $userModel;  
    private $authController;  

    public function __construct($conn) {  
        $this->conn = $conn;  
        $this->taskModel = new Task($conn);  
        $this->projectModel = new Project($conn);  
        $this->userModel = new User($conn);  
        $this->authController = new AuthController($conn);  
    }  

    // =====================================================  
    // CREATE TASK  
    // =====================================================  

    /**  
     * Create new task  
     * @return void  
     */  
    public function createTask() {  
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

            // Validate task data  
            $validation = Validation::validateTaskCreation($data);  
            if (!$validation['valid']) {  
                Utils::sendValidationError($validation['errors']);  
            }  

            // Check if user is project member  
            $project_member = $this->projectModel->getProjectMember($data['project_id'], $user_id);  
            if (!$project_member) {  
                Utils::sendError('Anda bukan anggota project ini', 403);  
            }  

            // Prepare task data  
            $task_data = [  
                'project_id' => $data['project_id'],  
                'title' => $data['title'],  
                'description' => $data['description'] ?? null,  
                'priority' => $data['priority'] ?? PRIORITY_MEDIUM,  
                'status' => TASK_STATUS_PENDING,  
                'due_date' => $data['due_date'] ?? null,  
                'assigned_to' => $data['assigned_to'] ?? null,  
                'estimated_hours' => $data['estimated_hours'] ?? 0,  
                'actual_hours' => 0,  
                'created_by' => $user_id  
            ];  

            // Create task  
            $result = $this->taskModel->createTask($task_data);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            $task_id = $result['task_id'];  

            // Add subtasks if provided  
            if (!empty($data['subtasks']) && is_array($data['subtasks'])) {  
                foreach ($data['subtasks'] as $subtask) {  
                    $this->taskModel->createSubtask(  
                        $task_id,  
                        $subtask['title'],  
                        $subtask['description'] ?? null  
                    );  
                }  
            }  

            // Add task tags if provided  
            if (!empty($data['tags']) && is_array($data['tags'])) {  
                foreach ($data['tags'] as $tag) {  
                    $this->taskModel->addTaskTag($task_id, $tag);  
                }  
            }  

            // Send notification to assignee  
            if (!empty($data['assigned_to']) && $data['assigned_to'] !== $user_id) {  
                $this->sendTaskAssignmentNotification($task_id, $data['assigned_to']);  
            }  

            Utils::logActivity("User ID {$user_id} created task ID {$task_id}");  

            Utils::sendSuccess('Task berhasil dibuat', [  
                'task_id' => $task_id,  
                'title' => $data['title']  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Create task error', $e);  
            Utils::sendError('Gagal membuat task', 500);  
        }  
    }  

    /**  
     * Get task by ID  
     * @return void  
     */  
    public function getTaskById() {  
        try {  
            $task_id = $_GET['task_id'] ?? null;  
            if (!$task_id) {  
                Utils::sendValidationError(['task_id' => 'Task ID tidak valid']);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Get task  
            $task = $this->taskModel->getTaskById($task_id);  
            if (!$task) {  
                Utils::sendError('Task tidak ditemukan', 404);  
            }  

            // Check if user is project member  
            $project_member = $this->projectModel->getProjectMember($task['project_id'], $user_id);  
            if (!$project_member) {  
                Utils::sendError('Anda bukan anggota project ini', 403);  
            }  

            // Get additional task information  
            $subtasks = $this->taskModel->getTaskSubtasks($task_id);  
            $comments = $this->taskModel->getTaskComments($task_id, 5);  
            $attachments = $this->taskModel->getTaskAttachments($task_id);  
            $tags = $this->taskModel->getTaskTags($task_id);  
            $activity_log = $this->taskModel->getTaskActivityLog($task_id, 10);  

            // Calculate task progress  
            $progress = $this->calculateTaskProgress($task_id, $subtasks);  

            // Get assignee info  
            $assignee = $task['assigned_to'] ? $this->userModel->getUserById($task['assigned_to']) : null;  

            // Get created by info  
            $created_by = $this->userModel->getUserById($task['created_by']);  

            Utils::sendSuccess('Task details retrieved', [  
                'task' => $task,  
                'assignee' => $assignee,  
                'created_by' => $created_by,  
                'subtasks' => $subtasks,  
                'subtask_count' => count($subtasks),  
                'comments' => $comments,  
                'comments_count' => count($comments),  
                'attachments' => $attachments,  
                'attachments_count' => count($attachments),  
                'tags' => $tags,  
                'activity_log' => $activity_log,  
                'progress' => $progress  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get task error', $e);  
            Utils::sendError('Gagal mengambil task', 500);  
        }  
    }  

    /**  
     * Get all tasks with filters  
     * @return void  
     */  
    public function getTasks() {  
        try {  
            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            $page = $_GET['page'] ?? 1;  
            $limit = $_GET['limit'] ?? 10;  
            $status = $_GET['status'] ?? '';  
            $priority = $_GET['priority'] ?? '';  
            $project_id = $_GET['project_id'] ?? '';  
            $assigned_to = $_GET['assigned_to'] ?? '';  

            // Validate pagination  
            $pagination_validation = Validation::validatePagination($page, $limit);  
            if (!$pagination_validation['valid']) {  
                Utils::sendValidationError($pagination_validation['errors']);  
            }  

            $offset = ($page - 1) * $limit;  

            // Build filter conditions  
            $filters = [  
                'status' => $status,  
                'priority' => $priority,  
                'project_id' => $project_id,  
                'assigned_to' => $assigned_to  
            ];  

            // Get tasks  
            $tasks = $this->taskModel->getTasks($filters, $limit, $offset);  
            $total = $this->taskModel->countTasks($filters);  

            // Enhance task data  
            foreach ($tasks as &$task) {  
                $task['assignee'] = $task['assigned_to'] ? $this->userModel->getUserById($task['assigned_to']) : null;  
                $subtasks = $this->taskModel->getTaskSubtasks($task['id']);  
                $task['subtask_count'] = count($subtasks);  
                $task['completed_subtasks'] = count(array_filter($subtasks, function($st) {  
                    return $st['status'] === SUBTASK_STATUS_COMPLETED;  
                }));  
            }  

            Utils::sendSuccess('Tasks retrieved', [  
                'tasks' => $tasks,  
                'total' => $total,  
                'page' => $page,  
                'limit' => $limit,  
                'pages' => ceil($total / $limit)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get tasks error', $e);  
            Utils::sendError('Gagal mengambil tasks', 500);  
        }  
    }  

    /**  
     * Search tasks  
     * @return void  
     */  
    public function searchTasks() {  
        try {  
            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            $keyword = $_GET['keyword'] ?? '';  
            $page = $_GET['page'] ?? 1;  
            $limit = $_GET['limit'] ?? 10;  

            if (empty($keyword)) {  
                Utils::sendValidationError(['keyword' => 'Keyword tidak boleh kosong']);  
            }  

            // Validate pagination  
            $pagination_validation = Validation::validatePagination($page, $limit);  
            if (!$pagination_validation['valid']) {  
                Utils::sendValidationError($pagination_validation['errors']);  
            }  

            $offset = ($page - 1) * $limit;  

            // Search tasks  
            $tasks = $this->taskModel->searchTasks($keyword, $limit, $offset);  
            $total = $this->taskModel->countSearchTasks($keyword);  

            // Enhance task data  
            foreach ($tasks as &$task) {  
                $task['assignee'] = $task['assigned_to'] ? $this->userModel->getUserById($task['assigned_to']) : null;  
            }  

            Utils::sendSuccess('Tasks found', [  
                'tasks' => $tasks,  
                'total' => $total,  
                'page' => $page,  
                'limit' => $limit,  
                'pages' => ceil($total / $limit)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Search tasks error', $e);  
            Utils::sendError('Gagal mencari tasks', 500);  
        }  
    }  

    // =====================================================  
    // UPDATE TASK  
    // =====================================================  

    /**  
     * Update task information  
     * @return void  
     */  
    public function updateTask() {  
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
            if (empty($data['task_id'])) {  
                Utils::sendValidationError(['task_id' => 'Task ID tidak valid']);  
            }  

            // Get task  
            $task = $this->taskModel->getTaskById($data['task_id']);  
            if (!$task) {  
                Utils::sendError('Task tidak ditemukan', 404);  
            }  

            // Check if user is project member  
            $project_member = $this->projectModel->getProjectMember($task['project_id'], $user_id);  
            if (!$project_member) {  
                Utils::sendError('Anda bukan anggota project ini', 403);  
            }  

            // Prepare update data  
            $update_data = [];  
            if (!empty($data['title'])) {  
                $update_data['title'] = $data['title'];  
            }  
            if (isset($data['description'])) {  
                $update_data['description'] = $data['description'];  
            }  
            if (isset($data['priority'])) {  
                $update_data['priority'] = $data['priority'];  
            }  
            if (isset($data['status'])) {  
                $update_data['status'] = $data['status'];  
            }  
            if (isset($data['due_date'])) {  
                $update_data['due_date'] = $data['due_date'];  
            }  
            if (isset($data['assigned_to'])) {  
                // Check if new assignee is project member  
                if (!empty($data['assigned_to'])) {  
                    $assignee_member = $this->projectModel->getProjectMember($task['project_id'], $data['assigned_to']);  
                    if (!$assignee_member) {  
                        Utils::sendError('Assignee bukan anggota project ini', 400);  
                    }  
                }  
                $update_data['assigned_to'] = $data['assigned_to'];  

                // Send notification to new assignee  
                if (!empty($data['assigned_to']) && $data['assigned_to'] !== $task['assigned_to']) {  
                    $this->sendTaskAssignmentNotification($data['task_id'], $data['assigned_to']);  
                }  
            }  
            if (isset($data['estimated_hours'])) {  
                $update_data['estimated_hours'] = $data['estimated_hours'];  
            }  

            // Update task  
            $result = $this->taskModel->updateTask($data['task_id'], $update_data);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} updated task ID {$data['task_id']}");  

            Utils::sendSuccess('Task berhasil diupdate');  

        } catch (Exception $e) {  
            Utils::logError('Update task error', $e);  
            Utils::sendError('Gagal mengupdate task', 500);  
        }  
    }  

    /**  
     * Update task status  
     * @return void  
     */  
    public function updateTaskStatus() {  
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
            $validation = Validation::validateRequired($data, ['task_id', 'status']);  
            if (!$validation['valid']) {  
                Utils::sendValidationError($validation['errors']);  
            }  

            // Get task  
            $task = $this->taskModel->getTaskById($data['task_id']);  
            if (!$task) {  
                Utils::sendError('Task tidak ditemukan', 404);  
            }  

            // Check if user is project member  
            $project_member = $this->projectModel->getProjectMember($task['project_id'], $user_id);  
            if (!$project_member) {  
                Utils::sendError('Anda bukan anggota project ini', 403);  
            }  

            // Validate status  
            $valid_statuses = [TASK_STATUS_PENDING, TASK_STATUS_IN_PROGRESS, TASK_STATUS_COMPLETED, TASK_STATUS_BLOCKED];  
            if (!in_array($data['status'], $valid_statuses)) {  
                Utils::sendValidationError(['status' => 'Status tidak valid']);  
            }  

            // Update status  
            $update_data = [  
                'status' => $data['status'],  
                'updated_at' => date('Y-m-d H:i:s')  
            ];  

            if ($data['status'] === TASK_STATUS_COMPLETED) {  
                $update_data['completed_at'] = date('Y-m-d H:i:s');  
                $update_data['completed_by'] = $user_id;  
            }  

            if ($data['status'] === TASK_STATUS_IN_PROGRESS) {  
                $update_data['started_at'] = $update_data['started_at'] ?? date('Y-m-d H:i:s');  
            }  

            $result = $this->taskModel->updateTask($data['task_id'], $update_data);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            // Notify task owner  
            $this->sendTaskStatusNotification($data['task_id'], $data['status'], $user_id);  

            Utils::logActivity("User ID {$user_id} updated task ID {$data['task_id']} status to {$data['status']}");  

            Utils::sendSuccess('Status task berhasil diubah');  

        } catch (Exception $e) {  
            Utils::logError('Update task status error', $e);  
            Utils::sendError('Gagal mengubah status task', 500);  
        }  
    }  

    /**  
     * Update task progress  
     * @return void  
     */  
    public function updateTaskProgress() {  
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
            $validation = Validation::validateRequired($data, ['task_id', 'progress']);  
            if (!$validation['valid']) {  
                Utils::sendValidationError($validation['errors']);  
            }  

            if ($data['progress'] < 0 || $data['progress'] > 100) {  
                Utils::sendValidationError(['progress' => 'Progress harus antara 0-100']);  
            }  

            // Get task  
            $task = $this->taskModel->getTaskById($data['task_id']);  
            if (!$task) {  
                Utils::sendError('Task tidak ditemukan', 404);  
            }  

            // Check if user is project member  
            $project_member = $this->projectModel->getProjectMember($task['project_id'], $user_id);  
            if (!$project_member) {  
                Utils::sendError('Anda bukan anggota project ini', 403);  
            }  

            // Update progress  
            $result = $this->taskModel->updateTask($data['task_id'], [  
                'progress' => $data['progress'],  
                'updated_at' => date('Y-m-d H:i:s')  
            ]);  

            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} updated task ID {$data['task_id']} progress to {$data['progress']}%");  

            Utils::sendSuccess('Task progress berhasil diupdate', [  
                'progress' => $data['progress']  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Update task progress error', $e);  
            Utils::sendError('Gagal mengupdate task progress', 500);  
        }  
    }  

    /**  
     * Update task time tracking  
     * @return void  
     */  
    public function logTaskTime() {  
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
            $validation = Validation::validateRequired($data, ['task_id', 'hours']);  
            if (!$validation['valid']) {  
                Utils::sendValidationError($validation['errors']);  
            }  

            if ($data['hours'] <= 0) {  
                Utils::sendValidationError(['hours' => 'Hours harus lebih dari 0']);  
            }  

            // Get task  
            $task = $this->taskModel->getTaskById($data['task_id']);  
            if (!$task) {  
                Utils::sendError('Task tidak ditemukan', 404);  
            }  

            // Log time entry  
            $time_entry_data = [  
                'task_id' => $data['task_id'],  
                'user_id' => $user_id,  
                'hours' => $data['hours'],  
                'date' => $data['date'] ?? date('Y-m-d'),  
                'description' => $data['description'] ?? null  
            ];  

            $result = $this->taskModel->logTimeEntry($time_entry_data);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            // Update task actual hours  
            $total_hours = $this->taskModel->getTotalTaskHours($data['task_id']);  
            $this->taskModel->updateTask($data['task_id'], ['actual_hours' => $total_hours]);  

            Utils::logActivity("User ID {$user_id} logged {$data['hours']} hours for task ID {$data['task_id']}");  

            Utils::sendSuccess('Time entry berhasil dicatat', [  
                'time_entry_id' => $result['time_entry_id'],  
                'total_hours' => $total_hours  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Log task time error', $e);  
            Utils::sendError('Gagal mencatat time entry', 500);  
        }  
    }  

    /**  
     * Get task time entries  
     * @return void  
     */  
    public function getTaskTimeEntries() {  
        try {  
            $task_id = $_GET['task_id'] ?? null;  
            if (!$task_id) {  
                Utils::sendValidationError(['task_id' => 'Task ID tidak valid']);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Get task  
            $task = $this->taskModel->getTaskById($task_id);  
            if (!$task) {  
                Utils::sendError('Task tidak ditemukan', 404);  
            }  

            $page = $_GET['page'] ?? 1;  
            $limit = $_GET['limit'] ?? 10;  

            // Validate pagination  
            $pagination_validation = Validation::validatePagination($page, $limit);  
            if (!$pagination_validation['valid']) {  
                Utils::sendValidationError($pagination_validation['errors']);  
            }  

            $offset = ($page - 1) * $limit;  

            // Get time entries  
            $time_entries = $this->taskModel->getTaskTimeEntries($task_id, $limit, $offset);  
            $total = $this->taskModel->countTaskTimeEntries($task_id);  

            // Enhance time entry data  
            foreach ($time_entries as &$entry) {  
                $entry['user'] = $this->userModel->getUserById($entry['user_id']);  
            }  

            Utils::sendSuccess('Task time entries retrieved', [  
                'time_entries' => $time_entries,  
                'total' => $total,  
                'page' => $page,  
                'limit' => $limit,  
                'pages' => ceil($total / $limit),  
                'total_hours' => $this->taskModel->getTotalTaskHours($task_id)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get task time entries error', $e);  
            Utils::sendError('Gagal mengambil time entries', 500);  
        }  
    }  

    // =====================================================  
    // DELETE TASK  
    // =====================================================  

    /**  
     * Delete task  
     * @return void  
     */  
    public function deleteTask() {  
        try {  
            if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {  
                Utils::sendError('Method tidak diizinkan', 405);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Get task ID  
            $task_id = $_GET['task_id'] ?? null;  
            if (!$task_id) {  
                Utils::sendValidationError(['task_id' => 'Task ID tidak valid']);  
            }  

            // Get task  
            $task = $this->taskModel->getTaskById($task_id);  
            if (!$task) {  
                Utils::sendError('Task tidak ditemukan', 404);  
            }  

            // Check if user is project owner/admin  
            $user_role = $this->projectModel->getProjectMemberRole($task['project_id'], $user_id);  
            if (!in_array($user_role, [PROJECT_ROLE_OWNER, PROJECT_ROLE_ADMIN]) && $task['created_by'] !== $user_id) {  
                Utils::sendError('Anda tidak memiliki izin menghapus task ini', 403);  
            }  

            // Delete task  
            $result = $this->taskModel->deleteTask($task_id);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} deleted task ID {$task_id}");  

            Utils::sendSuccess('Task berhasil dihapus');  

        } catch (Exception $e) {  
            Utils::logError('Delete task error', $e);  
            Utils::sendError('Gagal menghapus task', 500);  
        }  
    }  

    // =====================================================  
    // SUBTASKS  
    // =====================================================  

    /**  
     * Create subtask  
     * @return void  
     */  
    public function createSubtask() {  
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
            $validation = Validation::validateRequired($data, ['task_id', 'title']);  
            if (!$validation['valid']) {  
                Utils::sendValidationError($validation['errors']);  
            }  

            // Get task  
            $task = $this->taskModel->getTaskById($data['task_id']);  
            if (!$task) {  
                Utils::sendError('Task tidak ditemukan', 404);  
            }  

            // Check if user is project member  
            $project_member = $this->projectModel->getProjectMember($task['project_id'], $user_id);  
            if (!$project_member) {  
                Utils::sendError('Anda bukan anggota project ini', 403);  
            }  

            // Create subtask  
            $result = $this->taskModel->createSubtask(  
                $data['task_id'],  
                $data['title'],  
                $data['description'] ?? null  
            );  

            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} created subtask ID {$result['subtask_id']}");  

            Utils::sendSuccess('Subtask berhasil dibuat', [  
                'subtask_id' => $result['subtask_id']  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Create subtask error', $e);  
            Utils::sendError('Gagal membuat subtask', 500);  
        }  
    }  

    /**  
     * Get task subtasks  
     * @return void  
     */  
    public function getTaskSubtasks() {  
        try {  
            $task_id = $_GET['task_id'] ?? null;  
            if (!$task_id) {  
                Utils::sendValidationError(['task_id' => 'Task ID tidak valid']);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Get task  
            $task = $this->taskModel->getTaskById($task_id);  
            if (!$task) {  
                Utils::sendError('Task tidak ditemukan', 404);  
            }  

            // Check if user is project member  
            $project_member = $this->projectModel->getProjectMember($task['project_id'], $user_id);  
            if (!$project_member) {  
                Utils::sendError('Anda bukan anggota project ini', 403);  
            }  

            // Get subtasks  
            $subtasks = $this->taskModel->getTaskSubtasks($task_id);  

            Utils::sendSuccess('Task subtasks retrieved', [  
                'subtasks' => $subtasks,  
                'total' => count($subtasks),  
                'completed' => count(array_filter($subtasks, function($st) {  
                    return $st['status'] === SUBTASK_STATUS_COMPLETED;  
                }))  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get task subtasks error', $e);  
            Utils::sendError('Gagal mengambil subtasks', 500);  
        }  
    }  

    /**  
     * Update subtask status  
     * @return void  
     */  
    public function updateSubtaskStatus() {  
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
            $validation = Validation::validateRequired($data, ['subtask_id', 'status']);  
            if (!$validation['valid']) {  
                Utils::sendValidationError($validation['errors']);  
            }  

            // Get subtask  
            $subtask = $this->taskModel->getSubtaskById($data['subtask_id']);  
            if (!$subtask) {  
                Utils::sendError('Subtask tidak ditemukan', 404);  
            }  

            // Validate status  
            $valid_statuses = [SUBTASK_STATUS_PENDING, SUBTASK_STATUS_COMPLETED];  
            if (!in_array($data['status'], $valid_statuses)) {  
                Utils::sendValidationError(['status' => 'Status tidak valid']);  
            }  

            // Update subtask  
            $update_data = [  
                'status' => $data['status'],  
                'updated_at' => date('Y-m-d H:i:s')  
            ];  

            if ($data['status'] === SUBTASK_STATUS_COMPLETED) {  
                $update_data['completed_at'] = date('Y-m-d H:i:s');  
            }  

            $result = $this->taskModel->updateSubtask($data['subtask_id'], $update_data);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} updated subtask ID {$data['subtask_id']} status to {$data['status']}");  

            Utils::sendSuccess('Subtask berhasil diupdate');  

        } catch (Exception $e) {  
            Utils::logError('Update subtask status error', $e);  
            Utils::sendError('Gagal mengupdate subtask', 500);  
        }  
    }  

    /**  
     * Delete subtask  
     * @return void  
     */  
    public function deleteSubtask() {  
        try {  
            if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {  
                Utils::sendError('Method tidak diizinkan', 405);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Get subtask ID  
            $subtask_id = $_GET['subtask_id'] ?? null;  
            if (!$subtask_id) {  
                Utils::sendValidationError(['subtask_id' => 'Subtask ID tidak valid']);  
            }  

            // Delete subtask  
            $result = $this->taskModel->deleteSubtask($subtask_id);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} deleted subtask ID {$subtask_id}");  

            Utils::sendSuccess('Subtask berhasil dihapus');  

        } catch (Exception $e) {  
            Utils::logError('Delete subtask error', $e);  
            Utils::sendError('Gagal menghapus subtask', 500);  
        }  
    }  

    // =====================================================  
    // TASK COMMENTS  
    // =====================================================  

    /**  
     * Add comment to task  
     * @return void  
     */  
    public function addComment() {  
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
            $validation = Validation::validateRequired($data, ['task_id', 'comment_text']);  
            if (!$validation['valid']) {  
                Utils::sendValidationError($validation['errors']);  
            }  

            // Get task  
            $task = $this->taskModel->getTaskById($data['task_id']);  
            if (!$task) {  
                Utils::sendError('Task tidak ditemukan', 404);  
            }  

            // Check if user is project member  
            $project_member = $this->projectModel->getProjectMember($task['project_id'], $user_id);  
            if (!$project_member) {  
                Utils::sendError('Anda bukan anggota project ini', 403);  
            }  

            // Add comment  
            $comment_data = [  
                'task_id' => $data['task_id'],  
                'user_id' => $user_id,  
                'comment_text' => $data['comment_text']  
            ];  

            $result = $this->taskModel->addTaskComment($comment_data);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            // Notify task owner/assignee  
            $this->sendTaskCommentNotification($data['task_id'], $user_id);  

            Utils::logActivity("User ID {$user_id} added comment to task ID {$data['task_id']}");  

            Utils::sendSuccess('Comment berhasil ditambahkan', [  
                'comment_id' => $result['comment_id']  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Add comment error', $e);  
            Utils::sendError('Gagal menambah comment', 500);  
        }  
    }  

    /**  
     * Get task comments  
     * @return void  
     */  
    public function getTaskComments() {  
        try {  
            $task_id = $_GET['task_id'] ?? null;  
            if (!$task_id) {  
                Utils::sendValidationError(['task_id' => 'Task ID tidak valid']);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Get task  
            $task = $this->taskModel->getTaskById($task_id);  
            if (!$task) {  
                Utils::sendError('Task tidak ditemukan', 404);  
            }  

            // Check if user is project member  
            $project_member = $this->projectModel->getProjectMember($task['project_id'], $user_id);  
            if (!$project_member) {  
                Utils::sendError('Anda bukan anggota project ini', 403);  
            }  

            $page = $_GET['page'] ?? 1;  
            $limit = $_GET['limit'] ?? 10;  

            // Validate pagination  
            $pagination_validation = Validation::validatePagination($page, $limit);  
            if (!$pagination_validation['valid']) {  
                Utils::sendValidationError($pagination_validation['errors']);  
            }  

            $offset = ($page - 1) * $limit;  

            // Get comments  
            $comments = $this->taskModel->getTaskComments($task_id, $limit, $offset);  
            $total = $this->taskModel->countTaskComments($task_id);  

            // Enhance comment data  
            foreach ($comments as &$comment) {  
                $comment['user'] = $this->userModel->getUserById($comment['user_id']);  
            }  

            Utils::sendSuccess('Task comments retrieved', [  
                'comments' => $comments,  
                'total' => $total,  
                'page' => $page,  
                'limit' => $limit,  
                'pages' => ceil($total / $limit)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get task comments error', $e);  
            Utils::sendError('Gagal mengambil comments', 500);  
        }  
    }  

    /**  
     * Update comment  
     * @return void  
     */  
    public function updateComment() {  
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
            $validation = Validation::validateRequired($data, ['comment_id', 'comment_text']);  
            if (!$validation['valid']) {  
                Utils::sendValidationError($validation['errors']);  
            }  

            // Get comment  
            $comment = $this->taskModel->getCommentById($data['comment_id']);  
            if (!$comment) {  
                Utils::sendError('Comment tidak ditemukan', 404);  
            }  

            // Check if user is comment author  
            if ($comment['user_id'] !== $user_id) {  
                Utils::sendError('Anda hanya bisa mengedit comment sendiri', 403);  
            }  

            // Update comment  
            $result = $this->taskModel->updateTaskComment($data['comment_id'], [  
                'comment_text' => $data['comment_text'],  
                'updated_at' => date('Y-m-d H:i:s')  
            ]);  

            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} updated comment ID {$data['comment_id']}");  

            Utils::sendSuccess('Comment berhasil diupdate');  

        } catch (Exception $e) {  
            Utils::logError('Update comment error', $e);  
            Utils::sendError('Gagal mengupdate comment', 500);  
        }  
    }  

    /**  
     * Delete comment  
     * @return void  
     */  
    public function deleteComment() {  
        try {  
            if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {  
                Utils::sendError('Method tidak diizinkan', 405);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Get comment ID  
            $comment_id = $_GET['comment_id'] ?? null;  
            if (!$comment_id) {  
                Utils::sendValidationError(['comment_id' => 'Comment ID tidak valid']);  
            }  

            // Get comment  
            $comment = $this->taskModel->getCommentById($comment_id);  
            if (!$comment) {  
                Utils::sendError('Comment tidak ditemukan', 404);  
            }  

            // Check if user is comment author  
            if ($comment['user_id'] !== $user_id) {  
                Utils::sendError('Anda hanya bisa menghapus comment sendiri', 403);  
            }  

            // Delete comment  
            $result = $this->taskModel->deleteTaskComment($comment_id);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} deleted comment ID {$comment_id}");  

            Utils::sendSuccess('Comment berhasil dihapus');  

        } catch (Exception $e) {  
            Utils::logError('Delete comment error', $e);  
            Utils::sendError('Gagal menghapus comment', 500);  
        }  
    }  

    // =====================================================  
    // TASK ATTACHMENTS  
    // =====================================================  

    /**  
     * Add attachment to task  
     * @return void  
     */  
    public function addAttachment() {  
        try {  
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {  
                Utils::sendError('Method tidak diizinkan', 405);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Check if file is uploaded  
            if (!isset($_FILES['attachment'])) {  
                Utils::sendValidationError(['attachment' => 'File tidak ditemukan']);  
            }  

            // Get task ID  
            $task_id = $_POST['task_id'] ?? null;  
            if (!$task_id) {  
                Utils::sendValidationError(['task_id' => 'Task ID tidak valid']);  
            }  

            // Get task  
            $task = $this->taskModel->getTaskById($task_id);  
            if (!$task) {  
                Utils::sendError('Task tidak ditemukan', 404);  
            }  

            // Check if user is project member  
            $project_member = $this->projectModel->getProjectMember($task['project_id'], $user_id);  
            if (!$project_member) {  
                Utils::sendError('Anda bukan anggota project ini', 403);  
            }  

            // Upload file  
            $upload_result = UploadHelper::uploadTaskAttachment($_FILES['attachment'], $task_id);  
            if (!$upload_result['success']) {  
                Utils::sendError($upload_result['message'], 400);  
            }  

            // Add attachment to database  
            $attachment_data = [  
                'task_id' => $task_id,  
                'file_name' => $upload_result['filename'],  
                'file_path' => $upload_result['file_path'],  
                'file_size' => $_FILES['attachment']['size'],  
                'file_type' => $_FILES['attachment']['type'],  
                'uploaded_by' => $user_id  
            ];  

            $result = $this->taskModel->addTaskAttachment($attachment_data);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} added attachment to task ID {$task_id}");  

            Utils::sendSuccess('Attachment berhasil ditambahkan', [  
                'attachment_id' => $result['attachment_id'],  
                'file_path' => $upload_result['file_path']  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Add attachment error', $e);  
            Utils::sendError('Gagal menambah attachment', 500);  
        }  
    }  

    /**  
     * Get task attachments  
     * @return void  
     */  
    public function getTaskAttachments() {  
        try {  
            $task_id = $_GET['task_id'] ?? null;  
            if (!$task_id) {  
                Utils::sendValidationError(['task_id' => 'Task ID tidak valid']);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Get task  
            $task = $this->taskModel->getTaskById($task_id);  
            if (!$task) {  
                Utils::sendError('Task tidak ditemukan', 404);  
            }  

            // Check if user is project member  
            $project_member = $this->projectModel->getProjectMember($task['project_id'], $user_id);  
            if (!$project_member) {  
                Utils::sendError('Anda bukan anggota project ini', 403);  
            }  

            // Get attachments  
            $attachments = $this->taskModel->getTaskAttachments($task_id);  

            // Enhance attachment data  
            foreach ($attachments as &$attachment) {  
                $attachment['uploaded_by_user'] = $this->userModel->getUserById($attachment['uploaded_by']);  
            }  

            Utils::sendSuccess('Task attachments retrieved', [  
                'attachments' => $attachments,  
                'total' => count($attachments)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get task attachments error', $e);  
            Utils::sendError('Gagal mengambil attachments', 500);  
        }  
    }  

    /**  
     * Download attachment  
     * @return void  
     */  
    public function downloadAttachment() {  
        try {  
            $attachment_id = $_GET['attachment_id'] ?? null;  
            if (!$attachment_id) {  
                Utils::sendValidationError(['attachment_id' => 'Attachment ID tidak valid']);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Get attachment  
            $attachment = $this->taskModel->getAttachmentById($attachment_id);  
            if (!$attachment) {  
                Utils::sendError('Attachment tidak ditemukan', 404);  
            }  

            // Check if file exists  
            if (!file_exists($attachment['file_path'])) {  
                Utils::sendError('File tidak ditemukan', 404);  
            }  

            // Update download count  
            $this->taskModel->incrementAttachmentDownloadCount($attachment_id);  

            // Send file download  
            header('Content-Type: application/octet-stream');  
            header('Content-Disposition: attachment; filename="' . $attachment['file_name'] . '"');  
            header('Content-Length: ' . filesize($attachment['file_path']));  
            readfile($attachment['file_path']);  
            exit;  

        } catch (Exception $e) {  
            Utils::logError('Download attachment error', $e);  
            Utils::sendError('Gagal download attachment', 500);  
        }  
    }  

    /**  
     * Delete attachment  
     * @return void  
     */  
    public function deleteAttachment() {  
        try {  
            if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {  
                Utils::sendError('Method tidak diizinkan', 405);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Get attachment ID  
            $attachment_id = $_GET['attachment_id'] ?? null;  
            if (!$attachment_id) {  
                Utils::sendValidationError(['attachment_id' => 'Attachment ID tidak valid']);  
            }  

            // Get attachment  
            $attachment = $this->taskModel->getAttachmentById($attachment_id);  
            if (!$attachment) {  
                Utils::sendError('Attachment tidak ditemukan', 404);  
            }  

            // Check if user is attachment uploader or project admin  
            if ($attachment['uploaded_by'] !== $user_id) {  
                $task = $this->taskModel->getTaskById($attachment['task_id']);  
                $user_role = $this->projectModel->getProjectMemberRole($task['project_id'], $user_id);  
                if (!in_array($user_role, [PROJECT_ROLE_OWNER, PROJECT_ROLE_ADMIN])) {  
                    Utils::sendError('Anda tidak memiliki izin menghapus attachment ini', 403);  
                }  
            }  

            // Delete file  
            if (file_exists($attachment['file_path'])) {  
                unlink($attachment['file_path']);  
            }  

            // Delete attachment from database  
            $result = $this->taskModel->deleteTaskAttachment($attachment_id);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} deleted attachment ID {$attachment_id}");  

            Utils::sendSuccess('Attachment berhasil dihapus');  

        } catch (Exception $e) {  
            Utils::logError('Delete attachment error', $e);  
            Utils::sendError('Gagal menghapus attachment', 500);  
        }  
    }  

    // =====================================================  
    // TASK TAGS  
    // =====================================================  

    /**  
     * Add tag to task  
     * @return void  
     */  
    public function addTag() {  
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
            $validation = Validation::validateRequired($data, ['task_id', 'tag_name']);  
            if (!$validation['valid']) {  
                Utils::sendValidationError($validation['errors']);  
            }  

            // Get task  
            $task = $this->taskModel->getTaskById($data['task_id']);  
            if (!$task) {  
                Utils::sendError('Task tidak ditemukan', 404);  
            }  

            // Check if user is project member  
            $project_member = $this->projectModel->getProjectMember($task['project_id'], $user_id);  
            if (!$project_member) {  
                Utils::sendError('Anda bukan anggota project ini', 403);  
            }  

            // Add tag  
            $result = $this->taskModel->addTaskTag($data['task_id'], $data['tag_name']);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} added tag to task ID {$data['task_id']}");  

            Utils::sendSuccess('Tag berhasil ditambahkan');  

        } catch (Exception $e) {  
            Utils::logError('Add tag error', $e);  
            Utils::sendError('Gagal menambah tag', 500);  
        }  
    }  

    /**  
     * Get task tags  
     * @return void  
     */  
    public function getTaskTags() {  
        try {  
            $task_id = $_GET['task_id'] ?? null;  
            if (!$task_id) {  
                Utils::sendValidationError(['task_id' => 'Task ID tidak valid']);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Get task  
            $task = $this->taskModel->getTaskById($task_id);  
            if (!$task) {  
                Utils::sendError('Task tidak ditemukan', 404);  
            }  

            // Check if user is project member  
            $project_member = $this->projectModel->getProjectMember($task['project_id'], $user_id);  
            if (!$project_member) {  
                Utils::sendError('Anda bukan anggota project ini', 403);  
            }  

            // Get tags  
            $tags = $this->taskModel->getTaskTags($task_id);  

            Utils::sendSuccess('Task tags retrieved', [  
                'tags' => $tags,  
                'total' => count($tags)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get task tags error', $e);  
            Utils::sendError('Gagal mengambil tags', 500);  
        }  
    }  

    /**  
     * Remove tag from task  
     * @return void  
     */  
    public function removeTag() {  
        try {  
            if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {  
                Utils::sendError('Method tidak diizinkan', 405);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Get parameters  
            $task_id = $_GET['task_id'] ?? null;  
            $tag_name = $_GET['tag_name'] ?? null;  

            if (!$task_id || !$tag_name) {  
                Utils::sendValidationError(['task_id' => 'Task ID tidak valid', 'tag_name' => 'Tag name tidak valid']);  
            }  

            // Remove tag  
            $result = $this->taskModel->removeTaskTag($task_id, $tag_name);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} removed tag from task ID {$task_id}");  

            Utils::sendSuccess('Tag berhasil dihapus');  

        } catch (Exception $e) {  
            Utils::logError('Remove tag error', $e);  
            Utils::sendError('Gagal menghapus tag', 500);  
        }  
    }  

    /**  
     * Get all tags  
     * @return void  
     */  
    public function getAllTags() {  
        try {  
            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            $project_id = $_GET['project_id'] ?? null;  
            $limit = $_GET['limit'] ?? 100;  

            // Get tags  
            $tags = $this->taskModel->getAllTags($project_id, $limit);  

            Utils::sendSuccess('All tags retrieved', [  
                'tags' => $tags,  
                'total' => count($tags)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get all tags error', $e);  
            Utils::sendError('Gagal mengambil tags', 500);  
        }  
    }  

    // =====================================================  
    // TASK ACTIVITY LOG  
    // =====================================================  

    /**  
     * Get task activity log  
     * @return void  
     */  
    public function getTaskActivityLog() {  
        try {  
            $task_id = $_GET['task_id'] ?? null;  
            if (!$task_id) {  
                Utils::sendValidationError(['task_id' => 'Task ID tidak valid']);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Get task  
            $task = $this->taskModel->getTaskById($task_id);  
            if (!$task) {  
                Utils::sendError('Task tidak ditemukan', 404);  
            }  

            // Check if user is project member  
            $project_member = $this->projectModel->getProjectMember($task['project_id'], $user_id);  
            if (!$project_member) {  
                Utils::sendError('Anda bukan anggota project ini', 403);  
            }  

            $page = $_GET['page'] ?? 1;  
            $limit = $_GET['limit'] ?? 10;  

            // Validate pagination  
            $pagination_validation = Validation::validatePagination($page, $limit);  
            if (!$pagination_validation['valid']) {  
                Utils::sendValidationError($pagination_validation['errors']);  
            }  

            $offset = ($page - 1) * $limit;  

            // Get activity log  
            $activity_log = $this->taskModel->getTaskActivityLog($task_id, $limit, $offset);  
            $total = $this->taskModel->countTaskActivityLog($task_id);  

            // Enhance activity data  
            foreach ($activity_log as &$activity) {  
                $activity['user'] = $this->userModel->getUserById($activity['user_id']);  
            }  

            Utils::sendSuccess('Task activity log retrieved', [  
                'activity_log' => $activity_log,  
                'total' => $total,  
                'page' => $page,  
                'limit' => $limit,  
                'pages' => ceil($total / $limit)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get task activity log error', $e);  
            Utils::sendError('Gagal mengambil activity log', 500);  
        }  
    }  

    // =====================================================  
    // TASK STATISTICS  
    // =====================================================  

    /**  
     * Get task statistics  
     * @return void  
     */  
    public function getTaskStats() {  
        try {  
            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Get tasks assigned to user  
            $my_tasks = $this->taskModel->getUserAssignedTasks($user_id);  

            // Calculate statistics  
            $total_tasks = count($my_tasks);  
            $completed_tasks = count(array_filter($my_tasks, function($task) {  
                return $task['status'] === TASK_STATUS_COMPLETED;  
            }));  
            $in_progress_tasks = count(array_filter($my_tasks, function($task) {  
                return $task['status'] === TASK_STATUS_IN_PROGRESS;  
            }));  
            $pending_tasks = count(array_filter($my_tasks, function($task) {  
                return $task['status'] === TASK_STATUS_PENDING;  
            }));  
            $blocked_tasks = count(array_filter($my_tasks, function($task) {  
                return $task['status'] === TASK_STATUS_BLOCKED;  
            }));  

            // Calculate overdue tasks  
            $overdue_tasks = array_filter($my_tasks, function($task) {  
                return $task['due_date'] && $task['status'] !== TASK_STATUS_COMPLETED && new DateTime($task['due_date']) < new DateTime();  
            });  

            // Calculate completion rate  
            $completion_rate = $total_tasks > 0 ? round(($completed_tasks / $total_tasks) * 100, 2) : 0;  

            // Calculate average time to complete  
            $completed_task_times = array_map(function($task) {  
                if ($task['started_at'] && $task['completed_at']) {  
                    return (new DateTime($task['completed_at']))->diff(new DateTime($task['started_at']))->days;  
                }  
                return 0;  
            }, array_filter($my_tasks, function($task) {  
                return $task['status'] === TASK_STATUS_COMPLETED;  
            }));  

            $average_days_to_complete = !empty($completed_task_times) ? round(array_sum($completed_task_times) / count($completed_task_times), 2) : 0;  

            // Get priority distribution  
            $priority_distribution = [];  
            foreach ($my_tasks as $task) {  
                if (!isset($priority_distribution[$task['priority']])) {  
                    $priority_distribution[$task['priority']] = 0;  
                }  
                $priority_distribution[$task['priority']]++;  
            }  

            Utils::sendSuccess('Task statistics retrieved', [  
                'total_tasks' => $total_tasks,  
                'completed_tasks' => $completed_tasks,  
                'in_progress_tasks' => $in_progress_tasks,  
                'pending_tasks' => $pending_tasks,  
                'blocked_tasks' => $blocked_tasks,  
                'overdue_tasks' => count($overdue_tasks),  
                'completion_rate' => $completion_rate,  
                'average_days_to_complete' => $average_days_to_complete,  
                'priority_distribution' => $priority_distribution  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get task stats error', $e);  
            Utils::sendError('Gagal mengambil task statistics', 500);  
        }  
    }  

    // =====================================================  
    // HELPER FUNCTIONS  
    // =====================================================  

    /**  
     * Calculate task progress based on subtasks  
     * @param int $task_id  
     * @param array $subtasks  
     * @return float  
     */  
    private function calculateTaskProgress($task_id, $subtasks) {  
        if (empty($subtasks)) {  
            $task = $this->taskModel->getTaskById($task_id);  
            return $task['progress'] ?? 0;  
        }  

        $completed = count(array_filter($subtasks, function($st) {  
            return $st['status'] === SUBTASK_STATUS_COMPLETED;  
        }));  

        return round(($completed / count($subtasks)) * 100, 2);  
    }  

    /**  
     * Send task assignment notification  
     * @param int $task_id  
     * @param int $user_id  
     * @return void  
     */  
    private function sendTaskAssignmentNotification($task_id, $user_id) {  
        try {  
            $task = $this->taskModel->getTaskById($task_id);  
            $user = $this->userModel->getUserById($user_id);  

            if (!$user || !$user['email']) {  
                return;  
            }  

            $email_subject = "New Task Assignment: {$task['title']}";  
            $email_message = "  
            <html>  
                <head>  
                    <title>Task Assignment</title>  
                </head>  
                <body>  
                    <h2>You have been assigned a new task!</h2>  
                    <p><strong>Task:</strong> {$task['title']}</p>  
                                        <p><strong>Description:</strong> {$task['description']}</p>
                    <p><strong>Priority:</strong> {$task['priority']}</p>
                    <p><strong>Due Date:</strong> {$task['due_date']}</p>
                    <p><a href='" . BASE_URL . "/tasks/{$task_id}'>View Task</a></p>
                </body>
            </html>";

            Utils::sendEmail($user['email'], $email_subject, $email_message);

        } catch (Exception $e) {
            Utils::logError('Send task assignment notification error', $e);
        }
    }

    /**
     * Send task status notification
     * @param int $task_id
     * @param string $status
     * @param int $user_id
     * @return void
     */
    private function sendTaskStatusNotification($task_id, $status, $user_id) {
        try {
            $task = $this->taskModel->getTaskById($task_id);
            $updated_by = $this->userModel->getUserById($user_id);

            if ($task['assigned_to'] && $task['assigned_to'] !== $user_id) {
                $assignee = $this->userModel->getUserById($task['assigned_to']);
                
                if ($assignee && $assignee['email']) {
                    $email_subject = "Task Status Updated: {$task['title']}";
                    $email_message = "
                    <html>
                        <head>
                            <title>Task Status Update</title>
                        </head>
                        <body>
                            <h2>Task Status Updated</h2>
                            <p><strong>Task:</strong> {$task['title']}</p>
                            <p><strong>New Status:</strong> {$status}</p>
                            <p><strong>Updated by:</strong> {$updated_by['name']}</p>
                            <p><a href='" . BASE_URL . "/tasks/{$task_id}'>View Task</a></p>
                        </body>
                    </html>";

                    Utils::sendEmail($assignee['email'], $email_subject, $email_message);
                }
            }

        } catch (Exception $e) {
            Utils::logError('Send task status notification error', $e);
        }
    }

    /**
     * Send task comment notification
     * @param int $task_id
     * @param int $comment_by_user_id
     * @return void
     */
    private function sendTaskCommentNotification($task_id, $comment_by_user_id) {
        try {
            $task = $this->taskModel->getTaskById($task_id);
            $commenter = $this->userModel->getUserById($comment_by_user_id);

            // Notify assignee
            if ($task['assigned_to'] && $task['assigned_to'] !== $comment_by_user_id) {
                $assignee = $this->userModel->getUserById($task['assigned_to']);
                
                if ($assignee && $assignee['email']) {
                    $email_subject = "New Comment on Task: {$task['title']}";
                    $email_message = "
                    <html>
                        <head>
                            <title>New Task Comment</title>
                        </head>
                        <body>
                            <h2>New Comment on Your Task</h2>
                            <p><strong>Task:</strong> {$task['title']}</p>
                            <p><strong>Commented by:</strong> {$commenter['name']}</p>
                            <p><a href='" . BASE_URL . "/tasks/{$task_id}'>View Task</a></p>
                        </body>
                    </html>";

                    Utils::sendEmail($assignee['email'], $email_subject, $email_message);
                }
            }

            // Notify task creator if different from commenter
            if ($task['created_by'] && $task['created_by'] !== $comment_by_user_id) {
                $creator = $this->userModel->getUserById($task['created_by']);
                
                if ($creator && $creator['email']) {
                    $email_subject = "New Comment on Task: {$task['title']}";
                    $email_message = "
                    <html>
                        <head>
                            <title>New Task Comment</title>
                        </head>
                        <body>
                            <h2>New Comment on Task</h2>
                            <p><strong>Task:</strong> {$task['title']}</p>
                            <p><strong>Commented by:</strong> {$commenter['name']}</p>
                            <p><a href='" . BASE_URL . "/tasks/{$task_id}'>View Task</a></p>
                        </body>
                    </html>";

                    Utils::sendEmail($creator['email'], $email_subject, $email_message);
                }
            }

        } catch (Exception $e) {
            Utils::logError('Send task comment notification error', $e);
        }
    }

    /**
     * Create task activity log entry
     * @param int $task_id
     * @param int $user_id
     * @param string $action
     * @param array $changes
     * @return void
     */
    private function logTaskActivity($task_id, $user_id, $action, $changes = []) {
        try {
            $activity_data = [
                'task_id' => $task_id,
                'user_id' => $user_id,
                'action' => $action,
                'changes' => json_encode($changes),
                'created_at' => date('Y-m-d H:i:s')
            ];

            $this->taskModel->createActivityLog($activity_data);

        } catch (Exception $e) {
            Utils::logError('Log task activity error', $e);
        }
    }

    // =====================================================
    // BULK OPERATIONS
    // =====================================================

    /**
     * Bulk update task status
     * @return void
     */
    public function bulkUpdateStatus() {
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
            if (empty($data['task_ids']) || empty($data['status'])) {
                Utils::sendValidationError(['task_ids' => 'Task IDs tidak valid', 'status' => 'Status tidak valid']);
            }

            if (!is_array($data['task_ids'])) {
                Utils::sendValidationError(['task_ids' => 'Task IDs harus array']);
            }

            // Update tasks
            $updated_count = 0;
            $valid_statuses = [TASK_STATUS_PENDING, TASK_STATUS_IN_PROGRESS, TASK_STATUS_COMPLETED, TASK_STATUS_BLOCKED];

            if (!in_array($data['status'], $valid_statuses)) {
                Utils::sendValidationError(['status' => 'Status tidak valid']);
            }

            foreach ($data['task_ids'] as $task_id) {
                $task = $this->taskModel->getTaskById($task_id);
                if ($task) {
                    // Check permission
                    $project_member = $this->projectModel->getProjectMember($task['project_id'], $user_id);
                    if ($project_member) {
                        $update_data = ['status' => $data['status'], 'updated_at' => date('Y-m-d H:i:s')];
                        
                        if ($data['status'] === TASK_STATUS_COMPLETED) {
                            $update_data['completed_at'] = date('Y-m-d H:i:s');
                            $update_data['completed_by'] = $user_id;
                        }

                        $result = $this->taskModel->updateTask($task_id, $update_data);
                        if ($result['success']) {
                            $updated_count++;
                        }
                    }
                }
            }

            Utils::logActivity("User ID {$user_id} bulk updated {$updated_count} tasks");

            Utils::sendSuccess('Tasks berhasil diupdate', [
                'updated_count' => $updated_count,
                'total_count' => count($data['task_ids'])
            ]);

        } catch (Exception $e) {
            Utils::logError('Bulk update status error', $e);
            Utils::sendError('Gagal bulk update tasks', 500);
        }
    }

    /**
     * Bulk assign tasks
     * @return void
     */
    public function bulkAssign() {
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
            if (empty($data['task_ids']) || empty($data['assigned_to'])) {
                Utils::sendValidationError(['task_ids' => 'Task IDs tidak valid', 'assigned_to' => 'Assigned to tidak valid']);
            }

            if (!is_array($data['task_ids'])) {
                Utils::sendValidationError(['task_ids' => 'Task IDs harus array']);
            }

            // Assign tasks
            $assigned_count = 0;
            foreach ($data['task_ids'] as $task_id) {
                $task = $this->taskModel->getTaskById($task_id);
                if ($task) {
                    // Check permission
                    $project_member = $this->projectModel->getProjectMember($task['project_id'], $user_id);
                    if ($project_member) {
                        // Check if assignee is project member
                        $assignee_member = $this->projectModel->getProjectMember($task['project_id'], $data['assigned_to']);
                        if ($assignee_member) {
                            $result = $this->taskModel->updateTask($task_id, ['assigned_to' => $data['assigned_to']]);
                            if ($result['success']) {
                                $this->sendTaskAssignmentNotification($task_id, $data['assigned_to']);
                                $assigned_count++;
                            }
                        }
                    }
                }
            }

            Utils::logActivity("User ID {$user_id} bulk assigned {$assigned_count} tasks");

            Utils::sendSuccess('Tasks berhasil ditugaskan', [
                'assigned_count' => $assigned_count,
                'total_count' => count($data['task_ids'])
            ]);

        } catch (Exception $e) {
            Utils::logError('Bulk assign error', $e);
            Utils::sendError('Gagal bulk assign tasks', 500);
        }
    }

    /**
     * Bulk delete tasks
     * @return void
     */
    public function bulkDelete() {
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
            if (empty($data['task_ids'])) {
                Utils::sendValidationError(['task_ids' => 'Task IDs tidak valid']);
            }

            if (!is_array($data['task_ids'])) {
                Utils::sendValidationError(['task_ids' => 'Task IDs harus array']);
            }

            // Delete tasks
            $deleted_count = 0;
            foreach ($data['task_ids'] as $task_id) {
                $task = $this->taskModel->getTaskById($task_id);
                if ($task) {
                    // Check permission - only owner or admin can bulk delete
                    $user_role = $this->projectModel->getProjectMemberRole($task['project_id'], $user_id);
                    if (in_array($user_role, [PROJECT_ROLE_OWNER, PROJECT_ROLE_ADMIN])) {
                        $result = $this->taskModel->deleteTask($task_id);
                        if ($result['success']) {
                            $deleted_count++;
                        }
                    }
                }
            }

            Utils::logActivity("User ID {$user_id} bulk deleted {$deleted_count} tasks");

            Utils::sendSuccess('Tasks berhasil dihapus', [
                'deleted_count' => $deleted_count,
                'total_count' => count($data['task_ids'])
            ]);

        } catch (Exception $e) {
            Utils::logError('Bulk delete error', $e);
            Utils::sendError('Gagal bulk delete tasks', 500);
        }
    }

    // =====================================================
    // TASK EXPORT
    // =====================================================

    /**
     * Export tasks to CSV
     * @return void
     */
    public function exportTasks() {
        try {
            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            $project_id = $_GET['project_id'] ?? null;
            $status = $_GET['status'] ?? '';
            $priority = $_GET['priority'] ?? '';

            // Build filter
            $filters = [
                'status' => $status,
                'priority' => $priority,
                'project_id' => $project_id
            ];

            // Get tasks
            $tasks = $this->taskModel->getTasks($filters, 10000, 0);

            if (empty($tasks)) {
                Utils::sendError('Tidak ada tasks untuk diexport', 400);
            }

            // Prepare CSV data
            $csv_headers = ['ID', 'Title', 'Status', 'Priority', 'Assigned To', 'Due Date', 'Created At'];
            $csv_data = [$csv_headers];

            foreach ($tasks as $task) {
                $assignee = $task['assigned_to'] ? $this->userModel->getUserById($task['assigned_to']) : null;
                $csv_data[] = [
                    $task['id'],
                    $task['title'],
                    $task['status'],
                    $task['priority'],
                    $assignee ? $assignee['name'] : 'Unassigned',
                    $task['due_date'] ?? '-',
                    $task['created_at']
                ];
            }

            // Generate CSV
            $csv_content = ExportHelper::arrayToCSV($csv_data);

            Utils::logActivity("User ID {$user_id} exported tasks");

            // Send file download
            $filename = 'tasks_' . date('Y-m-d') . '.csv';
            header('Content-Type: text/csv');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            echo $csv_content;
            exit;

        } catch (Exception $e) {
            Utils::logError('Export tasks error', $e);
            Utils::sendError('Gagal export tasks', 500);
        }
    }

    /**
     * Export task details to PDF
     * @return void
     */
    public function exportTaskPDF() {
        try {
            $task_id = $_GET['task_id'] ?? null;
            if (!$task_id) {
                Utils::sendValidationError(['task_id' => 'Task ID tidak valid']);
            }

            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Get task
            $task = $this->taskModel->getTaskById($task_id);
            if (!$task) {
                Utils::sendError('Task tidak ditemukan', 404);
            }

            // Get task details
            $subtasks = $this->taskModel->getTaskSubtasks($task_id);
            $comments = $this->taskModel->getTaskComments($task_id, 100);
            $attachments = $this->taskModel->getTaskAttachments($task_id);
            $assignee = $task['assigned_to'] ? $this->userModel->getUserById($task['assigned_to']) : null;

            // Generate PDF
            $pdf_helper = new PDFHelper();
            $pdf_helper->setTitle($task['title']);

            $pdf_helper->addText('Task: ' . $task['title']);
            $pdf_helper->addText('Status: ' . $task['status']);
            $pdf_helper->addText('Priority: ' . $task['priority']);
            $pdf_helper->addText('Assigned To: ' . ($assignee ? $assignee['name'] : 'Unassigned'));
            $pdf_helper->addText('Due Date: ' . ($task['due_date'] ?? '-'));
            $pdf_helper->addText('Description: ' . ($task['description'] ?? '-'));

            if (!empty($subtasks)) {
                $pdf_helper->addHeading('Subtasks');
                $subtask_data = [];
                foreach ($subtasks as $subtask) {
                    $subtask_data[] = [$subtask['title'], $subtask['status']];
                }
                $pdf_helper->addTable(['Title', 'Status'], $subtask_data);
            }

            if (!empty($comments)) {
                $pdf_helper->addHeading('Comments');
                $comment_data = [];
                foreach ($comments as $comment) {
                    $commenter = $this->userModel->getUserById($comment['user_id']);
                    $comment_data[] = [$commenter['name'], $comment['comment_text'], $comment['created_at']];
                }
                $pdf_helper->addTable(['User', 'Comment', 'Date'], $comment_data);
            }

            if (!empty($attachments)) {
                $pdf_helper->addHeading('Attachments');
                $attachment_data = [];
                foreach ($attachments as $attachment) {
                    $attachment_data[] = [$attachment['file_name'], $attachment['file_size']];
                }
                $pdf_helper->addTable(['Name', 'Size'], $attachment_data);
            }

            $filename = 'task_' . $task_id . '_' . date('Y-m-d') . '.pdf';

            Utils::logActivity("User ID {$user_id} exported task ID {$task_id} as PDF");

            // Generate and download PDF
            $pdf_helper->download($filename);
            exit;

        } catch (Exception $e) {
            Utils::logError('Export task PDF error', $e);
            Utils::sendError('Gagal export task', 500);
        }
    }

    // =====================================================
    // TASK TEMPLATES
    // =====================================================

    /**
     * Create task from template
     * @return void
     */
    public function createFromTemplate() {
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
            if (empty($data['template_id']) || empty($data['project_id'])) {
                Utils::sendValidationError(['template_id' => 'Template ID tidak valid', 'project_id' => 'Project ID tidak valid']);
            }

            // Get template
            $template = $this->taskModel->getTaskTemplate($data['template_id']);
            if (!$template) {
                Utils::sendError('Template tidak ditemukan', 404);
            }

            // Create task from template
            $task_data = [
                'project_id' => $data['project_id'],
                'title' => $data['title'] ?? $template['title'],
                'description' => $template['description'],
                'priority' => $data['priority'] ?? $template['priority'],
                'status' => TASK_STATUS_PENDING,
                'due_date' => $data['due_date'] ?? null,
                'assigned_to' => $data['assigned_to'] ?? null,
                'estimated_hours' => $template['estimated_hours'],
                'created_by' => $user_id
            ];

            $result = $this->taskModel->createTask($task_data);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            $task_id = $result['task_id'];

            // Copy template subtasks
            $template_subtasks = $this->taskModel->getTemplateSubtasks($data['template_id']);
            foreach ($template_subtasks as $subtask) {
                $this->taskModel->createSubtask(
                    $task_id,
                    $subtask['title'],
                    $subtask['description'] ?? null
                );
            }

            // Copy template tags
            $template_tags = $this->taskModel->getTemplateTags($data['template_id']);
            foreach ($template_tags as $tag) {
                $this->taskModel->addTaskTag($task_id, $tag['tag_name']);
            }

            Utils::logActivity("User ID {$user_id} created task from template ID {$data['template_id']}");

            Utils::sendSuccess('Task berhasil dibuat dari template', [
                'task_id' => $task_id
            ]);

        } catch (Exception $e) {
            Utils::logError('Create from template error', $e);
            Utils::sendError('Gagal membuat task dari template', 500);
        }
    }

    /**
     * Save task as template
     * @return void
     */
    public function saveAsTemplate() {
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
            if (empty($data['task_id']) || empty($data['template_name'])) {
                Utils::sendValidationError(['task_id' => 'Task ID tidak valid', 'template_name' => 'Template name tidak valid']);
            }

            // Get task
            $task = $this->taskModel->getTaskById($data['task_id']);
            if (!$task) {
                Utils::sendError('Task tidak ditemukan', 404);
            }

            // Get task subtasks
            $subtasks = $this->taskModel->getTaskSubtasks($data['task_id']);
            $tags = $this->taskModel->getTaskTags($data['task_id']);

            // Create template
            $template_data = [
                'template_name' => $data['template_name'],
                'title' => $task['title'],
                'description' => $task['description'],
                'priority' => $task['priority'],
                'estimated_hours' => $task['estimated_hours'],
                'subtasks' => json_encode($subtasks),
                'tags' => json_encode($tags),
                'created_by' => $user_id
            ];

            $result = $this->taskModel->createTaskTemplate($template_data);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::logActivity("User ID {$user_id} saved task ID {$data['task_id']} as template");

            Utils::sendSuccess('Task berhasil disave sebagai template', [
                'template_id' => $result['template_id']
            ]);

        } catch (Exception $e) {
            Utils::logError('Save as template error', $e);
            Utils::sendError('Gagal save task sebagai template', 500);
        }
    }

    /**
     * Get task templates
     * @return void
     */
    public function getTemplates() {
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

            // Get templates
            $templates = $this->taskModel->getTaskTemplates($user_id, $limit, $offset);
            $total = $this->taskModel->countTaskTemplates($user_id);

            Utils::sendSuccess('Task templates retrieved', [
                'templates' => $templates,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'pages' => ceil($total / $limit)
            ]);

        } catch (Exception $e) {
            Utils::logError('Get templates error', $e);
            Utils::sendError('Gagal mengambil templates', 500);
        }
    }

    /**
     * Delete task template
     * @return void
     */
    public function deleteTemplate() {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
                Utils::sendError('Method tidak diizinkan', 405);
            }

            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Get template ID
            $template_id = $_GET['template_id'] ?? null;
            if (!$template_id) {
                Utils::sendValidationError(['template_id' => 'Template ID tidak valid']);
            }

            // Get template
            $template = $this->taskModel->getTaskTemplate($template_id);
            if (!$template) {
                Utils::sendError('Template tidak ditemukan', 404);
            }

            // Check if user is template creator
            if ($template['created_by'] !== $user_id) {
                Utils::sendError('Anda tidak memiliki izin menghapus template ini', 403);
            }

            // Delete template
            $result = $this->taskModel->deleteTaskTemplate($template_id);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::logActivity("User ID {$user_id} deleted task template ID {$template_id}");

            Utils::sendSuccess('Template berhasil dihapus');

        } catch (Exception $e) {
            Utils::logError('Delete template error', $e);
            Utils::sendError('Gagal menghapus template', 500);
        }
    }

    // =====================================================
    // TASK CALENDAR VIEW
    // =====================================================

    /**
     * Get tasks for calendar view
     * @return void
     */
    public function getTasksCalendar() {
        try {
            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            $month = $_GET['month'] ?? date('m');
            $year = $_GET['year'] ?? date('Y');

            // Validate date
            if (!checkdate($month, 1, $year)) {
                Utils::sendValidationError(['month' => 'Month tidak valid', 'year' => 'Year tidak valid']);
            }

            // Get user's tasks for the month
            $start_date = "{$year}-{$month}-01";
            $end_date = date('Y-m-t', strtotime($start_date));

            $tasks = $this->taskModel->getTasksByDateRange($user_id, $start_date, $end_date);

            // Group tasks by date
            $calendar_data = [];
            foreach ($tasks as $task) {
                $date = substr($task['due_date'], 0, 10);
                if (!isset($calendar_data[$date])) {
                    $calendar_data[$date] = [];
                }
                $calendar_data[$date][] = $task;
            }

            Utils::sendSuccess('Calendar tasks retrieved', [
                'month' => $month,
                'year' => $year,
                'calendar_data' => $calendar_data
            ]);

        } catch (Exception $e) {
            Utils::logError('Get calendar tasks error', $e);
            Utils::sendError('Gagal mengambil calendar tasks', 500);
        }
    }

    // =====================================================
    // TASK QUICK ACTIONS
    // =====================================================

    /**
     * Quick create task
     * @return void
     */
    public function quickCreate() {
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

            // Validate minimum required fields
            if (empty($data['project_id']) || empty($data['title'])) {
                Utils::sendValidationError(['project_id' => 'Project ID tidak valid', 'title' => 'Title tidak valid']);
            }

            // Check if user is project member
            $project_member = $this->projectModel->getProjectMember($data['project_id'], $user_id);
            if (!$project_member) {
                Utils::sendError('Anda bukan anggota project ini', 403);
            }

            // Create task with minimal data
            $task_data = [
                'project_id' => $data['project_id'],
                'title' => $data['title'],
                'status' => TASK_STATUS_PENDING,
                'priority' => $data['priority'] ?? PRIORITY_MEDIUM,
                'created_by' => $user_id
            ];

            $result = $this->taskModel->createTask($task_data);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::sendSuccess('Task berhasil dibuat dengan cepat', [
                'task_id' => $result['task_id']
            ]);

        } catch (Exception $e) {
            Utils::logError('Quick create task error', $e);
            Utils::sendError('Gagal membuat task', 500);
        }
    }

    /**
     * Duplicate task
     * @return void
     */
    public function duplicateTask() {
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
            if (empty($data['task_id'])) {
                Utils::sendValidationError(['task_id' => 'Task ID tidak valid']);
            }

            // Get original task
            $original_task = $this->taskModel->getTaskById($data['task_id']);
            if (!$original_task) {
                Utils::sendError('Task tidak ditemukan', 404);
            }

            // Check permission
            $project_member = $this->projectModel->getProjectMember($original_task['project_id'], $user_id);
            if (!$project_member) {
                Utils::sendError('Anda bukan anggota project ini', 403);
            }

            // Create duplicate task
            $new_task_data = [
                'project_id' => $original_task['project_id'],
                'title' => $original_task['title'] . ' (Copy)',
                'description' => $original_task['description'],
                'priority' => $original_task['priority'],
                'status' => TASK_STATUS_PENDING,
                'estimated_hours' => $original_task['estimated_hours'],
                'created_by' => $user_id
            ];

            $result = $this->taskModel->createTask($new_task_data);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            $new_task_id = $result['task_id'];

            // Duplicate subtasks
            $subtasks = $this->taskModel->getTaskSubtasks($data['task_id']);
            foreach ($subtasks as $subtask) {
                $this->taskModel->createSubtask(
                    $new_task_id,
                    $subtask['title'],
                    $subtask['description'] ?? null
                );
            }

            // Duplicate tags
            $tags = $this->taskModel->getTaskTags($data['task_id']);
            foreach ($tags as $tag) {
                $this->taskModel->addTaskTag($new_task_id, $tag['tag_name']);
            }

            Utils::logActivity("User ID {$user_id} duplicated task ID {$data['task_id']}");

            Utils::sendSuccess('Task berhasil diduplikasi', [
                'new_task_id' => $new_task_id
            ]);

        } catch (Exception $e) {
            Utils::logError('Duplicate task error', $e);
            Utils::sendError('Gagal menduplikasi task', 500);
        }
    }
}

?>

