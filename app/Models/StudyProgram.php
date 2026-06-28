<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyProgram extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'accreditation',
        'accreditation_image',
        'hero_image',
        'vision',
        'mission',
        'goals',
        'head_name',
        'head_image',
        'head_message',
        'graduate_profile',
        'curriculum_summary',
        'curriculum_file',
        'facilities',
        'color_theme',
        'lecturer_category',
    ];

    public function getHeroImageUrlAttribute()
    {
        if ($this->hero_image && \Illuminate\Support\Facades\Storage::disk('public')->exists($this->hero_image)) {
            return asset('storage/' . $this->hero_image);
        }
        return asset('images/default-hero.jpg');
    }

    public function getAccreditationImageUrlAttribute()
    {
        if ($this->accreditation_image && \Illuminate\Support\Facades\Storage::disk('public')->exists($this->accreditation_image)) {
            return asset('storage/' . $this->accreditation_image);
        }
        return null; // Return null so we can check in blade if it exists
    }

    public function getHeadImageUrlAttribute()
    {
        if ($this->head_image && \Illuminate\Support\Facades\Storage::disk('public')->exists($this->head_image)) {
            return asset('storage/' . $this->head_image);
        }
        return asset('images/default-lecturer.png');
    }

    public function getCurriculumFileUrlAttribute()
    {
        if ($this->curriculum_file && \Illuminate\Support\Facades\Storage::disk('public')->exists($this->curriculum_file)) {
            return asset('storage/' . $this->curriculum_file);
        }
        return null;
    }
}
