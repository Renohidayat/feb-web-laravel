<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Lecturer extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'employee_type',
        'staff_category',      // BARU
        'pejabat_origin',      // BARU
        'name',
        'nuptk',
        'position',
        'employment_status',
        'study_program',
        'expertise',
        'email',
        'phone',
        'google_scholar_url',
        'sinta_id',
        'scopus_id',
        'orcid',
        'courses_taught',
        'teaching_experience',
        'structural_position',
        'academic_degree',
        'education_history',
        'education_s1',
        'education_s2',
        'education_s3',
        'research_interests',
        'publications',
        'conference_papers',
        'books_hki',
        'community_service',
        'certifications',
        'awards',
        'photo',
        'is_visible',
        'is_active',
        'slug',
    ];

    protected $casts = [
        'is_visible' => 'boolean',
        'is_active' => 'boolean',
        'profile_views' => 'integer',
    ];

    protected $guarded = [
        'id',
        'profile_views',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $hidden = [
        'deleted_at',
    ];

    /**
     * Boot method
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($lecturer) {
            if (empty($lecturer->slug)) {
                $lecturer->slug = Str::slug($lecturer->name);
                
                $originalSlug = $lecturer->slug;
                $count = 1;
                while (static::where('slug', $lecturer->slug)->exists()) {
                    $lecturer->slug = $originalSlug . '-' . $count++;
                }
            }

            if (empty($lecturer->employee_type)) {
                $lecturer->employee_type = 'dosen';
            }
        });

        static::deleting(function ($lecturer) {
            if ($lecturer->photo && Storage::disk('public')->exists($lecturer->photo)) {
                Storage::disk('public')->delete($lecturer->photo);
            }
        });
    }

    /**
     * Accessors
     */
    public function getPhotoUrlAttribute()
    {
        if ($this->photo && Storage::disk('public')->exists($this->photo)) {
            return asset('storage/' . $this->photo);
        }
        return asset('images/default-lecturer.png');
    }

    public function getFullNameAttribute()
    {
        $degree = $this->academic_degree ? $this->academic_degree . '. ' : '';
        return $degree . $this->name;
    }

    public function getEmployeeTypeNameAttribute()
    {
        return self::employeeTypes()[$this->employee_type] ?? 'Unknown';
    }

    public function getStaffCategoryNameAttribute()
    {
        if ($this->employee_type === 'staff' && $this->staff_category) {
            return self::staffCategories()[$this->staff_category] ?? '-';
        }
        return '-';
    }

    public function getPejabatOriginNameAttribute()
    {
        if ($this->employee_type === 'pejabat' && $this->pejabat_origin) {
            return self::pejabatOrigins()[$this->pejabat_origin] ?? '-';
        }
        return '-';
    }

    public function getAcademicDegreeLabelAttribute()
    {
        return self::academicDegrees()[$this->academic_degree] ?? '-';
    }

    public function getEducationSummaryAttribute()
    {
        $education = [];
        if ($this->education_s1) $education[] = 'S1: ' . $this->education_s1;
        if ($this->education_s2) $education[] = 'S2: ' . $this->education_s2;
        if ($this->education_s3) $education[] = 'S3: ' . $this->education_s3;
        
        return !empty($education) ? implode(' | ', $education) : '-';
    }

    /**
     * Get ID label based on type
     */
    public function getIdLabelAttribute()
    {
        if ($this->isDosen()) {
            return 'NUPTK';
        } elseif ($this->isPejabat()) {
            return $this->pejabat_origin === 'dosen' ? 'NUPTK' : 'NIP';
        }
        return 'NIP';
    }

    /**
     * Check if NUPTK/NIP is required
     */
    public function isIdRequired()
    {
        // Wajib untuk Dosen
        if ($this->isDosen()) return true;
        
        // Wajib untuk Pejabat dari Dosen
        if ($this->isPejabat() && $this->pejabat_origin === 'dosen') return true;
        
        // Opsional untuk Staff dan Pejabat dari Staff
        return false;
    }

    /**
     * Profile completeness
     */
    public function isProfileComplete()
    {
        $requiredFields = ['name', 'email'];
        
        // NUPTK/NIP wajib untuk dosen & pejabat dari dosen
        if ($this->isIdRequired()) {
            $requiredFields[] = 'nuptk';
        }
        
        if ($this->isDosen()) {
            $requiredFields = array_merge($requiredFields, [
                'position', 'study_program', 'academic_degree', 'expertise'
            ]);
        }
        
        if ($this->isStaff()) {
            $requiredFields[] = 'staff_category';
        }
        
        if ($this->isPejabat()) {
            $requiredFields[] = 'pejabat_origin';
        }
        
        foreach ($requiredFields as $field) {
            if (empty($this->$field)) {
                return false;
            }
        }
        
        return true;
    }

    public function getProfileCompletenessAttribute()
    {
        $baseFields = ['name', 'email', 'phone', 'photo', 'employment_status'];
        
        if ($this->isIdRequired()) {
            $baseFields[] = 'nuptk';
        }
        
        $additionalFields = [];
        
        if ($this->isDosen()) {
            $additionalFields = [
                'position', 'study_program', 'expertise', 'academic_degree',
                'education_s1', 'education_s2', 'courses_taught', 'teaching_experience',
                'publications', 'certifications', 'google_scholar_url', 'sinta_id'
            ];
        } elseif ($this->isPejabat()) {
            $additionalFields = [
                'pejabat_origin', 'academic_degree', 'education_s1', 'education_s2', 
                'structural_position', 'certifications'
            ];
        } elseif ($this->isStaff()) {
            $additionalFields = ['staff_category', 'structural_position'];
        }
        
        $fields = array_merge($baseFields, $additionalFields);
        
        $filled = 0;
        foreach ($fields as $field) {
            if (!empty($this->$field)) {
                $filled++;
            }
        }
        
        return count($fields) > 0 ? round(($filled / count($fields)) * 100) : 0;
    }

    /**
     * Scopes
     */
    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeDosen($query)
    {
        return $query->where('employee_type', 'dosen');
    }

    public function scopeStaff($query)
    {
        return $query->where('employee_type', 'staff');
    }

    public function scopePejabat($query)
    {
        return $query->where('employee_type', 'pejabat');
    }

    public function scopeByProgram($query, $program)
    {
        return $query->where('study_program', $program);
    }

    public function scopeByEmploymentStatus($query, $status)
    {
        return $query->where('employment_status', $status);
    }

    public function scopeByEmployeeType($query, $type)
    {
        return $query->where('employee_type', $type);
    }

    public function scopeByStaffCategory($query, $category)
    {
        return $query->where('employee_type', 'staff')
                     ->where('staff_category', $category);
    }

    /**
     * Utility methods
     */
    public function incrementViews()
    {
        $sessionKey = 'lecturer_viewed_' . $this->id;
        if (!session()->has($sessionKey)) {
            $this->increment('profile_views');
            session()->put($sessionKey, true);
        }
    }

    public static function isValidNuptk($nuptk, $employeeType = 'dosen', $pejabatOrigin = null)
    {
        // Dosen: NUPTK 16 digit wajib (format: NUPTK standar)
        if ($employeeType === 'dosen') {
            return preg_match('/^[0-9]{16}$/', $nuptk);
        }
        
        // Pejabat dari Dosen: NUPTK 16 digit wajib
        if ($employeeType === 'pejabat' && $pejabatOrigin === 'dosen') {
            return preg_match('/^[0-9]{16}$/', $nuptk);
        }
        
        // Pejabat dari Staff: NIP opsional
        if ($employeeType === 'pejabat' && $pejabatOrigin === 'staff') {
            return empty($nuptk) || strlen($nuptk) <= 20;
        }
        
        // Staff: NIP opsional
        return empty($nuptk) || strlen($nuptk) <= 20;
    }

    // Keep old method for backward compatibility (alias)
    public static function isValidNidn($nidn, $employeeType = 'dosen', $pejabatOrigin = null)
    {
        return self::isValidNuptk($nidn, $employeeType, $pejabatOrigin);
    }

    /**
     * Helper methods
     */
    public function isDosen()
    {
        return $this->employee_type === 'dosen';
    }

    public function isStaff()
    {
        return $this->employee_type === 'staff';
    }

    public function isPejabat()
    {
        return $this->employee_type === 'pejabat';
    }

    public function canHaveAcademicFields()
    {
        return $this->isDosen();
    }

    public function canHaveEducationFields()
    {
        return in_array($this->employee_type, ['dosen', 'pejabat']);
    }

    /**
     * Static options
     */
    public static function employeeTypes()
    {
        return [
            'dosen' => 'Dosen',
            'staff' => 'Staff',
            'pejabat' => 'Pejabat Struktural',
        ];
    }

    public static function staffCategories()
    {
        return [
            'administrasi' => 'Staff Administrasi',
            'akademik' => 'Staff Akademik',
            'keuangan' => 'Staff Keuangan',
            'laboratorium' => 'Staff Laboratorium',
            'perpustakaan' => 'Staff Perpustakaan',
            'it' => 'Staff IT',
            'umum' => 'Staff Umum / Lainnya',
        ];
    }

    public static function pejabatOrigins()
    {
        return [
            'dosen' => 'Berasal dari Dosen',
            'staff' => 'Berasal dari Staff',
        ];
    }

    public static function academicDegrees()
    {
        return [
            'S1' => 'Sarjana (S1)',
            'S2' => 'Magister (S2)',
            'S3' => 'Doktor (S3)',
            'Prof' => 'Profesor',
        ];
    }

    public static function employmentStatuses()
    {
        return [
            'Tetap' => 'Dosen Tetap',
            'Tidak Tetap' => 'Dosen Tidak Tetap',
        ];
    }

    /**
     * Helper accessor for form displays
     */
    public function getNidnAttribute()
    {
        // Backward compatibility: return nuptk when accessing nidn
        return $this->attributes['nuptk'] ?? null;
    }

    /**
     * Badge colors
     */
    public function getEmployeeTypeBadgeColorAttribute()
    {
        return match($this->employee_type) {
            'dosen' => 'bg-primary',
            'staff' => 'bg-info',
            'pejabat' => 'bg-warning',
            default => 'bg-secondary',
        };
    }

    public function getProgramBadgeColorAttribute()
    {
        return match($this->study_program) {
            'Manajemen' => 'bg-blue-100 text-blue-800',
            'Akutansi' => 'bg-green-100 text-green-800',
            'Magister Manajemen' => 'bg-purple-100 text-purple-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getEmploymentBadgeColorAttribute()
    {
        return match($this->employment_status) {
            'Tetap' => 'bg-success',
            'Tidak Tetap' => 'bg-warning',
            default => 'bg-secondary',
        };
    }

    public function getStaffCategoryBadgeColorAttribute()
    {
        return match($this->staff_category) {
            'administrasi' => 'bg-primary',
            'akademik' => 'bg-success',
            'keuangan' => 'bg-warning',
            'laboratorium' => 'bg-info',
            'perpustakaan' => 'bg-secondary',
            'it' => 'bg-danger',
            'umum' => 'bg-dark',
            default => 'bg-secondary',
        };
    }
}