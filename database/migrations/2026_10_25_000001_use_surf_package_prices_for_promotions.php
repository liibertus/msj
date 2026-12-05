<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('promotions')) {
            return;
        }

        $obsoleteColumns = array_values(array_filter(
            ['discount_type', 'discount_value', 'promo_code'],
            fn (string $column): bool => Schema::hasColumn('promotions', $column),
        ));

        if ($obsoleteColumns !== []) {
            Schema::table('promotions', function (Blueprint $table) use ($obsoleteColumns): void {
                $table->dropColumn($obsoleteColumns);
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('promotions')) {
            return;
        }

        $addDiscountType = ! Schema::hasColumn('promotions', 'discount_type');
        $addDiscountValue = ! Schema::hasColumn('promotions', 'discount_value');
        $addPromoCode = ! Schema::hasColumn('promotions', 'promo_code');

        if ($addDiscountType || $addDiscountValue || $addPromoCode) {
            Schema::table('promotions', function (Blueprint $table) use ($addDiscountType, $addDiscountValue, $addPromoCode): void {
                if ($addDiscountType) $table->string('discount_type', 20)->default('percentage');
                if ($addDiscountValue) $table->decimal('discount_value', 10, 2)->nullable();
                if ($addPromoCode) $table->string('promo_code', 80)->nullable();
            });
        }
    }
};
