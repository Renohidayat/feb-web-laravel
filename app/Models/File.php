<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class File extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'folder_id',
        'name',
        'original_name',
        'file_path',
        'file_type',
        'mime_type',
        'file_size',
        'description',
        'download_count',
        'is_public',
    ];

    protected $casts = [
        'is_public' => 'boolean',
        'download_count' => 'integer',
        'file_size' => 'integer',
    ];

    /**
     * Relationship: Category
     */
    public function category()
    {
        return $this->belongsTo(DocumentCategory::class, 'category_id');
    }

    /**
     * Relationship: Folder
     */
    public function folder()
    {
        return $this->belongsTo(Folder::class, 'folder_id');
    }

    /**
     * Get file URL
     */
    public function getFileUrlAttribute()
    {
        if ($this->file_path && Storage::disk('public')->exists($this->file_path)) {
            return asset('storage/' . $this->file_path);
        }
        return null;
    }

    /**
     * Get formatted file size
     */
    public function getFormattedSizeAttribute()
    {
        return $this->formatBytes($this->file_size);
    }

    /**
     * Get file icon based on type
     */
    public function getFileIconAttribute()
    {
        return match($this->file_type) {
            'pdf' => 'fa-file-pdf text-danger',
            'doc', 'docx' => 'fa-file-word text-primary',
            'xls', 'xlsx' => 'fa-file-excel text-success',
            'ppt', 'pptx' => 'fa-file-powerpoint text-warning',
            'jpg', 'jpeg', 'png', 'gif', 'webp' => 'fa-file-image text-info',
            'zip', 'rar', '7z' => 'fa-file-archive text-secondary',
            'txt' => 'fa-file-alt text-muted',
            default => 'fa-file text-muted',
        };
    }

    /**
     * Get file color based on type
     */
    public function getFileColorAttribute()
    {
        return match($this->file_type) {
            'pdf' => 'bg-red-100 text-red-800',
            'doc', 'docx' => 'bg-blue-100 text-blue-800',
            'xls', 'xlsx' => 'bg-green-100 text-green-800',
            'ppt', 'pptx' => 'bg-orange-100 text-orange-800',
            'jpg', 'jpeg', 'png', 'gif', 'webp' => 'bg-cyan-100 text-cyan-800',
            'zip', 'rar', '7z' => 'bg-gray-100 text-gray-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /**
     * Check if file is image
     */
    public function isImage()
    {
        return in_array($this->file_type, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
    }

    /**
     * Increment download count
     */
    public function incrementDownloads()
    {
        $sessionKey = 'file_downloaded_' . $this->id;
        if (!session()->has($sessionKey)) {
            $this->increment('download_count');
            session()->put($sessionKey, true);
        }
    }

    /**
     * Format bytes
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }

    /**
     * Boot method
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-delete physical file when record deleted
        static::deleting(function ($file) {
            if ($file->file_path && Storage::disk('public')->exists($file->file_path)) {
                Storage::disk('public')->delete($file->file_path);
                
                Log::info('File deleted from storage', [
                    'file_id' => $file->id,
                    'file_path' => $file->file_path
                ]);
            }
        });
    }
}