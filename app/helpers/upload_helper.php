<?php
/**
 * SkillSync - Upload Helper
 * Fungsi-fungsi untuk mengelola upload file
 */

class UploadHelper {
    
    // =====================================================
    // KONFIGURASI UPLOAD
    // =====================================================

    private static $config = [
        'max_file_size' => 10485760, // 10 MB
        'max_image_size' => 5242880, // 5 MB
        'upload_path' => __DIR__ . '/../../public/uploads/',
        'profile_photo_path' => 'profile_photos/',
        'project_attachment_path' => 'project_attachments/',
        'task_attachment_path' => 'task_attachments/',
        'chat_file_path' => 'chat_files/',
        'allowed_image_extensions' => ['jpg', 'jpeg', 'png', 'gif', 'webp'],
        'allowed_document_extensions' => ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'zip', 'rar'],
        'allowed_extensions' => ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'zip', 'rar', 'mp4', 'avi', 'mov']
    ];

    // =====================================================
    // UPLOAD PROFILE PHOTO
    // =====================================================

    /**
     * Upload profile photo
     * @param array $file
     * @param int $user_id
     * @return array
     */
    public static function uploadProfilePhoto($file, $user_id) {
        try {
            // Validation
            if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
                return [
                    'success' => false,
                    'message' => 'File tidak ditemukan!'
                ];
            }

            // Check file size
            if ($file['size'] > self::$config['max_image_size']) {
                return [
                    'success' => false,
                    'message' => 'Ukuran file terlalu besar! Maksimal 5 MB.'
                ];
            }

            // Get file extension
            $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            // Check allowed extensions
            if (!in_array($extension, self::$config['allowed_image_extensions'])) {
                return [
                    'success' => false,
                    'message' => 'Format file tidak diizinkan! Gunakan: ' . implode(', ', self::$config['allowed_image_extensions'])
                ];
            }

            // Create upload directory if not exists
            $upload_dir = self::$config['upload_path'] . self::$config['profile_photo_path'];
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            // Generate unique filename
            $filename = 'user_' . $user_id . '_' . time() . '.' . $extension;
            $file_path = $upload_dir . $filename;

            // Validate image
            if (!self::isValidImage($file['tmp_name'])) {
                return [
                    'success' => false,
                    'message' => 'File bukan gambar yang valid!'
                ];
            }

            // Upload file
            if (!move_uploaded_file($file['tmp_name'], $file_path)) {
                return [
                    'success' => false,
                    'message' => 'Gagal mengupload file!'
                ];
            }

            // Compress/Optimize image
            self::optimizeImage($file_path);

            return [
                'success' => true,
                'filename' => $filename,
                'file_path' => self::$config['profile_photo_path'] . $filename,
                'message' => 'Profile photo berhasil diupload!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    // =====================================================
    // UPLOAD PROJECT ATTACHMENT
    // =====================================================

    /**
     * Upload project attachment
     * @param array $file
     * @param int $project_id
     * @return array
     */
    public static function uploadProjectAttachment($file, $project_id) {
        try {
            // Validation
            if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
                return [
                    'success' => false,
                    'message' => 'File tidak ditemukan!'
                ];
            }

            // Check file size
            if ($file['size'] > self::$config['max_file_size']) {
                return [
                    'success' => false,
                    'message' => 'Ukuran file terlalu besar! Maksimal 10 MB.'
                ];
            }

            // Get file extension
            $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            // Check allowed extensions
            if (!in_array($extension, self::$config['allowed_extensions'])) {
                return [
                    'success' => false,
                    'message' => 'Format file tidak diizinkan!'
                ];
            }

            // Create upload directory if not exists
            $upload_dir = self::$config['upload_path'] . self::$config['project_attachment_path'];
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            // Generate unique filename
            $filename = 'project_' . $project_id . '_' . time() . '_' . self::sanitizeFilename($file['name']);
            $file_path = $upload_dir . $filename;

            // Upload file
            if (!move_uploaded_file($file['tmp_name'], $file_path)) {
                return [
                    'success' => false,
                    'message' => 'Gagal mengupload file!'
                ];
            }

            return [
                'success' => true,
                'filename' => $filename,
                'file_path' => self::$config['project_attachment_path'] . $filename,
                'file_size' => $file['size'],
                'message' => 'File berhasil diupload!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    // =====================================================
    // UPLOAD TASK ATTACHMENT
    // =====================================================

    /**
     * Upload task attachment
     * @param array $file
     * @param int $task_id
     * @return array
     */
    public static function uploadTaskAttachment($file, $task_id) {
        try {
            // Validation
            if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
                return [
                    'success' => false,
                    'message' => 'File tidak ditemukan!'
                ];
            }

            // Check file size
            if ($file['size'] > self::$config['max_file_size']) {
                return [
                    'success' => false,
                    'message' => 'Ukuran file terlalu besar! Maksimal 10 MB.'
                ];
            }

            // Get file extension
            $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            // Check allowed extensions
            if (!in_array($extension, self::$config['allowed_extensions'])) {
                return [
                    'success' => false,
                    'message' => 'Format file tidak diizinkan!'
                ];
            }

            // Create upload directory if not exists
            $upload_dir = self::$config['upload_path'] . self::$config['task_attachment_path'];
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            // Generate unique filename
            $filename = 'task_' . $task_id . '_' . time() . '_' . self::sanitizeFilename($file['name']);
            $file_path = $upload_dir . $filename;

            // Upload file
            if (!move_uploaded_file($file['tmp_name'], $file_path)) {
                return [
                    'success' => false,
                    'message' => 'Gagal mengupload file!'
                ];
            }

            return [
                'success' => true,
                'filename' => $filename,
                'file_path' => self::$config['task_attachment_path'] . $filename,
                'file_size' => $file['size'],
                'message' => 'File berhasil diupload!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    // =====================================================
    // UPLOAD CHAT FILE
    // =====================================================

    /**
     * Upload chat file
     * @param array $file
     * @param int $team_id
     * @return array
     */
    public static function uploadChatFile($file, $team_id) {
        try {
            // Validation
            if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
                return [
                    'success' => false,
                    'message' => 'File tidak ditemukan!'
                ];
            }

            // Check file size
            if ($file['size'] > self::$config['max_file_size']) {
                return [
                    'success' => false,
                    'message' => 'Ukuran file terlalu besar! Maksimal 10 MB.'
                ];
            }

            // Get file extension
            $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            // Check allowed extensions
            if (!in_array($extension, self::$config['allowed_extensions'])) {
                return [
                    'success' => false,
                    'message' => 'Format file tidak diizinkan!'
                ];
            }

            // Create upload directory if not exists
            $upload_dir = self::$config['upload_path'] . self::$config['chat_file_path'];
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }

            // Generate unique filename
            $filename = 'chat_' . $team_id . '_' . time() . '_' . self::sanitizeFilename($file['name']);
            $file_path = $upload_dir . $filename;

            // Upload file
            if (!move_uploaded_file($file['tmp_name'], $file_path)) {
                return [
                    'success' => false,
                    'message' => 'Gagal mengupload file!'
                ];
            }

            return [
                'success' => true,
                'filename' => $filename,
                'file_path' => self::$config['chat_file_path'] . $filename,
                'file_size' => $file['size'],
                'message' => 'File berhasil diupload!'
            ];

        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    // =====================================================
    // UPLOAD MULTIPLE FILES
    // =====================================================

    /**
     * Upload multiple files
     * @param array $files
     * @param string $type (profile, project, task, chat)
     * @param int $reference_id
     * @return array
     */
    public static function uploadMultipleFiles($files, $type, $reference_id) {
        $results = [];
        $errors = [];

        if (!isset($files['tmp_name']) || !is_array($files['tmp_name'])) {
            return [
                'success' => false,
                'message' => 'Format file tidak valid!'
            ];
        }

        foreach ($files['tmp_name'] as $key => $tmp_name) {
            $file = [
                'name' => $files['name'][$key],
                'type' => $files['type'][$key],
                'tmp_name' => $tmp_name,
                'error' => $files['error'][$key],
                'size' => $files['size'][$key]
            ];

            $result = [];

            switch ($type) {
                case 'profile':
                    $result = self::uploadProfilePhoto($file, $reference_id);
                    break;
                case 'project':
                    $result = self::uploadProjectAttachment($file, $reference_id);
                    break;
                case 'task':
                    $result = self::uploadTaskAttachment($file, $reference_id);
                    break;
                case 'chat':
                    $result = self::uploadChatFile($file, $reference_id);
                    break;
                default:
                    $result = ['success' => false, 'message' => 'Tipe upload tidak valid!'];
            }

            if ($result['success']) {
                $results[] = $result;
            } else {
                $errors[] = $result['message'];
            }
        }

        return [
            'success' => count($errors) === 0,
            'uploaded' => $results,
            'errors' => $errors,
            'message' => count($errors) === 0 ? 'Semua file berhasil diupload!' : 'Beberapa file gagal diupload!'
        ];
    }

    // =====================================================
    // HELPER FUNCTIONS
    // =====================================================

    /**
     * Check if file is valid image
     * @param string $file_path
     * @return bool
     */
    private static function isValidImage($file_path) {
        $image_info = getimagesize($file_path);
        return $image_info !== false;
    }

    /**
     * Optimize image (compress)
     * @param string $file_path
     * @return void
     */
    private static function optimizeImage($file_path) {
        try {
            $image_info = getimagesize($file_path);
            $mime = $image_info['mime'];

            if (extension_loaded('gd')) {
                switch ($mime) {
                    case 'image/jpeg':
                        $image = imagecreatefromjpeg($file_path);
                        imagejpeg($image, $file_path, 85); // 85% quality
                        imagedestroy($image);
                        break;
                    case 'image/png':
                        $image = imagecreatefrompng($file_path);
                        imagepng($image, $file_path, 7); // Compression level 7
                        imagedestroy($image);
                        break;
                    case 'image/gif':
                        $image = imagecreatefromgif($file_path);
                        imagegif($image, $file_path);
                        imagedestroy($image);
                        break;
                    case 'image/webp':
                        $image = imagecreatefromwebp($file_path);
                        imagewebp($image, $file_path, 85);
                        imagedestroy($image);
                        break;
                }
            }
        } catch (Exception $e) {
            // Silent fail - image optimization is optional
            error_log("Image optimization failed: " . $e->getMessage());
        }
    }

    /**
     * Sanitize filename
     * @param string $filename
     * @return string
     */
    public static function sanitizeFilename($filename) {
        // Remove special characters
        $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);
        // Remove multiple dots
        $filename = preg_replace('/\.+/', '.', $filename);
        // Remove leading/trailing dots
        $filename = trim($filename, '.');
        
        return $filename;
    }

    /**
     * Delete file
     * @param string $file_path
     * @return bool
     */
    public static function deleteFile($file_path) {
        try {
            $full_path = self::$config['upload_path'] . $file_path;
            
            if (file_exists($full_path) && is_file($full_path)) {
                return unlink($full_path);
            }
            
            return false;
        } catch (Exception $e) {
            error_log("File deletion error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get file info
     * @param string $file_path
     * @return array|null
     */
    public static function getFileInfo($file_path) {
        try {
            $full_path = self::$config['upload_path'] . $file_path;
            
            if (!file_exists($full_path)) {
                return null;
            }

            return [
                'filename' => basename($full_path),
                'size' => filesize($full_path),
                'extension' => pathinfo($full_path, PATHINFO_EXTENSION),
                'mime_type' => mime_content_type($full_path),
                'created_time' => filectime($full_path),
                'modified_time' => filemtime($full_path)
            ];
        } catch (Exception $e) {
            return null;
        }
    }

    /**
     * Format file size
     * @param int $bytes
     * @return string
     */
    public static function formatFileSize($bytes) {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));

        return round($bytes, 2) . ' ' . $units[$pow];
    }

    /**
     * Get file icon based on extension
     * @param string $extension
     * @return string
     */
    public static function getFileIcon($extension) {
        $extension = strtolower($extension);

        $icons = [
            'pdf' => 'file-pdf',
            'doc' => 'file-word',
            'docx' => 'file-word',
            'xls' => 'file-excel',
            'xlsx' => 'file-excel',
            'ppt' => 'file-powerpoint',
            'pptx' => 'file-powerpoint',
            'zip' => 'file-archive',
            'rar' => 'file-archive',
            'jpg' => 'file-image',
            'jpeg' => 'file-image',
            'png' => 'file-image',
            'gif' => 'file-image',
            'mp4' => 'file-video',
            'avi' => 'file-video',
            'mov' => 'file-video',
            'txt' => 'file-text'
        ];

        return $icons[$extension] ?? 'file';
    }

    /**
     * Create thumbnail for image
     * @param string $file_path
     * @param int $width
     * @param int $height
     * @return string|null
     */
    public static function createThumbnail($file_path, $width = 150, $height = 150) {
        try {
            $full_path = self::$config['upload_path'] . $file_path;
            
            if (!file_exists($full_path) || !self::isValidImage($full_path)) {
                return null;
            }

            $image_info = getimagesize($full_path);
            $mime = $image_info['mime'];

            if (!extension_loaded('gd')) {
                return null;
            }

            // Create image resource
            switch ($mime) {
                case 'image/jpeg':
                    $image = imagecreatefromjpeg($full_path);
                    break;
                case 'image/png':
                    $image = imagecreatefrompng($full_path);
                    break;
                case 'image/gif':
                    $image = imagecreatefromgif($full_path);
                    break;
                default:
                    return null;
            }

            // Create thumbnail
            $thumb = imagecreatetruecolor($width, $height);
            imagecopyresampled(
                $thumb, 
                $image, 
                0, 0, 0, 0, 
                $width, $height, 
                imagesx($image), 
                imagesy($image)
            );

            // Save thumbnail
            $thumb_path = $full_path . '_thumb.jpg';
            imagejpeg($thumb, $thumb_path, 85);
            imagedestroy($thumb);
            imagedestroy($image);

            return str_replace(
                self::$config['upload_path'],
                '',
                $thumb_path
            );
        } catch (Exception $e) {
            error_log("Thumbnail creation error: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Batch delete files
     * @param array $file_paths
     * @return int (number of deleted files)
     */
    public static function batchDeleteFiles($file_paths) {
        $deleted = 0;
        
        foreach ($file_paths as $file_path) {
            if (self::deleteFile($file_path)) {
                $deleted++;
            }
        }

        return $deleted;
    }
}

?>