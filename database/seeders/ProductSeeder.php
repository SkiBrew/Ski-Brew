<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // This line makes "Removing" work: it clears the table before re-adding your list
        DB::table('products')->truncate();

        $products = [
            ['name' => 'Espresso', 'material_cost' => 0, 'selling_price' => 16, 'image' => '1772587082.png'],
            ['name' => 'Americano', 'material_cost' => 0, 'selling_price' => 16, 'image' => 'americano.png'],
            ['name' => 'Long Black', 'material_cost' => 0, 'selling_price' => 16, 'image' => 'long-black.png'],
            ['name' => 'Double Shot', 'material_cost' => 0, 'selling_price' => 16, 'image' => 'double-shot.png'],
            ['name' => 'Latte', 'material_cost' => 0, 'selling_price' => 16,    'image' => 'latte.png'],
            ['name' => 'Cappuccino', 'material_cost' => 0, 'selling_price' => 16, 'image' => 'cappuccino.png'],
            ['name' => 'Macchiato', 'material_cost' => 0, 'selling_price' => 16, 'image' => 'macchiato.png'],
            ['name' => 'Caramel Macchiato', 'material_cost' => 30.5, 'selling_price' => 77, 'image' => 'caramel-mac.png'],
            ['name' => 'Piccolo', 'material_cost' => 0, 'selling_price' => 16, 'image' => 'piccolo.png'],
            ['name' => 'Cortado', 'material_cost' => 0, 'selling_price' => 16, 'image' => 'cortado.png'],
            ['name' => 'Mocha', 'material_cost' => 32.5, 'selling_price' => 81, 'image' => 'mocha.png'],
            ['name' => 'Spanish Latte', 'material_cost' => 28.8, 'selling_price' => 73.6, 'image' => 'spanish-latte.png'],
            ['name' => 'Vietnamese Latte', 'material_cost' => 19.6, 'selling_price' => 55.2, 'image' => 'vietnamese-latte.png'],
            ['name' => 'Cafe Bombon', 'material_cost' => 18, 'selling_price' => 52, 'image' => 'cafe-bombon.png'],
        ];

        foreach ($products as $product) {
            DB::table('products')->insert([
                'name' => $product['name'],
                'material_cost' => $product['material_cost'],
                'selling_price' => $product['selling_price'],
                'image_path' => $product['image'], // Ensure your column is named 'image_path'
                'category' => 'Coffee',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
