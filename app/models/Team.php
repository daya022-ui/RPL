<?php
/**
 * SkillSync - Team Model
 * Model untuk mengelola data tim proyek
 */

class Team {
    private $conn;
    private $table = 'teams';
    private $members_table = 'team_members';
    private $recommendations_table = 'team_recommendations';

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // =====================================================
    // CREATE TEAM
    // =====================================================

    /**
     * Create tim baru
     * @param array $data
     * @return array
     */
    public function createTeam($data) {
        try {
            $this->conn->begin_transaction();

            // Insert team
            $stmt = $this->conn->prepare(
                "INSERT INTO {$this->table} (team_name, team_leader_id, description, max_members, status)
                 VALUES (?, ?, ?, ?, ?)"
            );

            if (!$stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $status = TEAM_FORMING;
            $max_members = $data['max_members'] ?? 5;

            $stmt->bind_param(
                'sisis',
                $data['team_name'],
                $data['team_leader_id'],
                $data['description'] ?? '',
                $max_members,
                $status
            );

            if (!$stmt->execute()) {
                throw new Exception("Gagal membuat tim: " . $stmt->error);
            }

            $team_id = $this->conn->insert_id;

            // Add team leader sebagai member
            $member_stmt = $this->conn->prepare(
                "INSERT INTO {$this->members_table} (team_id, user_id, role, status)
                 VALUES (?, ?, ?, ?)"
            );

            if (!$member_stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $role = 'Team Leader';
            $member_status = 'active';

            $member_stmt->bind_param(
                'iiss',
                $team_id,
                $data['team_leader_id'],
                $role,
                $member_status
            );

            if (!$member_stmt->execute()) {
                throw new Exception("Gagal menambah team leader: " . $member_stmt->error);
            }

            // Update current_members
            $update_stmt = $this->conn->prepare(
                "UPDATE {$this->table} SET current_members = 1 WHERE id = ?"
            );
            $update_stmt->bind_param('i', $team_id);
            $update_stmt->execute();

            $this->conn->commit();

            return [
                'success' => true,
                'team_id' => $team_id,
                'message' => 'Tim berhasil dibuat!'
            ];

        } catch (Exception $e) {
            $this->conn->rollback();
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    // =====================================================
    // GET TEAM DATA
    // =====================================================

    /**
     * Get team by ID dengan members
     * @param int $id
     * @return array|null
     */
    public function getTeamById($id) {
        $stmt = $this->conn->prepare(
            "SELECT t.*, u.name as leader_name, u.email as leader_email
             FROM {$this->table} t
             LEFT JOIN users u ON t.team_leader_id = u.id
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

        $team = $result->fetch_assoc();

        // Get team members
        $team['members'] = $this->getTeamMembers($id);

        return $team;
    }

    /**
     * Get all teams dengan filter
     * @param string $status
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getAllTeams($status = '', $limit = 10, $offset = 0) {
        $query = "SELECT t.*, u.name as leader_name, COUNT(tm.id) as member_count
                  FROM {$this->table} t
                  LEFT JOIN users u ON t.team_leader_id = u.id
                  LEFT JOIN {$this->members_table} tm ON t.id = tm.team_id
                  WHERE 1=1";

        if (!empty($status)) {
            $query .= " AND t.status = '" . $this->conn->real_escape_string($status) . "'";
        }

        $query .= " GROUP BY t.id
                   ORDER BY t.created_at DESC
                   LIMIT {$limit} OFFSET {$offset}";

        $result = $this->conn->query($query);

        if (!$result) {
            return [];
        }

        $teams = [];
        while ($row = $result->fetch_assoc()) {
            $teams[] = $row;
        }

        return $teams;
    }

    /**
     * Get teams by user ID
     * @param int $user_id
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getTeamsByUser($user_id, $limit = 10, $offset = 0) {
        $stmt = $this->conn->prepare(
            "SELECT DISTINCT t.*, u.name as leader_name
             FROM {$this->table} t
             LEFT JOIN users u ON t.team_leader_id = u.id
             LEFT JOIN {$this->members_table} tm ON t.id = tm.team_id
             WHERE t.team_leader_id = ? OR tm.user_id = ?
             ORDER BY t.created_at DESC
             LIMIT ? OFFSET ?"
        );

        if (!$stmt) {
            return [];
        }

        $stmt->bind_param('iiii', $user_id, $user_id, $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();

        $teams = [];
        while ($row = $result->fetch_assoc()) {
            $teams[] = $row;
        }

        return $teams;
    }

    /**
     * Count teams
     * @param string $status
     * @return int
     */
    public function countTeams($status = '') {
        $query = "SELECT COUNT(*) as total FROM {$this->table} WHERE 1=1";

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
    // TEAM MEMBERS
    // =====================================================

    /**
     * Get team members
     * @param int $team_id
     * @return array
     */
    public function getTeamMembers($team_id) {
        $stmt = $this->conn->prepare(
            "SELECT tm.*, u.name, u.email, u.faculty, up.profile_photo, up.gpa
             FROM {$this->members_table} tm
             LEFT JOIN users u ON tm.user_id = u.id
             LEFT JOIN user_profiles up ON u.id = up.user_id
             WHERE tm.team_id = ? AND tm.status = 'active'
             ORDER BY tm.joined_at ASC"
        );

        if (!$stmt) {
            return [];
        }

        $stmt->bind_param('i', $team_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $members = [];
        while ($row = $result->fetch_assoc()) {
            $members[] = $row;
        }

        return $members;
    }

    /**
     * Add member to team
     * @param int $team_id
     * @param int $user_id
     * @param string $role
     * @return array
     */
    public function addTeamMember($team_id, $user_id, $role = 'Member') {
        try {
            // Check if team is full
            $team = $this->getTeamById($team_id);
            if (!$team) {
                return [
                    'success' => false,
                    'message' => 'Tim tidak ditemukan!'
                ];
            }

            if ($team['current_members'] >= $team['max_members']) {
                return [
                    'success' => false,
                    'message' => 'Tim sudah penuh!'
                ];
            }

            // Check if user is already in team
            $check_stmt = $this->conn->prepare(
                "SELECT id FROM {$this->members_table} WHERE team_id = ? AND user_id = ?"
            );
            $check_stmt->bind_param('ii', $team_id, $user_id);
            $check_stmt->execute();

            if ($check_stmt->get_result()->num_rows > 0) {
                return [
                    'success' => false,
                    'message' => 'User sudah menjadi anggota tim!'
                ];
            }

            // Add member
            $stmt = $this->conn->prepare(
                "INSERT INTO {$this->members_table} (team_id, user_id, role, status)
                 VALUES (?, ?, ?, ?)"
            );

            if (!$stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $status = 'active';
            $stmt->bind_param('iiss', $team_id, $user_id, $role, $status);

            if (!$stmt->execute()) {
                throw new Exception("Gagal menambah member: " . $stmt->error);
            }

            // Update current_members
            $update_stmt = $this->conn->prepare(
                "UPDATE {$this->table} SET current_members = current_members + 1 WHERE id = ?"
            );
            $update_stmt->bind_param('i', $team_id);
            $update_stmt->execute();

            return [
                'success' => true,
                'message' => 'Member berhasil ditambahkan!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Remove member from team
     * @param int $team_id
     * @param int $user_id
     * @return array
     */
    public function removeTeamMember($team_id, $user_id) {
        try {
            $stmt = $this->conn->prepare(
                "UPDATE {$this->members_table} SET status = 'left' WHERE team_id = ? AND user_id = ?"
            );

            if (!$stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $stmt->bind_param('ii', $team_id, $user_id);

            if (!$stmt->execute()) {
                throw new Exception("Gagal menghapus member: " . $stmt->error);
            }

            // Update current_members
            $update_stmt = $this->conn->prepare(
                "UPDATE {$this->table} SET current_members = current_members - 1 WHERE id = ?"
            );
            $update_stmt->bind_param('i', $team_id);
            $update_stmt->execute();

            return [
                'success' => true,
                'message' => 'Member berhasil dihapus dari tim!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Update team member role
     * @param int $member_id
     * @param string $role
     * @return array
     */
    public function updateMemberRole($member_id, $role) {
        try {
            $stmt = $this->conn->prepare(
                "UPDATE {$this->members_table} SET role = ? WHERE id = ?"
            );

            if (!$stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $stmt->bind_param('si', $role, $member_id);

            if (!$stmt->execute()) {
                throw new Exception("Gagal update role: " . $stmt->error);
            }

            return [
                'success' => true,
                'message' => 'Role berhasil diupdate!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    // =====================================================
    // UPDATE TEAM
    // =====================================================

    /**
     * Update team
     * @param int $team_id
     * @param array $data
     * @return array
     */
    public function updateTeam($team_id, $data) {
        try {
            $updates = [];
            $params = [];
            $types = '';

            if (isset($data['team_name'])) {
                $updates[] = "team_name = ?";
                $params[] = $data['team_name'];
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

            if (isset($data['max_members'])) {
                $updates[] = "max_members = ?";
                $params[] = $data['max_members'];
                $types .= 'i';
            }

            if (empty($updates)) {
                return [
                    'success' => false,
                    'message' => 'Tidak ada data untuk diupdate!'
                ];
            }

            $updates[] = "updated_at = NOW()";
            $params[] = $team_id;
            $types .= 'i';

            $query = "UPDATE {$this->table} SET " . implode(", ", $updates) . " WHERE id = ?";

            $stmt = $this->conn->prepare($query);
            $stmt->bind_param($types, ...$params);

            if (!$stmt->execute()) {
                throw new Exception("Gagal update tim: " . $stmt->error);
            }

            return [
                'success' => true,
                'message' => 'Tim berhasil diupdate!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Delete team
     * @param int $team_id
     * @return array
     */
    public function deleteTeam($team_id) {
        try {
            $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = ?");

            if (!$stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $stmt->bind_param('i', $team_id);

            if (!$stmt->execute()) {
                throw new Exception("Gagal menghapus tim: " . $stmt->error);
            }

            return [
                'success' => true,
                'message' => 'Tim berhasil dihapus!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    // =====================================================
    // TEAM STATISTICS
    // =====================================================

    /**
     * Get team statistics
     * @return array
     */
    public function getTeamStats() {
        $stats = [
            'total_teams' => 0,
            'active_teams' => 0,
            'completed_teams' => 0,
            'total_members' => 0
        ];

        // Total teams
        $result = $this->conn->query("SELECT COUNT(*) as total FROM {$this->table}");
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['total_teams'] = $row['total'];
        }

        // Active teams
        $result = $this->conn->query("SELECT COUNT(*) as total FROM {$this->table} WHERE status = 'active'");
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['active_teams'] = $row['total'];
        }

        // Completed teams
        $result = $this->conn->query("SELECT COUNT(*) as total FROM {$this->table} WHERE status = 'completed'");
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['completed_teams'] = $row['total'];
        }

        // Total members
        $result = $this->conn->query("SELECT COUNT(*) as total FROM {$this->members_table}");
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['total_members'] = $row['total'];
        }

        return $stats;
    }
}

?>