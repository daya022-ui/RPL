<?php
/**
 * SkillSync - Application Constants
 * Menyimpan semua konstanta penting untuk aplikasi
 */

// =====================================================
// APP INFORMATION
// =====================================================
define('APP_NAME', 'SkillSync');
define('APP_URL', 'http://localhost/skillsync');
define('APP_VERSION', '1.0.0');
define('APP_TIMEZONE', 'Asia/Jakarta');

// =====================================================
// USER ROLES
// =====================================================
define('ROLE_ADMIN', 'admin');
define('ROLE_MAHASISWA', 'mahasiswa');

// =====================================================
// USER STATUS
// =====================================================
define('STATUS_ACTIVE', 'active');
define('STATUS_INACTIVE', 'inactive');
define('STATUS_SUSPENDED', 'suspended');

// =====================================================
// TEAM STATUS
// =====================================================
define('TEAM_FORMING', 'forming');
define('TEAM_ACTIVE', 'active');
define('TEAM_COMPLETED', 'completed');
define('TEAM_CANCELLED', 'cancelled');

// =====================================================
// PROJECT STATUS
// =====================================================
define('PROJECT_PLANNING', 'planning');
define('PROJECT_IN_PROGRESS', 'in_progress');
define('PROJECT_REVIEW', 'review');
define('PROJECT_COMPLETED', 'completed');

// =====================================================
// TASK STATUS
// =====================================================
define('TASK_TODO', 'todo');
define('TASK_IN_PROGRESS', 'in_progress');
define('TASK_REVIEW', 'review');
define('TASK_COMPLETED', 'completed');
define('TASK_CANCELLED', 'cancelled');

// =====================================================
// TASK PRIORITY
// =====================================================
define('PRIORITY_LOW', 'low');
define('PRIORITY_MEDIUM', 'medium');
define('PRIORITY_HIGH', 'high');
define('PRIORITY_URGENT', 'urgent');

// =====================================================
// SKILL PROFICIENCY LEVELS
// =====================================================
define('PROFICIENCY_BEGINNER', 'beginner');
define('PROFICIENCY_INTERMEDIATE', 'intermediate');
define('PROFICIENCY_ADVANCED', 'advanced');
define('PROFICIENCY_EXPERT', 'expert');

// =====================================================
// AVAILABILITY STATUS
// =====================================================
define('AVAILABILITY_AVAILABLE', 'available');
define('AVAILABILITY_BUSY', 'busy');
define('AVAILABILITY_UNAVAILABLE', 'unavailable');

// =====================================================
// RECOMMENDATION STATUS
// =====================================================
define('RECOMMENDATION_PENDING', 'pending');
define('RECOMMENDATION_ACCEPTED', 'accepted');
define('RECOMMENDATION_REJECTED', 'rejected');

// =====================================================
// FILE UPLOAD CONFIGURATION
// =====================================================
define('UPLOAD_DIR', __DIR__ . '/../public/uploads/');
define('UPLOAD_PROFILE_DIR', 'uploads/profile/');
define('UPLOAD_PROJECT_DIR', 'uploads/projects/');
define('UPLOAD_TASK_DIR', 'uploads/tasks/');
define('UPLOAD_CHAT_DIR', 'uploads/chat/');

// Maximum file size (5MB)
define('MAX_FILE_SIZE', 5242880);

// Allowed file extensions
define('ALLOWED_IMAGE_EXT', ['jpg', 'jpeg', 'png', 'gif', 'webp']);
define('ALLOWED_DOCUMENT_EXT', ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx']);
define('ALLOWED_FILE_EXT', array_merge(ALLOWED_IMAGE_EXT, ALLOWED_DOCUMENT_EXT, ['zip', 'rar', 'txt', 'csv']));

// =====================================================
// PAGINATION
// =====================================================
define('ITEMS_PER_PAGE', 10);
define('ITEMS_PER_PAGE_DASHBOARD', 5);

// =====================================================
// SESSION CONFIGURATION
// =====================================================
define('SESSION_TIMEOUT', 1800); // 30 minutes in seconds
define('REMEMBER_ME_DURATION', 604800); // 7 days in seconds

// =====================================================
// PASSWORD REQUIREMENTS
// =====================================================
define('MIN_PASSWORD_LENGTH', 8);
define('REQUIRE_UPPERCASE', true);
define('REQUIRE_LOWERCASE', true);
define('REQUIRE_NUMBER', true);
define('REQUIRE_SPECIAL_CHAR', false);

// =====================================================
// COLOR THEME (DARK BLUE & BLACK)
// =====================================================
define('COLOR_PRIMARY', '#001f4d');           // Biru tua
define('COLOR_PRIMARY_LIGHT', '#003d8f');     // Biru lebih terang
define('COLOR_DARK', '#0a0e27');              // Hitam
define('COLOR_ACCENT', '#00bfff');            // Cyan/Light Blue
define('COLOR_DANGER', '#e74c3c');            // Merah
define('COLOR_SUCCESS', '#2ecc71');           // Hijau
define('COLOR_WARNING', '#f39c12');           // Oranye
define('COLOR_INFO', '#3498db');              // Biru cerah

// =====================================================
// EMAIL CONFIGURATION (Optional)
// =====================================================
define('MAIL_FROM', 'noreply@skillsync.com');
define('MAIL_FROM_NAME', 'SkillSync');
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'your-email@gmail.com');
define('MAIL_PASSWORD', 'your-app-password');
define('MAIL_ENCRYPTION', 'tls');

// =====================================================
// PAGINATION LABELS
// =====================================================
define('PAGINATION_PREVIOUS', '« Previous');
define('PAGINATION_NEXT', 'Next »');

// =====================================================
// MESSAGE TYPES
// =====================================================
define('MESSAGE_SUCCESS', 'success');
define('MESSAGE_ERROR', 'error');
define('MESSAGE_WARNING', 'warning');
define('MESSAGE_INFO', 'info');

// =====================================================
// EVALUATION SCORES
// =====================================================
define('MIN_EVALUATION_SCORE', 1);
define('MAX_EVALUATION_SCORE', 5);

// =====================================================
// TEAM MATCHING THRESHOLD
// =====================================================
define('MATCHING_THRESHOLD', 60); // Minimum match score in percentage

?>