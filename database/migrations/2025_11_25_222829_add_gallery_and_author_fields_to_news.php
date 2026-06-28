<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up(): void
{
    Schema::table('news', function (Blueprint $table) {
        if (!Schema::hasColumn('news', 'author_name')) {
            $table->string('author_name')->nullable()->after('author_id');
        }
        if (!Schema::hasColumn('news', 'gallery')) {
            $table->json('gallery')->nullable();
        }
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->dropColumn(['author_name', 'excerpt', 'reading_time']);
        });
        
        Schema::dropIfExists('news_images');
    }
};