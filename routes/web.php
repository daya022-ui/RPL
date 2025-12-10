<?php
/**
 * SkillSync - Web Routes
 * Routing utama untuk web application
 */
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../../routes/web.php';
require_once __DIR__ . '/../helpers/Utils.php';


/* semua router API kamu di bawah */


$auth = new AuthController($conn);


// =====================================================
// ROUTE INITIALIZATION
// =====================================================

$router = new Router();

// =====================================================
// AUTHENTICATION ROUTES
// =====================================================

$router->post('/api/auth/register', 'AuthController@register');
$router->post('/api/auth/login', 'AuthController@login');
$router->post('/api/auth/logout', 'AuthController@logout');
$router->post('/api/auth/refresh-token', 'AuthController@refreshToken');
$router->post('/api/auth/forgot-password', 'AuthController@forgotPassword');
$router->post('/api/auth/reset-password', 'AuthController@resetPassword');
$router->post('/api/auth/change-password', 'AuthController@changePassword');
$router->get('/api/auth/verify-email', 'AuthController@verifyEmail');
$router->post('/api/auth/resend-verification', 'AuthController@resendVerification');
$router->post('/api/auth/enable-2fa', 'AuthController@enable2FA');
$router->post('/api/auth/verify-2fa', 'AuthController@verify2FA');
$router->post('/api/auth/disable-2fa', 'AuthController@disable2FA');
$router->get('/api/auth/me', 'AuthController@getCurrentUser');

// =====================================================
// USER ROUTES
// =====================================================

// User Management
$router->get('/api/users', 'UserController@getUsers');
$router->get('/api/users/:id', 'UserController@getUserById');
$router->post('/api/users', 'UserController@createUser');
$router->put('/api/users/:id', 'UserController@updateUser');
$router->delete('/api/users/:id', 'UserController@deleteUser');
$router->get('/api/users/:id/profile', 'UserController@getUserProfile');
$router->put('/api/users/:id/profile', 'UserController@updateUserProfile');
$router->post('/api/users/:id/avatar', 'UserController@uploadAvatar');
$router->delete('/api/users/:id/avatar', 'UserController@deleteAvatar');

// User Search & Filter
$router->get('/api/users/search', 'UserController@searchUsers');
$router->get('/api/users/filter/department/:id', 'UserController@getUsersByDepartment');
$router->get('/api/users/filter/role/:role', 'UserController@getUsersByRole');
$router->get('/api/users/filter/status/:status', 'UserController@getUsersByStatus');

// User Status & Availability
$router->post('/api/users/:id/status', 'UserController@updateUserStatus');
$router->get('/api/users/:id/availability', 'UserController@getUserAvailability');
$router->post('/api/users/:id/availability', 'UserController@setUserAvailability');

// User Skills
$router->get('/api/users/:id/skills', 'UserController@getUserSkills');
$router->post('/api/users/:id/skills', 'UserController@addUserSkill');
$router->put('/api/users/:id/skills/:skill_id', 'UserController@updateUserSkill');
$router->delete('/api/users/:id/skills/:skill_id', 'UserController@deleteUserSkill');
$router->post('/api/users/:id/skills/:skill_id/endorse', 'UserController@endorseSkill');

// User Preferences
$router->get('/api/users/:id/preferences', 'UserController@getUserPreferences');
$router->put('/api/users/:id/preferences', 'UserController@updateUserPreferences');
$router->post('/api/users/:id/preferences/notifications', 'UserController@updateNotificationPreferences');
$router->post('/api/users/:id/preferences/privacy', 'UserController@updatePrivacyPreferences');

// User Activity
$router->get('/api/users/:id/activity', 'UserController@getUserActivity');
$router->get('/api/users/:id/activity-log', 'UserController@getUserActivityLog');

// =====================================================
// DEPARTMENT ROUTES
// =====================================================

