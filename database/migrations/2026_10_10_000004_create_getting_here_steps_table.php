<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('getting_here_steps', function (Blueprint $table) {
            $table->id();
            // Step number describes the route sequence; it is not a generic sort-order field.
            $table->unsignedSmallInteger('step_number')->default(1)->index();
            $table->string('title', 180);
            $table->string('slug', 190)->unique();
            $table->string('stage_label', 120)->nullable();
            $table->string('location', 190)->nullable();
            $table->longText('description');
            $table->text('travel_tip')->nullable();
            $table->string('image_path', 2048)->nullable();
            $table->boolean('is_published')->default(false)->index();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('getting_here_steps');
    }
};
