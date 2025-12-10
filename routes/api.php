<?php  
/**  
 * SkillSync - API Routes  
 * Routing untuk API real-time, WebSocket, dan AJAX requests  
 */  

class APIRouter {  
    private $conn;  
    private $handlers = [];  

    public function __construct($conn) {  
        $this->conn = $conn;  
    }  

    /**  
     * Register WebSocket endpoint  
     * @param string $endpoint  
     * @param string $handler  
     * @return void  
     */  
    public function websocket($endpoint, $handler) {  
        $this->handlers['websocket'][$endpoint] = $handler;  
    }  

    /**  
     * Register AJAX endpoint  
     * @param string $method  
     * @param string $endpoint  
     * @param string $handler  
     * @return void  
     */  
    public function ajax($method, $endpoint, $handler) {  
        $this->handlers['ajax'][strtoupper($method)][$endpoint] = $handler;  
    }  

    /**  
     * Register Server-Sent Events endpoint  
     * @param string $endpoint  
     * @param string $handler  
     * @return void  
     */  
    public function sse($endpoint, $handler) {  
        $this->handlers['sse'][$endpoint] = $handler;  
    }  

    /**  
     * Handle WebSocket connection  
     * @param string $endpoint  
     * @param object $connection  
     * @param array $data  
     * @return void  
     */  
    public function handleWebSocket($endpoint, $connection, $data) {  
        if (isset($this->handlers['websocket'][$endpoint])) {  
            $handler = $this->handlers['websocket'][$endpoint];  
            list($controller, $method) = explode('@', $handler);  
            
            $controllerClass = $controller . 'Controller';  
            $controllerInstance = new $controllerClass($this->conn);  
            
            call_user_func_array([$controllerInstance, $method], [$connection, $data]);  
        }  
    }  

    /**  
     * Handle AJAX request  
     * @param string $method  
     * @param string $endpoint  
     * @param array $data  
     * @return void  
     */  
    public function handleAJAX($method, $endpoint, $data) {  
        $method = strtoupper($method);  
        
        if (isset($this->handlers['ajax'][$method][$endpoint])) {  
            $handler = $this->handlers['ajax'][$method][$endpoint];  
            list($controller, $controllerMethod) = explode('@', $handler);  
            
            $controllerClass = $controller . 'Controller';  
            $controllerInstance = new $controllerClass($this->conn);  
            
            // Set POST data for AJAX  
            $_POST = array_merge($_POST, $data);  
            
            call_user_func([$controllerInstance, $controllerMethod]);  
        } else {  
            Utils::sendError('API endpoint tidak ditemukan', 404);  
        }  
    }  

    /**  
     * Handle Server-Sent Events  
     * @param string $endpoint  
     * @param array $data  
     * @return void  
     */  
    public function handleSSE($endpoint, $data) {  
        if (isset($this->handlers['sse'][$endpoint])) {  
            $handler = $this->handlers['sse'][$endpoint];  
            list($controller, $method) = explode('@', $handler);  
            
            $controllerClass = $controller . 'Controller';  
            $controllerInstance = new $controllerClass($this->conn);  
            
            // Set SSE headers  
            header('Content-Type: text/event-stream');  
            header('Cache-Control: no-cache');  
            header('X-Accel-Buffering: no');  
            
            call_user_func([$controllerInstance, $method]);  
        }  
    }  
}  

// =====================================================  
// WEBSOCKET ENDPOINTS  
// =====================================================  

$apiRouter = new APIRouter($conn);  

// Chat WebSocket  
$apiRouter->websocket('/chat/messages', 'ChatController@handleWebSocketMessage');  
$apiRouter->websocket('/chat/typing', 'ChatController@handleTypingIndicator');  
$apiRouter->websocket('/chat/user-status', 'ChatController@handleUserStatusChange');  
$apiRouter->websocket('/chat/group-notification', 'ChatController@handleGroupNotification');  

// Task WebSocket
$apiRouter->websocket('/tasks/update', 'TaskController@handleTaskUpdate');
$apiRouter->websocket('/tasks/status-change', 'TaskController@handleStatusChange');
$apiRouter->websocket('/tasks/progress', 'TaskController@handleProgressUpdate');
$apiRouter->websocket('/tasks/assignment', 'TaskController@handleTaskAssignment');
$apiRouter->websocket('/tasks/comment', 'TaskController@handleTaskComment');