$router->get('/api/departments', 'DepartmentController@getDepartments');
$router->get('/api/departments/:id', 'DepartmentController@getDepartmentById');
$router->post('/api/departments', 'DepartmentController@createDepartment');
$router->put('/api/departments/:id', 'DepartmentController@updateDepartment');
$router->delete('/api/departments/:id', 'DepartmentController@deleteDepartment');
$router->get('/api/departments/:id/users', 'DepartmentController@getDepartmentUsers');
$router->post('/api/departments/:id/users', 'DepartmentController@addUserToDepartment');
$router->delete('/api/departments/:id/users/:user_id', 'DepartmentController@removeUserFromDepartment');
$router->get('/api/departments/:id/statistics', 'DepartmentController@getDepartmentStatistics');

// =====================================================
// PROJECT ROUTES
// =====================================================

// Project Management
$router->get('/api/projects', 'ProjectController@getProjects');
$router->get('/api/projects/:id', 'ProjectController@getProjectById');
$router->post('/api/projects', 'ProjectController@createProject');
$router->put('/api/projects/:id', 'ProjectController@updateProject');
$router->delete('/api/projects/:id', 'ProjectController@deleteProject');
$router->post('/api/projects/:id/archive', 'ProjectController@archiveProject');
$router->post('/api/projects/:id/unarchive', 'ProjectController@unarchiveProject');

// Project Members
$router->get('/api/projects/:id/members', 'ProjectController@getProjectMembers');
$router->post('/api/projects/:id/members', 'ProjectController@addProjectMember');
$router->put('/api/projects/:id/members/:user_id', 'ProjectController@updateProjectMember');
$router->delete('/api/projects/:id/members/:user_id', 'ProjectController@removeProjectMember');

// Project Teams
$router->get('/api/projects/:id/teams', 'ProjectController@getProjectTeams');
$router->post('/api/projects/:id/teams', 'ProjectController@createProjectTeam');
$router->put('/api/projects/:id/teams/:team_id', 'ProjectController@updateProjectTeam');
$router->delete('/api/projects/:id/teams/:team_id', 'ProjectController@deleteProjectTeam');

// Project Timeline & Milestones
$router->get('/api/projects/:id/timeline', 'ProjectController@getProjectTimeline');
$router->get('/api/projects/:id/milestones', 'ProjectController@getProjectMilestones');
$router->post('/api/projects/:id/milestones', 'ProjectController@createMilestone');
$router->put('/api/projects/:id/milestones/:milestone_id', 'ProjectController@updateMilestone');
$router->delete('/api/projects/:id/milestones/:milestone_id', 'ProjectController@deleteMilestone');
$router->post('/api/projects/:id/milestones/:milestone_id/complete', 'ProjectController@completeMilestone');

// Project Files & Documents
$router->get('/api/projects/:id/files', 'ProjectController@getProjectFiles');
$router->post('/api/projects/:id/files', 'ProjectController@uploadProjectFile');
$router->delete('/api/projects/:id/files/:file_id', 'ProjectController@deleteProjectFile');

// Project Statistics
$router->get('/api/projects/:id/statistics', 'ProjectController@getProjectStatistics');
$router->get('/api/projects/:id/progress', 'ProjectController@getProjectProgress');
$router->get('/api/projects/:id/health', 'ProjectController@getProjectHealth');

// =====================================================
// TASK ROUTES
// =====================================================

// Task Management
$router->get('/api/tasks', 'TaskController@getTasks');
$router->get('/api/tasks/:id', 'TaskController@getTaskById');
$router->post('/api/tasks', 'TaskController@createTask');
$router->put('/api/tasks/:id', 'TaskController@updateTask');
$router->delete('/api/tasks/:id', 'TaskController@deleteTask');
$router->post('/api/tasks/:id/duplicate', 'TaskController@duplicateTask');

// Task Status & Progress
$router->post('/api/tasks/:id/status', 'TaskController@updateTaskStatus');
$router->post('/api/tasks/:id/progress', 'TaskController@updateTaskProgress');
$router->post('/api/tasks/:id/priority', 'TaskController@updateTaskPriority');

// Task Assignment
$router->get('/api/tasks/:id/assignees', 'TaskController@getTaskAssignees');
$router->post('/api/tasks/:id/assignees', 'TaskController@assignTaskToUser');
$router->delete('/api/tasks/:id/assignees/:user_id', 'TaskController@unassignTaskFromUser');
$router->post('/api/tasks/:id/assign-to-me', 'TaskController@assignTaskToMe');

