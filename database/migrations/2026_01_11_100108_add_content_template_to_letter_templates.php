<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('letter_templates', function (Blueprint $table) {
            // Template konten surat (dengan placeholder)
            $table->longText('content_template')->nullable()->after('content');
            
            // Field untuk customize header
            $table->string('institution_name')->default('UNIVERSITAS SEBELAS APRIL')->after('content_template');
            $table->string('faculty_name')->default('FAKULTAS EKONOMI DAN BISNIS')->after('institution_name');
            $table->text('institution_address')->nullable()->after('faculty_name');
            
            // Jenis nomor surat
            $table->string('letter_number_prefix')->default('B/FEB-UNSAP')->after('institution_address');
            
            // Support multiple signatures
            $table->boolean('requires_secondary_signature')->default(false)->after('approval_nip');
            $table->string('secondary_signature_title')->nullable()->after('requires_secondary_signature');
            $table->string('secondary_signature_name')->nullable()->after('secondary_signature_title');
            $table->string('secondary_signature_nip')->nullable()->after('secondary_signature_name');
        });
    }

    public function down(): void
    {
        Schema::table('letter_templates', function (Blueprint $table) {
            $table->dropColumn([
                'content_template',
                'institution_name',
                'faculty_name',
                'institution_address',
                'letter_number_prefix',
                'requires_secondary_signature',
                'secondary_signature_title',
                'secondary_signature_name',
                'secondary_signature_nip'
            ]);
        });
    }
};