<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. TAMBAH KOLOM (hanya jika belum ada)
        Schema::table('lecturers', function (Blueprint $table) {

            if (!Schema::hasColumn('lecturers', 'employee_type')) {
                $table->enum('employee_type', ['dosen', 'pejabat', 'staff'])
                      ->default('dosen')
                      ->after('id');
            }

            if (!Schema::hasColumn('lecturers', 'staff_category')) {
                $table->enum('staff_category', [
                    'administrasi',
                    'akademik',
                    'keuangan',
                    'laboratorium',
                    'perpustakaan',
                    'it',
                    'umum'
                ])->nullable()->after('employee_type');
            }

            if (!Schema::hasColumn('lecturers', 'pejabat_origin')) {
                $table->enum('pejabat_origin', ['dosen', 'staff'])
                      ->nullable()
                      ->after('staff_category');
            }
        });

        // 2. UBAH KOLOM (AMAN)
        Schema::table('lecturers', function (Blueprint $table) {
            $table->string('nidn', 20)->nullable()->change();
        });
    }

    public function down(): void
    {
        // BALIKKAN nidn dulu
        Schema::table('lecturers', function (Blueprint $table) {
            $table->string('nidn', 10)->nullable(false)->change();
        });

        // HAPUS kolom TAMBAHAN (jika ada)
        Schema::table('lecturers', function (Blueprint $table) {

            if (Schema::hasColumn('lecturers', 'pejabat_origin')) {
                $table->dropColumn('pejabat_origin');
            }

            if (Schema::hasColumn('lecturers', 'staff_category')) {
                $table->dropColumn('staff_category');
            }

            if (Schema::hasColumn('lecturers', 'employee_type')) {
                $table->dropColumn('employee_type');
            }
        });
    }
};
