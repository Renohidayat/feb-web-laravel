<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Profile extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'type',
        'name',
        'photo',
        'content',
    ];

    /**
     * DEFINISI TIPE PROFIL
     * Pastikan semua tipe yang diperlukan didaftarkan di sini.
     */
    public const TYPE_SEJARAH = 'sejarah';
    public const TYPE_VISI_MISI = 'visi-misi';
    public const TYPE_STRUKTUR = 'struktur-organisasi'; // <-- INI YANG MENYEBABKAN ERROR SEBELUMNYA
    public const TYPE_DEKAN = 'dekan';
    public const TYPE_KEMAHASISWAAN = 'kemahasiswaan';
    public const TYPE_SARANA = 'sarana';
    public const TYPE_AKADEMIK = 'akademik';

    /**
     * LIST TIPE UNTUK DROPDOWN
     * Key = Konstanta (disimpan di db), Value = Label (tampil di form)
     */
    public const TYPES = [
        self::TYPE_SEJARAH => 'Sejarah',
        self::TYPE_VISI_MISI => 'Visi & Misi',
        self::TYPE_STRUKTUR => 'Struktur Organisasi',
        self::TYPE_DEKAN => 'Dekan & Wakil Dekan',
        self::TYPE_KEMAHASISWAAN => 'Kemahasiswaan',
        self::TYPE_SARANA => 'Sarana & Prasarana',
        self::TYPE_AKADEMIK => 'Akademik',
    ];

    // Accessor untuk full URL Foto
    public function getPhotoUrlAttribute(): ?string
    {
        if (!$this->photo) {
            return null;
        }

        // Kalau URL sudah lengkap (misal dari seeder atau external link)
        if (str_starts_with($this->photo, 'http')) {
            return $this->photo;
        }

        // Cek apakah file benar-benar ada di storage
        // Note: Pengecekan 'exists' kadang memperlambat jika storage S3, 
        // tapi aman untuk local disk.
        if (Storage::disk('public')->exists($this->photo)) {
            return asset('storage/' . $this->photo);
        }

        // Fallback: tetap return path asset meskipun file fisik hilang
        return asset('storage/' . $this->photo);
    }

    // Helper untuk mengambil data berdasarkan tipe (dengan Cache)
    public static function getByType(string $type): ?self
    {
        // Cache selama 1 jam (3600 detik)
        return cache()->remember("profile.{$type}", 3600, function () use ($type) {
            return self::where('type', $type)->first();
        });
    }

    // Event Boot: Hapus cache saat data berubah
    protected static function boot()
    {
        parent::boot();

        static::saved(function ($profile) {
            cache()->forget("profile.{$profile->type}");
        });

        static::deleted(function ($profile) {
            cache()->forget("profile.{$profile->type}");
        });
        
        static::restored(function ($profile) {
            cache()->forget("profile.{$profile->type}");
        });
    }
}