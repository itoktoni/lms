<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserContentType extends Migration
{
    public function up(): void
    {
        Schema::table('content_types', function (Blueprint $table) {
            // Check if User content type already exists
            if (!\App\Models\ContentType::where('slug', 'user')->exists()) {
                \App\Models\ContentType::create([
                    'name' => 'User',
                    'slug' => 'user',
                    'description' => 'User profile fields',
                    'supports' => [],
                    'is_active' => true,
                    'menu_position' => 10,
                    'menu_icon' => 'person'
                ]);
            }
        });
    }

    public function down(): void
    {
        \App\Models\ContentType::where('slug', 'user')->delete();
    }
}