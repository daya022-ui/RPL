<?php  
/**  
 * SkillSync - Chat Controller  
 * Controller untuk mengelola real-time messaging dan collaboration  
 */  

class ChatController {  
    private $conn;  
    private $chatModel;  
    private $userModel;  
    private $projectModel;  
    private $authController;  
    private $notificationService;  

    public function __construct($conn) {  
        $this->conn = $conn;  
        $this->chatModel = new Chat($conn);  
        $this->userModel = new User($conn);  
        $this->projectModel = new Project($conn);  
        $this->authController = new AuthController($conn);  
        $this->notificationService = new NotificationService($conn);  
    }  

    // =====================================================  
    // DIRECT MESSAGES  
    // =====================================================  

    /**  
     * Send direct message  
     * @return void  
     */  
    public function sendDirectMessage() {  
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
            $validation = Validation::validateRequired($data, ['recipient_id', 'message']);  
            if (!$validation['valid']) {  
                Utils::sendValidationError($validation['errors']);  
            }  

            if (empty($data['message'])) {  
                Utils::sendValidationError(['message' => 'Message tidak boleh kosong']);  
            }  

            // Check if recipient exists  
            $recipient = $this->userModel->getUserById($data['recipient_id']);  
            if (!$recipient) {  
                Utils::sendError('Recipient tidak ditemukan', 404);  
            }  

            // Can't send message to yourself  
            if ($user_id === $data['recipient_id']) {  
                Utils::sendError('Anda tidak bisa mengirim pesan ke diri sendiri', 400);  
            }  

            // Check if users are friends/colleagues (optional business logic)  
            // This can be extended based on your requirements  

            // Create message  
            $message_data = [  
                'sender_id' => $user_id,  
                'recipient_id' => $data['recipient_id'],  
                'message_text' => $data['message'],  
                'message_type' => CHAT_TYPE_TEXT,  
                'is_read' => false,  
                'created_at' => date('Y-m-d H:i:s')  
            ];  

            // Handle file attachments  
            if (!empty($data['attachments']) && is_array($data['attachments'])) {  
                $message_data['attachments'] = json_encode($data['attachments']);  
            }  

            $result = $this->chatModel->createDirectMessage($message_data);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            $message_id = $result['message_id'];  

            // Send notification to recipient  
            $this->sendDirectMessageNotification($user_id, $data['recipient_id']);  

            // Emit WebSocket event for real-time update  
            $this->emitWebSocketEvent('message', [  
                'message_id' => $message_id,  
                'sender_id' => $user_id,  
                'recipient_id' => $data['recipient_id'],  
                'message' => $data['message'],  
                'type' => 'direct_message'  
            ]);  

            Utils::logActivity("User ID {$user_id} sent direct message to User ID {$data['recipient_id']}");  

            Utils::sendSuccess('Pesan berhasil dikirim', [  
                'message_id' => $message_id,  
                'timestamp' => date('Y-m-d H:i:s')  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Send direct message error', $e);  
            Utils::sendError('Gagal mengirim pesan', 500);  
        }  
    }  

    /**  
     * Get direct message conversation  
     * @return void  
     */  
    public function getDirectMessages() {  
        try {  
            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            $other_user_id = $_GET['user_id'] ?? null;  
            if (!$other_user_id) {  
                Utils::sendValidationError(['user_id' => 'User ID tidak valid']);  
            }  

            $page = $_GET['page'] ?? 1;  
            $limit = $_GET['limit'] ?? 20;  

            // Validate pagination  
            $pagination_validation = Validation::validatePagination($page, $limit);  
            if (!$pagination_validation['valid']) {  
                Utils::sendValidationError($pagination_validation['errors']);  
            }  

            $offset = ($page - 1) * $limit;  

            // Get conversation  
            $messages = $this->chatModel->getDirectMessages($user_id, $other_user_id, $limit, $offset);  
            $total = $this->chatModel->countDirectMessages($user_id, $other_user_id);  

            // Enhance message data  
            foreach ($messages as &$message) {  
                $message['sender'] = $this->userModel->getUserById($message['sender_id']);  
                if (!empty($message['attachments'])) {  
                    $message['attachments'] = json_decode($message['attachments'], true);  
                }  
            }  

            // Mark messages as read  
            $this->chatModel->markDirectMessagesAsRead($user_id, $other_user_id);  

            // Emit WebSocket event for read status  
            $this->emitWebSocketEvent('messages_read', [  
                'user_id' => $user_id,  
                'other_user_id' => $other_user_id  
            ]);  

            Utils::sendSuccess('Direct messages retrieved', [  
                'messages' => $messages,  
                'total' => $total,  
                'page' => $page,  
                'limit' => $limit,  
                'pages' => ceil($total / $limit)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get direct messages error', $e);  
            Utils::sendError('Gagal mengambil messages', 500);  
        }  
    }  

    /**  
     * Get direct message conversations list  
     * @return void  
     */  
    public function getConversations() {  
        try {  
            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            $page = $_GET['page'] ?? 1;  
            $limit = $_GET['limit'] ?? 10;  
            $search = $_GET['search'] ?? '';  

            // Validate pagination  
            $pagination_validation = Validation::validatePagination($page, $limit);  
            if (!$pagination_validation['valid']) {  
                Utils::sendValidationError($pagination_validation['errors']);  
            }  

            $offset = ($page - 1) * $limit;  

            // Get conversations  
            $conversations = $this->chatModel->getUserConversations($user_id, $limit, $offset, $search);  
            $total = $this->chatModel->countUserConversations($user_id, $search);  

            // Enhance conversation data  
            foreach ($conversations as &$conversation) {  
                $conversation['other_user'] = $this->userModel->getUserById($conversation['other_user_id']);  
                $conversation['unread_count'] = $this->chatModel->countUnreadMessages($user_id, $conversation['other_user_id']);  
                $conversation['last_message_time'] = $conversation['last_message_at'];  
            }  

            Utils::sendSuccess('Conversations retrieved', [  
                'conversations' => $conversations,  
                'total' => $total,  
                'page' => $page,  
                'limit' => $limit,  
                'pages' => ceil($total / $limit)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get conversations error', $e);  
            Utils::sendError('Gagal mengambil conversations', 500);  
        }  
    }  

    /**  
     * Delete direct message  
     * @return void  
     */  
    public function deleteDirectMessage() {  
        try {  
            if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {  
                Utils::sendError('Method tidak diizinkan', 405);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            $message_id = $_GET['message_id'] ?? null;  
            if (!$message_id) {  
                Utils::sendValidationError(['message_id' => 'Message ID tidak valid']);  
            }  

            // Get message  
            $message = $this->chatModel->getDirectMessageById($message_id);  
            if (!$message) {  
                Utils::sendError('Message tidak ditemukan', 404);  
            }  

            // Check if user is message sender  
            if ($message['sender_id'] !== $user_id) {  
                Utils::sendError('Anda hanya bisa menghapus message sendiri', 403);  
            }  

            // Delete message  
            $result = $this->chatModel->deleteDirectMessage($message_id);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} deleted direct message ID {$message_id}");  

            Utils::sendSuccess('Message berhasil dihapus');  

        } catch (Exception $e) {  
            Utils::logError('Delete direct message error', $e);  
            Utils::sendError('Gagal menghapus message', 500);  
        }  
    }  

    /**  
     * Edit direct message  
     * @return void  
     */  
    public function editDirectMessage() {  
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
            if (empty($data['message_id']) || empty($data['message_text'])) {  
                Utils::sendValidationError(['message_id' => 'Message ID tidak valid', 'message_text' => 'Message text tidak valid']);  
            }  

            // Get message  
            $message = $this->chatModel->getDirectMessageById($data['message_id']);  
            if (!$message) {  
                Utils::sendError('Message tidak ditemukan', 404);  
            }  

            // Check if user is message sender  
            if ($message['sender_id'] !== $user_id) {  
                Utils::sendError('Anda hanya bisa mengedit message sendiri', 403);  
            }  

            // Check if message is not too old (e.g., 24 hours)  
            $message_time = new DateTime($message['created_at']);  
            $now = new DateTime();  
            $diff_hours = $now->diff($message_time)->h;  

            if ($diff_hours > 24) {  
                Utils::sendError('Pesan tidak bisa diedit setelah 24 jam', 400);  
            }  

            // Update message  
            $result = $this->chatModel->updateDirectMessage($data['message_id'], [  
                'message_text' => $data['message_text'],  
                'is_edited' => true,  
                'edited_at' => date('Y-m-d H:i:s')  
            ]);  

            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            // Emit WebSocket event for real-time update  
            $this->emitWebSocketEvent('message_edited', [  
                'message_id' => $data['message_id'],  
                'new_text' => $data['message_text']  
            ]);  

            Utils::logActivity("User ID {$user_id} edited direct message ID {$data['message_id']}");  

            Utils::sendSuccess('Message berhasil diedit');  

        } catch (Exception $e) {  
            Utils::logError('Edit direct message error', $e);  
            Utils::sendError('Gagal mengedit message', 500);  
        }  
    }  

    // =====================================================  
    // GROUP CHATS / PROJECT CHANNELS  
    // =====================================================  

    /**  
     * Create group chat / channel  
     * @return void  
     */  
    public function createGroupChat() {  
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
            $validation = Validation::validateRequired($data, ['group_name']);  
            if (!$validation['valid']) {  
                Utils::sendValidationError($validation['errors']);  
            }  

            // Create group  
            $group_data = [  
                'group_name' => $data['group_name'],  
                'description' => $data['description'] ?? null,  
                'group_type' => $data['group_type'] ?? CHAT_GROUP_PRIVATE,  
                'project_id' => $data['project_id'] ?? null,  
                'created_by' => $user_id,  
                'is_active' => true  
            ];  

            $result = $this->chatModel->createGroupChat($group_data);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            $group_id = $result['group_id'];  

            // Add creator as admin  
            $this->chatModel->addGroupMember($group_id, $user_id, CHAT_MEMBER_ADMIN);  

            // Add members if provided  
            if (!empty($data['members']) && is_array($data['members'])) {  
                foreach ($data['members'] as $member_id) {  
                    if ($member_id !== $user_id) {  
                        $this->chatModel->addGroupMember($group_id, $member_id, CHAT_MEMBER_USER);  
                    }  
                }  
            }  

            Utils::logActivity("User ID {$user_id} created group chat ID {$group_id}");  

            Utils::sendSuccess('Group chat berhasil dibuat', [  
                'group_id' => $group_id,  
                'group_name' => $data['group_name']  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Create group chat error', $e);  
            Utils::sendError('Gagal membuat group chat', 500);  
        }  
    }  

    /**  
     * Send group message  
     * @return void  
     */  
    public function sendGroupMessage() {  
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
            $validation = Validation::validateRequired($data, ['group_id', 'message']);  
            if (!$validation['valid']) {  
                Utils::sendValidationError($validation['errors']);  
            }  

            if (empty($data['message'])) {  
                Utils::sendValidationError(['message' => 'Message tidak boleh kosong']);  
            }  

            // Check if group exists  
            $group = $this->chatModel->getGroupChatById($data['group_id']);  
            if (!$group) {  
                Utils::sendError('Group tidak ditemukan', 404);  
            }  

            // Check if user is group member  
            $is_member = $this->chatModel->isGroupMember($data['group_id'], $user_id);  
            if (!$is_member) {  
                Utils::sendError('Anda bukan member group ini', 403);  
            }  

            // Create message  
            $message_data = [  
                'group_id' => $data['group_id'],  
                'sender_id' => $user_id,  
                'message_text' => $data['message'],  
                'message_type' => CHAT_TYPE_TEXT,  
                'created_at' => date('Y-m-d H:i:s')  
            ];  

            // Handle file attachments  
            if (!empty($data['attachments']) && is_array($data['attachments'])) {  
                $message_data['attachments'] = json_encode($data['attachments']);  
            }  

            // Handle mentions  
            if (!empty($data['mentions']) && is_array($data['mentions'])) {  
                $message_data['mentions'] = json_encode($data['mentions']);  
            }  

            $result = $this->chatModel->createGroupMessage($message_data);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            $message_id = $result['message_id'];  

            // Send notifications to group members  
            $this->sendGroupMessageNotification($data['group_id'], $user_id);  

            // Emit WebSocket event for real-time update  
            $this->emitWebSocketEvent('group_message', [  
                'message_id' => $message_id,  
                'group_id' => $data['group_id'],  
                'sender_id' => $user_id,  
                'message' => $data['message'],  
                'type' => 'group_message'  
            ]);  

            Utils::logActivity("User ID {$user_id} sent group message to group ID {$data['group_id']}");  

            Utils::sendSuccess('Pesan berhasil dikirim', [  
                'message_id' => $message_id,  
                'timestamp' => date('Y-m-d H:i:s')  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Send group message error', $e);  
            Utils::sendError('Gagal mengirim pesan group', 500);  
        }  
    }  

    /**  
     * Get group messages  
     * @return void  
     */  
    public function getGroupMessages() {  
        try {  
            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            $group_id = $_GET['group_id'] ?? null;  
            if (!$group_id) {  
                Utils::sendValidationError(['group_id' => 'Group ID tidak valid']);  
            }  

            $page = $_GET['page'] ?? 1;  
            $limit = $_GET['limit'] ?? 30;  

            // Validate pagination  
            $pagination_validation = Validation::validatePagination($page, $limit);  
            if (!$pagination_validation['valid']) {  
                Utils::sendValidationError($pagination_validation['errors']);  
            }  

            // Check if user is group member  
            $is_member = $this->chatModel->isGroupMember($group_id, $user_id);  
            if (!$is_member) {  
                Utils::sendError('Anda bukan member group ini', 403);  
            }  

            $offset = ($page - 1) * $limit;  

            // Get messages  
            $messages = $this->chatModel->getGroupMessages($group_id, $limit, $offset);  
            $total = $this->chatModel->countGroupMessages($group_id);  

            // Enhance message data  
            foreach ($messages as &$message) {  
                $message['sender'] = $this->userModel->getUserById($message['sender_id']);  
                if (!empty($message['attachments'])) {  
                    $message['attachments'] = json_decode($message['attachments'], true);  
                }  
                if (!empty($message['mentions'])) {  
                    $message['mentions'] = json_decode($message['mentions'], true);  
                }  
            }  

            // Mark messages as read  
            $this->chatModel->markGroupMessagesAsRead($group_id, $user_id);  

            Utils::sendSuccess('Group messages retrieved', [  
                'messages' => $messages,  
                'total' => $total,  
                'page' => $page,  
                'limit' => $limit,  
                'pages' => ceil($total / $limit)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get group messages error', $e);  
            Utils::sendError('Gagal mengambil group messages', 500);  
        }  
    }  

    /**  
     * Get user's group chats  
     * @return void  
     */  
    public function getGroupChats() {  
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

            // Get user's groups  
            $groups = $this->chatModel->getUserGroupChats($user_id, $limit, $offset);  
            $total = $this->chatModel->countUserGroupChats($user_id);  

            // Enhance group data  
            foreach ($groups as &$group) {  
                $group['member_count'] = $this->chatModel->countGroupMembers($group['id']);  
                $group['unread_count'] = $this->chatModel->countUnreadGroupMessages($group['id'], $user_id);  
                $group['created_by_user'] = $this->userModel->getUserById($group['created_by']);  
            }  

            Utils::sendSuccess('Group chats retrieved', [  
                'groups' => $groups,  
                'total' => $total,  
                'page' => $page,  
                'limit' => $limit,  
                'pages' => ceil($total / $limit)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get group chats error', $e);  
            Utils::sendError('Gagal mengambil group chats', 500);  
        }  
    }  

    /**  
     * Get group details  
     * @return void  
     */  
    public function getGroupDetails() {  
        try {  
            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            $group_id = $_GET['group_id'] ?? null;  
            if (!$group_id) {  
                Utils::sendValidationError(['group_id' => 'Group ID tidak valid']);  
            }  

            // Check if user is group member  
            $is_member = $this->chatModel->isGroupMember($group_id, $user_id);  
            if (!$is_member) {  
                Utils::sendError('Anda bukan member group ini', 403);  
            }  

            // Get group details  
            $group = $this->chatModel->getGroupChatById($group_id);  
            if (!$group) {  
                Utils::sendError('Group tidak ditemukan', 404);  
            }  

            // Get group members  
            $members = $this->chatModel->getGroupMembers($group_id);  
            foreach ($members as &$member) {  
                $member['user'] = $this->userModel->getUserById($member['user_id']);  
            }  

            Utils::sendSuccess('Group details retrieved', [  
                'group' => $group,  
                'members' => $members,  
                'member_count' => count($members)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get group details error', $e);  
            Utils::sendError('Gagal mengambil group details', 500);  
        }  
    }  

    /**  
     * Update group details  
     * @return void  
     */  
    public function updateGroupDetails() {  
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
            if (empty($data['group_id'])) {  
                Utils::sendValidationError(['group_id' => 'Group ID tidak valid']);  
            }  

            // Check if user is group admin  
            $member = $this->chatModel->getGroupMember($data['group_id'], $user_id);  
            if (!$member || $member['role'] !== CHAT_MEMBER_ADMIN) {  
                Utils::sendError('Hanya admin yang bisa update group', 403);  
            }  

            // Update group  
            $update_data = [];  
            if (!empty($data['group_name'])) {  
                $update_data['group_name'] = $data['group_name'];  
            }  
            if (isset($data['description'])) {  
                $update_data['description'] = $data['description'];  
            }  

            $result = $this->chatModel->updateGroupChat($data['group_id'], $update_data);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} updated group ID {$data['group_id']}");  

            Utils::sendSuccess('Group berhasil diupdate');  

        } catch (Exception $e) {  
            Utils::logError('Update group details error', $e);  
            Utils::sendError('Gagal mengupdate group', 500);  
        }  
    }  

    /**  
     * Add member to group  
     * @return void  
     */  
    public function addGroupMember() {  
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
            $validation = Validation::validateRequired($data, ['group_id', 'member_id']);  
            if (!$validation['valid']) {  
                Utils::sendValidationError($validation['errors']);  
            }  

            // Check if user is group admin  
            $member = $this->chatModel->getGroupMember($data['group_id'], $user_id);  
            if (!$member || $member['role'] !== CHAT_MEMBER_ADMIN) {  
                Utils::sendError('Hanya admin yang bisa menambah member', 403);  
            }  

            // Check if user already member  
            $existing_member = $this->chatModel->getGroupMember($data['group_id'], $data['member_id']);  
            if ($existing_member) {  
                Utils::sendError('User sudah member group ini', 400);  
            }  

            // Add member  
            $role = $data['role'] ?? CHAT_MEMBER_USER;  
            $result = $this->chatModel->addGroupMember($data['group_id'], $data['member_id'], $role);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            // Send notification  
            $group = $this->chatModel->getGroupChatById($data['group_id']);  
            $this->sendGroupMemberNotification($data['member_id'], $group['group_name'], 'invited');  

            Utils::logActivity("User ID {$user_id} added member ID {$data['member_id']} to group ID {$data['group_id']}");  

            Utils::sendSuccess('Member berhasil ditambahkan');  

        } catch (Exception $e) {  
            Utils::logError('Add group member error', $e);  
            Utils::sendError('Gagal menambah member', 500);  
        }  
    }  

    /**  
     * Remove member from group  
     * @return void  
     */  
    public function removeGroupMember() {  
        try {  
            if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {  
                Utils::sendError('Method tidak diizinkan', 405);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            $group_id = $_GET['group_id'] ?? null;  
            $member_id = $_GET['member_id'] ?? null;  

            if (!$group_id || !$member_id) {  
                Utils::sendValidationError(['group_id' => 'Group ID tidak valid', 'member_id' => 'Member ID tidak valid']);  
            }  

            // Check if user is group admin or removing themselves  
            $member = $this->chatModel->getGroupMember($group_id, $user_id);  
            if (!$member || ($member['role'] !== CHAT_MEMBER_ADMIN && $user_id !== $member_id)) {  
                Utils::sendError('Anda tidak memiliki izin menghapus member', 403);  
            }  

            // Remove member  
            $result = $this->chatModel->removeGroupMember($group_id, $member_id);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} removed member ID {$member_id} from group ID {$group_id}");  

            Utils::sendSuccess('Member berhasil dihapus');  

        } catch (Exception $e) {  
            Utils::logError('Remove group member error', $e);  
            Utils::sendError('Gagal menghapus member', 500);  
        }  
    }  

    /**  
     * Leave group  
     * @return void  
     */  
    public function leaveGroup() {  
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
            if (empty($data['group_id'])) {  
                Utils::sendValidationError(['group_id' => 'Group ID tidak valid']);  
            }  

            // Remove user from group  
            $result = $this->chatModel->removeGroupMember($data['group_id'], $user_id);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} left group ID {$data['group_id']}");  

            Utils::sendSuccess('Anda berhasil keluar dari group');  

        } catch (Exception $e) {  
            Utils::logError('Leave group error', $e);  
            Utils::sendError('Gagal keluar dari group', 500);  
        }  
    }  

    /**  
     * Delete group  
     * @return void  
     */  
    public function deleteGroup() {  
        try {  
            if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {  
                Utils::sendError('Method tidak diizinkan', 405);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            $group_id = $_GET['group_id'] ?? null;  
            if (!$group_id) {  
                Utils::sendValidationError(['group_id' => 'Group ID tidak valid']);  
            }  

            // Get group  
            $group = $this->chatModel->getGroupChatById($group_id);  
            if (!$group) {  
                Utils::sendError('Group tidak ditemukan', 404);  
            }  

            // Check if user is group creator  
            if ($group['created_by'] !== $user_id) {  
                Utils::sendError('Hanya creator yang bisa delete group', 403);  
            }  

            // Delete group  
            $result = $this->chatModel->deleteGroupChat($group_id);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} deleted group ID {$group_id}");  

            Utils::sendSuccess('Group berhasil dihapus');  

        } catch (Exception $e) {  
            Utils::logError('Delete group error', $e);  
            Utils::sendError('Gagal menghapus group', 500);  
        }  
    }  

    // =====================================================  
    // FILE SHARING IN CHAT  
    // =====================================================  

    /**  
     * Upload file to chat  
     * @return void  
     */  
    public function uploadChatFile() {  
        try {  
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {  
                Utils::sendError('Method tidak diizinkan', 405);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Check if file is uploaded  
            if (!isset($_FILES['file'])) {  
                Utils::sendValidationError(['file' => 'File tidak ditemukan']);  
            }  

            $chat_type = $_POST['chat_type'] ?? null;  
            $chat_id = $_POST['chat_id'] ?? null;  

            if (!$chat_type || !$chat_id) {  
                Utils::sendValidationError(['chat_type' => 'Chat type tidak valid', 'chat_id' => 'Chat ID tidak valid']);  
            }  

            // Validate chat type  
            if (!in_array($chat_type, ['direct', 'group'])) {  
                Utils::sendValidationError(['chat_type' => 'Chat type tidak valid']);  
            }  

            // Check permission  
            if ($chat_type === 'group') {  
                $is_member = $this->chatModel->isGroupMember($chat_id, $user_id);  
                if (!$is_member) {  
                    Utils::sendError('Anda bukan member group ini', 403);  
                }  
            }  

            // Upload file  
            $upload_result = UploadHelper::uploadChatFile($_FILES['file'], $chat_id);  
            if (!$upload_result['success']) {  
                Utils::sendError($upload_result['message'], 400);  
            }  

            // Create file message  
            $file_data = [  
                'file_name' => $upload_result['filename'],  
                'file_path' => $upload_result['file_path'],  
                'file_size' => $_FILES['file']['size'],  
                'file_type' => $_FILES['file']['type']  
            ];  

            if ($chat_type === 'direct') {  
                $message_data = [  
                    'sender_id' => $user_id,  
                    'recipient_id' => $chat_id,  
                    'message_type' => CHAT_TYPE_FILE,  
                    'file_data' => json_encode($file_data),  
                    'created_at' => date('Y-m-d H:i:s')  
                ];  
                $result = $this->chatModel->createDirectMessage($message_data);  
            } else {  
                $message_data = [  
                    'group_id' => $chat_id,  
                    'sender_id' => $user_id,  
                    'message_type' => CHAT_TYPE_FILE,  
                    'file_data' => json_encode($file_data),  
                    'created_at' => date('Y-m-d H:i:s')  
                ];  
                $result = $this->chatModel->createGroupMessage($message_data);  
            }  

            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} uploaded file to chat");  

            Utils::sendSuccess('File berhasil diupload', [  
                'message_id' => $result['message_id'],  
                'file_path' => $upload_result['file_path']  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Upload chat file error', $e);  
            Utils::sendError('Gagal upload file', 500);  
        }  
    }  

    /**  
     * Download chat file  
     * @return void  
     */  
    public function downloadChatFile() {  
        try {  
            $message_id = $_GET['message_id'] ?? null;  
            if (!$message_id) {  
                Utils::sendValidationError(['message_id' => 'Message ID tidak valid']);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Get message  
            $message = $this->chatModel->getChatMessageById($message_id);  
            if (!$message) {  
                Utils::sendError('Message tidak ditemukan', 404);  
            }  

            // Check permission  
            if ($message['message_type'] !== CHAT_TYPE_FILE) {  
                Utils::sendError('Message bukan file', 400);  
            }  

            $file_data = json_decode($message['file_data'], true);  
            $file_path = $file_data['file_path'];  

            // Check if file exists  
            if (!file_exists($file_path)) {  
                Utils::sendError('File tidak ditemukan', 404);  
            }  

            // Send file download  
            header('Content-Type: application/octet-stream');  
            header('Content-Disposition: attachment; filename="' . $file_data['file_name'] . '"');  
            header('Content-Length: ' . filesize($file_path));  
            readfile($file_path);  
            exit;  

        } catch (Exception $e) {  
            Utils::logError('Download chat file error', $e);  
            Utils::sendError('Gagal download file', 500);  
        }  
    }  

    // =====================================================  
    // MESSAGE REACTIONS  
    // =====================================================  

    /**  
     * Add reaction to message  
     * @return void  
     */  
    public function addReaction() {  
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
            $validation = Validation::validateRequired($data, ['message_id', 'reaction']);  
            if (!$validation['valid']) {  
                Utils::sendValidationError($validation['errors']);  
            }  

            // Add reaction  
            $result = $this->chatModel->addMessageReaction($data['message_id'], $user_id, $data['reaction']);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            // Emit WebSocket event  
            $this->emitWebSocketEvent('reaction_added', [  
                'message_id' => $data['message_id'],  
                'user_id' => $user_id,  
                'reaction' => $data['reaction']  
            ]);  

            Utils::sendSuccess('Reaction berhasil ditambahkan');  

        } catch (Exception $e) {  
            Utils::logError('Add reaction error', $e);  
            Utils::sendError('Gagal menambah reaction', 500);  
        }  
    }  

    /**  
     * Remove reaction from message  
     * @return void  
     */  
    public function removeReaction() {  
        try {  
            if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {  
                Utils::sendError('Method tidak diizinkan', 405);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            $message_id = $_GET['message_id'] ?? null;  
            $reaction = $_GET['reaction'] ?? null;  

            if (!$message_id || !$reaction) {  
                Utils::sendValidationError(['message_id' => 'Message ID tidak valid', 'reaction' => 'Reaction tidak valid']);  
            }  

            // Remove reaction  
            $result = $this->chatModel->removeMessageReaction($message_id, $user_id, $reaction);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            // Emit WebSocket event  
            $this->emitWebSocketEvent('reaction_removed', [  
                'message_id' => $message_id,  
                'user_id' => $user_id,  
                'reaction' => $reaction  
            ]);  

            Utils::sendSuccess('Reaction berhasil dihapus');  

        } catch (Exception $e) {  
            Utils::logError('Remove reaction error', $e);  
            Utils::sendError('Gagal menghapus reaction', 500);  
        }  
    }  

    /**  
     * Get message reactions  
     * @return void  
     */  
    public function getMessageReactions() {  
        try {  
            $message_id = $_GET['message_id'] ?? null;  
            if (!$message_id) {  
                Utils::sendValidationError(['message_id' => 'Message ID tidak valid']);  
            }  

            // Get reactions  
            $reactions = $this->chatModel->getMessageReactions($message_id);  

            // Group reactions by type  
            $grouped_reactions = [];  
            foreach ($reactions as $reaction) {  
                if (!isset($grouped_reactions[$reaction['reaction']])) {  
                    $grouped_reactions[$reaction['reaction']] = [];  
                }  
                $grouped_reactions[$reaction['reaction']][] = $this->userModel->getUserById($reaction['user_id']);  
            }  

            Utils::sendSuccess('Message reactions retrieved', [  
                'reactions' => $grouped_reactions,  
                'total_reactions' => count($reactions)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get message reactions error', $e);  
            Utils::sendError('Gagal mengambil reactions', 500);  
        }  
    }  

    // =====================================================  
    // TYPING INDICATOR & STATUS  
    // =====================================================  

    /**  
     * Send typing indicator  
     * @return void  
     */  
    public function sendTypingIndicator() {  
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
            if (empty($data['chat_type']) || empty($data['chat_id'])) {  
                Utils::sendValidationError(['chat_type' => 'Chat type tidak valid', 'chat_id' => 'Chat ID tidak valid']);  
            }  

            // Emit WebSocket event  
            $this->emitWebSocketEvent('typing', [  
                'user_id' => $user_id,  
                'chat_type' => $data['chat_type'],  
                'chat_id' => $data['chat_id'],  
                'timestamp' => date('Y-m-d H:i:s')  
            ]);  

            Utils::sendSuccess('Typing indicator sent');  

        } catch (Exception $e) {  
            Utils::logError('Send typing indicator error', $e);  
            Utils::sendError('Gagal mengirim typing indicator', 500);  
        }  
    }  

    /**  
     * Update user status  
     * @return void  
     */  
    public function updateUserStatus() {  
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
            if (empty($data['status'])) {  
                Utils::sendValidationError(['status' => 'Status tidak valid']);  
            }  

            // Valid statuses  
            $valid_statuses = ['online', 'away', 'do_not_disturb', 'offline'];  
            if (!in_array($data['status'], $valid_statuses)) {  
                Utils::sendValidationError(['status' => 'Status tidak valid']);  
            }  

            // Update status  
            $result = $this->userModel->updateUserStatus($user_id, $data['status']);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            // Emit WebSocket event  
            $this->emitWebSocketEvent('user_status_changed', [  
                'user_id' => $user_id,  
                'status' => $data['status'],  
                'timestamp' => date('Y-m-d H:i:s')  
            ]);  

            Utils::sendSuccess('Status berhasil diupdate');  

        } catch (Exception $e) {  
            Utils::logError('Update user status error', $e);  
            Utils::sendError('Gagal mengupdate status', 500);  
        }  
    }  

    // =====================================================  
    // SEARCH & FILTERS  
    // =====================================================  

    /**  
     * Search messages  
     * @return void  
     */  
    public function searchMessages() {  
        try {  
            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            $keyword = $_GET['keyword'] ?? '';  
            $chat_type = $_GET['chat_type'] ?? '';  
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

            // Search messages  
            $results = $this->chatModel->searchMessages($user_id, $keyword, $chat_type, $limit, $offset);  
            $total = $this->chatModel->countSearchMessages($user_id, $keyword, $chat_type);  

            // Enhance result data  
            foreach ($results as &$result) {  
                $result['sender'] = $this->userModel->getUserById($result['sender_id']);  
            }  

            Utils::sendSuccess('Messages found', [  
                'results' => $results,  
                'total' => $total,  
                'page' => $page,  
                'limit' => $limit,  
                'pages' => ceil($total / $limit)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Search messages error', $e);  
            Utils::sendError('Gagal mencari messages', 500);  
        }  
    }  

    /**  
     * Get chat history  
     * @return void  
     */  
    public function getChatHistory() {  
        try {  
            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            $start_date = $_GET['start_date'] ?? date('Y-m-d', strtotime('-30 days'));  
            $end_date = $_GET['end_date'] ?? date('Y-m-d');  
            $chat_type = $_GET['chat_type'] ?? '';  
            $page = $_GET['page'] ?? 1;  
            $limit = $_GET['limit'] ?? 20;  

            // Validate dates  
            if (!strtotime($start_date) || !strtotime($end_date)) {  
                Utils::sendValidationError(['start_date' => 'Invalid date', 'end_date' => 'Invalid date']);  
            }  

            // Validate pagination  
            $pagination_validation = Validation::validatePagination($page, $limit);  
            if (!$pagination_validation['valid']) {  
                Utils::sendValidationError($pagination_validation['errors']);  
            }  

            $offset = ($page - 1) * $limit;  

            // Get history  
            $messages = $this->chatModel->getChatHistory($user_id, $start_date, $end_date, $chat_type, $limit, $offset);  
            $total = $this->chatModel->countChatHistory($user_id, $start_date, $end_date, $chat_type);  

            // Enhance message data  
            foreach ($messages as &$message) {  
                $message['sender'] = $this->userModel->getUserById($message['sender_id']);  
            }  

            Utils::sendSuccess('Chat history retrieved', [  
                'messages' => $messages,  
                'total' => $total,  
                'page' => $page,  
                'limit' => $limit,  
                'pages' => ceil($total / $limit)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get chat history error', $e);  
            Utils::sendError('Gagal mengambil chat history', 500);  
        }  
    }  

    // =====================================================  
    // MENTIONS & TAGS  
    // =====================================================  

    /**  
     * Get mentioned messages  
     * @return void  
     */  
    public function getMentionedMessages() {  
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

            // Get mentioned messages  
            $messages = $this->chatModel->getMentionedMessages($user_id, $limit, $offset);  
            $total = $this->chatModel->countMentionedMessages($user_id);  

            // Enhance message data  
            foreach ($messages as &$message) {  
                $message['sender'] = $this->userModel->getUserById($message['sender_id']);  
            }  

            Utils::sendSuccess('Mentioned messages retrieved', [  
                'messages' => $messages,  
                'total' => $total,  
                'page' => $page,  
                'limit' => $limit,  
                'pages' => ceil($total / $limit)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get mentioned messages error', $e);  
            Utils::sendError('Gagal mengambil mentioned messages', 500);  
        }  
    }  

    // =====================================================  
    // MUTING & NOTIFICATIONS  
    // =====================================================  

    /**  
     * Mute chat  
     * @return void  
     */  
    public function muteChat() {  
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
            if (empty($data['chat_type']) || empty($data['chat_id'])) {  
                Utils::sendValidationError(['chat_type' => 'Chat type tidak valid', 'chat_id' => 'Chat ID tidak valid']);  
            }  

            // Mute chat  
            $duration = $data['duration'] ?? null; // in minutes, null = forever  
            $result = $this->chatModel->muteChat($data['chat_type'], $data['chat_id'], $user_id, $duration);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::sendSuccess('Chat berhasil di-mute');  

        } catch (Exception $e) {  
            Utils::logError('Mute chat error', $e);  
            Utils::sendError('Gagal mute chat', 500);  
        }  
    }  

    /**  
     * Unmute chat  
     * @return void  
     */  
    public function unmuteChat() {  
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
            if (empty($data['chat_type']) || empty($data['chat_id'])) {  
                Utils::sendValidationError(['chat_type' => 'Chat type tidak valid', 'chat_id' => 'Chat ID tidak valid']);  
            }  

            // Unmute chat  
            $result = $this->chatModel->unmuteChat($data['chat_type'], $data['chat_id'], $user_id);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::sendSuccess('Chat berhasil di-unmute');  

        } catch (Exception $e) {  
            Utils::logError('Unmute chat error', $e);  
            Utils::sendError('Gagal unmute chat', 500);  
        }  
    }  

    // =====================================================  
    // BLOCKED USERS  
    // =====================================================  

    /**  
     * Block user  
     * @return void  
     */  
    public function blockUser() {  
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
            if (empty($data['blocked_user_id'])) {  
                Utils::sendValidationError(['blocked_user_id' => 'User ID tidak valid']);  
            }  

            // Check if user exists  
            $blocked_user = $this->userModel->getUserById($data['blocked_user_id']);  
            if (!$blocked_user) {  
                Utils::sendError('User tidak ditemukan', 404);  
            }  

            // Can't block yourself  
            if ($user_id === $data['blocked_user_id']) {  
                Utils::sendError('Anda tidak bisa memblock diri sendiri', 400);  
            }  

            // Block user  
            $result = $this->chatModel->blockUser($user_id, $data['blocked_user_id']);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} blocked User ID {$data['blocked_user_id']}");  

            Utils::sendSuccess('User berhasil diblock');  

        } catch (Exception $e) {  
            Utils::logError('Block user error', $e);  
            Utils::sendError('Gagal memblock user', 500);  
        }  
    }  

    /**  
     * Unblock user  
     * @return void  
     */  
    public function unblockUser() {  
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
            if (empty($data['blocked_user_id'])) {  
                Utils::sendValidationError(['blocked_user_id' => 'User ID tidak valid']);  
            }  

            // Unblock user  
            $result = $this->chatModel->unblockUser($user_id, $data['blocked_user_id']);  
            if (!$result['success']) {  
                Utils::sendError($result['message'], 400);  
            }  

            Utils::logActivity("User ID {$user_id} unblocked User ID {$data['blocked_user_id']}");  

            Utils::sendSuccess('User berhasil diunblock');  

        } catch (Exception $e) {  
            Utils::logError('Unblock user error', $e);  
            Utils::sendError('Gagal membuka block user', 500);  
        }  
    }  

    /**  
     * Get blocked users  
     * @return void  
     */  
    public function getBlockedUsers() {  
        try {  
            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Get blocked users  
            $blocked_users = $this->chatModel->getBlockedUsers($user_id);  

            // Enhance user data  
            foreach ($blocked_users as &$blocked) {  
                $blocked['user'] = $this->userModel->getUserById($blocked['blocked_user_id']);  
            }  

            Utils::sendSuccess('Blocked users retrieved', [  
                'blocked_users' => $blocked_users,  
                'total' => count($blocked_users)  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get blocked users error', $e);  
            Utils::sendError('Gagal mengambil blocked users', 500);  
        }  
    }  

    // =====================================================  
    // UNREAD COUNTS  
    // =====================================================  

    /**  
     * Get unread counts  
     * @return void  
     */  
    public function getUnreadCounts() {  
        try {  
            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Get unread counts  
            $direct_unread = $this->chatModel->countUnreadDirectMessages($user_id);  
            $group_unread = $this->chatModel->countUnreadGroupMessages($user_id);  
            $total_unread = $direct_unread + $group_unread;  

            Utils::sendSuccess('Unread counts retrieved', [  
                'direct_messages' => $direct_unread,  
                'group_messages' => $group_unread,  
                'total' => $total_unread  
            ]);  

        } catch (Exception $e) {  
            Utils::logError('Get unread counts error', $e);  
            Utils::sendError('Gagal mengambil unread counts', 500);  
        }  
    }  

    /**  
     * Mark all messages as read  
     * @return void  
     */  
    public function markAllAsRead() {  
        try {  
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {  
                Utils::sendError('Method tidak diizinkan', 405);  
            }  

            $user_id = $this->authController->getUserIdFromToken();  
            if (!$user_id) {  
                Utils::sendError('Token tidak valid', 401);  
            }  

            // Mark all direct messages as read  
            $this->chatModel->markAllDirectMessagesAsRead($user_id);  

            // Mark all group messages as read  
            $this->chatModel->markAllGroupMessagesAsRead($user_id);  

            Utils::sendSuccess('All messages marked as read');  

        } catch (Exception $e) {  
            Utils::logError('Mark all as read error', $e);  
            Utils::sendError('Gagal menandai semua pesan sebagai dibaca', 500);  
        }  
    }  

    // =====================================================  
    // HELPER FUNCTIONS  
    // =====================================================  

    /**  
     * Send direct message notification  
     * @param int $from_user_id  
     * @param int $to_user_id  
     * @return void  
     */  
    private function sendDirectMessageNotification($from_user_id, $to_user_id) {  
        try {  
            $from_user = $this->userModel->getUserById($from_user_id);  
            $to_user = $this->userModel->getUserById($to_user_id);  

            if (!$to_user || !$to_user['email']) {  
                return;  
            }  

            // Check if user is online  
            if ($to_user['status'] === 'offline') {  
                // Send email notification  
                $email_subject = "New message from {$from_user['name']}";  
                $email_message = "  
                <html>  
                    <head>  
                        <title>New Message</title>  
                    </head>  
                    <body>  
                        <h2>You have a new message!</h2>  
                        <p><strong>From:</strong> {$from_user['name']}</p>  
                        <p><a href='" . BASE_URL . "/chat/{$from_user_id}'>View Message</a></p>  
                    </body>  
                </html>";  

                                Utils::sendEmail($to_user['email'], $email_subject, $email_message);
            }

            // Send notification via notification service
            $this->notificationService->sendNotification($to_user_id, [
                'type' => 'direct_message',
                'from_user_id' => $from_user_id,
                'from_user_name' => $from_user['name'],
                'title' => 'New Message',
                'body' => "You have a message from {$from_user['name']}"
            ]);

        } catch (Exception $e) {
            Utils::logError('Send direct message notification error', $e);
        }
    }

    /**
     * Send group message notification
     * @param int $group_id
     * @param int $sender_id
     * @return void
     */
    private function sendGroupMessageNotification($group_id, $sender_id) {
        try {
            $group = $this->chatModel->getGroupChatById($group_id);
            $sender = $this->userModel->getUserById($sender_id);

            if (!$group) {
                return;
            }

            // Get group members
            $members = $this->chatModel->getGroupMembers($group_id);

            foreach ($members as $member) {
                if ($member['user_id'] !== $sender_id) {
                    // Send notification
                    $this->notificationService->sendNotification($member['user_id'], [
                        'type' => 'group_message',
                        'group_id' => $group_id,
                        'group_name' => $group['group_name'],
                        'sender_name' => $sender['name'],
                        'title' => 'New Group Message',
                        'body' => "{$sender['name']} posted in {$group['group_name']}"
                    ]);
                }
            }

        } catch (Exception $e) {
            Utils::logError('Send group message notification error', $e);
        }
    }

    /**
     * Send group member notification
     * @param int $user_id
     * @param string $group_name
     * @param string $action
     * @return void
     */
    private function sendGroupMemberNotification($user_id, $group_name, $action) {
        try {
            $user = $this->userModel->getUserById($user_id);

            if (!$user) {
                return;
            }

            $message = '';
            if ($action === 'invited') {
                $message = "You have been invited to group '{$group_name}'";
            } elseif ($action === 'removed') {
                $message = "You have been removed from group '{$group_name}'";
            }

            // Send notification
            $this->notificationService->sendNotification($user_id, [
                'type' => 'group_notification',
                'action' => $action,
                'group_name' => $group_name,
                'title' => 'Group Notification',
                'body' => $message
            ]);

        } catch (Exception $e) {
            Utils::logError('Send group member notification error', $e);
        }
    }

    /**
     * Emit WebSocket event
     * @param string $event
     * @param array $data
     * @return void
     */
    private function emitWebSocketEvent($event, $data) {
        try {
            // This is a placeholder for WebSocket integration
            // You would typically use a WebSocket server like Ratchet or Socket.io
            
            // Example implementation with Redis pub/sub:
            if (function_exists('redis')) {
                $redis = redis();
                $redis->publish('chat:' . $event, json_encode($data));
            }

        } catch (Exception $e) {
            Utils::logError('Emit WebSocket event error', $e);
        }
    }

    // =====================================================
    // PINNED MESSAGES
    // =====================================================

    /**
     * Pin message
     * @return void
     */
    public function pinMessage() {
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
            if (empty($data['message_id'])) {
                Utils::sendValidationError(['message_id' => 'Message ID tidak valid']);
            }

            // Get message
            $message = $this->chatModel->getChatMessageById($data['message_id']);
            if (!$message) {
                Utils::sendError('Message tidak ditemukan', 404);
            }

            // Check permission for group messages
            if ($message['group_id']) {
                $member = $this->chatModel->getGroupMember($message['group_id'], $user_id);
                if (!$member || $member['role'] !== CHAT_MEMBER_ADMIN) {
                    Utils::sendError('Hanya admin yang bisa pin message', 403);
                }
            }

            // Pin message
            $result = $this->chatModel->pinMessage($data['message_id']);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::sendSuccess('Message berhasil di-pin');

        } catch (Exception $e) {
            Utils::logError('Pin message error', $e);
            Utils::sendError('Gagal pin message', 500);
        }
    }

    /**
     * Unpin message
     * @return void
     */
    public function unpinMessage() {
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
            if (empty($data['message_id'])) {
                Utils::sendValidationError(['message_id' => 'Message ID tidak valid']);
            }

            // Get message
            $message = $this->chatModel->getChatMessageById($data['message_id']);
            if (!$message) {
                Utils::sendError('Message tidak ditemukan', 404);
            }

            // Check permission
            if ($message['group_id']) {
                $member = $this->chatModel->getGroupMember($message['group_id'], $user_id);
                if (!$member || $member['role'] !== CHAT_MEMBER_ADMIN) {
                    Utils::sendError('Hanya admin yang bisa unpin message', 403);
                }
            }

            // Unpin message
            $result = $this->chatModel->unpinMessage($data['message_id']);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::sendSuccess('Message berhasil di-unpin');

        } catch (Exception $e) {
            Utils::logError('Unpin message error', $e);
            Utils::sendError('Gagal unpin message', 500);
        }
    }

    /**
     * Get pinned messages
     * @return void
     */
    public function getPinnedMessages() {
        try {
            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            $group_id = $_GET['group_id'] ?? null;
            if (!$group_id) {
                Utils::sendValidationError(['group_id' => 'Group ID tidak valid']);
            }

            // Check if user is group member
            $is_member = $this->chatModel->isGroupMember($group_id, $user_id);
            if (!$is_member) {
                Utils::sendError('Anda bukan member group ini', 403);
            }

            // Get pinned messages
            $pinned_messages = $this->chatModel->getPinnedMessages($group_id);

            // Enhance message data
            foreach ($pinned_messages as &$message) {
                $message['sender'] = $this->userModel->getUserById($message['sender_id']);
            }

            Utils::sendSuccess('Pinned messages retrieved', [
                'pinned_messages' => $pinned_messages,
                'total' => count($pinned_messages)
            ]);

        } catch (Exception $e) {
            Utils::logError('Get pinned messages error', $e);
            Utils::sendError('Gagal mengambil pinned messages', 500);
        }
    }

    // =====================================================
    // THREAD REPLIES
    // =====================================================

    /**
     * Reply to message in thread
     * @return void
     */
    public function replyInThread() {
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
            $validation = Validation::validateRequired($data, ['parent_message_id', 'message']);
            if (!$validation['valid']) {
                Utils::sendValidationError($validation['errors']);
            }

            if (empty($data['message'])) {
                Utils::sendValidationError(['message' => 'Message tidak boleh kosong']);
            }

            // Get parent message
            $parent_message = $this->chatModel->getChatMessageById($data['parent_message_id']);
            if (!$parent_message) {
                Utils::sendError('Parent message tidak ditemukan', 404);
            }

            // Create thread reply
            $reply_data = [
                'parent_message_id' => $data['parent_message_id'],
                'sender_id' => $user_id,
                'message_text' => $data['message'],
                'message_type' => CHAT_TYPE_TEXT,
                'created_at' => date('Y-m-d H:i:s')
            ];

            if ($parent_message['group_id']) {
                $reply_data['group_id'] = $parent_message['group_id'];
            }

            $result = $this->chatModel->createThreadReply($reply_data);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            // Emit WebSocket event
            $this->emitWebSocketEvent('thread_reply', [
                'parent_message_id' => $data['parent_message_id'],
                'reply_id' => $result['reply_id'],
                'sender_id' => $user_id
            ]);

            Utils::sendSuccess('Thread reply berhasil dibuat', [
                'reply_id' => $result['reply_id']
            ]);

        } catch (Exception $e) {
            Utils::logError('Reply in thread error', $e);
            Utils::sendError('Gagal membuat thread reply', 500);
        }
    }

    /**
     * Get thread replies
     * @return void
     */
    public function getThreadReplies() {
        try {
            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            $parent_message_id = $_GET['parent_message_id'] ?? null;
            if (!$parent_message_id) {
                Utils::sendValidationError(['parent_message_id' => 'Parent message ID tidak valid']);
            }

            $page = $_GET['page'] ?? 1;
            $limit = $_GET['limit'] ?? 20;

            // Validate pagination
            $pagination_validation = Validation::validatePagination($page, $limit);
            if (!$pagination_validation['valid']) {
                Utils::sendValidationError($pagination_validation['errors']);
            }

            $offset = ($page - 1) * $limit;

            // Get replies
            $replies = $this->chatModel->getThreadReplies($parent_message_id, $limit, $offset);
            $total = $this->chatModel->countThreadReplies($parent_message_id);

            // Enhance reply data
            foreach ($replies as &$reply) {
                $reply['sender'] = $this->userModel->getUserById($reply['sender_id']);
            }

            Utils::sendSuccess('Thread replies retrieved', [
                'replies' => $replies,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'pages' => ceil($total / $limit)
            ]);

        } catch (Exception $e) {
            Utils::logError('Get thread replies error', $e);
            Utils::sendError('Gagal mengambil thread replies', 500);
        }
    }

    // =====================================================
    // FORWARDED MESSAGES
    // =====================================================

    /**
     * Forward message
     * @return void
     */
    public function forwardMessage() {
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
            if (empty($data['message_id']) || empty($data['chat_type']) || empty($data['chat_id'])) {
                Utils::sendValidationError(['message_id' => 'Message ID tidak valid', 'chat_type' => 'Chat type tidak valid', 'chat_id' => 'Chat ID tidak valid']);
            }

            // Get original message
            $original_message = $this->chatModel->getChatMessageById($data['message_id']);
            if (!$original_message) {
                Utils::sendError('Original message tidak ditemukan', 404);
            }

            // Create forwarded message
            $forward_data = [
                'original_message_id' => $data['message_id'],
                'sender_id' => $user_id,
                'message_text' => $original_message['message_text'],
                'forwarded_from' => $original_message['sender_id'],
                'message_type' => $original_message['message_type'],
                'created_at' => date('Y-m-d H:i:s')
            ];

            if ($data['chat_type'] === 'direct') {
                $forward_data['recipient_id'] = $data['chat_id'];
                $result = $this->chatModel->createDirectMessage($forward_data);
            } else {
                $forward_data['group_id'] = $data['chat_id'];
                $result = $this->chatModel->createGroupMessage($forward_data);
            }

            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::logActivity("User ID {$user_id} forwarded message ID {$data['message_id']}");

            Utils::sendSuccess('Message berhasil diteruskan', [
                'forwarded_message_id' => $result['message_id']
            ]);

        } catch (Exception $e) {
            Utils::logError('Forward message error', $e);
            Utils::sendError('Gagal meneruskan message', 500);
        }
    }

    // =====================================================
    // CHAT STATISTICS
    // =====================================================

    /**
     * Get chat statistics
     * @return void
     */
    public function getChatStats() {
        try {
            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            // Get statistics
            $total_conversations = $this->chatModel->countUserConversations($user_id);
            $total_groups = $this->chatModel->countUserGroupChats($user_id);
            $total_messages = $this->chatModel->countUserMessages($user_id);
            $unread_messages = $this->chatModel->countUnreadDirectMessages($user_id) + $this->chatModel->countUnreadGroupMessages($user_id);

            // Get most active contacts (last 7 days)
            $active_contacts = $this->chatModel->getMostActiveContacts($user_id, 7, 5);

            // Get message frequency (last 30 days)
            $message_frequency = $this->chatModel->getMessageFrequency($user_id, 30);

            Utils::sendSuccess('Chat statistics retrieved', [
                'total_conversations' => $total_conversations,
                'total_groups' => $total_groups,
                'total_messages' => $total_messages,
                'unread_messages' => $unread_messages,
                'active_contacts' => $active_contacts,
                'message_frequency' => $message_frequency
            ]);

        } catch (Exception $e) {
            Utils::logError('Get chat stats error', $e);
            Utils::sendError('Gagal mengambil chat statistics', 500);
        }
    }

    // =====================================================
    // EXPORT CHAT
    // =====================================================

    /**
     * Export conversation
     * @return void
     */
    public function exportConversation() {
        try {
            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            $other_user_id = $_GET['user_id'] ?? null;
            $format = $_GET['format'] ?? 'pdf'; // pdf, txt, html

            if (!$other_user_id) {
                Utils::sendValidationError(['user_id' => 'User ID tidak valid']);
            }

            // Get conversation
            $messages = $this->chatModel->getAllDirectMessages($user_id, $other_user_id);
            if (empty($messages)) {
                Utils::sendError('Tidak ada messages untuk diexport', 400);
            }

            $other_user = $this->userModel->getUserById($other_user_id);

            if ($format === 'txt') {
                // Export as text file
                $content = "Conversation between you and {$other_user['name']}\n";
                $content .= "Exported: " . date('Y-m-d H:i:s') . "\n";
                $content .= str_repeat("-", 80) . "\n\n";

                foreach ($messages as $message) {
                    $sender = $message['sender_id'] === $user_id ? 'You' : $other_user['name'];
                    $content .= "[{$message['created_at']}] {$sender}: {$message['message_text']}\n";
                }

                $filename = 'conversation_' . $other_user_id . '_' . date('Y-m-d') . '.txt';
                header('Content-Type: text/plain');
                header('Content-Disposition: attachment; filename="' . $filename . '"');
                echo $content;

            } elseif ($format === 'html') {
                // Export as HTML file
                $content = "
                <html>
                <head>
                    <title>Conversation Export</title>
                    <style>
                        body { font-family: Arial; margin: 20px; }
                        .message { margin: 10px 0; padding: 10px; border-radius: 5px; }
                        .sent { background-color: #e3f2fd; text-align: right; }
                        .received { background-color: #f5f5f5; text-align: left; }
                        .time { font-size: 0.8em; color: #999; }
                    </style>
                </head>
                <body>
                    <h1>Conversation with {$other_user['name']}</h1>
                    <p>Exported: " . date('Y-m-d H:i:s') . "</p>
                ";

                foreach ($messages as $message) {
                    $class = $message['sender_id'] === $user_id ? 'sent' : 'received';
                    $sender = $message['sender_id'] === $user_id ? 'You' : $other_user['name'];
                    $content .= "
                    <div class='message {$class}'>
                        <strong>{$sender}</strong>
                        <p>{$message['message_text']}</p>
                        <div class='time'>{$message['created_at']}</div>
                    </div>
                    ";
                }

                $content .= "
                </body>
                </html>
                ";

                $filename = 'conversation_' . $other_user_id . '_' . date('Y-m-d') . '.html';
                header('Content-Type: text/html');
                header('Content-Disposition: attachment; filename="' . $filename . '"');
                echo $content;

            } elseif ($format === 'pdf') {
                // Export as PDF
                $pdf_helper = new PDFHelper();
                $pdf_helper->setTitle("Conversation with {$other_user['name']}");
                $pdf_helper->addText("Conversation with {$other_user['name']}");
                $pdf_helper->addText("Exported: " . date('Y-m-d H:i:s'));
                $pdf_helper->addText("");

                foreach ($messages as $message) {
                    $sender = $message['sender_id'] === $user_id ? 'You' : $other_user['name'];
                    $pdf_helper->addText("[{$message['created_at']}] {$sender}:");
                    $pdf_helper->addText($message['message_text']);
                    $pdf_helper->addText("");
                }

                $filename = 'conversation_' . $other_user_id . '_' . date('Y-m-d') . '.pdf';
                $pdf_helper->download($filename);
            }

            Utils::logActivity("User ID {$user_id} exported conversation with User ID {$other_user_id}");
            exit;

        } catch (Exception $e) {
            Utils::logError('Export conversation error', $e);
            Utils::sendError('Gagal export conversation', 500);
        }
    }

    // =====================================================
    // SCHEDULED MESSAGES
    // =====================================================

    /**
     * Schedule message
     * @return void
     */
    public function scheduleMessage() {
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
            $validation = Validation::validateRequired($data, ['message', 'scheduled_time', 'chat_type', 'chat_id']);
            if (!$validation['valid']) {
                Utils::sendValidationError($validation['errors']);
            }

            // Validate scheduled time
            if (!strtotime($data['scheduled_time'])) {
                Utils::sendValidationError(['scheduled_time' => 'Invalid datetime']);
            }

            $scheduled_time = new DateTime($data['scheduled_time']);
            $now = new DateTime();

            if ($scheduled_time < $now) {
                Utils::sendValidationError(['scheduled_time' => 'Scheduled time must be in the future']);
            }

            // Schedule message
            $schedule_data = [
                'user_id' => $user_id,
                'message_text' => $data['message'],
                'chat_type' => $data['chat_type'],
                'chat_id' => $data['chat_id'],
                'scheduled_time' => $data['scheduled_time'],
                'status' => 'scheduled'
            ];

            $result = $this->chatModel->scheduleMessage($schedule_data);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::logActivity("User ID {$user_id} scheduled message");

            Utils::sendSuccess('Message berhasil dijadwalkan', [
                'scheduled_message_id' => $result['scheduled_message_id'],
                'scheduled_time' => $data['scheduled_time']
            ]);

        } catch (Exception $e) {
            Utils::logError('Schedule message error', $e);
            Utils::sendError('Gagal menjadwalkan message', 500);
        }
    }

    /**
     * Get scheduled messages
     * @return void
     */
    public function getScheduledMessages() {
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

            // Get scheduled messages
            $messages = $this->chatModel->getScheduledMessages($user_id, $limit, $offset);
            $total = $this->chatModel->countScheduledMessages($user_id);

            Utils::sendSuccess('Scheduled messages retrieved', [
                'messages' => $messages,
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'pages' => ceil($total / $limit)
            ]);

        } catch (Exception $e) {
            Utils::logError('Get scheduled messages error', $e);
            Utils::sendError('Gagal mengambil scheduled messages', 500);
        }
    }

    /**
     * Cancel scheduled message
     * @return void
     */
    public function cancelScheduledMessage() {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
                Utils::sendError('Method tidak diizinkan', 405);
            }

            $user_id = $this->authController->getUserIdFromToken();
            if (!$user_id) {
                Utils::sendError('Token tidak valid', 401);
            }

            $scheduled_message_id = $_GET['scheduled_message_id'] ?? null;
            if (!$scheduled_message_id) {
                Utils::sendValidationError(['scheduled_message_id' => 'Scheduled message ID tidak valid']);
            }

            // Get scheduled message
            $message = $this->chatModel->getScheduledMessageById($scheduled_message_id);
            if (!$message) {
                Utils::sendError('Scheduled message tidak ditemukan', 404);
            }

            // Check if user is owner
            if ($message['user_id'] !== $user_id) {
                Utils::sendError('Anda hanya bisa cancel scheduled message sendiri', 403);
            }

            // Cancel message
            $result = $this->chatModel->cancelScheduledMessage($scheduled_message_id);
            if (!$result['success']) {
                Utils::sendError($result['message'], 400);
            }

            Utils::sendSuccess('Scheduled message berhasil dibatalkan');

        } catch (Exception $e) {
            Utils::logError('Cancel scheduled message error', $e);
            Utils::sendError('Gagal membatalkan scheduled message', 500);
        }
    }
}

?>