<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('custom_fields', function (Blueprint $table) {
            if (!Schema::hasColumn('custom_fields', 'content_type_id')) {
                $table->foreignId('content_type_id')->nullable()->after('sort_order')->constrained('content_types')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('custom_fields', function (Blueprint $table) {
            if (Schema::hasColumn('custom_fields', 'content_type_id')) {
                $table->dropForeign(['content_type_id']);
                $table->dropColumn('content_type_id');
            }
        });
    }
};