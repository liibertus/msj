<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasColumn('journal_comments', 'parent_id')) {
            Schema::table('journal_comments', function (Blueprint $table) {
                $table->foreignId('parent_id')->nullable()->after('user_id')->constrained('journal_comments')->nullOnDelete();
            });
        }

        // Earlier versions held guest comments for manual approval. Publish those
        // comments now that the community is configured for immediate conversations.
        DB::table('journal_comments')->where('is_approved', false)->update(['is_approved' => true]);
    }

    public function down(): void
    {
        if (Schema::hasColumn('journal_comments', 'parent_id')) {
            Schema::table('journal_comments', function (Blueprint $table) {
                $table->dropConstrainedForeignId('parent_id');
            });
        }
    }
};
