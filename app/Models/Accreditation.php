<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Accreditation extends Model
{
    use HasFactory, SoftDeletes;

    // ✅ SIMPLIFIED TYPES (Hapus _old)
    const TYPE_PT = 'perguruan_tinggi';
    const TYPE_PRODI = 'program_studi';

    protected $fillable = [
        'type',
        'category',
        'study_program',
        'grade',
        'accreditation_body',
        'certificate_number',
        'certificate_file',
        'valid_from',
        'valid_until',
        'is_active',
        'is_historical', // ✅ NEW
        'description',
        'slug',
    ];

    protected $casts = [
        'valid_from' => 'date',
        'valid_until' => 'date',
        'is_active' => 'boolean',
        'is_historical' => 'boolean', // ✅ NEW
        'download_count' => 'integer',
    ];

    /**
     * ✅ UPDATED: Hapus tipe _old
     */
    public static function types()
    {
        return [
            self::TYPE_PT => 'Akreditasi Perguruan Tinggi',
            self::TYPE_PRODI => 'Akreditasi Program Studi',
        ];
    }

    public function getTypeLabelAttribute()
    {
        return self::types()[$this->type] ?? 'Unknown';
    }

    public static function categories()
    {
        return [
            'S1' => 'Strata 1 (S1)',
            'S2' => 'Strata 2 (S2)',
            'D3' => 'Diploma 3 (D3)',
        ];
    }

    public static function grades()
    {
        return [
            'A' => 'A (Sangat Baik)',
            'B' => 'B (Baik)',
            'C' => 'C (Cukup)',
            'Unggul' => 'Unggul',
            'Baik Sekali' => 'Baik Sekali',
            'Baik' => 'Baik',
        ];
    }

    public static function accreditationBodies()
    {
        return [
            'BAN-PT' => 'BAN-PT (Badan Akreditasi Nasional Perguruan Tinggi)',
            'LAM-Infokom' => 'LAM-Infokom',
            'IABEE' => 'IABEE',
            'LAMEMBA' => 'LAMEMBA',
        ];
    }

    /**
     * ✅ UPDATED: Status logic considers is_historical
     */
    public function isExpired()
    {
        return $this->valid_until < now();
    }

    public function isExpiringSoon()
    {
        return !$this->is_historical && 
               $this->valid_until->between(now(), now()->addMonths(6));
    }

    public function getStatusLabelAttribute()
    {
        if ($this->is_historical) {
            return 'Riwayat';
        } elseif ($this->isExpired()) {
            return 'Kadaluarsa';
        } elseif ($this->isExpiringSoon()) {
            return 'Akan Berakhir';
        } else {
            return 'Aktif';
        }
    }

    public function getStatusBadgeColorAttribute()
    {
        if ($this->is_historical) {
            return 'bg-secondary text-white';
        } elseif ($this->isExpired()) {
            return 'bg-red-100 text-red-800';
        } elseif ($this->isExpiringSoon()) {
            return 'bg-yellow-100 text-yellow-800';
        } else {
            return 'bg-green-100 text-green-800';
        }
    }

    public function getGradeBadgeColorAttribute()
    {
        return match($this->grade) {
            'A', 'Unggul' => 'bg-green-100 text-green-800',
            'B', 'Baik Sekali' => 'bg-blue-100 text-blue-800',
            'C', 'Baik' => 'bg-yellow-100 text-yellow-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getRemainingDaysAttribute()
    {
        if ($this->is_historical || $this->isExpired()) {
            return 0;
        }
        return now()->diffInDays($this->valid_until);
    }

    public function getCertificateUrlAttribute()
    {
        if ($this->certificate_file && 
            Storage::disk('public')->exists($this->certificate_file)) {
            return asset('storage/' . $this->certificate_file);
        }
        return null;
    }

    /**
     * ============================================
     * ✅ UPDATED SCOPES
     * ============================================
     */
    
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
                     ->where('is_historical', false);
    }

    public function scopeExpired($query)
    {
        return $query->where('valid_until', '<', now())
                     ->where('is_historical', false);
    }

    public function scopeValid($query)
    {
        return $query->where('valid_until', '>=', now())
                     ->where('is_historical', false);
    }

    public function scopeExpiringSoon($query)
    {
        return $query->whereBetween('valid_until', [now(), now()->addMonths(6)])
                     ->where('is_historical', false);
    }

    public function scopeByGrade($query, $grade)
    {
        return $query->where('grade', $grade);
    }

    public function scopeByProgram($query, $program)
    {
        return $query->where('study_program', $program);
    }

    /**
     * ✅ SIMPLIFIED TYPE SCOPES
     */
    public function scopePerguruanTinggi($query)
    {
        return $query->where('type', self::TYPE_PT);
    }

    public function scopeProgramStudi($query)
    {
        return $query->where('type', self::TYPE_PRODI);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * ✅ NEW: Scope untuk data historical
     */
    public function scopeHistorical($query)
    {
        return $query->where(function($q) {
            // Yang di-mark sebagai historical
            $q->where('is_historical', true)
              // ATAU yang sudah expired
              ->orWhere('valid_until', '<', now());
        });
    }

    /**
     * ✅ NEW: Scope untuk current/active data
     */
    public function scopeCurrent($query)
    {
        return $query->where('is_historical', false)
                     ->where('valid_until', '>=', now());
    }

    public function incrementDownloads()
    {
        $sessionKey = 'accreditation_downloaded_' . $this->id;
        if (!session()->has($sessionKey)) {
            $this->increment('download_count');
            session()->put($sessionKey, true);
        }
    }

   /**
 * Boot method
 */
protected static function boot()
{
    parent::boot();

    // ✅ UPDATED: Auto-generate unique slug
    static::creating(function ($accreditation) {
        if (empty($accreditation->slug)) {
            // Base slug dari type + program + grade
            $baseSlug = $accreditation->type . '-' . 
                       Str::slug($accreditation->study_program) . '-' . 
                       Str::slug($accreditation->grade);
            
            // ✅ FIX: Cek apakah slug sudah ada
            $slug = $baseSlug;
            $count = 1;
            
            while (static::withTrashed()->where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $count;
                $count++;
            }
            
            $accreditation->slug = $slug;
        }
    });

    // ✅ UPDATED: Auto-generate unique slug saat update
    static::updating(function ($accreditation) {
        // Jika type, study_program, atau grade berubah, regenerate slug
        if ($accreditation->isDirty(['type', 'study_program', 'grade'])) {
            $baseSlug = $accreditation->type . '-' . 
                       Str::slug($accreditation->study_program) . '-' . 
                       Str::slug($accreditation->grade);
            
            $slug = $baseSlug;
            $count = 1;
            
            // Ignore current record saat cek duplikat
            while (static::withTrashed()->where('slug', $slug)
                        ->where('id', '!=', $accreditation->id)
                        ->exists()) {
                $slug = $baseSlug . '-' . $count;
                $count++;
            }
            
            $accreditation->slug = $slug;
        }
    });

    // Auto-delete certificate file
    static::deleting(function ($accreditation) {
        if ($accreditation->certificate_file && 
            Storage::disk('public')->exists($accreditation->certificate_file)) {
            Storage::disk('public')->delete($accreditation->certificate_file);
            
            Log::info('Certificate file deleted', [
                'file' => $accreditation->certificate_file,
                'accreditation_id' => $accreditation->id
            ]);
        }
    });
}
}