<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('price_hot_8oz',  8, 2)->default(95.00)->after('material_cost');
            $table->decimal('price_hot_12oz', 8, 2)->default(100.00)->after('price_hot_8oz');
            $table->decimal('price_iced_12oz',8, 2)->default(110.00)->after('price_hot_12oz');
            $table->decimal('price_iced_16oz',8, 2)->default(115.00)->after('price_iced_12oz');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['price_hot_8oz', 'price_hot_12oz', 'price_iced_12oz', 'price_iced_16oz']);
        });
    }
};