// Project WebSocket
$apiRouter->websocket('/projects/update', 'ProjectController@handleProjectUpdate');
$apiRouter->websocket('/projects/milestone', 'ProjectController@handleMilestoneUpdate');
$apiRouter->websocket('/projects/team-update', 'ProjectController@handleTeamUpdate');

// Notification WebSocket
$apiRouter->websocket('/notifications/alert', 'NotificationController@handleNotificationAlert');
$apiRouter->websocket('/notifications/broadcast', 'NotificationController@handleBroadcast');

// Collaboration WebSocket
$apiRouter->websocket('/collaboration/document', 'CollaborationController@handleDocumentUpdate');
$apiRouter->websocket('/collaboration/cursor', 'CollaborationController@handleCursorPosition');
$apiRouter->websocket('/collaboration/mention', 'CollaborationController@handleMention');

// Real-time Analytics
$apiRouter->websocket('/analytics/live', 'AnalyticsController@handleLiveAnalytics');

// =====================================================
// AJAX ENDPOINTS - CHAT
// =====================================================

// Direct Message AJAX
$apiRouter->ajax('POST', '/ajax/chat/send-message', 'ChatController@ajaxSendMessage');
$apiRouter->ajax('GET', '/ajax/chat/messages', 'ChatController@ajaxGetMessages');
$apiRouter->ajax('PUT', '/ajax/chat/messages/:id', 'ChatController@ajaxEditMessage');
$apiRouter->ajax('DELETE', '/ajax/chat/messages/:id', 'ChatController@ajaxDeleteMessage');
$apiRouter->ajax('POST', '/ajax/chat/messages/:id/react', 'ChatController@ajaxAddReaction');
$apiRouter->ajax('DELETE', '/ajax/chat/messages/:id/react', 'ChatController@ajaxRemoveReaction');
$apiRouter->ajax('POST', '/ajax/chat/mark-read', 'ChatController@ajaxMarkAsRead');
$apiRouter->ajax('GET', '/ajax/chat/unread', 'ChatController@ajaxGetUnreadCount');

// Group Chat AJAX
$apiRouter->ajax('POST', '/ajax/chat/group/send', 'ChatController@ajaxSendGroupMessage');
$apiRouter->ajax('GET', '/ajax/chat/group/:id/messages', 'ChatController@ajaxGetGroupMessages');
$apiRouter->ajax('POST', '/ajax/chat/group/create', 'ChatController@ajaxCreateGroup');
$apiRouter->ajax('PUT', '/ajax/chat/group/:id', 'ChatController@ajaxUpdateGroup');
$apiRouter->ajax('DELETE', '/ajax/chat/group/:id', 'ChatController@ajaxDeleteGroup');
$apiRouter->ajax('GET', '/ajax/chat/group/:id/members', 'ChatController@ajaxGetMembers');
$apiRouter->ajax('POST', '/ajax/chat/group/:id/add-member', 'ChatController@ajaxAddMember');
$apiRouter->ajax('DELETE', '/ajax/chat/group/:id/remove-member', 'ChatController@ajaxRemoveMember');

// User Status AJAX
$apiRouter->ajax('POST', '/ajax/chat/status', 'ChatController@ajaxUpdateStatus');
$apiRouter->ajax('GET', '/ajax/chat/user/:id/status', 'ChatController@ajaxGetUserStatus');

// Typing Indicator AJAX
$apiRouter->ajax('POST', '/ajax/chat/typing', 'ChatController@ajaxSendTypingIndicator');

// File Upload AJAX
$apiRouter->ajax('POST', '/ajax/chat/upload', 'ChatController@ajaxUploadFile');
$apiRouter->ajax('GET', '/ajax/chat/files', 'ChatController@ajaxGetFiles');
$apiRouter->ajax('DELETE', '/ajax/chat/files/:id', 'ChatController@ajaxDeleteFile');

// Search Messages AJAX
$apiRouter->ajax('GET', '/ajax/chat/search', 'ChatController@ajaxSearchMessages');

// Pinned Messages AJAX
$apiRouter->ajax('POST', '/ajax/chat/pin-message', 'ChatController@ajaxPinMessage');
$apiRouter->ajax('DELETE', '/ajax/chat/pin-message/:id', 'ChatController@ajaxUnpinMessage');
$apiRouter->ajax('GET', '/ajax/chat/pinned', 'ChatController@ajaxGetPinnedMessages');

