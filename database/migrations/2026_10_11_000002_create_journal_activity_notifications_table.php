<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('journal_activity_notifications', function (Blueprint $table) {
            $table->id();
            $table->string('activity_type', 20)->index(); // comment | like
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('journal_post_id')->constrained('journal_posts')->cascadeOnDelete();
            $table->foreignId('journal_comment_id')->nullable()->constrained('journal_comments')->nullOnDelete();
            $table->timestamp('read_at')->nullable()->index();
            $table->timestamps();
            $table->index(['read_at', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journal_activity_notifications');
    }
};
