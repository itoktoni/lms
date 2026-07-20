<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('category_content_entry', function (Blueprint $table) {
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('content_entry_id')->constrained()->onDelete('cascade');
            $table->primary(['category_id', 'content_entry_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_content_entry');
    }
};
