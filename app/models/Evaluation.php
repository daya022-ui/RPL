<?php
/**
 * SkillSync - Evaluation Model
 * Model untuk mengelola evaluasi tim, anggota, dan proyek
 */

class Evaluation {
    private $conn;
    private $evaluations_table = 'evaluations';
    private $evaluation_scores_table = 'evaluation_scores';
    private $peer_review_table = 'peer_reviews';

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // =====================================================
    // CREATE EVALUATION
    // =====================================================

    /**
     * Create evaluasi baru
     * @param array $data
     * @return array
     */
    public function createEvaluation($data) {
        try {
            $this->conn->begin_transaction();

            $stmt = $this->conn->prepare(
                "INSERT INTO {$this->evaluations_table} 
                (project_id, team_id, evaluator_id, evaluation_type, title, description, status)
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            if (!$stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $status = EVALUATION_DRAFT;

            $stmt->bind_param(
                'iiissss',
                $data['project_id'],
                $data['team_id'],
                $data['evaluator_id'],
                $data['evaluation_type'],
                $data['title'] ?? '',
                $data['description'] ?? '',
                $status
            );

            if (!$stmt->execute()) {
                throw new Exception("Gagal membuat evaluasi: " . $stmt->error);
            }

            $evaluation_id = $this->conn->insert_id;

            // Add evaluation scores jika ada
            if (!empty($data['criteria']) && is_array($data['criteria'])) {
                foreach ($data['criteria'] as $criterion) {
                    $this->addEvaluationCriteria(
                        $evaluation_id,
                        $criterion['criteria_name'],
                        $criterion['max_score'] ?? 10,
                        $criterion['weight'] ?? 1
                    );
                }
            }

            $this->conn->commit();

            return [
                'success' => true,
                'evaluation_id' => $evaluation_id,
                'message' => 'Evaluasi berhasil dibuat!'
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
     * Add evaluation criteria
     * @param int $evaluation_id
     * @param string $criteria_name
     * @param int $max_score
     * @param int $weight
     * @return array
     */
    private function addEvaluationCriteria($evaluation_id, $criteria_name, $max_score = 10, $weight = 1) {
        try {
            $stmt = $this->conn->prepare(
                "INSERT INTO {$this->evaluation_scores_table} 
                (evaluation_id, criteria_name, max_score, weight)
                VALUES (?, ?, ?, ?)"
            );

            if (!$stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $stmt->bind_param('isii', $evaluation_id, $criteria_name, $max_score, $weight);

            if (!$stmt->execute()) {
                throw new Exception("Gagal menambah kriteria: " . $stmt->error);
            }

            return [
                'success' => true,
                'message' => 'Kriteria berhasil ditambahkan!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    // =====================================================
    // GET EVALUATION DATA
    // =====================================================

    /**
     * Get evaluation by ID
     * @param int $id
     * @return array|null
     */
    public function getEvaluationById($id) {
        $stmt = $this->conn->prepare(
            "SELECT e.*, u.name as evaluator_name, p.title as project_title, t.team_name
             FROM {$this->evaluations_table} e
             LEFT JOIN users u ON e.evaluator_id = u.id
             LEFT JOIN projects p ON e.project_id = p.id
             LEFT JOIN teams t ON e.team_id = t.id
             WHERE e.id = ?"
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

        $evaluation = $result->fetch_assoc();

        // Get evaluation criteria/scores
        $evaluation['criteria'] = $this->getEvaluationCriteria($id);

        return $evaluation;
    }

    /**
     * Get all evaluations dengan filter
     * @param int $project_id
     * @param int $team_id
     * @param string $status
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getAllEvaluations($project_id = 0, $team_id = 0, $status = '', $limit = 10, $offset = 0) {
        $query = "SELECT e.*, u.name as evaluator_name, p.title as project_title,
                  (SELECT AVG(score) FROM peer_reviews WHERE evaluation_id = e.id) as average_score
                  FROM {$this->evaluations_table} e
                  LEFT JOIN users u ON e.evaluator_id = u.id
                  LEFT JOIN projects p ON e.project_id = p.id
                  WHERE 1=1";

        if (!empty($project_id)) {
            $query .= " AND e.project_id = {$project_id}";
        }

        if (!empty($team_id)) {
            $query .= " AND e.team_id = {$team_id}";
        }

        if (!empty($status)) {
            $query .= " AND e.status = '" . $this->conn->real_escape_string($status) . "'";
        }

        $query .= " ORDER BY e.created_at DESC LIMIT {$limit} OFFSET {$offset}";

        $result = $this->conn->query($query);

        if (!$result) {
            return [];
        }

        $evaluations = [];
        while ($row = $result->fetch_assoc()) {
            $evaluations[] = $row;
        }

        return $evaluations;
    }

    /**
     * Get evaluations by project
     * @param int $project_id
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getEvaluationsByProject($project_id, $limit = 10, $offset = 0) {
        $stmt = $this->conn->prepare(
            "SELECT e.*, u.name as evaluator_name,
                    (SELECT AVG(score) FROM {$this->peer_review_table} WHERE evaluation_id = e.id) as average_score
             FROM {$this->evaluations_table} e
             LEFT JOIN users u ON e.evaluator_id = u.id
             WHERE e.project_id = ?
             ORDER BY e.created_at DESC
             LIMIT ? OFFSET ?"
        );

        if (!$stmt) {
            return [];
        }

        $stmt->bind_param('iii', $project_id, $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();

        $evaluations = [];
        while ($row = $result->fetch_assoc()) {
            $evaluations[] = $row;
        }

        return $evaluations;
    }

    /**
     * Get evaluation criteria
     * @param int $evaluation_id
     * @return array
     */
    public function getEvaluationCriteria($evaluation_id) {
        $stmt = $this->conn->prepare(
            "SELECT es.* FROM {$this->evaluation_scores_table} es
             WHERE es.evaluation_id = ?
             ORDER BY es.created_at ASC"
        );

        if (!$stmt) {
            return [];
        }

        $stmt->bind_param('i', $evaluation_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $criteria = [];
        while ($row = $result->fetch_assoc()) {
            $criteria[] = $row;
        }

        return $criteria;
    }

    // =====================================================
    // PEER REVIEW
    // =====================================================

    /**
     * Submit peer review
     * @param array $data
     * @return array
     */
    public function submitPeerReview($data) {
        try {
            $stmt = $this->conn->prepare(
                "INSERT INTO {$this->peer_review_table} 
                (evaluation_id, reviewer_id, reviewee_id, score, feedback, status)
                VALUES (?, ?, ?, ?, ?, ?)"
            );

            if (!$stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $status = REVIEW_SUBMITTED;

            $stmt->bind_param(
                'iiiiss',
                $data['evaluation_id'],
                $data['reviewer_id'],
                $data['reviewee_id'],
                $data['score'],
                $data['feedback'] ?? '',
                $status
            );

            if (!$stmt->execute()) {
                throw new Exception("Gagal submit review: " . $stmt->error);
            }

            return [
                'success' => true,
                'review_id' => $this->conn->insert_id,
                'message' => 'Review berhasil disubmit!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Get peer reviews
     * @param int $evaluation_id
     * @param int $reviewee_id
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getPeerReviews($evaluation_id, $reviewee_id = 0, $limit = 10, $offset = 0) {
        $query = "SELECT pr.*, reviewer.name as reviewer_name, reviewer.email as reviewer_email,
                  reviewee.name as reviewee_name
                  FROM {$this->peer_review_table} pr
                  LEFT JOIN users reviewer ON pr.reviewer_id = reviewer.id
                  LEFT JOIN users reviewee ON pr.reviewee_id = reviewee.id
                  WHERE pr.evaluation_id = {$evaluation_id}";

        if (!empty($reviewee_id)) {
            $query .= " AND pr.reviewee_id = {$reviewee_id}";
        }

        $query .= " ORDER BY pr.created_at DESC LIMIT {$limit} OFFSET {$offset}";

        $result = $this->conn->query($query);

        if (!$result) {
            return [];
        }

        $reviews = [];
        while ($row = $result->fetch_assoc()) {
            $reviews[] = $row;
        }

        return $reviews;
    }

    /**
     * Get review by ID
     * @param int $review_id
     * @return array|null
     */
    public function getReviewById($review_id) {
        $stmt = $this->conn->prepare(
            "SELECT pr.*, reviewer.name as reviewer_name, reviewer.email as reviewer_email,
                    reviewee.name as reviewee_name, e.title as evaluation_title
             FROM {$this->peer_review_table} pr
             LEFT JOIN users reviewer ON pr.reviewer_id = reviewer.id
             LEFT JOIN users reviewee ON pr.reviewee_id = reviewee.id
             LEFT JOIN {$this->evaluations_table} e ON pr.evaluation_id = e.id
             WHERE pr.id = ?"
        );

        if (!$stmt) {
            return null;
        }

        $stmt->bind_param('i', $review_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            return null;
        }

        return $result->fetch_assoc();
    }

    /**
     * Count peer reviews
     * @param int $evaluation_id
     * @param int $reviewee_id
     * @return int
     */
    public function countPeerReviews($evaluation_id, $reviewee_id = 0) {
        $query = "SELECT COUNT(*) as total FROM {$this->peer_review_table} WHERE evaluation_id = {$evaluation_id}";

        if (!empty($reviewee_id)) {
            $query .= " AND reviewee_id = {$reviewee_id}";
        }

        $result = $this->conn->query($query);

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['total'];
        }

        return 0;
    }

    // =====================================================
    // UPDATE EVALUATION
    // =====================================================

    /**
     * Update evaluation
     * @param int $evaluation_id
     * @param array $data
     * @return array
     */
    public function updateEvaluation($evaluation_id, $data) {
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

            if (empty($updates)) {
                return [
                    'success' => false,
                    'message' => 'Tidak ada data untuk diupdate!'
                ];
            }

            $updates[] = "updated_at = NOW()";
            $params[] = $evaluation_id;
            $types .= 'i';

            $query = "UPDATE {$this->evaluations_table} SET " . implode(", ", $updates) . " WHERE id = ?";

            $stmt = $this->conn->prepare($query);
            $stmt->bind_param($types, ...$params);

            if (!$stmt->execute()) {
                throw new Exception("Gagal update evaluasi: " . $stmt->error);
            }

            return [
                'success' => true,
                'message' => 'Evaluasi berhasil diupdate!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Update peer review
     * @param int $review_id
     * @param array $data
     * @return array
     */
    public function updatePeerReview($review_id, $data) {
        try {
            $updates = [];
            $params = [];
            $types = '';

            if (isset($data['score'])) {
                $updates[] = "score = ?";
                $params[] = $data['score'];
                $types .= 'i';
            }

            if (isset($data['feedback'])) {
                $updates[] = "feedback = ?";
                $params[] = $data['feedback'];
                $types .= 's';
            }

            if (isset($data['status'])) {
                $updates[] = "status = ?";
                $params[] = $data['status'];
                $types .= 's';
            }

            if (empty($updates)) {
                return [
                    'success' => false,
                    'message' => 'Tidak ada data untuk diupdate!'
                ];
            }

            $updates[] = "updated_at = NOW()";
            $params[] = $review_id;
            $types .= 'i';

            $query = "UPDATE {$this->peer_review_table} SET " . implode(", ", $updates) . " WHERE id = ?";

            $stmt = $this->conn->prepare($query);
            $stmt->bind_param($types, ...$params);

            if (!$stmt->execute()) {
                throw new Exception("Gagal update review: " . $stmt->error);
            }

            return [
                'success' => true,
                'message' => 'Review berhasil diupdate!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    // =====================================================
    // DELETE EVALUATION
    // =====================================================

    /**
     * Delete evaluation
     * @param int $evaluation_id
     * @return array
     */
    public function deleteEvaluation($evaluation_id) {
        try {
            $this->conn->begin_transaction();

            // Delete peer reviews
            $delete_reviews = $this->conn->prepare(
                "DELETE FROM {$this->peer_review_table} WHERE evaluation_id = ?"
            );
            $delete_reviews->bind_param('i', $evaluation_id);
            $delete_reviews->execute();

            // Delete evaluation scores
            $delete_scores = $this->conn->prepare(
                "DELETE FROM {$this->evaluation_scores_table} WHERE evaluation_id = ?"
            );
            $delete_scores->bind_param('i', $evaluation_id);
            $delete_scores->execute();

            // Delete evaluation
            $stmt = $this->conn->prepare("DELETE FROM {$this->evaluations_table} WHERE id = ?");
            $stmt->bind_param('i', $evaluation_id);

            if (!$stmt->execute()) {
                throw new Exception("Gagal hapus evaluasi: " . $stmt->error);
            }

            $this->conn->commit();

            return [
                'success' => true,
                'message' => 'Evaluasi berhasil dihapus!'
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
     * Delete peer review
     * @param int $review_id
     * @return array
     */
    public function deletePeerReview($review_id) {
        try {
            $stmt = $this->conn->prepare("DELETE FROM {$this->peer_review_table} WHERE id = ?");

            if (!$stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $stmt->bind_param('i', $review_id);

            if (!$stmt->execute()) {
                throw new Exception("Gagal hapus review: " . $stmt->error);
            }

            return [
                'success' => true,
                'message' => 'Review berhasil dihapus!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    // =====================================================
    // EVALUATION STATISTICS
    // =====================================================

    /**
     * Get evaluation statistics
     * @return array
     */
    public function getEvaluationStats() {
        $stats = [
            'total_evaluations' => 0,
            'draft_evaluations' => 0,
            'active_evaluations' => 0,
            'completed_evaluations' => 0,
            'total_reviews' => 0
        ];

        // Total evaluations
        $result = $this->conn->query("SELECT COUNT(*) as total FROM {$this->evaluations_table}");
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['total_evaluations'] = $row['total'];
        }

        // Draft
        $result = $this->conn->query("SELECT COUNT(*) as total FROM {$this->evaluations_table} WHERE status = 'draft'");
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['draft_evaluations'] = $row['total'];
        }

        // Active
        $result = $this->conn->query("SELECT COUNT(*) as total FROM {$this->evaluations_table} WHERE status = 'active'");
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['active_evaluations'] = $row['total'];
        }

        // Completed
        $result = $this->conn->query("SELECT COUNT(*) as total FROM {$this->evaluations_table} WHERE status = 'completed'");
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['completed_evaluations'] = $row['total'];
        }

        // Total reviews
        $result = $this->conn->query("SELECT COUNT(*) as total FROM {$this->peer_review_table}");
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['total_reviews'] = $row['total'];
        }

        return $stats;
    }

    /**
     * Get user evaluation average
     * @param int $user_id
     * @return float
     */
    public function getUserEvaluationAverage($user_id) {
        $stmt = $this->conn->prepare(
            "SELECT AVG(score) as average FROM {$this->peer_review_table} WHERE reviewee_id = ?"
        );

        if (!$stmt) {
            return 0;
        }

        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return round($row['average'] ?? 0, 2);
        }

        return 0;
    }

    /**
     * Get team evaluation summary
     * @param int $team_id
     * @return array
     */
    public function getTeamEvaluationSummary($team_id) {
        $summary = [];

        // Get all team members
        $members = $this->conn->query(
            "SELECT user_id FROM team_members WHERE team_id = " . $team_id . " AND status = 'active'"
        );

        if ($members) {
            while ($member = $members->fetch_assoc()) {
                $user_id = $member['user_id'];
                $avg_score = $this->getUserEvaluationAverage($user_id);

                // Get user info
                $user_stmt = $this->conn->prepare("SELECT id, name, email FROM users WHERE id = ?");
                $user_stmt->bind_param('i', $user_id);
                $user_stmt->execute();
                $user_result = $user_stmt->get_result();

                if ($user_result && $user_result->num_rows > 0) {
                    $user = $user_result->fetch_assoc();
                    $summary[] = [
                        'user_id' => $user_id,
                        'user_name' => $user['name'],
                        'user_email' => $user['email'],
                        'average_score' => $avg_score
                    ];
                }
            }
        }

        return $summary;
    }
}

?>