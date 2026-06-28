<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class Folder extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'category_id',
        'parent_id',
        'name',
        'slug',
        'description',
        'order',
        'is_public',
    ];

    protected $casts = [
        'is_public' => 'boolean',
    ];

    /**
     * Relationship: Category
     */
    public function category()
    {
        return $this->belongsTo(DocumentCategory::class, 'category_id');
    }

    /**
     * Relationship: Parent folder
     */
    public function parent()
    {
        return $this->belongsTo(Folder::class, 'parent_id');
    }

    /**
     * Relationship: Child folders
     */
    public function children()
    {
        return $this->hasMany(Folder::class, 'parent_id')->orderBy('order');
    }

    /**
     * Relationship: Files
     */
    public function files()
    {
        return $this->hasMany(File::class, 'folder_id')->latest();
    }

    /**
     * Get breadcrumb path
     */
    public function getBreadcrumbAttribute()
    {
        $breadcrumb = collect([$this]);
        $parent = $this->parent;

        while ($parent) {
            $breadcrumb->prepend($parent);
            $parent = $parent->parent;
        }

        return $breadcrumb;
    }

    /**
     * Get full path name
     */
    public function getFullPathAttribute()
    {
        return $this->breadcrumb->pluck('name')->implode(' / ');
    }

    /**
     * Get total files in this folder and subfolders
     */
    public function getTotalFilesAttribute()
    {
        $count = $this->files()->count();
        
        foreach ($this->children as $child) {
            $count += $child->total_files;
        }
        
        return $count;
    }

    /**
     * Get total subfolders
     */
    public function getTotalSubfoldersAttribute()
    {
        $count = $this->children()->count();
        
        foreach ($this->children as $child) {
            $count += $child->total_subfolders;
        }
        
        return $count;
    }

    /**
     * Boot method
     */
    protected static function boot()
    {
        parent::boot();

        // Auto-generate slug
        static::creating(function ($folder) {
            if (empty($folder->slug)) {
                $baseSlug = Str::slug($folder->name);
                $slug = $baseSlug;
                $count = 1;

                while (static::where('slug', $slug)
                            ->where('category_id', $folder->category_id)
                            ->where('parent_id', $folder->parent_id)
                            ->exists()) {
                    $slug = $baseSlug . '-' . $count;
                    $count++;
                }

                $folder->slug = $slug;
            }
        });

        // Cascade delete: delete all files when folder deleted
        static::deleting(function ($folder) {
            // Delete all files in this folder
            foreach ($folder->files as $file) {
                $file->delete();
            }
            
            // Delete all subfolders (will cascade)
            foreach ($folder->children as $child) {
                $child->delete();
            }
        });
    }
}