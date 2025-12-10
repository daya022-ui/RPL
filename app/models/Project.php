<?php
/**
 * SkillSync - Project Model
 * Model untuk mengelola data proyek
 */

class Project {
    private $conn;
    private $table = 'projects';

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // =====================================================
    // CREATE PROJECT
    // =====================================================

    /**
     * Create proyek baru
     * @param array $data
     * @return array
     */
    public function createProject($data) {
        try {
            $stmt = $this->conn->prepare(
                "INSERT INTO {$this->table} 
                (team_id, title, description, subject, course_code, start_date, end_date, status, priority, category)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );

            if (!$stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $status = PROJECT_PLANNING;
            $priority = $data['priority'] ?? PRIORITY_MEDIUM;

            $stmt->bind_param(
                'isssssiss',
                $data['team_id'],
                $data['title'],
                $data['description'] ?? '',
                $data['subject'] ?? '',
                $data['course_code'] ?? '',
                $data['start_date'] ?? null,
                $data['end_date'] ?? null,
                $status,
                $priority,
                $data['category'] ?? ''
            );

            if (!$stmt->execute()) {
                throw new Exception("Gagal membuat proyek: " . $stmt->error);
            }

            return [
                'success' => true,
                'project_id' => $this->conn->insert_id,
                'message' => 'Proyek berhasil dibuat!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    // =====================================================
    // GET PROJECT DATA
    // =====================================================

    /**
     * Get project by ID
     * @param int $id
     * @return array|null
     */
    public function getProjectById($id) {
        $stmt = $this->conn->prepare(
            "SELECT p.*, t.team_name, t.team_leader_id,
                    (SELECT COUNT(*) FROM tasks WHERE project_id = p.id) as total_tasks,
                    (SELECT COUNT(*) FROM tasks WHERE project_id = p.id AND status = 'completed') as completed_tasks
             FROM {$this->table} p
             LEFT JOIN teams t ON p.team_id = t.id
             WHERE p.id = ?"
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
     * Get all projects dengan filter
     * @param string $status
     * @param int $team_id
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getAllProjects($status = '', $team_id = 0, $limit = 10, $offset = 0) {
        $query = "SELECT p.*, t.team_name,
                  (SELECT COUNT(*) FROM tasks WHERE project_id = p.id) as total_tasks,
                  (SELECT COUNT(*) FROM tasks WHERE project_id = p.id AND status = 'completed') as completed_tasks
                  FROM {$this->table} p
                  LEFT JOIN teams t ON p.team_id = t.id
                  WHERE 1=1";

        if (!empty($status)) {
            $query .= " AND p.status = '" . $this->conn->real_escape_string($status) . "'";
        }

        if (!empty($team_id)) {
            $query .= " AND p.team_id = {$team_id}";
        }

        $query .= " ORDER BY p.created_at DESC LIMIT {$limit} OFFSET {$offset}";

        $result = $this->conn->query($query);

        if (!$result) {
            return [];
        }

        $projects = [];
        while ($row = $result->fetch_assoc()) {
            $projects[] = $row;
        }

        return $projects;
    }

    /**
     * Get projects by team
     * @param int $team_id
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getProjectsByTeam($team_id, $limit = 10, $offset = 0) {
        $stmt = $this->conn->prepare(
            "SELECT p.*,
                    (SELECT COUNT(*) FROM tasks WHERE project_id = p.id) as total_tasks,
                    (SELECT COUNT(*) FROM tasks WHERE project_id = p.id AND status = 'completed') as completed_tasks
             FROM {$this->table} p
             WHERE p.team_id = ?
             ORDER BY p.created_at DESC
             LIMIT ? OFFSET ?"
        );

        if (!$stmt) {
            return [];
        }

        $stmt->bind_param('iii', $team_id, $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();

        $projects = [];
        while ($row = $result->fetch_assoc()) {
            $projects[] = $row;
        }

        return $projects;
    }

    /**
     * Count projects
     * @param string $status
     * @param int $team_id
     * @return int
     */
    public function countProjects($status = '', $team_id = 0) {
        $query = "SELECT COUNT(*) as total FROM {$this->table} WHERE 1=1";

        if (!empty($status)) {
            $query .= " AND status = '" . $this->conn->real_escape_string($status) . "'";
        }

        if (!empty($team_id)) {
            $query .= " AND team_id = {$team_id}";
        }

        $result = $this->conn->query($query);

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['total'];
        }

        return 0;
    }

    // =====================================================
    // UPDATE PROJECT
    // =====================================================

    /**
     * Update project
     * @param int $project_id
     * @param array $data
     * @return array
     */
    public function updateProject($project_id, $data) {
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

            if (isset($data['progress_percentage'])) {
                $updates[] = "progress_percentage = ?";
                $params[] = $data['progress_percentage'];
                $types .= 'i';
            }

            if (isset($data['priority'])) {
                $updates[] = "priority = ?";
                $params[] = $data['priority'];
                $types .= 's';
            }

            if (isset($data['start_date'])) {
                $updates[] = "start_date = ?";
                $params[] = $data['start_date'];
                $types .= 's';
            }

            if (isset($data['end_date'])) {
                $updates[] = "end_date = ?";
                $params[] = $data['end_date'];
                $types .= 's';
            }

            if (empty($updates)) {
                return [
                    'success' => false,
                    'message' => 'Tidak ada data untuk diupdate!'
                ];
            }

            $updates[] = "updated_at = NOW()";
            $params[] = $project_id;
            $types .= 'i';

            $query = "UPDATE {$this->table} SET " . implode(", ", $updates) . " WHERE id = ?";

            $stmt = $this->conn->prepare($query);
            $stmt->bind_param($types, ...$params);

            if (!$stmt->execute()) {
                throw new Exception("Gagal update proyek: " . $stmt->error);
            }

            return [
                'success' => true,
                'message' => 'Proyek berhasil diupdate!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Update project progress
     * @param int $project_id
     * @return array
     */
    public function updateProjectProgress($project_id) {
        try {
            // Get total tasks and completed tasks
            $stmt = $this->conn->prepare(
                "SELECT COUNT(*) as total, 
                        SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed
                 FROM tasks WHERE project_id = ?"
            );

            $stmt->bind_param('i', $project_id);
            $stmt->execute();
            $result = $stmt->get_result();

            $data = $result->fetch_assoc();
            $total = $data['total'] ?? 0;
            $completed = $data['completed'] ?? 0;

            $progress = $total > 0 ? intval(($completed / $total) * 100) : 0;

            // Update project progress
            $update_stmt = $this->conn->prepare(
                "UPDATE {$this->table} SET progress_percentage = ? WHERE id = ?"
            );

            $update_stmt->bind_param('ii', $progress, $project_id);

            if (!$update_stmt->execute()) {
                throw new Exception("Gagal update progress: " . $update_stmt->error);
            }

            return [
                'success' => true,
                'progress' => $progress,
                'message' => 'Progress berhasil diupdate!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Delete project
     * @param int $project_id
     * @return array
     */
    public function deleteProject($project_id) {
        try {
            $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = ?");

            if (!$stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $stmt->bind_param('i', $project_id);

            if (!$stmt->execute()) {
                throw new Exception("Gagal menghapus proyek: " . $stmt->error);
            }

            return [
                'success' => true,
                'message' => 'Proyek berhasil dihapus!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    // =====================================================
    // PROJECT STATISTICS
    // =====================================================

    /**
     * Get project statistics
     * @return array
     */
    public function getProjectStats() {
        $stats = [
            'total_projects' => 0,
            'in_progress_projects' => 0,
            'completed_projects' => 0,
            'total_tasks' => 0
        ];

        // Total projects
        $result = $this->conn->query("SELECT COUNT(*) as total FROM {$this->table}");
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['total_projects'] = $row['total'];
        }

        // In progress
        $result = $this->conn->query("SELECT COUNT(*) as total FROM {$this->table} WHERE status = 'in_progress'");
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['in_progress_projects'] = $row['total'];
        }

        // Completed
        $result = $this->conn->query("SELECT COUNT(*) as total FROM {$this->table} WHERE status = 'completed'");
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['completed_projects'] = $row['total'];
        }

        // Total tasks
        $result = $this->conn->query("SELECT COUNT(*) as total FROM tasks");
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['total_tasks'] = $row['total'];
        }

        return $stats;
    }
}

?>