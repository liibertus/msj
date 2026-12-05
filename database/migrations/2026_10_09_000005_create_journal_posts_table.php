<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::create('journal_posts', function (Blueprint $table) { $table->id(); $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); $table->string('title'); $table->string('slug')->unique(); $table->string('excerpt', 700); $table->longText('body'); $table->string('image_path', 2048)->nullable(); $table->string('seo_title')->nullable(); $table->string('seo_description', 320)->nullable(); $table->timestamp('published_at')->nullable()->index(); $table->boolean('is_published')->default(false)->index(); $table->unsignedBigInteger('views_count')->default(0); $table->softDeletes(); $table->timestamps(); }); }
    public function down(): void { Schema::dropIfExists('journal_posts'); }
};