// Task Dependencies
$router->get('/api/tasks/:id/dependencies', 'TaskController@getTaskDependencies');
$router->post('/api/tasks/:id/dependencies', 'TaskController@addTaskDependency');
$router->delete('/api/tasks/:id/dependencies/:dep_id', 'TaskController@removeTaskDependency');

// Task Comments & Activity
$router->get('/api/tasks/:id/comments', 'TaskController@getTaskComments');
$router->post('/api/tasks/:id/comments', 'TaskController@addTaskComment');
$router->put('/api/tasks/:id/comments/:comment_id', 'TaskController@updateTaskComment');
$router->delete('/api/tasks/:id/comments/:comment_id', 'TaskController@deleteTaskComment');
$router->get('/api/tasks/:id/activity', 'TaskController@getTaskActivity');

// Task Attachments
$router->get('/api/tasks/:id/attachments', 'TaskController@getTaskAttachments');
$router->post('/api/tasks/:id/attachments', 'TaskController@addTaskAttachment');
$router->delete('/api/tasks/:id/attachments/:attachment_id', 'TaskController@deleteTaskAttachment');

// Task Filters & Search
$router->get('/api/tasks/search', 'TaskController@searchTasks');
$router->get('/api/tasks/filter/status/:status', 'TaskController@getTasksByStatus');
$router->get('/api/tasks/filter/priority/:priority', 'TaskController@getTasksByPriority');
$router->get('/api/tasks/filter/assignee/:user_id', 'TaskController@getTasksByAssignee');
$router->get('/api/tasks/filter/project/:project_id', 'TaskController@getTasksByProject');

// Task Bulk Operations
$router->post('/api/tasks/bulk/status', 'TaskController@bulkUpdateStatus');
$router->post('/api/tasks/bulk/assign', 'TaskController@bulkAssign');
$router->post('/api/tasks/bulk/delete', 'TaskController@bulkDelete');

// =====================================================
// CHAT ROUTES
// =====================================================

// Direct Messages
$router->get('/api/chat/conversations', 'ChatController@getConversations');
$router->get('/api/chat/conversations/:user_id', 'ChatController@getDirectMessages');
$router->post('/api/chat/messages', 'ChatController@sendDirectMessage');
$router->put('/api/chat/messages/:id', 'ChatController@editMessage');
$router->delete('/api/chat/messages/:id', 'ChatController@deleteMessage');
$router->post('/api/chat/messages/:id/react', 'ChatController@addReaction');
$router->delete('/api/chat/messages/:id/react/:emoji', 'ChatController@removeReaction');
$router->post('/api/chat/messages/mark-read', 'ChatController@markMessagesAsRead');
$router->get('/api/chat/unread-count', 'ChatController@getUnreadMessageCount');

// Group Chats
$router->get('/api/chat/groups', 'ChatController@getGroupChats');
$router->get('/api/chat/groups/:id', 'ChatController@getGroupChatDetails');
$router->post('/api/chat/groups', 'ChatController@createGroupChat');
$router->put('/api/chat/groups/:id', 'ChatController@updateGroupChat');
$router->delete('/api/chat/groups/:id', 'ChatController@deleteGroupChat');
$router->get('/api/chat/groups/:id/messages', 'ChatController@getGroupMessages');
$router->post('/api/chat/groups/:id/messages', 'ChatController@sendGroupMessage');

// Group Members
$router->get('/api/chat/groups/:id/members', 'ChatController@getGroupMembers');
$router->post('/api/chat/groups/:id/members', 'ChatController@addGroupMember');
$router->delete('/api/chat/groups/:id/members/:user_id', 'ChatController@removeGroupMember');
$router->post('/api/chat/groups/:id/members/:user_id/role', 'ChatController@updateMemberRole');
$router->post('/api/chat/groups/:id/leave', 'ChatController@leaveGroup');

