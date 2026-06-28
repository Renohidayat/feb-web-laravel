<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'code',
        'description',
        'color',
        'icon',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Relationship: Folders
     */
    public function folders()
    {
        return $this->hasMany(Folder::class, 'category_id');
    }

    /**
     * Relationship: Root folders only
     */
    public function rootFolders()
    {
        return $this->hasMany(Folder::class, 'category_id')
                    ->whereNull('parent_id')
                    ->orderBy('order');
    }

    /**
     * Relationship: Files
     */
    public function files()
    {
        return $this->hasMany(File::class, 'category_id');
    }

    /**
     * Relationship: Root files only (not in any folder)
     */
    public function rootFiles()
    {
        return $this->hasMany(File::class, 'category_id')
                    ->whereNull('folder_id')
                    ->latest();
    }

    /**
     * Get total folders count
     */
    public function getTotalFoldersAttribute()
    {
        return $this->folders()->count();
    }

    /**
     * Get total files count
     */
    public function getTotalFilesAttribute()
    {
        return $this->files()->count();
    }

    /**
     * Get total size in bytes
     */
    public function getTotalSizeAttribute()
    {
        return $this->files()->sum('file_size');
    }

    /**
     * Get formatted total size
     */
    public function getFormattedSizeAttribute()
    {
        return $this->formatBytes($this->total_size);
    }

    /**
     * Format bytes to human readable
     */
    private function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, $precision) . ' ' . $units[$i];
    }
}