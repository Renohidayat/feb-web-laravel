<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Buat tabel news dari awal
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null');
            $table->foreignId('author_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('author_name')->nullable();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->longText('content')->nullable();
            $table->string('featured_image')->nullable();
            $table->string('meta_title', 60)->nullable();
            $table->string('meta_description', 160)->nullable();
            $table->string('meta_keywords')->nullable();
            $table->unsignedInteger('views')->default(0);
            $table->unsignedInteger('reading_time')->default(0);
            $table->boolean('is_published')->default(false);
            $table->boolean('show_on_homepage')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        // Buat tabel news_images
        if (!Schema::hasTable('news_images')) {
            Schema::create('news_images', function (Blueprint $table) {
                $table->id();
                $table->foreignId('news_id')->constrained('news')->onDelete('cascade');
                $table->string('image_path');
                $table->string('caption')->nullable();
                $table->integer('order')->default(0);
                $table->timestamps();
                $table->index('news_id');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('news_images');
        Schema::dropIfExists('news');
    }
};