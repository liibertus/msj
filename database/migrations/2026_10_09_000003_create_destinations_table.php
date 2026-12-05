<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::create('destinations', function (Blueprint $table) { $table->id(); $table->string('title'); $table->string('slug')->unique(); $table->string('location')->nullable(); $table->string('excerpt', 600)->nullable(); $table->longText('description'); $table->string('image_path', 2048)->nullable(); $table->string('seo_title')->nullable(); $table->string('seo_description', 320)->nullable(); $table->unsignedInteger('sort_order')->default(0); $table->boolean('is_published')->default(false)->index(); $table->softDeletes(); $table->timestamps(); }); }
    public function down(): void { Schema::dropIfExists('destinations'); }
};
