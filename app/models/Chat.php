<?php
/**
 * SkillSync - Chat Model
 * Model untuk mengelola chat dan komunikasi tim
 */

class Chat {
    private $conn;
    private $messages_table = 'chat_messages';
    private $read_status_table = 'chat_read_status';

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // =====================================================
    // SEND MESSAGE
    // =====================================================

    /**
     * Send message ke tim
     * @param int $team_id
     * @param int $sender_id
     * @param string $message
     * @param string $message_type
     * @param string $file_path
     * @return array
     */
    public function sendMessage($team_id, $sender_id, $message, $message_type = 'text', $file_path = null) {
        try {
            $this->conn->begin_transaction();

            $stmt = $this->conn->prepare(
                "INSERT INTO {$this->messages_table} (team_id, sender_id, message, message_type, file_path)
                 VALUES (?, ?, ?, ?, ?)"
            );

            if (!$stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $stmt->bind_param('iisss', $team_id, $sender_id, $message, $message_type, $file_path);

            if (!$stmt->execute()) {
                throw new Exception("Gagal mengirim pesan: " . $stmt->error);
            }

            $message_id = $this->conn->insert_id;

            // Add read status untuk semua team members kecuali sender
            $this->initializeReadStatus($team_id, $message_id, $sender_id);

            $this->conn->commit();

            return [
                'success' => true,
                'message_id' => $message_id,
                'message' => 'Pesan berhasil dikirim!'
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
     * Initialize read status untuk message
     * @param int $team_id
     * @param int $message_id
     * @param int $sender_id
     * @return void
     */
    private function initializeReadStatus($team_id, $message_id, $sender_id) {
        try {
            // Get all team members
            $stmt = $this->conn->prepare(
                "SELECT user_id FROM team_members WHERE team_id = ? AND user_id != ? AND status = 'active'"
            );

            if (!$stmt) {
                return;
            }

            $stmt->bind_param('ii', $team_id, $sender_id);
            $stmt->execute();
            $result = $stmt->get_result();

            // Insert read status for each member
            while ($row = $result->fetch_assoc()) {
                $read_stmt = $this->conn->prepare(
                    "INSERT INTO {$this->read_status_table} (message_id, user_id) VALUES (?, ?)"
                );

                if ($read_stmt) {
                    $read_stmt->bind_param('ii', $message_id, $row['user_id']);
                    $read_stmt->execute();
                }
            }

        } catch (Exception $e) {
            // Log error but don't break transaction
            error_log("Error initializing read status: " . $e->getMessage());
        }
    }

    // =====================================================
    // GET MESSAGES
    // =====================================================

    /**
     * Get messages dari team
     * @param int $team_id
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getTeamMessages($team_id, $limit = 50, $offset = 0) {
        $stmt = $this->conn->prepare(
            "SELECT cm.*, u.name as sender_name, u.email as sender_email, 
                    up.profile_photo, 
                    (SELECT COUNT(*) FROM {$this->read_status_table} 
                     WHERE message_id = cm.id AND read_at IS NOT NULL) as read_count
             FROM {$this->messages_table} cm
             LEFT JOIN users u ON cm.sender_id = u.id
             LEFT JOIN user_profiles up ON u.id = up.user_id
             WHERE cm.team_id = ?
             ORDER BY cm.created_at DESC
             LIMIT ? OFFSET ?"
        );

        if (!$stmt) {
            return [];
        }

        $stmt->bind_param('iii', $team_id, $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();

        $messages = [];
        while ($row = $result->fetch_assoc()) {
            $messages[] = $row;
        }

        // Reverse untuk urutan ascending
        return array_reverse($messages);
    }

    /**
     * Get recent messages
     * @param int $team_id
     * @param int $limit
     * @return array
     */
    public function getRecentMessages($team_id, $limit = 20) {
        $stmt = $this->conn->prepare(
            "SELECT cm.*, u.name as sender_name, up.profile_photo
             FROM {$this->messages_table} cm
             LEFT JOIN users u ON cm.sender_id = u.id
             LEFT JOIN user_profiles up ON u.id = up.user_id
             WHERE cm.team_id = ?
             ORDER BY cm.created_at DESC
             LIMIT ?"
        );

        if (!$stmt) {
            return [];
        }

        $stmt->bind_param('ii', $team_id, $limit);
        $stmt->execute();
        $result = $stmt->get_result();

        $messages = [];
        while ($row = $result->fetch_assoc()) {
            $messages[] = $row;
        }

        return array_reverse($messages);
    }

    /**
     * Get single message
     * @param int $message_id
     * @return array|null
     */
    public function getMessage($message_id) {
        $stmt = $this->conn->prepare(
            "SELECT cm.*, u.name as sender_name, u.email as sender_email, up.profile_photo
             FROM {$this->messages_table} cm
             LEFT JOIN users u ON cm.sender_id = u.id
             LEFT JOIN user_profiles up ON u.id = up.user_id
             WHERE cm.id = ?"
        );

        if (!$stmt) {
            return null;
        }

        $stmt->bind_param('i', $message_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            return null;
        }

        return $result->fetch_assoc();
    }

    /**
     * Get messages by date range
     * @param int $team_id
     * @param string $start_date
     * @param string $end_date
     * @return array
     */
    public function getMessagesByDateRange($team_id, $start_date, $end_date) {
        $stmt = $this->conn->prepare(
            "SELECT cm.*, u.name as sender_name, up.profile_photo
             FROM {$this->messages_table} cm
             LEFT JOIN users u ON cm.sender_id = u.id
             LEFT JOIN user_profiles up ON u.id = up.user_id
             WHERE cm.team_id = ? AND DATE(cm.created_at) BETWEEN ? AND ?
             ORDER BY cm.created_at ASC"
        );

        if (!$stmt) {
            return [];
        }

        $stmt->bind_param('iss', $team_id, $start_date, $end_date);
        $stmt->execute();
        $result = $stmt->get_result();

        $messages = [];
        while ($row = $result->fetch_assoc()) {
            $messages[] = $row;
        }

        return $messages;
    }

    // =====================================================
    // UNREAD MESSAGES
    // =====================================================

    /**
     * Count unread messages for user in team
     * @param int $team_id
     * @param int $user_id
     * @return int
     */
    public function countUnreadMessages($team_id, $user_id) {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) as total FROM {$this->read_status_table} crs
             JOIN {$this->messages_table} cm ON crs.message_id = cm.id
             WHERE cm.team_id = ? AND crs.user_id = ? AND crs.read_at IS NULL"
        );

        if (!$stmt) {
            return 0;
        }

        $stmt->bind_param('ii', $team_id, $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['total'];
        }

        return 0;
    }

    /**
     * Count unread messages for user across all teams
     * @param int $user_id
     * @return int
     */
    public function countTotalUnreadMessages($user_id) {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) as total FROM {$this->read_status_table} crs
             JOIN {$this->messages_table} cm ON crs.message_id = cm.id
             WHERE crs.user_id = ? AND crs.read_at IS NULL"
        );

        if (!$stmt) {
            return 0;
        }

        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            return $row['total'];
        }

