<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('price_settings', function (Blueprint $table) {
            $table->id();
            $table->string('label');       // e.g. "HOT 8oz"
            $table->string('temp');        // "hot" or "iced"
            $table->string('size');        // "8oz", "12oz", "16oz"
            $table->decimal('price', 8, 2)->default(0);
            $table->timestamps();
        });

        // Seed default prices
        DB::table('price_settings')->insert([
            ['label' => 'HOT 8oz',   'temp' => 'hot',  'size' => '8oz',  'price' => 95.00,  'created_at' => now(), 'updated_at' => now()],
            ['label' => 'HOT 12oz',  'temp' => 'hot',  'size' => '12oz', 'price' => 100.00, 'created_at' => now(), 'updated_at' => now()],
            ['label' => 'ICED 12oz', 'temp' => 'iced', 'size' => '12oz', 'price' => 110.00, 'created_at' => now(), 'updated_at' => now()],
            ['label' => 'ICED 16oz', 'temp' => 'iced', 'size' => '16oz', 'price' => 115.00, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('price_settings');
    }
};
