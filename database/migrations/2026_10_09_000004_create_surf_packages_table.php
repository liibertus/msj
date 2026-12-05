<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void { Schema::create('surf_packages', function (Blueprint $table) { $table->id(); $table->string('title'); $table->string('slug')->unique(); $table->decimal('price_eur', 10, 2); $table->string('duration_label')->default('per person / night'); $table->string('badge')->nullable(); $table->longText('description'); $table->json('features')->nullable(); $table->string('image_path', 2048)->nullable(); $table->unsignedInteger('sort_order')->default(0); $table->boolean('is_published')->default(false)->index(); $table->softDeletes(); $table->timestamps(); }); }
    public function down(): void { Schema::dropIfExists('surf_packages'); }
};
