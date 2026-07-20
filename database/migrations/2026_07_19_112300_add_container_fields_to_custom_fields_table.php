<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('custom_fields', function (Blueprint $table) {
            if (!Schema::hasColumn('custom_fields', 'mode')) {
                $table->enum('mode', ['single', 'multiple', 'flexible'])->default('single')->after('type');
            }

            if (!Schema::hasColumn('custom_fields', 'min')) {
                $table->integer('min')->default(0)->after('mode');
            }

            if (!Schema::hasColumn('custom_fields', 'max')) {
                $table->integer('max')->default(0)->after('min');
            }

            if (!Schema::hasColumn('custom_fields', 'collapsed')) {
                $table->boolean('collapsed')->default(false)->after('max');
            }

            if (!Schema::hasColumn('custom_fields', 'sortable')) {
                $table->boolean('sortable')->default(true)->after('collapsed');
            }

            if (!Schema::hasColumn('custom_fields', 'cloneable')) {
                $table->boolean('cloneable')->default(true)->after('sortable');
            }

            if (!Schema::hasColumn('custom_fields', 'layouts')) {
                $table->json('layouts')->nullable()->after('cloneable');
            }
        });
    }

    public function down(): void
    {
        Schema::table('custom_fields', function (Blueprint $table) {
            $table->dropColumn([
                'mode',
                'min',
                'max',
                'collapsed',
                'sortable',
                'cloneable',
                'layouts'
            ]);
        });
    }
};
