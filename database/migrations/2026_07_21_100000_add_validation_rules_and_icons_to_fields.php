<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Add 'rules' column to custom_fields for validation configuration.
     * Add 'icon' column to field_groups for section icons.
     */
    public function up(): void
    {
        Schema::table('custom_fields', function (Blueprint $table) {
            // Add rules column for validation configuration (required, max, min, regex)
            $table->json('rules')->nullable()->after('config');
        });

        Schema::table('field_groups', function (Blueprint $table) {
            // Add icon column for section icons
            $table->string('icon')->nullable()->after('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('custom_fields', function (Blueprint $table) {
            $table->dropColumn('rules');
        });

        Schema::table('field_groups', function (Blueprint $table) {
            $table->dropColumn('icon');
        });
    }
};