// Thread Replies AJAX
$apiRouter->ajax('POST', '/ajax/chat/thread-reply', 'ChatController@ajaxReplyInThread');
$apiRouter->ajax('GET', '/ajax/chat/thread/:id', 'ChatController@ajaxGetThread');

// =====================================================
// AJAX ENDPOINTS - TASKS
// =====================================================

// Task AJAX
$apiRouter->ajax('GET', '/ajax/tasks', 'TaskController@ajaxGetTasks');
$apiRouter->ajax('POST', '/ajax/tasks', 'TaskController@ajaxCreateTask');
$apiRouter->ajax('PUT', '/ajax/tasks/:id', 'TaskController@ajaxUpdateTask');
$apiRouter->ajax('DELETE', '/ajax/tasks/:id', 'TaskController@ajaxDeleteTask');

// Task Status & Progress AJAX
$apiRouter->ajax('POST', '/ajax/tasks/:id/status', 'TaskController@ajaxUpdateStatus');
$apiRouter->ajax('POST', '/ajax/tasks/:id/progress', 'TaskController@ajaxUpdateProgress');
$apiRouter->ajax('POST', '/ajax/tasks/:id/priority', 'TaskController@ajaxUpdatePriority');

// Task Assignment AJAX
$apiRouter->ajax('POST', '/ajax/tasks/:id/assign', 'TaskController@ajaxAssignTask');
$apiRouter->ajax('DELETE', '/ajax/tasks/:id/unassign/:user_id', 'TaskController@ajaxUnassignTask');
$apiRouter->ajax('POST', '/ajax/tasks/:id/assign-me', 'TaskController@ajaxAssignToMe');

// Task Comments AJAX
$apiRouter->ajax('GET', '/ajax/tasks/:id/comments', 'TaskController@ajaxGetComments');
$apiRouter->ajax('POST', '/ajax/tasks/:id/comment', 'TaskController@ajaxAddComment');
$apiRouter->ajax('PUT', '/ajax/tasks/:id/comment/:cid', 'TaskController@ajaxEditComment');
$apiRouter->ajax('DELETE', '/ajax/tasks/:id/comment/:cid', 'TaskController@ajaxDeleteComment');

// Task Attachments AJAX
$apiRouter->ajax('POST', '/ajax/tasks/:id/attach', 'TaskController@ajaxAttachFile');
$apiRouter->ajax('DELETE', '/ajax/tasks/:id/attach/:aid', 'TaskController@ajaxDetachFile');
$apiRouter->ajax('GET', '/ajax/tasks/:id/attachments', 'TaskController@ajaxGetAttachments');

// Task Dependencies AJAX
$apiRouter->ajax('POST', '/ajax/tasks/:id/dependency', 'TaskController@ajaxAddDependency');
$apiRouter->ajax('DELETE', '/ajax/tasks/:id/dependency/:did', 'TaskController@ajaxRemoveDependency');

// Bulk Operations AJAX
$apiRouter->ajax('POST', '/ajax/tasks/bulk/status', 'TaskController@ajaxBulkUpdateStatus');
$apiRouter->ajax('POST', '/ajax/tasks/bulk/assign', 'TaskController@ajaxBulkAssign');
$apiRouter->ajax('POST', '/ajax/tasks/bulk/delete', 'TaskController@ajaxBulkDelete');

// =====================================================
// AJAX ENDPOINTS - PROJECTS
// =====================================================

// Project AJAX
$apiRouter->ajax('GET', '/ajax/projects', 'ProjectController@ajaxGetProjects');
$apiRouter->ajax('POST', '/ajax/projects', 'ProjectController@ajaxCreateProject');
$apiRouter->ajax('PUT', '/ajax/projects/:id', 'ProjectController@ajaxUpdateProject');
$apiRouter->ajax('DELETE', '/ajax/projects/:id', 'ProjectController@ajaxDeleteProject');

