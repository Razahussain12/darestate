<?php
/**
 * File Upload Helper Functions
 * Handles file uploads with proper folder organization
 */

class UploadHelper {
    
    /**
     * Upload multiple images for properties, projects, etc.
     * @param array $files - $_FILES array
     * @param string $type - 'properties', 'projects', 'agents', 'sliders', etc.
     * @return array - Array of uploaded file paths
     */
    public static function uploadMultipleImages($files, $type) {
        $uploadedPaths = [];
        // Use absolute path for file operations
        $uploadDir = __DIR__ . "/../images/{$type}/";
        $relativeDir = "images/{$type}/";
        
        // Create directory if it doesn't exist
        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0755, true)) {
                error_log("[UploadHelper] Failed to create directory: $uploadDir");
                return [[false, 'Failed to create upload directory. Check permissions.']];
            }
        }
        
        $fileCount = count($files['name']);
        for ($i = 0; $i < $fileCount; $i++) {
            if ($files['error'][$i] === UPLOAD_ERR_OK) {
                $fileName = $files['name'][$i];
                $fileTmpName = $files['tmp_name'][$i];
                $fileType = $files['type'][$i];
                
                // Validate file type
                if (!self::isValidImageType($fileType)) {
                    $msg = 'Invalid image type: ' . $fileType . ' for file: ' . $fileName;
                    error_log("[UploadHelper] $msg");
                    $uploadedPaths[] = [false, $msg];
                    continue;
                }
                
                $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
                $uniqueFileName = uniqid() . '_' . time() . '.' . $fileExtension;
                $uploadPath = $uploadDir . $uniqueFileName; // Absolute path for move_uploaded_file
                $relPath = $relativeDir . $uniqueFileName;  // Relative path for DB/browser
                
                if (move_uploaded_file($fileTmpName, $uploadPath)) {
                    $uploadedPaths[] = $relPath;
                } else {
                    $msg = "Failed to move uploaded file: $fileTmpName to $uploadPath. Check permissions and available disk space.";
                    error_log("[UploadHelper] $msg");
                    $uploadedPaths[] = [false, $msg];
                }
            } else {
                $msg = 'Upload error code: ' . $files['error'][$i] . ' for file: ' . $files['name'][$i];
                error_log("[UploadHelper] $msg");
                $uploadedPaths[] = [false, $msg];
            }
        }
        return $uploadedPaths;
    }
    
    /**
     * Upload single image
     * @param array $file - Single file from $_FILES
     * @param string $type - Folder type
     * @return string|false - Uploaded file path or false on failure
     */
    public static function uploadSingleImage($file, $type) {
        $uploadDir = "images/{$type}/";
        
        // Create directory if it doesn't exist
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        if ($file['error'] === UPLOAD_ERR_OK) {
            $fileName = $file['name'];
            $fileTmpName = $file['tmp_name'];
            $fileType = $file['type'];
            
            // Validate file type
            if (!self::isValidImageType($fileType)) {
                return false;
            }
            
            // Generate unique filename
            $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
            $uniqueFileName = uniqid() . '_' . time() . '.' . $fileExtension;
            $uploadPath = $uploadDir . $uniqueFileName;
            
            // Move uploaded file
            if (move_uploaded_file($fileTmpName, $uploadPath)) {
                return $uploadPath;
            }
        }
        
        return false;
    }
    
    /**
     * Upload video file
     * @param array $file - Video file from $_FILES
     * @return string|false - Uploaded file path or false on failure
     */
    public static function uploadVideo($file) {
        $uploadDir = __DIR__ . "/../images/videos/";
        $relativeDir = "images/videos/";
        
        // Create directory if it doesn't exist
        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0755, true)) {
                error_log("[UploadHelper] Failed to create video directory: $uploadDir");
                return [false, 'Failed to create video upload directory. Check permissions.'];
            }
        }
        
        if ($file['error'] === UPLOAD_ERR_OK) {
            $fileName = $file['name'];
            $fileTmpName = $file['tmp_name'];
            $fileType = $file['type'];
            
            // Validate video file type
            if (!self::isValidVideoType($fileType)) {
                $msg = 'Invalid video type: ' . $fileType . ' for file: ' . $fileName;
                error_log("[UploadHelper] $msg");
                return [false, $msg];
            }
            
            $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
            $uniqueFileName = uniqid() . '_' . time() . '.' . $fileExtension;
            $uploadPath = $uploadDir . $uniqueFileName; // Absolute path
            $relPath = $relativeDir . $uniqueFileName;  // Relative path
            
            if (move_uploaded_file($fileTmpName, $uploadPath)) {
                return $relPath;
            } else {
                $msg = "Failed to move uploaded video file: $fileTmpName to $uploadPath. Check permissions and available disk space.";
                error_log("[UploadHelper] $msg");
                return [false, $msg];
            }
        }
        $msg = 'Upload error code: ' . $file['error'] . ' for file: ' . $file['name'];
        error_log("[UploadHelper] $msg");
        return [false, $msg];
    }
    
    /**
     * Upload logo file
     * @param array $file - Logo file from $_FILES
     * @return string|false - Uploaded file path or false on failure
     */
    public static function uploadLogo($file) {
        $uploadDir = "images/Logo/";
        
        // Create directory if it doesn't exist
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        if ($file['error'] === UPLOAD_ERR_OK) {
            $fileName = $file['name'];
            $fileTmpName = $file['tmp_name'];
            $fileType = $file['type'];
            
            // Validate image file type
            if (!self::isValidImageType($fileType)) {
                return false;
            }
            
            // Generate unique filename
            $fileExtension = pathinfo($fileName, PATHINFO_EXTENSION);
            $uniqueFileName = uniqid() . '_' . time() . '.' . $fileExtension;
            $uploadPath = $uploadDir . $uniqueFileName;
            
            // Move uploaded file
            if (move_uploaded_file($fileTmpName, $uploadPath)) {
                return $uploadPath;
            }
        }
        
        return false;
    }
    
    /**
     * Validate image file type
     * @param string $fileType - MIME type
     * @return bool
     */
    private static function isValidImageType($fileType) {
        $allowedTypes = [
            'image/jpeg',
            'image/jpg',
            'image/png',
            'image/gif',
            'image/webp'
        ];
        
        return in_array($fileType, $allowedTypes);
    }
    
    /**
     * Validate video file type
     * @param string $fileType - MIME type
     * @return bool
     */
    private static function isValidVideoType($fileType) {
        $allowedTypes = [
            'video/mp4',
            'video/avi',
            'video/mov',
            'video/wmv',
            'video/flv',
            'video/webm'
        ];
        
        return in_array($fileType, $allowedTypes);
    }
    
    /**
     * Delete file from server
     * @param string $filePath - Path to file to delete
     * @return bool - Success status
     */
    public static function deleteFile($filePath) {
        if (file_exists($filePath)) {
            return unlink($filePath);
        }
        return false;
    }
    
    /**
     * Get file size in human readable format
     * @param int $bytes - File size in bytes
     * @return string - Human readable file size
     */
    public static function formatFileSize($bytes) {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        
        $bytes /= pow(1024, $pow);
        
        return round($bytes, 2) . ' ' . $units[$pow];
    }
}
?> 




