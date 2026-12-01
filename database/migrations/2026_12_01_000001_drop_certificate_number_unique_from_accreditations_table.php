<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Drop leftover single-column unique constraint on certificate_number so uniqueness
     * matches the composite (type, study_program, certificate_number) constraint.
     */
    public function up(): void
    {
        $indexes = DB::select("SHOW INDEX FROM accreditations WHERE Key_name = 'accreditations_certificate_number_unique'");
        if (!empty($indexes)) {
            Schema::table('accreditations', function (Blueprint $table) {
                $table->dropUnique('accreditations_certificate_number_unique');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $indexes = DB::select("SHOW INDEX FROM accreditations WHERE Key_name = 'accreditations_certificate_number_unique'");
        if (empty($indexes)) {
            Schema::table('accreditations', function (Blueprint $table) {
                $table->unique('certificate_number', 'accreditations_certificate_number_unique');
            });
        }
    }
};