// Project Timeline AJAX
$apiRouter->ajax('GET', '/ajax/projects/:id/timeline', 'ProjectController@ajaxGetTimeline');
$apiRouter->ajax('GET', '/ajax/projects/:id/milestones', 'ProjectController@ajaxGetMilestones');
$apiRouter->ajax('POST', '/ajax/projects/:id/milestone', 'ProjectController@ajaxAddMilestone');
$apiRouter->ajax('PUT', '/ajax/projects/:id/milestone/:mid', 'ProjectController@ajaxUpdateMilestone');

// Project Members AJAX
$apiRouter->ajax('GET', '/ajax/projects/:id/members', 'ProjectController@ajaxGetMembers');
$apiRouter->ajax('POST', '/ajax/projects/:id/add-member', 'ProjectController@ajaxAddMember');
$apiRouter->ajax('DELETE', '/ajax/projects/:id/remove-member/:uid', 'ProjectController@ajaxRemoveMember');

// Project Files AJAX
$apiRouter->ajax('POST', '/ajax/projects/:id/upload', 'ProjectController@ajaxUploadFile');
$apiRouter->ajax('GET', '/ajax/projects/:id/files', 'ProjectController@ajaxGetFiles');
$apiRouter->ajax('DELETE', '/ajax/projects/:id/file/:fid', 'ProjectController@ajaxDeleteFile');

// =====================================================
// AJAX ENDPOINTS - NOTIFICATIONS
// =====================================================

$apiRouter->ajax('GET', '/ajax/notifications', 'NotificationController@ajaxGetNotifications');
$apiRouter->ajax('POST', '/ajax/notifications/:id/read', 'NotificationController@ajaxMarkAsRead');
$apiRouter->ajax('POST', '/ajax/notifications/read-all', 'NotificationController@ajaxMarkAllAsRead');
$apiRouter->ajax('DELETE', '/ajax/notifications/:id', 'NotificationController@ajaxDeleteNotification');
$apiRouter->ajax('GET', '/ajax/notifications/count', 'NotificationController@ajaxGetUnreadCount');

// =====================================================
// AJAX ENDPOINTS - EVALUATIONS
// =====================================================

// Evaluation AJAX
$apiRouter->ajax('GET', '/ajax/evaluations', 'EvaluationController@ajaxGetEvaluations');
$apiRouter->ajax('POST', '/ajax/evaluations', 'EvaluationController@ajaxCreateEvaluation');
$apiRouter->ajax('POST', '/ajax/evaluations/:id/submit', 'EvaluationController@ajaxSubmitEvaluation');
$apiRouter->ajax('POST', '/ajax/evaluations/:id/review', 'EvaluationController@ajaxReviewEvaluation');

// Performance Goals AJAX
$apiRouter->ajax('GET', '/ajax/evaluations/goals', 'EvaluationController@ajaxGetGoals');
$apiRouter->ajax('POST', '/ajax/evaluations/goals', 'EvaluationController@ajaxCreateGoal');
$apiRouter->ajax('POST', '/ajax/evaluations/goals/:id/progress', 'EvaluationController@ajaxUpdateGoalProgress');
$apiRouter->ajax('POST', '/ajax/evaluations/goals/:id/milestone', 'EvaluationController@ajaxAddMilestone');

// 360 Feedback AJAX
$apiRouter->ajax('GET', '/ajax/evaluations/feedback', 'EvaluationController@ajaxGetFeedback');
$apiRouter->ajax('POST', '/ajax/evaluations/feedback', 'EvaluationController@ajaxCreateFeedback');
$apiRouter->ajax('POST', '/ajax/evaluations/feedback/:id/acknowledge', 'EvaluationController@ajaxAcknowledgeFeedback');

// =====================================================
// AJAX ENDPOINTS - USERS
// =====================================================

$apiRouter->ajax('GET', '/ajax/users', 'UserController@ajaxGetUsers');
$apiRouter->ajax('POST', '/ajax/users/:id/profile', 'UserController@ajaxUpdateProfile');
$apiRouter->ajax('POST', '/ajax/users/:id/avatar', 'UserController@ajaxUploadAvatar');
$apiRouter->ajax('POST', '/ajax/users/:id/status', 'UserController@ajaxUpdateStatus');
$apiRouter->ajax('GET', '/ajax/users/search', 'UserController@ajaxSearchUsers');

// =====================================================
// SERVER-SENT EVENTS (SSE) ENDPOINTS
// =====================================================

