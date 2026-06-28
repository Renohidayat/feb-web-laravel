<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('lecturers', function (Blueprint $table) {
            $table->enum('employee_type', ['dosen', 'staff', 'pejabat'])
                  ->default('dosen')
                  ->after('id');

            $table->string('nidn', 20)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('lecturers', function (Blueprint $table) {
            $table->dropColumn('employee_type');

            $table->string('nidn', 255)->nullable()->change(); // kembalikan ke semula
        });
    }
};
