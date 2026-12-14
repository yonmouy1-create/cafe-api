<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->text('description')->nullable()->after('name');
            $table->decimal('rating', 2, 1)->default(0)->after('price');
            $table->unsignedInteger('rating_count')->default(0)->after('rating');
            $table->boolean('is_popular')->default(false)->after('available');
            // [{"name":"Small","price":4.75}, ...]  (empty/null = no size choice)
            $table->json('sizes')->nullable();
            // ["Oat Milk","Whole Milk", ...]       (empty/null = no milk choice)
            $table->json('milk_options')->nullable();
            // CDN image URLs are longer than 255 chars
            $table->text('image_url')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->string('image_url')->nullable()->change();
            $table->dropColumn(['description', 'rating', 'rating_count', 'is_popular', 'sizes', 'milk_options']);
        });
    }
};
