<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $teams = config('permission.teams');
        $tableNames = config('permission.table_names');
        $columnNames = config('permission.column_names');
        $rolePivotKey = $columnNames['role_pivot_key'] ?? 'role_id';
        $permissionPivotKey = $columnNames['permission_pivot_key'] ?? 'permission_id';
        $modelMorphKey = $columnNames['model_morph_key'] ?? 'model_id';

        Schema::create($tableNames['permissions'], function (Blueprint $table) { $table->bigIncrements('id'); $table->string('name'); $table->string('guard_name'); $table->timestamps(); $table->unique(['name', 'guard_name']); });
        Schema::create($tableNames['roles'], function (Blueprint $table) use ($teams) {
            $table->bigIncrements('id');
            if ($teams || config('permission.testing')) { $table->unsignedBigInteger('team_id')->nullable(); $table->index('team_id'); }
            $table->string('name'); $table->string('guard_name'); $table->timestamps();
            if ($teams || config('permission.testing')) $table->unique(['team_id', 'name', 'guard_name']); else $table->unique(['name', 'guard_name']);
        });
        Schema::create($tableNames['model_has_permissions'], function (Blueprint $table) use ($tableNames, $modelMorphKey, $permissionPivotKey) {
            $table->unsignedBigInteger($permissionPivotKey); $table->string('model_type'); $table->unsignedBigInteger($modelMorphKey); $table->index([$modelMorphKey, 'model_type']);
            $table->foreign($permissionPivotKey)->references('id')->on($tableNames['permissions'])->onDelete('cascade'); $table->primary([$permissionPivotKey, $modelMorphKey, 'model_type']);
        });
        Schema::create($tableNames['model_has_roles'], function (Blueprint $table) use ($tableNames, $modelMorphKey, $rolePivotKey) {
            $table->unsignedBigInteger($rolePivotKey); $table->string('model_type'); $table->unsignedBigInteger($modelMorphKey); $table->index([$modelMorphKey, 'model_type']);
            $table->foreign($rolePivotKey)->references('id')->on($tableNames['roles'])->onDelete('cascade'); $table->primary([$rolePivotKey, $modelMorphKey, 'model_type']);
        });
        Schema::create($tableNames['role_has_permissions'], function (Blueprint $table) use ($tableNames, $permissionPivotKey, $rolePivotKey) {
            $table->unsignedBigInteger($permissionPivotKey); $table->unsignedBigInteger($rolePivotKey);
            $table->foreign($permissionPivotKey)->references('id')->on($tableNames['permissions'])->onDelete('cascade'); $table->foreign($rolePivotKey)->references('id')->on($tableNames['roles'])->onDelete('cascade');
            $table->primary([$permissionPivotKey, $rolePivotKey]);
        });
    }
    public function down(): void
    {
        $tableNames = config('permission.table_names');
        Schema::dropIfExists($tableNames['role_has_permissions']); Schema::dropIfExists($tableNames['model_has_roles']); Schema::dropIfExists($tableNames['model_has_permissions']); Schema::dropIfExists($tableNames['roles']); Schema::dropIfExists($tableNames['permissions']);
    }
};