// User Management
$router->get('/api/chat/blocked-users', 'ChatController@getBlockedUsers');
$router->post('/api/chat/block-user/:user_id', 'ChatController@blockUser');
$router->post('/api/chat/unblock-user/:user_id', 'ChatController@unblockUser');
$router->post('/api/chat/users/:user_id/status', 'ChatController@updateUserStatus');

// File Sharing
$router->post('/api/chat/upload-file', 'ChatController@uploadChatFile');
$router->get('/api/chat/files', 'ChatController@getChatFiles');
$router->delete('/api/chat/files/:file_id', 'ChatController@deleteChatFile');

// Mentions
$router->get('/api/chat/mentions', 'ChatController@getMentionedMessages');
$router->post('/api/chat/messages/:id/mention', 'ChatController@mentionUser');

// Message Search
$router->get('/api/chat/search', 'ChatController@searchMessages');

// Pinned Messages
$router->post('/api/chat/messages/:id/pin', 'ChatController@pinMessage');
$router->delete('/api/chat/messages/:id/pin', 'ChatController@unpinMessage');
$router->get('/api/chat/groups/:id/pinned', 'ChatController@getPinnedMessages');

// Thread Replies
$router->post('/api/chat/messages/:id/reply', 'ChatController@replyInThread');
$router->get('/api/chat/messages/:id/thread', 'ChatController@getThreadReplies');

// Forwarded Messages
$router->post('/api/chat/messages/:id/forward', 'ChatController@forwardMessage');

// Chat Mute
$router->post('/api/chat/conversations/:id/mute', 'ChatController@muteConversation');
$router->post('/api/chat/conversations/:id/unmute', 'ChatController@unmuteConversation');

// Chat Statistics
$router->get('/api/chat/statistics', 'ChatController@getChatStats');

// Export Chat
$router->get('/api/chat/export', 'ChatController@exportConversation');

// Scheduled Messages
$router->post('/api/chat/schedule-message', 'ChatController@scheduleMessage');
$router->get('/api/chat/scheduled-messages', 'ChatController@getScheduledMessages');
$router->delete('/api/chat/scheduled-messages/:id', 'ChatController@cancelScheduledMessage');

// =====================================================
// EVALUATION ROUTES
// =====================================================

// Evaluation Cycles
$router->get('/api/evaluations/cycles', 'EvaluationController@getEvaluationCycles');
$router->get('/api/evaluations/cycles/:id', 'EvaluationController@getEvaluationCycleDetails');
$router->post('/api/evaluations/cycles', 'EvaluationController@createEvaluationCycle');
$router->put('/api/evaluations/cycles/:id', 'EvaluationController@updateEvaluationCycle');
$router->delete('/api/evaluations/cycles/:id', 'EvaluationController@deleteEvaluationCycle');

// Evaluations
$router->get('/api/evaluations', 'EvaluationController@getUserEvaluations');
$router->get('/api/evaluations/:id', 'EvaluationController@getEvaluation');
$router->post('/api/evaluations', 'EvaluationController@createEvaluation');
$router->post('/api/evaluations/:id/submit', 'EvaluationController@submitEvaluation');
$router->post('/api/evaluations/:id/review', 'EvaluationController@reviewEvaluation');

// Evaluation Criteria
$router->get('/api/evaluations/criteria', 'EvaluationController@getEvaluationCriteria');
$router->post('/api/evaluations/criteria', 'EvaluationController@createEvaluationCriteria');
$router->put('/api/evaluations/criteria/:id', 'EvaluationController@updateEvaluationCriteria');
$router->delete('/api/evaluations/criteria/:id', 'EvaluationController@deleteEvaluationCriteria');

// Performance Ratings
$router->get('/api/evaluations/performance-ratings', 'EvaluationController@getPerformanceRatings');
$router->post('/api/evaluations/performance-ratings', 'EvaluationController@createPerformanceRating');
$router->get('/api/evaluations/performance-summary', 'EvaluationController@getEmployeePerformanceSummary');

