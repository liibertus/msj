<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('promotions')) return;

        $addTerms = ! Schema::hasColumn('promotions', 'terms_conditions');
        $addActive = ! Schema::hasColumn('promotions', 'is_active');

        if ($addTerms || $addActive) {
            Schema::table('promotions', function (Blueprint $table) use ($addTerms, $addActive): void {
                if ($addTerms) $table->json('terms_conditions')->nullable();
                if ($addActive) $table->boolean('is_active')->default(true);
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('promotions')) return;
        $columns = [];
        if (Schema::hasColumn('promotions', 'terms_conditions')) $columns[] = 'terms_conditions';
        if (Schema::hasColumn('promotions', 'is_active')) $columns[] = 'is_active';
        if ($columns !== []) Schema::table('promotions', fn (Blueprint $table) => $table->dropColumn($columns));
    }
};
