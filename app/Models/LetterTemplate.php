<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LetterTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'content',
        'content_template',
        'form_fields',
        'is_active',
        'sort_order',
        'institution_name',
        'faculty_name',
        'institution_address',
        'letter_number_prefix',
        'requires_approval_signature',
        'approval_title',
        'approval_name',
        'approval_nip',
        'requires_secondary_signature',
        'secondary_signature_title',
        'secondary_signature_name',
        'secondary_signature_nip',
    ];

    protected $casts = [
        'form_fields' => 'array',
        'is_active' => 'boolean',
        'requires_approval_signature' => 'boolean',
        'requires_secondary_signature' => 'boolean',
    ];

    // ==================== RELATIONSHIPS ====================

    public function submissions()
    {
        return $this->hasMany(LetterSubmission::class, 'letter_template_id');
    }

    public function pendingSubmissions()
    {
        return $this->submissions()->where('status', 'pending');
    }

    public function approvedSubmissions()
    {
        return $this->submissions()->where('status', 'approved');
    }

    // ==================== SCOPES ====================

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeWithPendingSubmissions($query)
    {
        return $query->whereHas('submissions', function($q) {
            $q->where('status', 'pending');
        });
    }

    // ==================== ACCESSORS ====================

    public function getInstitutionNameAttribute($value)
    {
        return $value ?? 'UNIVERSITAS SEBELAS APRIL';
    }

    public function getFacultyNameAttribute($value)
    {
        return $value ?? 'FAKULTAS EKONOMI DAN BISNIS';
    }

    public function getLetterNumberPrefixAttribute($value)
    {
        return $value ?? 'B/FEB-UNSAP';
    }

    // ==================== MAIN METHOD ====================

    /**
     * ✅ FIXED: Render content dengan handle students table HTML
     * 
     * PENTING: Return HTML mentah (tidak di-escape) karena students table sudah HTML
     */
   public function getRenderedContent($submission): string
{
    $content = $this->content_template ?? '';
    
    if (empty($content)) {
        return '';
    }
    
    $formData = $submission->form_data ?? [];
    
    // ========================================
    // 1. SYSTEM PLACEHOLDERS (Support @ dan tanpa @)
    // ========================================
    $date = now()->locale('id')->isoFormat('D MMMM YYYY');
    $letterNumber = $submission->letter_number ?? $this->generateLetterNumber($submission);
    
    $systemPlaceholders = [
        // Format dengan @
        '@{{current_date}}' => $date,
        '@{{letter_number}}' => $letterNumber,
        '@{{approval_name}}' => $this->approval_name ?? '-',
        '@{{approval_title}}' => $this->approval_title ?? '-',
        '@{{approval_nip}}' => $this->approval_nip ?? '-',
        
        // Format tanpa @ (backward compatibility)
        '{{current_date}}' => $date,
        '{{letter_number}}' => $letterNumber,
        '{{approval_name}}' => $this->approval_name ?? '-',
        '{{approval_title}}' => $this->approval_title ?? '-',
        '{{approval_nip}}' => $this->approval_nip ?? '-',
    ];
    
    // ========================================
    // 2. FORM DATA PLACEHOLDERS
    // ========================================
    $formPlaceholders = [];
    
    if (!empty($formData) && is_array($formData)) {
        foreach ($formData as $key => $value) {
            $slugKey = $this->slugify($key);
            $formattedValue = $this->formatValue($value);
            
            // SUPPORT 6 FORMAT:
            $formPlaceholders["@{{form.{$slugKey}}}"] = $formattedValue;  // @{{form.nama_tujuan}}
            $formPlaceholders["{{form.{$slugKey}}}"] = $formattedValue;   // {{form.nama_tujuan}}
            $formPlaceholders["@{{{$key}}}"] = $formattedValue;           // @{{Nama Tujuan}}
            $formPlaceholders["{{{$key}}}"] = $formattedValue;            // {{Nama Tujuan}}
            $formPlaceholders["@{{{$slugKey}}}"] = $formattedValue;       // @{{nama_tujuan}}
            $formPlaceholders["{{{$slugKey}}}"] = $formattedValue;        // {{nama_tujuan}}
        }
    }
    
    // Merge placeholders
    $allPlaceholders = array_merge($systemPlaceholders, $formPlaceholders);
    
    // ========================================
    // 3. REPLACE ALL
    // ========================================
    $rendered = str_replace(
        array_keys($allPlaceholders),
        array_values($allPlaceholders),
        $content
    );
    
    return $rendered;
}

    /**
     * Format value berdasarkan tipe data
     */
    private function formatValue($value): string
    {
        if (is_array($value)) {
            return implode(', ', $value);
        }
        
        if (is_bool($value)) {
            return $value ? 'Ya' : 'Tidak';
        }
        
        if (is_string($value) || is_numeric($value)) {
            // PENTING: Jika value adalah HTML table (dari students), return as is
            // Jangan di-escape karena sudah HTML
            return (string) $value;
        }
        
        return (string) $value;
    }

    /**
     * Convert string ke slug format
     * Contoh: "Nama Mahasiswa" → "nama_mahasiswa"
     */
    private function slugify(string $text): string
    {
        $text = strtolower($text);
        $text = preg_replace('/[^a-z0-9]+/', '_', $text);
        $text = trim($text, '_');
        return $text;
    }

    /**
     * Generate letter number
     */
    public function generateLetterNumber($submission): string
    {
        $prefix = $this->letter_number_prefix ?? 'B/FEB-UNSAP';
        $date = $submission->submitted_at ?? now();
        $month = $date->format('m');
        $year = $date->format('Y');
        
        $count = $this->submissions()
            ->whereYear('submitted_at', $year)
            ->whereMonth('submitted_at', $month)
            ->where('id', '<=', $submission->id)
            ->count();
        
        $number = str_pad($count, 5, '0', STR_PAD_LEFT);
        
        return "{$number}/{$prefix}/{$month}/{$year}";
    }

    // ==================== OTHER METHODS ====================

    public function hasCustomHeader(): bool
    {
        return !empty($this->institution_name) 
            || !empty($this->faculty_name) 
            || !empty($this->institution_address);
    }

    public function requiresSignature(): bool
    {
        return $this->requires_approval_signature 
            || $this->requires_secondary_signature;
    }

    public function getFormField(string $name)
    {
        if (!is_array($this->form_fields)) {
            return null;
        }
        
        foreach ($this->form_fields as $field) {
            if (isset($field['name']) && $field['name'] === $name) {
                return $field;
            }
        }
        
        return null;
    }

    public function getRequiredFields(): array
    {
        if (!is_array($this->form_fields)) {
            return [];
        }
        
        return array_filter($this->form_fields, function($field) {
            return isset($field['required']) && $field['required'] === true;
        });
    }

    public function validateSubmissionData(array $data): array
    {
        $errors = [];
        $requiredFields = $this->getRequiredFields();
        
        foreach ($requiredFields as $field) {
            $fieldName = $field['name'] ?? null;
            
            if (!$fieldName) {
                continue;
            }
            
            if (!isset($data[$fieldName]) || empty($data[$fieldName])) {
                $label = $field['label'] ?? $fieldName;
                $errors[$fieldName] = "Field {$label} wajib diisi";
            }
        }
        
        return $errors;
    }

    public function getPreviewContent(array $sampleData = []): string
    {
        $content = $this->content_template ?? '';
        
        if (empty($content)) {
            return '';
        }
        
        $placeholders = [
            '{{tanggal_pengajuan}}' => now()->locale('id')->isoFormat('D MMMM YYYY'),
            '{{nomor_surat}}' => '00001/' . ($this->letter_number_prefix ?? 'B/FEB-UNSAP') . '/' . now()->format('m/Y'),
            '{{form.nama_mahasiswa}}' => $sampleData['nama_mahasiswa'] ?? '[Nama Mahasiswa]',
            '{{nama_mahasiswa}}' => $sampleData['nama_mahasiswa'] ?? '[Nama Mahasiswa]',
            '{{form.nim}}' => $sampleData['nim'] ?? '[NIM]',
            '{{nim}}' => $sampleData['nim'] ?? '[NIM]',
        ];
        
        foreach ($sampleData as $key => $value) {
            $placeholders["{{form.$key}}"] = $value;
        }
        
        return str_replace(
            array_keys($placeholders), 
            array_values($placeholders), 
            $content
        );
    }

    public static function getAvailablePlaceholders(): array
    {
        return [
            'basic' => [
                '{{tanggal_pengajuan}}' => 'Tanggal pengajuan surat',
                '{{nomor_surat}}' => 'Nomor surat otomatis',
                '{{current_date}}' => 'Tanggal hari ini',
            ],
            'student' => [
                '{{form.nama_mahasiswa}}' => 'Nama mahasiswa',
                '{{form.nim}}' => 'NIM mahasiswa',
                '{{form.prodi}}' => 'Program studi',
            ],
            'signature' => [
                '{{approval_name}}' => 'Nama pejabat penandatangan',
                '{{approval_title}}' => 'Jabatan penandatangan',
                '{{approval_nip}}' => 'NIP penandatangan',
            ],
        ];
    }

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($template) {
            if (empty($template->institution_name)) {
                $template->institution_name = 'UNIVERSITAS SEBELAS APRIL';
            }
            
            if (empty($template->faculty_name)) {
                $template->faculty_name = 'FAKULTAS EKONOMI DAN BISNIS';
            }
            
            if (empty($template->letter_number_prefix)) {
                $template->letter_number_prefix = 'B/FEB-UNSAP';
            }
        });
    }
}