<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('study_programs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('accreditation')->nullable();
            $table->string('hero_image')->nullable();
            $table->longText('vision')->nullable();
            $table->longText('mission')->nullable();
            $table->string('head_name')->nullable();
            $table->string('head_image')->nullable();
            $table->text('head_message')->nullable();
            $table->longText('graduate_profile')->nullable();
            $table->longText('curriculum_summary')->nullable();
            $table->string('curriculum_file')->nullable();
            $table->longText('facilities')->nullable();
            $table->string('color_theme')->default('blue');
            $table->string('lecturer_category')->nullable();
            $table->timestamps();
        });

        // Seed default 3 prodi
        $now = now();
        DB::table('study_programs')->insert([
            [
                'name' => 'S1 Manajemen',
                'slug' => 'manajemen',
                'accreditation' => 'Baik Sekali',
                'color_theme' => 'blue',
                'lecturer_category' => 'Manajemen',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'S1 Akuntansi',
                'slug' => 'akuntansi',
                'accreditation' => 'Baik Sekali',
                'color_theme' => 'green',
                'lecturer_category' => 'Akutansi', // Sesuaikan dengan typo di DB dosen jika ada
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'S2 Magister Manajemen',
                'slug' => 'magister-manajemen',
                'accreditation' => 'Baik',
                'color_theme' => 'purple',
                'lecturer_category' => 'Magister Manajemen',
                'created_at' => $now,
                'updated_at' => $now,
            ]
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('study_programs');
    }
};
