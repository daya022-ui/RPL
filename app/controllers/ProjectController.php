<?php  
/**  
 * SkillSync - Project Controller  
 * Controller untuk mengelola project dan collaboration  
 */  

class ProjectController {  
    private $conn;  
    private $projectModel;  
    private $teamModel;  
    private $userModel;  
    private $authController;  

    public function __construct($conn) {  
        $this->conn = $conn;  
        $this->projectModel = new Project($conn);  
        $this->teamModel = new Team($conn);  
        $this->userModel = new User($conn);  
        $this->authController = new AuthController($conn);  
    }  

    // =====================================================  
    // CREATE PROJECT  
    // =====================================================  

    /**  
     * Create new project  
     * @return void  
     */  
    public function createProject() {  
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

            // Validate project creation data  
            $validation = Validation::validateProjectCreation($data);  
            if (!$validation['valid']) {  
                Utils::sendValidationError($validation['errors']);  
            }  

            // Validate team_id if provided  
            if (!empty($data['team_id'])) {  
                $team_member = $this->teamModel->getTeamMember($data['team_id'], $user_id);  
                if (!$team_member) {  
                    Utils::sendError('Anda bukan anggota tim ini', 403);  
                }  
            }  

            // Prepare project data  
            $project_data = [  
                'project_name' => $data['project_name'],  
                'description' => $data['description'] ?? null,  
                'team_id' => $data['team_id'] ?? null,  
                'start_date' => $data['start_date'] ?? date('Y-m-d'),  
                'end_date' => $data['end_date'] ?? null,  
                'status' => STATUS_PLANNING,  
                'priority' => $data['priority'] ?? PRIORITY_MEDIUM,  
                'created_by' => $user_id  
            ];  

            // Create project  
            $result = $this->projectModel->createProject($project_data);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            $project_id = $result['project_id'];  

            // Add required skills if provided  
            if (!empty($data['required_skills']) && is_array($data['required_skills'])) {  
                foreach ($data['required_skills'] as $skill) {  
                    $this->projectModel->addProjectSkill(  
                        $project_id,  
                        $skill['name'],  
                        $skill['proficiency_level'] ?? PROFICIENCY_INTERMEDIATE  
                    );  
                }  
            }  

            // Add project members if team_id provided  
            if (!empty($data['team_id'])) {  
                $team_members = $this->teamModel->getTeamMembers($data['team_id']);  
                foreach ($team_members as $member) {  
                    $this->projectModel->addProjectMember(  
                        $project_id,  
                        $member['user_id'],  
                        PROJECT_ROLE_MEMBER  
                    );  
                }  
            }  

            // Add creator as project owner  
            $this->projectModel->addProjectMember($project_id, $user_id, PROJECT_ROLE_OWNER);  

            Utils::logActivity("User ID {$user_id} created project ID {$project_id}");  

            Utils::sendSuccess('Project berhasil dibuat', [  
                'project_id' => $project_id,  
                'project_name' => $data['project_name']  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Create project error', $e);  
            Utils::sendError('Gagal membuat project', 500);  
        }  
    }  

    // =====================================================  
    // GET PROJECT  
    // =====================================================  

    /**  
     * Get project details  
     * @return void  
     */  
    public function getProjectDetails() {  
        try {  
            $project_id = $_GET['project_id'] ?? null;  
            if (!$project_id) {  
                Utils::sendValidationError(['project_id' => 'Project ID tidak valid']);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Check if user is project member  
            $project_member = $this->projectModel->getProjectMember($project_id, $user_id);  
            if (!$project_member) {  
                Utils::sendError('Anda bukan anggota project ini', 403);  
            }  

            // Get project info  
            $project = $this->projectModel->getProjectById($project_id);  
            if (!$project) {  
                Utils::sendError('Project tidak ditemukan', 404);  
            }  

            // Get project members  
            $members = $this->projectModel->getProjectMembers($project_id);  

            // Get project tasks  
            $tasks = $this->projectModel->getProjectTasks($project_id);  

            // Get project resources  
            $resources = $this->projectModel->getProjectResources($project_id);  

            // Get project required skills  
            $required_skills = $this->projectModel->getProjectSkills($project_id);  

            Utils::sendSuccess('Project details retrieved', [  
                'project' => $project,  
                'members' => $members,  
                'member_count' => count($members),  
                'tasks' => $tasks,  
                'task_count' => count($tasks),  
                'resources' => $resources,  
                'required_skills' => $required_skills,  
                'progress' => $this->calculateProjectProgress($project_id)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get project details error', $e);  
            Utils::sendError('Gagal mengambil detail project', 500);  
        }  
    }  

    /**  
     * Get all projects with pagination  
     * @return void  
     */  
    public function getProjects() {  
        try {  
            $page = $_GET['page'] ?? 1;  
            $limit = $_GET['limit'] ?? 10;  
            $status = $_GET['status'] ?? '';  
            $priority = $_GET['priority'] ?? '';  

            // Validate pagination  
            $pagination_validation = Validation::validatePagination($page, $limit);  
            if (!$pagination_validation['valid']) {  
                Utils::sendValidationError($pagination_validation['errors']);  
            }  

            $offset = ($page - 1) * $limit;  

            // Get projects  
            $projects = $this->projectModel->getProjects($status, $priority, $limit, $offset);  
            $total = $this->projectModel->countProjects($status, $priority);  

            // Enhance project data  
            foreach ($projects as &$project) {  
                $project['member_count'] = $this->projectModel->countProjectMembers($project['id']);  
                $project['progress'] = $this->calculateProjectProgress($project['id']);  
            }  

            Utils::sendSuccess('Projects retrieved', [  
                'projects' => $projects,  
                'total' => $total,  
                'page' => $page,  
                'limit' => $limit,  
                'pages' => ceil($total / $limit)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get projects error', $e);  
            Utils::sendError('Gagal mengambil projects', 500);  
        }  
    }  

    /**  
     * Get user's projects  
     * @return void  
     */  
    public function getUserProjects() {  
        try {  
            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            $page = $_GET['page'] ?? 1;  
            $limit = $_GET['limit'] ?? 10;  
            $status = $_GET['status'] ?? '';  

            // Validate pagination  
            $pagination_validation = Validation::validatePagination($page, $limit);  
            if (!$pagination_validation['valid']) {  
                Utils::sendValidationError($pagination_validation['errors']);  
            }  

            $offset = ($page - 1) * $limit;  

            // Get user projects  
            $projects = $this->projectModel->getUserProjects($user_id, $status, $limit, $offset);  
            $total = $this->projectModel->countUserProjects($user_id, $status);  

            // Enhance project data  
            foreach ($projects as &$project) {  
                $project['member_count'] = $this->projectModel->countProjectMembers($project['id']);  
                $project['progress'] = $this->calculateProjectProgress($project['id']);  
            }  

            Utils::sendSuccess('User projects retrieved', [  
                'projects' => $projects,  
                'total' => $total,  
                'page' => $page,  
                'limit' => $limit,  
                'pages' => ceil($total / $limit)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get user projects error', $e);  
            Utils::sendError('Gagal mengambil projects user', 500);  
        }  
    }  

    // =====================================================  
    // SEARCH PROJECTS  
    // =====================================================  

    /**  
     * Search projects  
     * @return void  
     */  
    public function searchProjects() {  
        try {  
            $keyword = $_GET['keyword'] ?? '';  
            $status = $_GET['status'] ?? '';  
            $priority = $_GET['priority'] ?? '';  
            $page = $_GET['page'] ?? 1;  
            $limit = $_GET['limit'] ?? 10;  

            // Validate pagination  
            $pagination_validation = Validation::validatePagination($page, $limit);  
            if (!$pagination_validation['valid']) {  
                Utils::sendValidationError($pagination_validation['errors']);  
            }  

            $offset = ($page - 1) * $limit;  

            // Search projects  
            $projects = $this->projectModel->searchProjects($keyword, $status, $priority, $limit, $offset);  
            $total = $this->projectModel->countSearchProjects($keyword, $status, $priority);  

            // Enhance project data  
            foreach ($projects as &$project) {  
                $project['member_count'] = $this->projectModel->countProjectMembers($project['id']);  
                $project['progress'] = $this->calculateProjectProgress($project['id']);  
            }  

            Utils::sendSuccess('Projects found', [  
                'projects' => $projects,  
                'total' => $total,  
                'page' => $page,  
                'limit' => $limit,  
                'pages' => ceil($total / $limit)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Search projects error', $e);  
            Utils::sendError('Gagal mencari projects', 500);  
        }  
    }  

    // =====================================================  
    // UPDATE PROJECT  
    // =====================================================  

    /**  
     * Update project information  
     * @return void  
     */  
    public function updateProject() {  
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
            if (empty($data['project_id'])) {  
                Utils::sendValidationError(['project_id' => 'Project ID tidak valid']);  
            }  

            // Check if user is project owner  
            $user_role = $this->projectModel->getProjectMemberRole($data['project_id'], $user_id);  
            if ($user_role !== PROJECT_ROLE_OWNER) {  
                Utils::sendError('Hanya owner yang bisa mengubah project', 403);  
            }  

            // Prepare update data  
            $update_data = [];  
            if (!empty($data['project_name'])) {  
                $update_data['project_name'] = $data['project_name'];  
            }  
            if (isset($data['description'])) {  
                $update_data['description'] = $data['description'];  
            }  
            if (isset($data['start_date'])) {  
                $update_data['start_date'] = $data['start_date'];  
            }  
            if (isset($data['end_date'])) {  
                $update_data['end_date'] = $data['end_date'];  
            }  
            if (isset($data['status'])) {  
                $update_data['status'] = $data['status'];  
            }  
            if (isset($data['priority'])) {  
                $update_data['priority'] = $data['priority'];  
            }  

            // Update project  
            $result = $this->projectModel->updateProject($data['project_id'], $update_data);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} updated project ID {$data['project_id']}");  

            Utils::sendSuccess('Project berhasil diupdate');  

        } catch (Exception $e) {  
            Utils::logError('Update project error', $e);  
            Utils::sendError('Gagal mengupdate project', 500);  
        }  
    }  

    /**  
     * Update project status  
     * @return void  
     */  
    public function updateProjectStatus() {  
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
            $validation = Validation::validateRequired($data, ['project_id', 'status']);  
            if (!$validation['valid']) {  
                Utils::sendValidationError($validation['errors']);  
            }  

            // Check if user is project owner or admin  
            $user_role = $this->projectModel->getProjectMemberRole($data['project_id'], $user_id);  
            if (!in_array($user_role, [PROJECT_ROLE_OWNER, PROJECT_ROLE_ADMIN])) {  
                Utils::sendError('Anda tidak memiliki izin mengubah status project', 403);  
            }  

            // Validate status  
            $valid_statuses = [STATUS_PLANNING, STATUS_ACTIVE, STATUS_PAUSED, STATUS_COMPLETED, STATUS_CANCELLED];  
            if (!in_array($data['status'], $valid_statuses)) {  
                Utils::sendValidationError(['status' => 'Status tidak valid']);  
            }  

            // Update status  
            $result = $this->projectModel->updateProject($data['project_id'], ['status' => $data['status']]);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} updated project ID {$data['project_id']} status to {$data['status']}");  

            Utils::sendSuccess('Status project berhasil diubah');  

        } catch (Exception $e) {  
            Utils::logError('Update project status error', $e);  
            Utils::sendError('Gagal mengubah status project', 500);  
        }  
    }  

    // =====================================================  
    // DELETE PROJECT  
    // =====================================================  

    /**  
     * Delete project  
     * @return void  
     */  
    public function deleteProject() {  
        try {  
            if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {  
                Utils::sendError('Method tidak diizinkan', 405);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Get project ID  
            $project_id = $_GET['project_id'] ?? null;  
            if (!$project_id) {  
                Utils::sendValidationError(['project_id' => 'Project ID tidak valid']);  
            }  

            // Check if user is project owner  
            $user_role = $this->projectModel->getProjectMemberRole($project_id, $user_id);  
            if ($user_role !== PROJECT_ROLE_OWNER) {  
                Utils::sendError('Hanya owner yang bisa menghapus project', 403);  
            }  

            // Delete project  
            $result = $this->projectModel->deleteProject($project_id);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} deleted project ID {$project_id}");  

            Utils::sendSuccess('Project berhasil dihapus');  

        } catch (Exception $e) {  
            Utils::logError('Delete project error', $e);  
            Utils::sendError('Gagal menghapus project', 500);  
        }  
    }  

    // =====================================================  
    // PROJECT MEMBERS  
    // =====================================================  

    /**  
     * Add project member  
     * @return void  
     */  
    public function addMember() {  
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
            $validation = Validation::validateRequired($data, ['project_id', 'member_id']);  
            if (!$validation['valid']) {  
                Utils::sendValidationError($validation['errors']);  
            }  

            // Check if user is project owner/admin  
            $user_role = $this->projectModel->getProjectMemberRole($data['project_id'], $user_id);  
            if (!in_array($user_role, [PROJECT_ROLE_OWNER, PROJECT_ROLE_ADMIN])) {  
                Utils::sendError('Anda tidak memiliki izin untuk menambah anggota', 403);  
            }  

            // Check if member already exists  
            $existing = $this->projectModel->getProjectMember($data['project_id'], $data['member_id']);  
            if ($existing) {  
                Utils::sendError('User sudah menjadi anggota project', 400);  
            }  

            // Add member  
            $result = $this->projectModel->addProjectMember(  
                $data['project_id'],  
                $data['member_id'],  
                PROJECT_ROLE_MEMBER  
            );  

            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} added user ID {$data['member_id']} to project ID {$data['project_id']}");  

            Utils::sendSuccess('Anggota berhasil ditambahkan ke project');  

        } catch (Exception $e) {  
            Utils::logError('Add member error', $e);  
            Utils::sendError('Gagal menambah anggota', 500);  
        }  
    }  

    /**  
     * Remove project member  
     * @return void  
     */  
    public function removeMember() {  
        try {  
            if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {  
                Utils::sendError('Method tidak diizinkan', 405);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Get parameters  
            $project_id = $_GET['project_id'] ?? null;  
            $member_id = $_GET['member_id'] ?? null;  

            if (!$project_id || !$member_id) {  
                Utils::sendValidationError(['project_id' => 'Project ID tidak valid', 'member_id' => 'Member ID tidak valid']);  
            }  

            // Check if user is project owner/admin  
            $user_role = $this->projectModel->getProjectMemberRole($project_id, $user_id);  
            if (!in_array($user_role, [PROJECT_ROLE_OWNER, PROJECT_ROLE_ADMIN])) {  
                Utils::sendError('Anda tidak memiliki izin untuk menghapus anggota', 403);  
            }  

            // Remove member  
            $result = $this->projectModel->removeProjectMember($project_id, $member_id);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} removed user ID {$member_id} from project ID {$project_id}");  

            Utils::sendSuccess('Anggota berhasil dihapus dari project');  

        } catch (Exception $e) {  
            Utils::logError('Remove member error', $e);  
            Utils::sendError('Gagal menghapus anggota', 500);  
        }  
    }  

    /**  
     * Get project members  
     * @return void  
     */  
    public function getProjectMembers() {  
        try {  
            $project_id = $_GET['project_id'] ?? null;  
            if (!$project_id) {  
                Utils::sendValidationError(['project_id' => 'Project ID tidak valid']);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Check if user is project member  
            $project_member = $this->projectModel->getProjectMember($project_id, $user_id);  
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

            // Get members  
            $members = $this->projectModel->getProjectMembers($project_id, $limit, $offset);  
            $total = $this->projectModel->countProjectMembers($project_id);  

            // Enhance member data  
            foreach ($members as &$member) {  
                $member['assigned_tasks'] = $this->projectModel->countMemberAssignedTasks($project_id, $member['user_id']);  
                $member['completed_tasks'] = $this->projectModel->countMemberCompletedTasks($project_id, $member['user_id']);  
            }  

            Utils::sendSuccess('Project members retrieved', [  
                'members' => $members,  
                'total' => $total,  
                'page' => $page,  
                'limit' => $limit,  
                'pages' => ceil($total / $limit)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get project members error', $e);  
            Utils::sendError('Gagal mengambil anggota project', 500);  
        }  
    }  

    /**  
     * Update member role  
     * @return void  
     */  
    public function updateMemberRole() {  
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
            $validation = Validation::validateRequired($data, ['project_id', 'member_id', 'role']);  
            if (!$validation['valid']) {  
                Utils::sendValidationError($validation['errors']);  
            }  

            // Check if user is project owner  
            $user_role = $this->projectModel->getProjectMemberRole($data['project_id'], $user_id);  
            if ($user_role !== PROJECT_ROLE_OWNER) {  
                Utils::sendError('Hanya owner yang bisa mengubah role', 403);  
            }  

            // Validate role  
            $valid_roles = [PROJECT_ROLE_MEMBER, PROJECT_ROLE_ADMIN];  
            if (!in_array($data['role'], $valid_roles)) {  
                Utils::sendValidationError(['role' => 'Role tidak valid']);  
            }  

            // Update role  
            $result = $this->projectModel->updateProjectMemberRole(  
                $data['project_id'],  
                $data['member_id'],  
                $data['role']  
            );  

            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} updated role for user ID {$data['member_id']} in project ID {$data['project_id']}");  

            Utils::sendSuccess('Role anggota berhasil diubah');  

        } catch (Exception $e) {  
            Utils::logError('Update member role error', $e);  
            Utils::sendError('Gagal mengubah role anggota', 500);  
        }  
    }  

    // =====================================================  
    // TASKS  
    // =====================================================  

    /**  
     * Create task  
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

            // Validate  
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
                'created_by' => $user_id  
            ];  

            // Create task  
            $result = $this->projectModel->createTask($task_data);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            $task_id = $result['task_id'];  

            // Add subtasks if provided  
            if (!empty($data['subtasks']) && is_array($data['subtasks'])) {  
                foreach ($data['subtasks'] as $subtask) {  
                    $this->projectModel->createSubtask(  
                        $task_id,  
                        $subtask['title'],  
                        $subtask['description'] ?? null  
                    );  
                }  
            }  

            Utils::logActivity("User ID {$user_id} created task ID {$task_id} in project ID {$data['project_id']}");  

            Utils::sendSuccess('Task berhasil dibuat', [  
                'task_id' => $task_id  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Create task error', $e);  
            Utils::sendError('Gagal membuat task', 500);  
        }  
    }  

    /**  
     * Get project tasks  
     * @return void  
     */  
    public function getProjectTasks() {  
        try {  
            $project_id = $_GET['project_id'] ?? null;  
            if (!$project_id) {  
                Utils::sendValidationError(['project_id' => 'Project ID tidak valid']);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Check if user is project member  
            $project_member = $this->projectModel->getProjectMember($project_id, $user_id);  
            if (!$project_member) {  
                Utils::sendError('Anda bukan anggota project ini', 403);  
            }  

            $page = $_GET['page'] ?? 1;  
            $limit = $_GET['limit'] ?? 10;  
            $status = $_GET['status'] ?? '';  
            $priority = $_GET['priority'] ?? '';  

            // Validate pagination  
            $pagination_validation = Validation::validatePagination($page, $limit);  
            if (!$pagination_validation['valid']) {  
                Utils::sendValidationError($pagination_validation['errors']);  
            }  

            $offset = ($page - 1) * $limit;  

            // Get tasks  
            $tasks = $this->projectModel->getProjectTasks($project_id, $status, $priority, $limit, $offset);  
            $total = $this->projectModel->countProjectTasks($project_id, $status, $priority);  

            // Enhance task data  
            foreach ($tasks as &$task) {  
                $task['subtasks'] = $this->projectModel->getTaskSubtasks($task['id']);  
                $task['subtask_count'] = count($task['subtasks']);  
                $task['completed_subtasks'] = count(array_filter($task['subtasks'], function($st) {  
                    return $st['status'] === SUBTASK_STATUS_COMPLETED;  
                }));  
                $task['assignee'] = $task['assigned_to'] ? $this->userModel->getUserById($task['assigned_to']) : null;  
            }  

            Utils::sendSuccess('Project tasks retrieved', [  
                'tasks' => $tasks,  
                'total' => $total,  
                'page' => $page,  
                'limit' => $limit,  
                'pages' => ceil($total / $limit)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get project tasks error', $e);  
            Utils::sendError('Gagal mengambil tasks', 500);  
        }  
    }  

    /**  
     * Update task  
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
            $task = $this->projectModel->getTaskById($data['task_id']);  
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
                $update_data['assigned_to'] = $data['assigned_to'];
            }

            // Update task
            $result = $this->projectModel->updateTask($data['task_id'], $update_data);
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
            $task = $this->projectModel->getTaskById($data['task_id']);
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
            }

            $result = $this->projectModel->updateTask($data['task_id'], $update_data);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::logActivity("User ID {$user_id} updated task ID {$data['task_id']} status to {$data['status']}");

            Utils::sendSuccess('Status task berhasil diubah');

        } catch (Exception $e) {
            Utils::logError('Update task status error', $e);
            Utils::sendError('Gagal mengubah status task', 500);
        }
    }

    /**
     * Assign task to member
     * @return void
     */
    public function assignTask() {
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
            $validation = Validation::validateRequired($data, ['task_id', 'member_id']);
            if (!$validation['valid']) {
                Utils::sendValidationError($validation['errors']);
            }

            // Get task
            $task = $this->projectModel->getTaskById($data['task_id']);
            if (!$task) {
                Utils::sendError('Task tidak ditemukan', 404);
            }

            // Check if user is project member
            $project_member = $this->projectModel->getProjectMember($task['project_id'], $user_id);
            if (!$project_member) {
                Utils::sendError('Anda bukan anggota project ini', 403);
            }

            // Check if assigned member is project member
            $assigned_member = $this->projectModel->getProjectMember($task['project_id'], $data['member_id']);
            if (!$assigned_member) {
                Utils::sendError('User bukan anggota project ini', 400);
            }

            // Update task assignment
            $result = $this->projectModel->updateTask($data['task_id'], ['assigned_to' => $data['member_id']]);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            // Send notification email
            $assigned_user = $this->userModel->getUserById($data['member_id']);
            $email_subject = "Task Baru Ditugaskan - {$task['title']}";
            $email_message = "
            <html>
                <head>
                    <title>Task Assignment</title>
                </head>
                <body>
                    <h2>Anda mendapat task baru!</h2>
                    <p><strong>Task:</strong> {$task['title']}</p>
                    <p><strong>Deskripsi:</strong> {$task['description']}</p>
                    <p><strong>Due Date:</strong> {$task['due_date']}</p>
                    <p><strong>Priority:</strong> {$task['priority']}</p>
                </body>
            </html>";

            Utils::sendEmail($assigned_user['email'], $email_subject, $email_message);

            Utils::logActivity("User ID {$user_id} assigned task ID {$data['task_id']} to user ID {$data['member_id']}");

            Utils::sendSuccess('Task berhasil ditugaskan');

        } catch (Exception $e) {
            Utils::logError('Assign task error', $e);
            Utils::sendError('Gagal menugaskan task', 500);
        }
    }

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
            $task = $this->projectModel->getTaskById($task_id);
            if (!$task) {
                Utils::sendError('Task tidak ditemukan', 404);
            }

            // Check if user is project owner/admin
            $user_role = $this->projectModel->getProjectMemberRole($task['project_id'], $user_id);
            if (!in_array($user_role, [PROJECT_ROLE_OWNER, PROJECT_ROLE_ADMIN])) {
                Utils::sendError('Anda tidak memiliki izin menghapus task', 403);
            }

            // Delete task
            $result = $this->projectModel->deleteTask($task_id);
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

    /**
     * Get user's assigned tasks
     * @return void
     */
    public function getMyTasks() {
        try {
            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            $page = $_GET['page'] ?? 1;
            $limit = $_GET['limit'] ?? 10;
            $status = $_GET['status'] ?? '';
            $priority = $_GET['priority'] ?? '';

            // Validate pagination
            $pagination_validation = Validation::validatePagination($page, $limit);
            if (!$pagination_validation['valid']) {
                Utils::sendValidationError($pagination_validation['errors']);
            }

            $offset = ($page - 1) * $limit;

            // Get user's tasks
            $tasks = $this->projectModel->getUserAssignedTasks($user_id, $status, $priority, $limit, $offset);
            $total = $this->projectModel->countUserAssignedTasks($user_id, $status, $priority);

            // Enhance task data
            foreach ($tasks as &$task) {
                $task['subtasks'] = $this->projectModel->getTaskSubtasks($task['id']);
                $task['subtask_count'] = count($task['subtasks']);
                $task['completed_subtasks'] = count(array_filter($task['subtasks'], function($st) {
                    return $st['status'] === SUBTASK_STATUS_COMPLETED;
                }));
            }

            Utils::sendSuccess('Your tasks retrieved', [
                'tasks' => $tasks,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'pages' => ceil($total / $limit)
            ]);

        } catch (Exception $e) {
            Utils::logError('Get my tasks error', $e);
            Utils::sendError('Gagal mengambil task saya', 500);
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
            $task = $this->projectModel->getTaskById($data['task_id']);
            if (!$task) {
                Utils::sendError('Task tidak ditemukan', 404);
            }

            // Check if user is project member
            $project_member = $this->projectModel->getProjectMember($task['project_id'], $user_id);
            if (!$project_member) {
                Utils::sendError('Anda bukan anggota project ini', 403);
            }

            // Create subtask
            $result = $this->projectModel->createSubtask(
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
            $subtask = $this->projectModel->getSubtaskById($data['subtask_id']);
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

            $result = $this->projectModel->updateSubtask($data['subtask_id'], $update_data);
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
            $result = $this->projectModel->deleteSubtask($subtask_id);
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
    // RESOURCES & ATTACHMENTS
    // =====================================================

    /**
     * Add project resource/file
     * @return void
     */
    public function addResource() {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                Utils::sendError('Method tidak diizinkan', 405);
            }

            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Check if file is uploaded
            if (!isset($_FILES['resource_file'])) {
                Utils::sendValidationError(['resource_file' => 'File tidak ditemukan']);
            }

            // Get project ID
            $project_id = $_POST['project_id'] ?? null;
            if (!$project_id) {
                Utils::sendValidationError(['project_id' => 'Project ID tidak valid']);
            }

            // Check if user is project member
            $project_member = $this->projectModel->getProjectMember($project_id, $user_id);
            if (!$project_member) {
                Utils::sendError('Anda bukan anggota project ini', 403);
            }

            // Upload file
            $upload_result = UploadHelper::uploadProjectResource($_FILES['resource_file'], $project_id);
            if (!$upload_result['success']) {
                Utils::sendError($upload_result['message'], 400);
            }

            // Add resource to database
            $resource_data = [
                'project_id' => $project_id,
                'resource_name' => $_POST['resource_name'] ?? $upload_result['filename'],
                'resource_type' => $_POST['resource_type'] ?? 'file',
                'file_path' => $upload_result['file_path'],
                'uploaded_by' => $user_id
            ];

            $result = $this->projectModel->addResource($resource_data);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::logActivity("User ID {$user_id} added resource to project ID {$project_id}");

            Utils::sendSuccess('Resource berhasil ditambahkan', [
                'resource_id' => $result['resource_id'],
                'file_path' => $upload_result['file_path']
            ]);

        } catch (Exception $e) {
            Utils::logError('Add resource error', $e);
            Utils::sendError('Gagal menambah resource', 500);
        }
    }

    /**
     * Get project resources
     * @return void
     */
    public function getProjectResources() {
        try {
            $project_id = $_GET['project_id'] ?? null;
            if (!$project_id) {
                Utils::sendValidationError(['project_id' => 'Project ID tidak valid']);
            }

            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Check if user is project member
            $project_member = $this->projectModel->getProjectMember($project_id, $user_id);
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

            // Get resources
            $resources = $this->projectModel->getProjectResources($project_id, $limit, $offset);
            $total = $this->projectModel->countProjectResources($project_id);

            Utils::sendSuccess('Project resources retrieved', [
                'resources' => $resources,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'pages' => ceil($total / $limit)
            ]);

        } catch (Exception $e) {
            Utils::logError('Get project resources error', $e);
            Utils::sendError('Gagal mengambil resources', 500);
        }
    }

    /**
     * Delete resource
     * @return void
     */
    public function deleteResource() {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
                Utils::sendError('Method tidak diizinkan', 405);
            }

            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Get resource ID
            $resource_id = $_GET['resource_id'] ?? null;
            if (!$resource_id) {
                Utils::sendValidationError(['resource_id' => 'Resource ID tidak valid']);
            }

            // Get resource
            $resource = $this->projectModel->getResourceById($resource_id);
            if (!$resource) {
                Utils::sendError('Resource tidak ditemukan', 404);
            }

            // Check if user is resource uploader or project admin
            if ($resource['uploaded_by'] !== $user_id) {
                $user_role = $this->projectModel->getProjectMemberRole($resource['project_id'], $user_id);
                if (!in_array($user_role, [PROJECT_ROLE_OWNER, PROJECT_ROLE_ADMIN])) {
                    Utils::sendError('Anda tidak memiliki izin menghapus resource ini', 403);
                }
            }

            // Delete file
            if (file_exists($resource['file_path'])) {
                unlink($resource['file_path']);
            }

            // Delete resource from database
            $result = $this->projectModel->deleteResource($resource_id);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::logActivity("User ID {$user_id} deleted resource ID {$resource_id}");

            Utils::sendSuccess('Resource berhasil dihapus');

        } catch (Exception $e) {
            Utils::logError('Delete resource error', $e);
            Utils::sendError('Gagal menghapus resource', 500);
        }
    }

    // =====================================================
    // COMMENTS & DISCUSSION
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
            $task = $this->projectModel->getTaskById($data['task_id']);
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

            $result = $this->projectModel->addTaskComment($comment_data);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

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
            $task = $this->projectModel->getTaskById($task_id);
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
            $comments = $this->projectModel->getTaskComments($task_id, $limit, $offset);
            $total = $this->projectModel->countTaskComments($task_id);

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
            $comment = $this->projectModel->getCommentById($comment_id);
            if (!$comment) {
                Utils::sendError('Comment tidak ditemukan', 404);
            }

            // Check if user is comment author
            if ($comment['user_id'] !== $user_id) {
                Utils::sendError('Anda hanya bisa menghapus comment sendiri', 403);
            }

            // Delete comment
            $result = $this->projectModel->deleteTaskComment($comment_id);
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
    // PROJECT ANALYTICS
    // =====================================================

    /**
     * Calculate project progress
     * @param int $project_id
     * @return float
     */
    private function calculateProjectProgress($project_id) {
        $tasks = $this->projectModel->getProjectTasks($project_id);
        
        if (empty($tasks)) {
            return 0;
        }

        $completed_tasks = count(array_filter($tasks, function($task) {
            return $task['status'] === TASK_STATUS_COMPLETED;
        }));

        return round(($completed_tasks / count($tasks)) * 100, 2);
    }

    /**
     * Get project statistics
     * @return void
     */
    public function getProjectStats() {
        try {
            $project_id = $_GET['project_id'] ?? null;
            if (!$project_id) {
                Utils::sendValidationError(['project_id' => 'Project ID tidak valid']);
            }

            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Check if user is project member
            $project_member = $this->projectModel->getProjectMember($project_id, $user_id);
            if (!$project_member) {
                Utils::sendError('Anda bukan anggota project ini', 403);
            }

            // Get project info
            $project = $this->projectModel->getProjectById($project_id);

            // Calculate statistics
            $tasks = $this->projectModel->getProjectTasks($project_id);
            $members = $this->projectModel->getProjectMembers($project_id);
            $resources = $this->projectModel->getProjectResources($project_id);

            $total_tasks = count($tasks);
            $completed_tasks = count(array_filter($tasks, function($task) {
                return $task['status'] === TASK_STATUS_COMPLETED;
            }));
            $in_progress_tasks = count(array_filter($tasks, function($task) {
                return $task['status'] === TASK_STATUS_IN_PROGRESS;
            }));
            $pending_tasks = count(array_filter($tasks, function($task) {
                return $task['status'] === TASK_STATUS_PENDING;
            }));
            $blocked_tasks = count(array_filter($tasks, function($task) {
                return $task['status'] === TASK_STATUS_BLOCKED;
            }));

            $progress = $total_tasks > 0 ? round(($completed_tasks / $total_tasks) * 100, 2) : 0;

            // Member statistics
            $member_stats = [];
            foreach ($members as $member) {
                $assigned_count = $this->projectModel->countMemberAssignedTasks($project_id, $member['user_id']);
                $completed_count = $this->projectModel->countMemberCompletedTasks($project_id, $member['user_id']);
                
                $member_stats[] = [
                    'user_id' => $member['user_id'],
                    'name' => $member['name'],
                    'assigned_tasks' => $assigned_count,
                    'completed_tasks' => $completed_count,
                    'completion_rate' => $assigned_count > 0 ? round(($completed_count / $assigned_count) * 100, 2) : 0
                ];
            }

            Utils::sendSuccess('Project statistics retrieved', [
                'project' => $project,
                'task_stats' => [
                    'total_tasks' => $total_tasks,
                    'completed_tasks' => $completed_tasks,
                    'in_progress_tasks' => $in_progress_tasks,
                    'pending_tasks' => $pending_tasks,
                    'blocked_tasks' => $blocked_tasks,
                    'progress' => $progress
                ],
                'member_stats' => $member_stats,
                'member_count' => count($members),
                'resource_count' => count($resources)
            ]);

        } catch (Exception $e) {
            Utils::logError('Get project stats error', $e);
            Utils::sendError('Gagal mengambil statistik project', 500);
        }
    }

    /**
     * Get project timeline
     * @return void
     */
    public function getProjectTimeline() {
        try {
            $project_id = $_GET['project_id'] ?? null;
            if (!$project_id) {
                Utils::sendValidationError(['project_id' => 'Project ID tidak valid']);
            }

            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Check if user is project member
            $project_member = $this->projectModel->getProjectMember($project_id, $user_id);
            if (!$project_member) {
                Utils::sendError('Anda bukan anggota project ini', 403);
            }

            // Get timeline activities
            $timeline = $this->projectModel->getProjectTimeline($project_id);

            Utils::sendSuccess('Project timeline retrieved', [
                'timeline' => $timeline,
                'total_activities' => count($timeline)
            ]);

        } catch (Exception $e) {
            Utils::logError('Get project timeline error', $e);
            Utils::sendError('Gagal mengambil timeline project', 500);
        }
    }

    // =====================================================
    // PROJECT MILESTONES
    // =====================================================

    /**
     * Create milestone
     * @return void
     */
    public function createMilestone() {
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
            $validation = Validation::validateRequired($data, ['project_id', 'milestone_name', 'due_date']);
            if (!$validation['valid']) {
                Utils::sendValidationError($validation['errors']);
            }

            // Check if user is project owner/admin
            $user_role = $this->projectModel->getProjectMemberRole($data['project_id'], $user_id);
            if (!in_array($user_role, [PROJECT_ROLE_OWNER, PROJECT_ROLE_ADMIN])) {
                Utils::sendError('Anda tidak memiliki izin membuat milestone', 403);
            }

            // Create milestone
            $milestone_data = [
                'project_id' => $data['project_id'],
                'milestone_name' => $data['milestone_name'],
                'description' => $data['description'] ?? null,
                'due_date' => $data['due_date'],
                'status' => MILESTONE_STATUS_PENDING,
                'created_by' => $user_id
            ];

            $result = $this->projectModel->createMilestone($milestone_data);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::logActivity("User ID {$user_id} created milestone ID {$result['milestone_id']} in project ID {$data['project_id']}");

            Utils::sendSuccess('Milestone berhasil dibuat', [
                'milestone_id' => $result['milestone_id']
            ]);

        } catch (Exception $e) {
            Utils::logError('Create milestone error', $e);
            Utils::sendError('Gagal membuat milestone', 500);
        }
    }

    /**
     * Get project milestones
     * @return void
     */
    public function getProjectMilestones() {
        try {
            $project_id = $_GET['project_id'] ?? null;
            if (!$project_id) {
                Utils::sendValidationError(['project_id' => 'Project ID tidak valid']);
            }

            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Check if user is project member
            $project_member = $this->projectModel->getProjectMember($project_id, $user_id);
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

            // Get milestones
            $milestones = $this->projectModel->getProjectMilestones($project_id, $limit, $offset);
            $total = $this->projectModel->countProjectMilestones($project_id);

            Utils::sendSuccess('Project milestones retrieved', [
                'milestones' => $milestones,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'pages' => ceil($total / $limit)
            ]);

        } catch (Exception $e) {
            Utils::logError('Get project milestones error', $e);
            Utils::sendError('Gagal mengambil milestones', 500);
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
            $validation = Validation::validateRequired($data, ['milestone_id', 'status']);
            if (!$validation['valid']) {
                Utils::sendValidationError($validation['errors']);
            }

            // Validate status
            $valid_statuses = [MILESTONE_STATUS_PENDING, MILESTONE_STATUS_IN_PROGRESS, MILESTONE_STATUS_COMPLETED];
            if (!in_array($data['status'], $valid_statuses)) {
                Utils::sendValidationError(['status' => 'Status tidak valid']);
            }

            // Update milestone
            $result = $this->projectModel->updateMilestone($data['milestone_id'], ['status' => $data['status']]);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::logActivity("User ID {$user_id} updated milestone ID {$data['milestone_id']} status to {$data['status']}");

            Utils::sendSuccess('Status milestone berhasil diubah');

        } catch (Exception $e) {
            Utils::logError('Update milestone status error', $e);
            Utils::sendError('Gagal mengupdate milestone', 500);
        }
    }

    /**
     * Delete milestone
     * @return void
     */
    public function deleteMilestone() {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
                Utils::sendError('Method tidak diizinkan', 405);
            }

            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Get milestone ID
            $milestone_id = $_GET['milestone_id'] ?? null;
            if (!$milestone_id) {
                Utils::sendValidationError(['milestone_id' => 'Milestone ID tidak valid']);
            }

            // Delete milestone
            $result = $this->projectModel->deleteMilestone($milestone_id);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::logActivity("User ID {$user_id} deleted milestone ID {$milestone_id}");

            Utils::sendSuccess('Milestone berhasil dihapus');

        } catch (Exception $e) {
            Utils::logError('Delete milestone error', $e);
            Utils::sendError('Gagal menghapus milestone', 500);
        }
    }
}

?>