// Real-time Chat SSE
$apiRouter->sse('/sse/chat/messages', 'ChatController@sseMessages');
$apiRouter->sse('/sse/chat/typing', 'ChatController@sseTypingIndicator');
$apiRouter->sse('/sse/chat/notifications', 'ChatController@sseNotifications');

// Real-time Task Updates SSE
$apiRouter->sse('/sse/tasks/updates', 'TaskController@sseTaskUpdates');
$apiRouter->sse('/sse/tasks/assignments', 'TaskController@sseAssignmentUpdates');
$apiRouter->sse('/sse/tasks/status-changes', 'TaskController@sseStatusChanges');

// Real-time Project Updates SSE
$apiRouter->sse('/sse/projects/updates', 'ProjectController@sseProjectUpdates');
$apiRouter->sse('/sse/projects/milestones', 'ProjectController@sseMilestoneUpdates');

// Real-time Notifications SSE
$apiRouter->sse('/sse/notifications', 'NotificationController@sseNotifications');

// Real-time User Activity SSE
$apiRouter->sse('/sse/activity', 'ActivityController@sseActivity');

// Real-time Analytics SSE
$apiRouter->sse('/sse/analytics/live', 'AnalyticsController@sseLiveAnalytics');
$apiRouter->sse('/sse/analytics/dashboard', 'AnalyticsController@sseDashboardUpdates');

// =====================================================
// REAL-TIME DATA HANDLERS
// =====================================================

/**
 * Handle incoming WebSocket messages
 */
if ($_SERVER['REQUEST_METHOD'] === 'WEBSOCKET') {
    $endpoint = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Get connection object (from WebSocket server)
    global $connection;
    
    $apiRouter->handleWebSocket($endpoint, $connection, $data);
}

/**
 * Handle incoming AJAX requests
 */
if (isset($_POST['_ajax']) || isset($_GET['_ajax'])) {
    $method = $_SERVER['REQUEST_METHOD'];
    $endpoint = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $endpoint = str_replace('/ajax', '', $endpoint);
    
    $data = ($_SERVER['REQUEST_METHOD'] === 'GET') ? $_GET : $_POST;
    
    $apiRouter->handleAJAX($method, $endpoint, $data);
}

/**
 * Handle Server-Sent Events (SSE)
 */
if (strpos($_SERVER['REQUEST_URI'], '/sse/') !== false) {
    $endpoint = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $data = $_GET;
    
    $apiRouter->handleSSE($endpoint, $data);
}

// =====================================================
// BROADCAST HELPER CLASS
// =====================================================

class Broadcast {
    private static $conn;
    private static $redis;

    public static function initialize($conn, $redis = null) {
        self::$conn = $conn;
        self::$redis = $redis;
    }

    /**
     * Broadcast to specific user
     * @param int $user_id
     * @param array $data
     * @return void
     */
    public static function toUser($user_id, $data) {
        if (self::$redis) {
            self::$redis->publish("user_" . $user_id, json_encode($data));
        }
        
        // Store in database for offline users
        $sql = "INSERT INTO notifications (user_id, type, data, created_at) 
                VALUES (?, ?, ?, ?)";
        $stmt = self::$conn->prepare($sql);
        $stmt->bind_param('isss', $user_id, $data['type'], json_encode($data), date('Y-m-d H:i:s'));
        $stmt->execute();
    }

    /**
     * Broadcast to group
     * @param int $group_id
     * @param array $data
     * @return void
     */
    public static function toGroup($group_id, $data) {
        if (self::$redis) {
            self::$redis->publish("group_" . $group_id, json_encode($data));
        }
    }

    /**
     * Broadcast to project
     * @param int $project_id
     * @param array $data
     * @return void
     */
    public static function toProject($project_id, $data) {
        if (self::$redis) {
            self::$redis->publish("project_" . $project_id, json_encode($data));
        }
    }

    /**
     * Broadcast to team
     * @param int $team_id
     * @param array $data
     * @return void
     */
    public static function toTeam($team_id, $data) {
        if (self::$redis) {
            self::$redis->publish("team_" . $team_id, json_encode($data));
        }
    }

    /**
     * Broadcast to all connected users
     * @param array $data
     * @return void
     */
    public static function toAll($data) {
        if (self::$redis) {
            self::$redis->publish("broadcast", json_encode($data));
        }
    }