        return 0;
    }

    /**
     * Get unread messages for user
     * @param int $user_id
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public function getUnreadMessages($user_id, $limit = 20, $offset = 0) {
        $stmt = $this->conn->prepare(
            "SELECT DISTINCT cm.*, u.name as sender_name, up.profile_photo, t.team_name
             FROM {$this->read_status_table} crs
             JOIN {$this->messages_table} cm ON crs.message_id = cm.id
             JOIN teams t ON cm.team_id = t.id
             LEFT JOIN users u ON cm.sender_id = u.id
             LEFT JOIN user_profiles up ON u.id = up.user_id
             WHERE crs.user_id = ? AND crs.read_at IS NULL
             ORDER BY cm.created_at DESC
             LIMIT ? OFFSET ?"
        );

        if (!$stmt) {
            return [];
        }

        $stmt->bind_param('iii', $user_id, $limit, $offset);
        $stmt->execute();
        $result = $stmt->get_result();

        $messages = [];
        while ($row = $result->fetch_assoc()) {
            $messages[] = $row;
        }

        return $messages;
    }

    // =====================================================
    // MARK AS READ
    // =====================================================

    /**
     * Mark message as read
     * @param int $message_id
     * @param int $user_id
     * @return array
     */
    public function markAsRead($message_id, $user_id) {
        try {
            $stmt = $this->conn->prepare(
                "UPDATE {$this->read_status_table} SET read_at = NOW() 
                 WHERE message_id = ? AND user_id = ?"
            );

            if (!$stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $stmt->bind_param('ii', $message_id, $user_id);

            if (!$stmt->execute()) {
                throw new Exception("Gagal mark as read: " . $stmt->error);
            }

            return [
                'success' => true,
                'message' => 'Pesan ditandai sebagai terbaca!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Mark all messages as read for team
     * @param int $team_id
     * @param int $user_id
     * @return array
     */
    public function markAllAsRead($team_id, $user_id) {
        try {
            $stmt = $this->conn->prepare(
                "UPDATE {$this->read_status_table} SET read_at = NOW()
                 WHERE user_id = ? AND message_id IN (
                     SELECT id FROM {$this->messages_table} WHERE team_id = ?
                 )"
            );

            if (!$stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $stmt->bind_param('ii', $user_id, $team_id);

            if (!$stmt->execute()) {
                throw new Exception("Gagal mark all as read: " . $stmt->error);
            }

            return [
                'success' => true,
                'message' => 'Semua pesan ditandai sebagai terbaca!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Get read status untuk message
     * @param int $message_id
     * @return array
     */
    public function getMessageReadStatus($message_id) {
        $stmt = $this->conn->prepare(
            "SELECT crs.*, u.name as reader_name, up.profile_photo
             FROM {$this->read_status_table} crs
             LEFT JOIN users u ON crs.user_id = u.id
             LEFT JOIN user_profiles up ON u.id = up.user_id
             WHERE crs.message_id = ? AND crs.read_at IS NOT NULL
             ORDER BY crs.read_at ASC"
        );

        if (!$stmt) {
            return [];
        }

        $stmt->bind_param('i', $message_id);
        $stmt->execute();
        $result = $stmt->get_result();

        $readers = [];
        while ($row = $result->fetch_assoc()) {
            $readers[] = $row;
        }

        return $readers;
    }

    // =====================================================
    // EDIT & DELETE MESSAGE
    // =====================================================

    /**
     * Edit message
     * @param int $message_id
     * @param string $new_message
     * @return array
     */
    public function editMessage($message_id, $new_message) {
        try {
            $stmt = $this->conn->prepare(
                "UPDATE {$this->messages_table} SET message = ?, updated_at = NOW() WHERE id = ?"
            );

            if (!$stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $stmt->bind_param('si', $new_message, $message_id);

            if (!$stmt->execute()) {
                throw new Exception("Gagal edit pesan: " . $stmt->error);
            }

            return [
                'success' => true,
                'message' => 'Pesan berhasil diedit!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Delete message
     * @param int $message_id
     * @return array
     */
    public function deleteMessage($message_id) {
        try {
            $this->conn->begin_transaction();

            // Delete read status
            $delete_status = $this->conn->prepare(
                "DELETE FROM {$this->read_status_table} WHERE message_id = ?"
            );
            $delete_status->bind_param('i', $message_id);
            $delete_status->execute();

            // Delete message
            $stmt = $this->conn->prepare(
                "DELETE FROM {$this->messages_table} WHERE id = ?"
            );

            if (!$stmt) {
                throw new Exception("Prepare statement error: " . $this->conn->error);
            }

            $stmt->bind_param('i', $message_id);

            if (!$stmt->execute()) {
                throw new Exception("Gagal hapus pesan: " . $stmt->error);
            }

            $this->conn->commit();

            return [
                'success' => true,
                'message' => 'Pesan berhasil dihapus!'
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
    // CHAT STATISTICS
    // =====================================================

    /**
     * Get chat statistics untuk team
     * @param int $team_id
     * @return array
     */
    public function getTeamChatStats($team_id) {
        $stats = [
            'total_messages' => 0,
            'total_members_participated' => 0,
            'last_message_time' => null,
            'messages_today' => 0
        ];

        // Total messages
        $result = $this->conn->query(
            "SELECT COUNT(*) as total FROM {$this->messages_table} WHERE team_id = " . $team_id
        );
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['total_messages'] = $row['total'];
        }

        // Members participated
        $result = $this->conn->query(
            "SELECT COUNT(DISTINCT sender_id) as total FROM {$this->messages_table} WHERE team_id = " . $team_id
        );
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['total_members_participated'] = $row['total'];
        }

        // Last message time
        $result = $this->conn->query(
            "SELECT created_at FROM {$this->messages_table} WHERE team_id = " . $team_id . " ORDER BY created_at DESC LIMIT 1"
        );
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $stats['last_message_time'] = $row['created_at'];
        }

        // Messages today
        $result = $this->conn->query(
            "SELECT COUNT(*) as total FROM {$this->messages_table} WHERE team_id = " . $team_id . " AND DATE(created_at) = CURDATE()"
        );
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['messages_today'] = $row['total'];
        }

        return $stats;
    }

    /**
     * Get user message statistics
     * @param int $user_id
     * @return array
     */
    public function getUserMessageStats($user_id) {
        $stats = [
            'total_messages_sent' => 0,
            'teams_participated' => 0,
            'last_message_time' => null
        ];

        // Total messages sent
        $result = $this->conn->query(
            "SELECT COUNT(*) as total FROM {$this->messages_table} WHERE sender_id = " . $user_id
        );
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['total_messages_sent'] = $row['total'];
        }

        // Teams participated
        $result = $this->conn->query(
            "SELECT COUNT(DISTINCT team_id) as total FROM {$this->messages_table} WHERE sender_id = " . $user_id
        );
        if ($result) {
            $row = $result->fetch_assoc();
            $stats['teams_participated'] = $row['total'];
        }

        // Last message time
        $result = $this->conn->query(
            "SELECT created_at FROM {$this->messages_table} WHERE sender_id = " . $user_id . " ORDER BY created_at DESC LIMIT 1"
        );
        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $stats['last_message_time'] = $row['created_at'];
        }

        return $stats;
    }

    /**
     * Search messages
     * @param int $team_id
     * @param string $keyword
     * @param int $limit
     * @return array
     */
    public function searchMessages($team_id, $keyword, $limit = 20) {
        $search_term = '%' . $this->conn->real_escape_string($keyword) . '%';
        
        $stmt = $this->conn->prepare(
            "SELECT cm.*, u.name as sender_name, up.profile_photo
             FROM {$this->messages_table} cm
             LEFT JOIN users u ON cm.sender_id = u.id
             LEFT JOIN user_profiles up ON u.id = up.user_id
             WHERE cm.team_id = ? AND cm.message LIKE ?
             ORDER BY cm.created_at DESC
             LIMIT ?"
        );

        if (!$stmt) {
            return [];
        }

        $stmt->bind_param('isi', $team_id, $search_term, $limit);
        $stmt->execute();
        $result = $stmt->get_result();

        $messages = [];
        while ($row = $result->fetch_assoc()) {
            $messages[] = $row;
        }

        return $messages;
    }
}

?>