// 360 Feedback
$router->get('/api/evaluations/360-feedback', 'EvaluationController@get360Feedback');
$router->post('/api/evaluations/360-feedback', 'EvaluationController@create360Feedback');
$router->post('/api/evaluations/360-feedback/:id/acknowledge', 'EvaluationController@acknowledge360Feedback');
$router->get('/api/evaluations/360-feedback/summary', 'EvaluationController@get360FeedbackSummary');

// Performance Goals
$router->get('/api/evaluations/goals', 'EvaluationController@getPerformanceGoals');
$router->post('/api/evaluations/goals', 'EvaluationController@createPerformanceGoal');
$router->post('/api/evaluations/goals/:id/progress', 'EvaluationController@updateGoalProgress');
$router->post('/api/evaluations/goals/:id/milestones', 'EvaluationController@addGoalMilestone');
$router->put('/api/evaluations/goals/:id/milestones/:milestone_id', 'EvaluationController@updateMilestoneStatus');

// Competency Assessment
$router->get('/api/evaluations/competencies', 'EvaluationController@getCompetencyAssessments');
$router->post('/api/evaluations/competencies', 'EvaluationController@createCompetencyAssessment');
$router->get('/api/evaluations/competency-profile', 'EvaluationController@getEmployeeCompetencyProfile');

// Training & Development
$router->get('/api/evaluations/training-plans', 'EvaluationController@getTrainingPlans');
$router->post('/api/evaluations/training-plans', 'EvaluationController@createTrainingPlan');
$router->post('/api/evaluations/training-plans/:id/complete', 'EvaluationController@completeTraining');

// Performance Improvement Plan
$router->get('/api/evaluations/pips', 'EvaluationController@getPIPs');
$router->post('/api/evaluations/pips', 'EvaluationController@createPIP');
$router->post('/api/evaluations/pips/:id/check-in', 'EvaluationController@addPIPCheckIn');
$router->post('/api/evaluations/pips/:id/complete', 'EvaluationController@completePIP');

// Reports
$router->get('/api/evaluations/reports/evaluation-report', 'EvaluationController@getEvaluationReport');
$router->get('/api/evaluations/reports/department-performance', 'EvaluationController@getDepartmentPerformanceReport');
$router->get('/api/evaluations/export', 'EvaluationController@exportEvaluationData');

// =====================================================
// NOTIFICATION ROUTES
// =====================================================

$router->get('/api/notifications', 'NotificationController@getNotifications');
$router->get('/api/notifications/:id', 'NotificationController@getNotificationById');
$router->post('/api/notifications/:id/read', 'NotificationController@markAsRead');
$router->post('/api/notifications/read-all', 'NotificationController@markAllAsRead');
$router->delete('/api/notifications/:id', 'NotificationController@deleteNotification');
$router->delete('/api/notifications', 'NotificationController@deleteAllNotifications');
$router->get('/api/notifications/count', 'NotificationController@getUnreadCount');
$router->post('/api/notifications/preferences', 'NotificationController@updateNotificationPreferences');

// =====================================================
// REPORT ROUTES
// =====================================================

$router->get('/api/reports/projects', 'ReportController@getProjectReport');
$router->get('/api/reports/tasks', 'ReportController@getTaskReport');
$router->get('/api/reports/team-performance', 'ReportController@getTeamPerformanceReport');
$router->get('/api/reports/time-tracking', 'ReportController@getTimeTrackingReport');
$router->get('/api/reports/resource-allocation', 'ReportController@getResourceAllocationReport');
$router->post('/api/reports/export', 'ReportController@exportReport');

// =====================================================
// DASHBOARD ROUTES
// =====================================================

$router->get('/api/dashboard/overview', 'DashboardController@getOverview');
$router->get('/api/dashboard/statistics', 'DashboardController@getStatistics');
$router->get('/api/dashboard/tasks', 'DashboardController@getTasksOverview');
$router->get('/api/dashboard/projects', 'DashboardController@getProjectsOverview');
$router->get('/api/dashboard/team', 'DashboardController@getTeamOverview');
$router->get('/api/dashboard/calendar', 'DashboardController@getCalendarEvents');

// =====================================================
// ANALYTICS ROUTES
// =====================================================

