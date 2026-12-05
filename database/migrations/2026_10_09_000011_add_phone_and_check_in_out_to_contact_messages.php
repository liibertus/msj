<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('contact_messages')) return;

        $columnsToAdd = [];
        foreach (['phone_country_code', 'phone_number', 'check_in', 'check_out'] as $column) {
            if (! Schema::hasColumn('contact_messages', $column)) $columnsToAdd[] = $column;
        }

        if (! $columnsToAdd) return;

        Schema::table('contact_messages', function (Blueprint $table) use ($columnsToAdd) {
            if (in_array('phone_country_code', $columnsToAdd, true)) $table->string('phone_country_code', 8)->nullable();
            if (in_array('phone_number', $columnsToAdd, true)) $table->string('phone_number', 40)->nullable();
            if (in_array('check_in', $columnsToAdd, true)) $table->date('check_in')->nullable();
            if (in_array('check_out', $columnsToAdd, true)) $table->date('check_out')->nullable();
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('contact_messages')) return;
        $columns = array_values(array_filter(['phone_country_code', 'phone_number', 'check_in', 'check_out'], fn ($column) => Schema::hasColumn('contact_messages', $column)));
        if ($columns) Schema::table('contact_messages', fn (Blueprint $table) => $table->dropColumn($columns));
    }
};
