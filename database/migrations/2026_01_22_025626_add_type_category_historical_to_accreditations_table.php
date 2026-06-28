<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('accreditations', function (Blueprint $table) {
            // ✅ CEK: Tambah field TYPE hanya jika belum ada
            if (!Schema::hasColumn('accreditations', 'type')) {
                $table->enum('type', ['perguruan_tinggi', 'program_studi'])
                      ->default('program_studi')
                      ->after('id')
                      ->index();
            }
            
            // ✅ CEK: Tambah field CATEGORY hanya jika belum ada
            if (!Schema::hasColumn('accreditations', 'category')) {
                $table->string('category', 100)
                      ->nullable()
                      ->after('type')
                      ->index();
            }
            
            // ✅ CEK: Tambah field IS_HISTORICAL hanya jika belum ada
            if (!Schema::hasColumn('accreditations', 'is_historical')) {
                $table->boolean('is_historical')
                      ->default(false)
                      ->after('is_active')
                      ->index();
            }
        });

        // Set default values untuk existing data
        DB::table('accreditations')
            ->whereNull('is_historical')
            ->update(['is_historical' => false]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accreditations', function (Blueprint $table) {
            // Drop indexes dulu (jika ada)
            if (Schema::hasColumn('accreditations', 'type')) {
                $table->dropIndex(['type']);
                $table->dropColumn('type');
            }
            
            if (Schema::hasColumn('accreditations', 'category')) {
                $table->dropIndex(['category']);
                $table->dropColumn('category');
            }
            
            if (Schema::hasColumn('accreditations', 'is_historical')) {
                $table->dropIndex(['is_historical']);
                $table->dropColumn('is_historical');
            }
        });
    }
};