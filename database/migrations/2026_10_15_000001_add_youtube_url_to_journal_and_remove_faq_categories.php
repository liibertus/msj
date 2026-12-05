<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('journal_posts') && !Schema::hasColumn('journal_posts', 'youtube_url')) {
            Schema::table('journal_posts', function (Blueprint $table) { $table->string('youtube_url', 2048)->nullable()->after('image_path'); });
        }
        if (Schema::hasTable('faqs') && Schema::hasColumn('faqs', 'category')) {
            Schema::table('faqs', function (Blueprint $table) { $table->dropColumn('category'); });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('faqs') && !Schema::hasColumn('faqs', 'category')) {
            Schema::table('faqs', function (Blueprint $table) { $table->string('category', 100)->nullable()->index(); });
        }
        if (Schema::hasTable('journal_posts') && Schema::hasColumn('journal_posts', 'youtube_url')) {
            Schema::table('journal_posts', function (Blueprint $table) { $table->dropColumn('youtube_url'); });
        }
    }
};
