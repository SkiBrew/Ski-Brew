<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add is_active and sizes_enabled to products table
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('image_path');
            $table->json('sizes_enabled')->nullable()->after('is_active');
        });

        // New table for custom sizes
        Schema::create('product_custom_sizes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->string('label');        // e.g. "20oz"
            $table->enum('temp', ['hot', 'iced']);
            $table->decimal('price', 8, 2)->default(0);
            $table->boolean('is_enabled')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_custom_sizes');
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['is_active', 'sizes_enabled']);
        });
    }
};
