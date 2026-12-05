<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('surf_packages')) {
            $addSeoTitle = ! Schema::hasColumn('surf_packages', 'seo_title');
            $addSeoDescription = ! Schema::hasColumn('surf_packages', 'seo_description');
            if ($addSeoTitle || $addSeoDescription) {
                Schema::table('surf_packages', function (Blueprint $table) use ($addSeoTitle, $addSeoDescription) {
                    if ($addSeoTitle) $table->string('seo_title', 190)->nullable();
                    if ($addSeoDescription) $table->string('seo_description', 320)->nullable();
                });
            }
        }

        foreach (['destinations', 'surf_packages', 'testimonials'] as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'sort_order')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('sort_order');
                });
            }
        }

        $seoSources = [
            'destinations' => ['suffix' => ' | Mentawai Surf Journey', 'primary' => 'excerpt', 'fallback' => 'description'],
            'surf_packages' => ['suffix' => ' | Mentawai Surf Packages', 'primary' => 'description', 'fallback' => null],
            'journal_posts' => ['suffix' => ' | Mentawai Surf Journey Journal', 'primary' => 'excerpt', 'fallback' => 'body'],
        ];

        foreach ($seoSources as $tableName => $source) {
            if (! Schema::hasTable($tableName) || ! Schema::hasColumn($tableName, 'seo_title') || ! Schema::hasColumn($tableName, 'seo_description')) continue;
            DB::table($tableName)->select(['id', 'title', $source['primary'], ...($source['fallback'] ? [$source['fallback']] : [])])->orderBy('id')->chunk(100, function ($rows) use ($tableName, $source) {
                foreach ($rows as $row) {
                    $rawDescription = $row->{$source['primary']} ?? '';
                    if (! filled($rawDescription) && $source['fallback']) $rawDescription = $row->{$source['fallback']} ?? '';
                    $description = html_entity_decode(strip_tags((string) $rawDescription), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    $description = preg_replace('/\s+/u', ' ', trim($description)) ?: '';
                    if ($description === '') $description = 'Explore '.$row->title.' with Mentawai Surf Journey and its local hosting partner.';
                    DB::table($tableName)->where('id', $row->id)->update([
                        'seo_title' => Str::limit(trim((string) $row->title).$source['suffix'], 190, ''),
                        'seo_description' => Str::limit($description, 155, ''),
                    ]);
                }
            });
        }
    }

    public function down(): void
    {
        foreach (['destinations', 'surf_packages', 'testimonials'] as $tableName) {
            if (Schema::hasTable($tableName) && ! Schema::hasColumn($tableName, 'sort_order')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->unsignedInteger('sort_order')->default(0);
                });
            }
        }

        if (Schema::hasTable('surf_packages')) {
            $dropSeoTitle = Schema::hasColumn('surf_packages', 'seo_title');
            $dropSeoDescription = Schema::hasColumn('surf_packages', 'seo_description');
            if ($dropSeoTitle || $dropSeoDescription) {
                Schema::table('surf_packages', function (Blueprint $table) use ($dropSeoTitle, $dropSeoDescription) {
                    $columns = [];
                    if ($dropSeoTitle) $columns[] = 'seo_title';
                    if ($dropSeoDescription) $columns[] = 'seo_description';
                    if ($columns) $table->dropColumn($columns);
                });
            }
        }
    }
};