$router->get('/api/analytics/productivity', 'AnalyticsController@getProductivityAnalytics');
$router->get('/api/analytics/performance', 'AnalyticsController@getPerformanceAnalytics');
$router->get('/api/analytics/collaboration', 'AnalyticsController@getCollaborationAnalytics');
$router->get('/api/analytics/project-health', 'AnalyticsController@getProjectHealthAnalytics');
$router->get('/api/analytics/resource-utilization', 'AnalyticsController@getResourceUtilizationAnalytics');

// =====================================================
// SETTINGS ROUTES
// =====================================================

$router->get('/api/settings', 'SettingsController@getSettings');
$router->put('/api/settings', 'SettingsController@updateSettings');
$router->get('/api/settings/company', 'SettingsController@getCompanySettings');
$router->put('/api/settings/company', 'SettingsController@updateCompanySettings');
$router->get('/api/settings/email', 'SettingsController@getEmailSettings');
$router->put('/api/settings/email', 'SettingsController@updateEmailSettings');
$router->get('/api/settings/security', 'SettingsController@getSecuritySettings');
$router->put('/api/settings/security', 'SettingsController@updateSecuritySettings');
$router->get('/api/settings/integrations', 'SettingsController@getIntegrations');
$router->post('/api/settings/integrations/:id/connect', 'SettingsController@connectIntegration');
$router->delete('/api/settings/integrations/:id/disconnect', 'SettingsController@disconnectIntegration');

// =====================================================
// ADMIN ROUTES
// =====================================================

// Admin Users Management
$router->get('/api/admin/users', 'AdminController@getUsers');
$router->post('/api/admin/users/:id/role', 'AdminController@updateUserRole');
$router->post('/api/admin/users/:id/suspend', 'AdminController@suspendUser');
$router->post('/api/admin/users/:id/activate', 'AdminController@activateUser');
$router->delete('/api/admin/users/:id', 'AdminController@deleteUser');

// Admin Activity Logs
$router->get('/api/admin/logs/activity', 'AdminController@getActivityLogs');
$router->get('/api/admin/logs/login', 'AdminController@getLoginLogs');
$router->get('/api/admin/logs/audit', 'AdminController@getAuditLogs');

// Admin System
$router->get('/api/admin/system/health', 'AdminController@getSystemHealth');
$router->get('/api/admin/system/backup', 'AdminController@getBackups');
$router->post('/api/admin/system/backup', 'AdminController@createBackup');
$router->post('/api/admin/system/backup/:id/restore', 'AdminController@restoreBackup');

// Admin Reports
$router->get('/api/admin/reports/system', 'AdminController@getSystemReport');
$router->get('/api/admin/reports/usage', 'AdminController@getUsageReport');

// =====================================================
// FILE MANAGEMENT ROUTES
// =====================================================

$router->post('/api/files/upload', 'FileController@uploadFile');
$router->get('/api/files/:id', 'FileController@getFile');
$router->delete('/api/files/:id', 'FileController@deleteFile');
$router->get('/api/files/:id/download', 'FileController@downloadFile');
$router->post('/api/files/:id/share', 'FileController@shareFile');
$router->get('/api/files/shared', 'FileController@getSharedFiles');

// =====================================================
// ACTIVITY ROUTES
// =====================================================

$router->get('/api/activity', 'ActivityController@getActivity');
$router->get('/api/activity/user/:user_id', 'ActivityController@getUserActivity');
$router->get('/api/activity/project/:project_id', 'ActivityController@getProjectActivity');
$router->get('/api/activity/task/:task_id', 'ActivityController@getTaskActivity');

// =====================================================
// ERROR HANDLING & 404
// =====================================================

$router->get('/*', function() {
    Utils::sendError('Route tidak ditemukan', 404);
});

$router->post('/*', function() {
    Utils::sendError('Route tidak ditemukan', 404);
});

$router->put('/*', function() {
    Utils::sendError('Route tidak ditemukan', 404);
});

$router->delete('/*', function() {
    Utils::sendError('Route tidak ditemukan', 404);
});

// Execute routing
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);

?>