<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ✅ Table: document_categories (Kategori Prodi)
        Schema::create('document_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Manajemen, Akuntansi, Magister Manajemen
            $table->string('slug')->unique();
            $table->string('code', 10)->unique(); // MNJ, AKT, MM
            $table->text('description')->nullable();
            $table->string('color', 7)->default('#3B82F6'); // Hex color
            $table->string('icon')->default('fa-folder'); // FontAwesome icon
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // ✅ Table: folders
        Schema::create('folders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('document_categories')->onDelete('cascade');
            $table->foreignId('parent_id')->nullable()->constrained('folders')->onDelete('cascade');
            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_public')->default(false);
            $table->softDeletes();
            $table->timestamps();
            
            $table->index(['category_id', 'parent_id', 'order']);
        });

        // ✅ Table: files
        Schema::create('files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('document_categories')->onDelete('cascade');
            $table->foreignId('folder_id')->nullable()->constrained('folders')->onDelete('cascade');
            $table->string('name');
            $table->string('original_name');
            $table->string('file_path');
            $table->string('file_type', 10); // pdf, docx, xlsx, jpg, png, etc
            $table->string('mime_type');
            $table->unsignedBigInteger('file_size'); // in bytes
            $table->text('description')->nullable();
            $table->unsignedInteger('download_count')->default(0);
            $table->boolean('is_public')->default(false);
            $table->softDeletes();
            $table->timestamps();
            
            $table->index(['category_id', 'folder_id', 'file_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('files');
        Schema::dropIfExists('folders');
        Schema::dropIfExists('document_categories');
    }
};