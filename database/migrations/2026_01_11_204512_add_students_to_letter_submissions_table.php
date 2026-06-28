<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('letter_submissions', function (Blueprint $table) {
            if (!Schema::hasColumn('letter_submissions', 'students')) {
                $table->json('students')->nullable()->after('form_data');
            }
        });
    }

    public function down()
    {
        Schema::table('letter_submissions', function (Blueprint $table) {
            $table->dropColumn('students');
        });
    }
};