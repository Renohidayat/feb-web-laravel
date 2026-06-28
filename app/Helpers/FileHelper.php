<?php

namespace App\Helpers;

class FileHelper
{
    /**
     * Get allowed file types
     */
    public static function getAllowedTypes()
    {
        return [
            // Documents
            'pdf',
            'doc', 'docx',
            'xls', 'xlsx',
            'ppt', 'pptx',
            'txt',
            
            // Images
            'jpg', 'jpeg', 'png', 'gif', 'webp', 'svg',
            
            // Archives
            'zip', 'rar', '7z',
            
            // Others
            'csv',
        ];
    }

    /**
     * Get allowed MIME types
     */
    public static function getAllowedMimeTypes()
    {
        return [
            // Documents
            'application/pdf',
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'text/plain',
            
            // Images
            'image/jpeg',
            'image/png',
            'image/gif',
            'image/webp',
            'image/svg+xml',
            
            // Archives
            'application/zip',
            'application/x-rar-compressed',
            'application/x-7z-compressed',
            
            // Others
            'text/csv',
        ];
    }

    /**
     * Format file size
     */
    public static function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }

    /**
     * Get file icon class
     */
    public static function getFileIcon($extension)
    {
        return match(strtolower($extension)) {
            'pdf' => 'fa-file-pdf text-danger',
            'doc', 'docx' => 'fa-file-word text-primary',
            'xls', 'xlsx' => 'fa-file-excel text-success',
            'ppt', 'pptx' => 'fa-file-powerpoint text-warning',
            'jpg', 'jpeg', 'png', 'gif', 'webp' => 'fa-file-image text-info',
            'zip', 'rar', '7z' => 'fa-file-archive text-secondary',
            'txt', 'csv' => 'fa-file-alt text-muted',
            default => 'fa-file text-muted',
        };
    }
}