<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('letter_submissions', function (Blueprint $table) {
            // Make these columns nullable
            $table->string('nim')->nullable()->change();
            $table->string('prodi')->nullable()->change();
            $table->string('no_hp')->nullable()->change();
            $table->string('email')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('letter_submissions', function (Blueprint $table) {
            $table->string('nim')->nullable(false)->change();
            $table->string('prodi')->nullable(false)->change();
            $table->string('no_hp')->nullable(false)->change();
            $table->string('email')->nullable(false)->change();
        });
    }
};