    /**
     * Broadcast to department
     * @param int $department_id
     * @param array $data
     * @return void
     */
    public static function toDepartment($department_id, $data) {
        if (self::$redis) {
            self::$redis->publish("department_" . $department_id, json_encode($data));
        }
    }
}

// =====================================================
// MESSAGE QUEUE FOR ASYNC OPERATIONS
// =====================================================

class MessageQueue {
    private static $conn;

    public static function initialize($conn) {
        self::$conn = $conn;
    }

    /**
     * Add message to queue
     * @param string $type
     * @param array $payload
     * @return bool
     */
    public static function enqueue($type, $payload) {
        $sql = "INSERT INTO message_queue (type, payload, status, created_at) 
                VALUES (?, ?, ?, ?)";
        $stmt = self::$conn->prepare($sql);
        $status = 'pending';
        $created_at = date('Y-m-d H:i:s');
        
        $stmt->bind_param('ssss', $type, json_encode($payload), $status, $created_at);
        return $stmt->execute();
    }

    /**
     * Process queue
     * @return void
     */
    public static function process() {
        $sql = "SELECT id, type, payload FROM message_queue 
                WHERE status = 'pending' 
                ORDER BY created_at ASC 
                LIMIT 10";
        
        $result = self::$conn->query($sql);
        
        while ($row = $result->fetch_assoc()) {
            $payload = json_decode($row['payload'], true);
            
            // Process based on type
            self::processMessage($row['type'], $payload, $row['id']);
        }
    }

    /**
     * Process individual message
     * @param string $type
     * @param array $payload
     * @param int $id
     * @return void
     */
    private static function processMessage($type, $payload, $id) {
        try {
            switch ($type) {
                case 'send_email':
                    Utils::sendEmail($payload['email'], $payload['subject'], $payload['body']);
                    break;
                case 'generate_report':
                    ReportGenerator::generate($payload);
                    break;
                case 'export_data':
                    DataExporter::export($payload);
                    break;
                case 'send_notification':
                    Broadcast::toUser($payload['user_id'], $payload['data']);
                    break;
                case 'update_analytics':
                    AnalyticsEngine::update($payload);
                    break;
            }
            
            // Mark as completed
            $sql = "UPDATE message_queue SET status = 'completed', updated_at = ? WHERE id = ?";
            $stmt = self::$conn->prepare($sql);
            $updated_at = date('Y-m-d H:i:s');
            $stmt->bind_param('si', $updated_at, $id);
            $stmt->execute();
            
        } catch (Exception $e) {
            // Mark as failed
            $sql = "UPDATE message_queue SET status = 'failed', error = ?, updated_at = ? WHERE id = ?";
            $stmt = self::$conn->prepare($sql);
            $error = $e->getMessage();
            $updated_at = date('Y-m-d H:i:s');
            $stmt->bind_param('ssi', $error, $updated_at, $id);
            $stmt->execute();
        }
    }

    /**
     * Get queue stats
     * @return array
     */
    public static function getStats() {
        $sql = "SELECT status, COUNT(*) as count FROM message_queue GROUP BY status";
        $result = self::$conn->query($sql);
        
        $stats = [];
        while ($row = $result->fetch_assoc()) {
            $stats[$row['status']] = $row['count'];
        }
        
        return $stats;
    }
}

// =====================================================
// RATE LIMITING FOR API
// =====================================================

class RateLimiter {
    private static $conn;
    private static $redis;

    public static function initialize($conn, $redis = null) {
        self::$conn = $conn;
        self::$redis = $redis;
    }

    /**
     * Check if request is allowed
     * @param int $user_id
     * @param string $endpoint
     * @param int $max_requests
     * @param int $window_seconds
     * @return bool
     */
    public static function isAllowed($user_id, $endpoint, $max_requests = 60, $window_seconds = 60) {
        $key = "rate_limit:" . $user_id . ":" . $endpoint;
        
        if (self::$redis) {
            $current = self::$redis->incr($key);
            
            if ($current === 1) {
                self::$redis->expire($key, $window_seconds);
            }
            
            return $current <= $max_requests;
        } else {
            // Fallback to database
            $sql = "SELECT COUNT(*) as count FROM api_requests 
                    WHERE user_id = ? AND endpoint = ? 
                    AND created_at > DATE_SUB(NOW(), INTERVAL ? SECOND)";
            
            $stmt = self::$conn->prepare($sql);
            $stmt->bind_param('isi', $user_id, $endpoint, $window_seconds);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            
            if ($row['count'] < $max_requests) {
                $sql = "INSERT INTO api_requests (user_id, endpoint, created_at) VALUES (?, ?, ?)";
                $stmt = self::$conn->prepare($sql);
                $created_at = date('Y-m-d H:i:s');
                $stmt->bind_param('iss', $user_id, $endpoint, $created_at);
                $stmt->execute();
                
                return true;
            }
            
            return false;
        }
    }

