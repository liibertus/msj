<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('surf_packages')) {
            $addRegularPrice = ! Schema::hasColumn('surf_packages', 'regular_price_eur');
            $addSalePrice = ! Schema::hasColumn('surf_packages', 'sale_price_eur');

            if ($addRegularPrice || $addSalePrice) {
                Schema::table('surf_packages', function (Blueprint $table) use ($addRegularPrice, $addSalePrice) {
                    if ($addRegularPrice) $table->decimal('regular_price_eur', 10, 2)->nullable();
                    if ($addSalePrice) $table->decimal('sale_price_eur', 10, 2)->nullable();
                });
            }
        }

        if (! Schema::hasTable('promotions')) {
            Schema::create('promotions', function (Blueprint $table) {
                $table->id();
                $table->string('title', 180);
                $table->string('slug', 190)->unique();
                $table->foreignId('package_id')->nullable()->constrained('surf_packages')->nullOnDelete();
                $table->longText('description');
                $table->string('discount_type', 20)->default('percentage');
                $table->decimal('discount_value', 10, 2);
                $table->string('promo_code', 80)->nullable();
                $table->timestamp('starts_at')->nullable()->index();
                $table->timestamp('ends_at')->nullable()->index();
                $table->string('image_path', 2048)->nullable();
                $table->softDeletes();
                $table->timestamps();
            });
        }

        // Destinations, Getting Here steps and Facilities publish by default. Keep Journal drafts and package status intact.
        foreach (['destinations', 'getting_here_steps', 'facilities'] as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'is_published')) {
                DB::table($tableName)->whereNull('deleted_at')->update(['is_published' => true]);
            }
        }

        // Upgrade the previously seeded facility examples so they are visible and have useful local demo artwork.
        if (Schema::hasTable('facilities')) {
            $demoImages = [
                'bedroom-accommodation' => 'facilities/demo-bedroom.svg',
                'bathroom-facilities' => 'facilities/demo-bathroom.svg',
                'food-and-dining' => 'facilities/demo-food.svg',
                'speedboat-and-transfers' => 'facilities/demo-speedboat.svg',
                'wifi-and-connectivity' => 'facilities/demo-wifi.svg',
                'surfing-and-equipment' => 'facilities/demo-surfing.svg',
                'shared-and-outdoor-areas' => 'facilities/demo-common.svg',
            ];

            foreach ($demoImages as $slug => $imagePath) {
                DB::table('facilities')
                    ->where('slug', $slug)
                    ->whereNull('deleted_at')
                    ->where(function ($query) { $query->whereNull('image_path')->orWhere('image_path', ''); })
                    ->update(['image_path' => $imagePath, 'is_published' => true]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('promotions');

        if (Schema::hasTable('surf_packages')) {
            $columns = [];
            if (Schema::hasColumn('surf_packages', 'regular_price_eur')) $columns[] = 'regular_price_eur';
            if (Schema::hasColumn('surf_packages', 'sale_price_eur')) $columns[] = 'sale_price_eur';
            if ($columns !== []) Schema::table('surf_packages', fn (Blueprint $table) => $table->dropColumn($columns));
        }
    }
};
