<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('content_types', 'types');
        Schema::rename('custom_fields', 'fields');
        Schema::rename('field_groups', 'sections');
        Schema::rename('content_entries', 'contents');
        Schema::rename('content_meta', 'content_fields');
    }

    public function down(): void
    {
        Schema::rename('types', 'content_types');
        Schema::rename('fields', 'custom_fields');
        Schema::rename('sections', 'field_groups');
        Schema::rename('contents', 'content_entries');
        Schema::rename('content_fields', 'content_meta');
    }
};