    /**
     * Get remaining requests
     * @param int $user_id
     * @param string $endpoint
     * @param int $max_requests
     * @param int $window_seconds
     * @return int
     */
    public static function getRemaining($user_id, $endpoint, $max_requests = 60, $window_seconds = 60) {
        $key = "rate_limit:" . $user_id . ":" . $endpoint;
        
        if (self::$redis) {
            $current = self::$redis->get($key) ?? 0;
            return max(0, $max_requests - $current);
        } else {
            $sql = "SELECT COUNT(*) as count FROM api_requests 
                    WHERE user_id = ? AND endpoint = ? 
                    AND created_at > DATE_SUB(NOW(), INTERVAL ? SECOND)";
            
            $stmt = self::$conn->prepare($sql);
            $stmt->bind_param('isi', $user_id, $endpoint, $window_seconds);
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            
            return max(0, $max_requests - $row['count']);
        }
    }
}

// =====================================================
// API MIDDLEWARE
// =====================================================

class APIMiddleware {
    private static $conn;

    public static function initialize($conn) {
        self::$conn = $conn;
    }

    /**
     * Check authentication
     * @return array|null
     */
    public static function checkAuth() {
        $headers = getallheaders();
        
        if (!isset($headers['Authorization'])) {
            return null;
        }

        $auth = $headers['Authorization'];
        if (strpos($auth, 'Bearer ') !== 0) {
            return null;
        }

        $token = substr($auth, 7);
        
        // Verify token (using JWT or similar)
        $authController = new AuthController(self::$conn);
        $user_id = $authController->getUserIdFromToken($token);
        
        if (!$user_id) {
            return null;
        }

        return ['user_id' => $user_id];
    }

    /**
     * Check rate limiting
     * @param int $user_id
     * @param string $endpoint
     * @return bool
     */
    public static function checkRateLimit($user_id, $endpoint) {
        return RateLimiter::isAllowed($user_id, $endpoint);
    }

    /**
     * Check permissions
     * @param int $user_id
     * @param string $resource
     * @param string $action
     * @return bool
     */
    public static function checkPermission($user_id, $resource, $action) {
        $sql = "SELECT role FROM users WHERE id = ?";
        $stmt = self::$conn->prepare($sql);
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        
        // Define permissions based on role
        $permissions = [
            ROLE_ADMIN => ['*'],
            ROLE_MANAGER => ['projects', 'tasks', 'team', 'evaluations'],
            ROLE_EMPLOYEE => ['tasks', 'chat', 'evaluations'],
            ROLE_HR => ['evaluations', 'users', 'analytics']
        ];
        
        $role = $user['role'] ?? ROLE_EMPLOYEE;
        $allowed = $permissions[$role] ?? [];
        
        return in_array('*', $allowed) || in_array($resource, $allowed);
    }
}

// =====================================================
// GLOBAL API SETUP
// =====================================================

// Initialize components
Broadcast::initialize($conn, $redis ?? null);
MessageQueue::initialize($conn);
RateLimiter::initialize($conn, $redis ?? null);
APIMiddleware::initialize($conn);

// Apply global middleware
if (!isset($_GET['_no_auth'])) {
    $auth = APIMiddleware::checkAuth();
    if (!$auth) {
        Utils::sendError('Unauthorized', 401);
        exit;
    }
    
    // Check rate limiting
    if (!APIMiddleware::checkRateLimit($auth['user_id'], $_SERVER['REQUEST_URI'])) {
        Utils::sendError('Too many requests', 429);
        exit;
    }
    
    // Store user_id in global scope
    $GLOBALS['authenticated_user_id'] = $auth['user_id'];
}

// Process message queue periodically
if (mt_rand(1, 100) === 1) {
    MessageQueue::process();
}

?>