<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::create('testimonials', function (Blueprint $table) { $table->id(); $table->string('author_name'); $table->string('country')->nullable(); $table->text('quote'); $table->unsignedTinyInteger('rating')->default(5); $table->string('source')->nullable(); $table->string('source_url', 2048)->nullable(); $table->unsignedInteger('sort_order')->default(0); $table->boolean('is_published')->default(false)->index(); $table->softDeletes(); $table->timestamps(); }); }
    public function down(): void { Schema::dropIfExists('testimonials'); }
};
