<?php
/**
 * SkillSync - Task Model
 * Model untuk mengelola data task/tugas
 */

class Task {
    private $conn;
    private $table = 'tasks';
    private $attachments_table = 'task_attachments';

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // =====================================================
    // CREATE TASK
    // =====================================================

    /**
     * Create task baru
     * @param array $data
     * @return array
     */
    public function createTask($data) {
        try {
            $stmt = $this->conn->prepare(
                "INSERT INTO {$this->table} 
                (project_id, assigned_to, title, description, status, priority, deadline, estimated_hours, created_by)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );

            if (!$stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $status = TASK_TODO;
            $priority = $data['priority'] ?? PRIORITY_MEDIUM;
            $assigned_to = $data['assigned_to'] ?? null;

            $stmt->bind_param(
                'iisssisi',
                $data['project_id'],
                $assigned_to,
                $data['title'],
                $data['description'] ?? '',
                $status,
                $priority,
                $data['deadline'] ?? null,
                $data['estimated_hours'] ?? 0,
                $data['created_by']
            );

            if (!$stmt->execute()) {
                throw new Exception("Gagal membuat task: " . $stmt->error);
            }

            return [
                'success' => true,
                'task_id' => $this->conn->insert_id,
                'message' => 'Task berhasil dibuat!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    // =====================================================
    // GET TASK DATA
    // =====================================================

    /**
     * Get task by ID
     * @param int $id
     * @return array|null
     */
    public function getTaskById($id) {
        $stmt = $this->conn->prepare(
            "SELECT t.*, u.name as assigned_to_name, u.email as assigned_to_email,
                    creator.name as created_by_name, p.title as project_title
             FROM {$this->table} t
             LEFT JOIN users u ON t.assigned_to = u.id
             LEFT JOIN users creator ON t.created_by = creator.id
             LEFT JOIN projects p ON t.project_id = p.id
             WHERE t.id = ?"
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

        $task = $result->fetch_assoc();

        // Get attachments
        $task['attachments'] = $this->getTaskAttachments($id);

        return $task;
    }

    /**
     * Get all tasks dengan filter
     * @param int $project_id
     * @param int $assigned_to
     * @param string $status
     * @param string $priority
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getAllTasks($project_id = 0, $assigned_to = 0, $status = '', $priority = '', $limit = 10, $offset = 0) {
        $query = "SELECT t.*, u.name as assigned_to_name, p.title as project_title
                  FROM {$this->table} t
                  LEFT JOIN users u ON t.assigned_to = u.id
                  LEFT JOIN projects p ON t.project_id = p.id
                  WHERE 1=1";

        if (!empty($project_id)) {
            $query .= " AND t.project_id = {$project_id}";
        }

        if (!empty($assigned_to)) {
            $query .= " AND t.assigned_to = {$assigned_to}";
        }

        if (!empty($status)) {
            $query .= " AND t.status = '" . $this->conn->real_escape_string($status) . "'";
        }

        if (!empty($priority)) {
            $query .= " AND t.priority = '" . $this->conn->real_escape_string($priority) . "'";
        }

        $query .= " ORDER BY t.deadline ASC, t.priority DESC
                   LIMIT {$limit} OFFSET {$offset}";

        $result = $this->conn->query($query);

        if (!$result) {
            return [];
        }

        $tasks = [];
        while ($row = $result->fetch_assoc()) {
            $tasks[] = $row;
        }

        return $tasks;
    }

    /**
     * Get tasks by project
     * @param int $project_id
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getTasksByProject($project_id, $limit = 0, $offset = 0) {
        $stmt = $this->conn->prepare(
            "SELECT t.*, u.name as assigned_to_name, u.email as assigned_to_email
             FROM {$this->table} t
             LEFT JOIN users u ON t.assigned_to = u.id
             WHERE t.project_id = ? AND t.status != 'cancelled'
             ORDER BY t.priority DESC, t.deadline ASC
             " . ($limit > 0 ? "LIMIT ? OFFSET ?" : "")
        );

        if (!$stmt) {
            return [];
        }

        if ($limit > 0) {
            $stmt->bind_param('iii', $project_id, $limit, $offset);
        } else {
            $stmt->bind_param('i', $project_id);
        }

        $stmt->execute();
        $result = $stmt->get_result();

        $tasks = [];
        while ($row = $result->fetch_assoc()) {
            $tasks[] = $row;
        }

        return $tasks;
    }

    /**
     * Get tasks assigned to user
     * @param int $user_id
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getTasksByAssignee($user_id, $limit = 10, $offset = 0) {
        $stmt = $this->conn->prepare(
            "SELECT t.*, p.title as project_title, p.team_id
             FROM {$this->table} t
             LEFT JOIN projects p ON t.project_id = p.id
             WHERE t.assigned_to = ? AND t.status != 'completed'
             ORDER BY t.deadline ASC, t.priority DESC
             LIMIT ? OFFSET ?"
        );

        if (!$stmt) {
            return [];
        }

        $stmt->bind_param('iii', $user_id, $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();

        $tasks = [];
        while ($row = $result->fetch_assoc()) {
            $tasks[] = $row;
        }

        return $tasks;
    }

    /**
     * Get tasks by creator
     * @param int $created_by
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getTasksByCreator($created_by, $limit = 10, $offset = 0) {
        $stmt = $this->conn->prepare(
            "SELECT t.*, u.name as assigned_to_name, p.title as project_title
             FROM {$this->table} t
             LEFT JOIN users u ON t.assigned_to = u.id
             LEFT JOIN projects p ON t.project_id = p.id
             WHERE t.created_by = ?
             ORDER BY t.created_at DESC
             LIMIT ? OFFSET ?"
        );

        if (!$stmt) {
            return [];
        }

        $stmt->bind_param('iii', $created_by, $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();

        $tasks = [];
        while ($row = $result->fetch_assoc()) {
            $tasks[] = $row;
        }

        return $tasks;
    }

    /**
     * Count tasks
     * @param int $project_id
     * @param int $assigned_to
     * @param string $status
     * @return int
     */
    public function countTasks($project_id = 0, $assigned_to = 0, $status = '') {
        $query = "SELECT COUNT(*) as total FROM {$this->table} WHERE 1=1";

        if (!empty($project_id)) {
            $query .= " AND project_id = {$project_id}";
        }

        if (!empty($assigned_to)) {
            $query .= " AND assigned_to = {$assigned_to}";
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

    // =====================================================
    // UPDATE TASK
    // =====================================================

    /**
     * Update task
     * @param int $task_id
     * @param array $data
     * @return array
     */
    public function updateTask($task_id, $data) {
        try {
            $updates = [];
            $params = [];
            $types = '';

            if (isset($data['title'])) {
                $updates[] = "title = ?";
                $params[] = $data['title'];
                $types .= 's';
            }

            if (isset($data['description'])) {
                $updates[] = "description = ?";
                $params[] = $data['description'];
                $types .= 's';
            }

            if (isset($data['status'])) {
                $updates[] = "status = ?";
                $params[] = $data['status'];
                $types .= 's';
            }

            if (isset($data['priority'])) {
                $updates[] = "priority = ?";
                $params[] = $data['priority'];
                $types .= 's';
            }

            if (isset($data['assigned_to'])) {
                $updates[] = "assigned_to = ?";
                $params[] = $data['assigned_to'] ?? null;
                $types .= 'i';
            }

            if (isset($data['deadline'])) {
                $updates[] = "deadline = ?";
                $params[] = $data['deadline'];
                $types .= 's';
            }

            if (isset($data['estimated_hours'])) {
                $updates[] = "estimated_hours = ?";
                $params[] = $data['estimated_hours'];
                $types .= 'i';
            }

            if (isset($data['actual_hours'])) {
                $updates[] = "actual_hours = ?";
                $params[] = $data['actual_hours'];
                $types .= 'i';
            }

            if (isset($data['progress_percentage'])) {
                $updates[] = "progress_percentage = ?";
                $params[] = $data['progress_percentage'];
                $types .= 'i';
            }

            if (empty($updates)) {
                return [
                    'success' => false,
                    'message' => 'Tidak ada data untuk diupdate!'
                ];
            }

            $updates[] = "updated_at = NOW()";
            $params[] = $task_id;
            $types .= 'i';

            $query = "UPDATE {$this->table} SET " . implode(", ", $updates) . " WHERE id = ?";

            $stmt = $this->conn->prepare($query);
            $stmt->bind_param($types, ...$params);

            if (!$stmt->execute()) {
                throw new Exception("Gagal update task: " . $stmt->error);
            }

            return [
                'success' => true,
                'message' => 'Task berhasil diupdate!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Assign task to user
     * @param int $task_id
     * @param int $user_id
     * @return array
     */
    public function assignTask($task_id, $user_id) {
        try {
            $stmt = $this->conn->prepare(
                "UPDATE {$this->table} SET assigned_to = ?, updated_at = NOW() WHERE id = ?"
            );

            if (!$stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $stmt->bind_param('ii', $user_id, $task_id);

            if (!$stmt->execute()) {
                throw new Exception("Gagal assign task: " . $stmt->error);
            }

            return [
                'success' => true,
                'message' => 'Task berhasil di-assign!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Update task status
     * @param int $task_id
     * @param string $status
     * @return array
     */
    public function updateTaskStatus($task_id, $status) {
        try {
            $stmt = $this->conn->prepare(
                "UPDATE {$this->table} SET status = ?, updated_at = NOW() WHERE id = ?"
            );

            if (!$stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $stmt->bind_param('si', $status, $task_id);

            if (!$stmt->execute()) {
                throw new Exception("Gagal update status: " . $stmt->error);
            }

            return [
                'success' => true,
                'message' => 'Status task berhasil diupdate!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Delete task
     * @param int $task_id
     * @return array
     */
    public function deleteTask($task_id) {
        try {
            $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = ?");

            if (!$stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $stmt->bind_param('i', $task_id);

            if (!$stmt->execute()) {
                throw new Exception("Gagal menghapus task: " . $stmt->error);
            }

            return [
                'success' => true,
                'message' => 'Task berhasil dihapus!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    // =====================================================
    // TASK ATTACHMENTS
    // =====================================================

    /**
     * Add attachment to task
     * @param int $task_id
     * @param string $file_name
     * @param string $file_path
     * @param int $file_size
     * @param int $uploaded_by
     * @return array
     */
    public function addAttachment($task_id, $file_name, $file_path, $file_size, $uploaded_by) {
        try {
            $stmt = $this->conn->prepare(
                "INSERT INTO {$this->attachments_table} (task_id, file_name, file_path, file_size, uploaded_by)
                 VALUES (?, ?, ?, ?, ?)"
            );

            if (!$stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $stmt->bind_param('issii', $task_id, $file_name, $file_path, $file_size, $uploaded_by);

            if (!$stmt->execute()) {
                throw new Exception("Gagal upload attachment: " . $stmt->error);
            }

            return [
                'success' => true,
                'attachment_id' => $this->conn->insert_id,
                'message' => 'Attachment berhasil diupload!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Get task attachments
     * @param int $task_id
     * @return array
     */
    public function getTaskAttachments($task_id) {
        $stmt = $this->conn->prepare(
            "SELECT ta.*, u.name as uploaded_by_name
             FROM {$this->attachments_table} ta
             LEFT JOIN users u ON ta.uploaded_by = u.id
             WHERE ta.task_id = ?
             ORDER BY ta.uploaded_at DESC"
        );

        if (!$stmt) {
            return [];
        }

        $stmt->bind_param('i', $task_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $attachments = [];
        while ($row = $result->fetch_assoc()) {
            $attachments[] = $row;
        }

        return $attachments;
    }

    /**
     * Delete attachment
     * @param int $attachment_id
     * @return array
     */
    public function deleteAttachment($attachment_id) {
        try {
            $stmt = $this->conn->prepare("DELETE FROM {$this->attachments_table} WHERE id = ?");

            if (!$stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $stmt->bind_param('i', $attachment_id);

            if (!$stmt->execute()) {
                throw new Exception("Gagal menghapus attachment: " . $stmt->error);
            }

            return [
                'success' => true,
                'message' => 'Attachment berhasil dihapus!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    // =====================================================
    // TASK STATISTICS
    // =====================================================

    /**
     * Get task statistics
     * @return array
     */
    public function getTaskStats() {
        $stats = [
            'total_tasks' => 0,
            'todo_tasks' => 0,
            'in_progress_tasks' => 0,
            'completed_tasks' => 0,
            'overdue_tasks' => 0
        ];

        // Total tasks
        $result = $this->conn->query("SELECT COUNT(*) as total FROM {$this->table}");
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['total_tasks'] = $row['total'];
        }

        // Todo tasks
        $result = $this->conn->query("SELECT COUNT(*) as total FROM {$this->table} WHERE status = 'todo'");
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['todo_tasks'] = $row['total'];
        }

        // In progress
        $result = $this->conn->query("SELECT COUNT(*) as total FROM {$this->table} WHERE status = 'in_progress'");
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['in_progress_tasks'] = $row['total'];
        }

        // Completed
        $result = $this->conn->query("SELECT COUNT(*) as total FROM {$this->table} WHERE status = 'completed'");
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['completed_tasks'] = $row['total'];
        }

        // Overdue tasks
        $result = $this->conn->query(
            "SELECT COUNT(*) as total FROM {$this->table} 
             WHERE deadline < NOW() AND status != 'completed' AND status != 'cancelled'"
        );
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['overdue_tasks'] = $row['total'];
        }

        return $stats;
    }

    /**
     * Get user task statistics
     * @param int $user_id
     * @return array
     */
    public function getUserTaskStats($user_id) {
        $stats = [
            'assigned_tasks' => 0,
            'in_progress_tasks' => 0,
            'completed_tasks' => 0,
            'overdue_tasks' => 0
        ];

        // Assigned tasks
        $result = $this->conn->query(
            "SELECT COUNT(*) as total FROM {$this->table} WHERE assigned_to = " . $user_id
        );
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['assigned_tasks'] = $row['total'];
        }

        // In progress
        $result = $this->conn->query(
            "SELECT COUNT(*) as total FROM {$this->table} 
             WHERE assigned_to = " . $user_id . " AND status = 'in_progress'"
        );
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['in_progress_tasks'] = $row['total'];
        }

        // Completed
        $result = $this->conn->query(
            "SELECT COUNT(*) as total FROM {$this->table} 
             WHERE assigned_to = " . $user_id . " AND status = 'completed'"
        );
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['completed_tasks'] = $row['total'];
        }

        // Overdue
        $result = $this->conn->query(
            "SELECT COUNT(*) as total FROM {$this->table} 
             WHERE assigned_to = " . $user_id . " AND deadline < NOW() 
             AND status != 'completed' AND status != 'cancelled'"
        );
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['overdue_tasks'] = $row['total'];
        }

        return $stats;
    }
}

?>