<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            // HANYA ubah tipe kolom, JANGAN tambah unique lagi
            $table->string('type')->change();
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            // Kembalikan ke enum lama (tanpa unique karena sudah ada)
            $table->enum('type', [
                'Dekan',
                'kemahasiswaan',
                'struktur',
                'sarana',
                'visi_misi'
            ])->change();
        });
    }
};
