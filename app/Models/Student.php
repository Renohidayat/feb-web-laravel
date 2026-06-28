<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class Student extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'nim',
        'nik',
        'nama',
        'program_studi',
        'tanggal_masuk',
        'status',
        'jenis',
        'biaya_masuk',
        'jenis_kelamin',
        'tempat_lahir',           // ✅ BARU: Kolom tempat lahir terpisah
        'tanggal_lahir',          // ✅ BARU: Kolom tanggal lahir terpisah
        'tempat_tanggal_lahir',   // ✅ DEPRECATED: Tetap ada untuk backward compatibility
        'agama',
        'alamat',
        'status_sync'
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'tanggal_lahir' => 'date',          // ✅ BARU: Cast tanggal_lahir
        'tempat_tanggal_lahir' => 'date',   // ✅ DEPRECATED: Tetap ada untuk backward compatibility
        'biaya_masuk' => 'decimal:2'
    ];

    /**
     * Relationship to User
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope active students
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'AKTIF');
    }

    /**
     * Scope by program studi
     */
    public function scopeByProdi($query, string $prodi)
    {
        return $query->where('program_studi', $prodi);
    }

    /**
     * Get formatted NIM
     */
    public function getFormattedNimAttribute(): string
    {
        return $this->nim;
    }

    /**
     * Get status badge color
     */
    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'AKTIF' => '<span class="badge bg-success">Aktif</span>',
            'CUTI' => '<span class="badge bg-warning">Cuti</span>',
            'LULUS' => '<span class="badge bg-info">Lulus</span>',
            'KELUAR' => '<span class="badge bg-danger">Keluar</span>',
            default => '<span class="badge bg-secondary">Unknown</span>'
        };
    }

    /**
     * ✅ ACCESSOR: Get full tempat, tanggal lahir string
     * Output: "SUMEDANG, 3 August 2005"
     */
    public function getTempatTanggalLahirLengkapAttribute(): ?string
    {
        if ($this->tempat_lahir && $this->tanggal_lahir) {
            return $this->tempat_lahir . ', ' . Carbon::parse($this->tanggal_lahir)->format('d F Y');
        }
        
        if ($this->tempat_tanggal_lahir) {
            return $this->tempat_tanggal_lahir->format('d F Y');
        }
        
        return null;
    }

    /**
     * ✅ ACCESSOR: Get password default (dari tanggal lahir)
     * Output: "03082005" (ddmmyyyy)
     */
    public function getPasswordDefaultAttribute(): ?string
    {
        if ($this->tanggal_lahir) {
            return Carbon::parse($this->tanggal_lahir)->format('dmY');
        }
        
        if ($this->tempat_tanggal_lahir) {
            return $this->tempat_tanggal_lahir->format('dmY');
        }
        
        return null;
    }
}