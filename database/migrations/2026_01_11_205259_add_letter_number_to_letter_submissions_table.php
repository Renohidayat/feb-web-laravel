<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('letter_submissions', function (Blueprint $table) {
            // Tambah kolom letter_number jika belum ada
            if (!Schema::hasColumn('letter_submissions', 'letter_number')) {
                $table->string('letter_number')->nullable()->after('status');
            }
        });
    }

    public function down()
    {
        Schema::table('letter_submissions', function (Blueprint $table) {
            $table->dropColumn('letter_number');
        });
    }
};