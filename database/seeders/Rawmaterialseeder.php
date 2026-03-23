<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RawMaterialSeeder extends Seeder
{
    public function run(): void
    {
        // ── RAW MATERIALS ──────────────────────────────────────
        DB::table('raw_materials')->truncate();
        $materials = [
            ['sku'=>'RM-001','name'=>'Coffee Beans',    'unit'=>'g',  'unit_price'=>0.8000,'supplier'=>'Stephanie Panini / Café Amadeo'],
            ['sku'=>'RM-002','name'=>'Fresh Milk',      'unit'=>'ml', 'unit_price'=>0.0900,'supplier'=>'Barista Megs'],
            ['sku'=>'RM-003','name'=>'Condensed Milk',  'unit'=>'g',  'unit_price'=>0.1300,'supplier'=>'Puregold'],
            ['sku'=>'RM-004','name'=>'Chocolate Syrup', 'unit'=>'ml', 'unit_price'=>0.5500,'supplier'=>'Equilibrium Intertrade'],
            ['sku'=>'RM-005','name'=>'Caramel Syrup',   'unit'=>'ml', 'unit_price'=>0.7300,'supplier'=>'Equilibrium Intertrade'],
            ['sku'=>'RM-006','name'=>'Mocha Powder',    'unit'=>'g',  'unit_price'=>0.4000,'supplier'=>null],
            ['sku'=>'RM-007','name'=>'Sugar',           'unit'=>'g',  'unit_price'=>0.0900,'supplier'=>'Marketplace'],
            ['sku'=>'RM-008','name'=>'Ice',             'unit'=>'g',  'unit_price'=>0.0700,'supplier'=>'J3S Tube Ice'],
            ['sku'=>'RM-009','name'=>'Water',           'unit'=>'ml', 'unit_price'=>0.0025,'supplier'=>'AquaLiving Water Refilling'],
            ['sku'=>'RM-010','name'=>'Cup & Lid (Hot)', 'unit'=>'pc', 'unit_price'=>4.0000,'supplier'=>'Marketplace'],
            ['sku'=>'RM-011','name'=>'Cup & Lid (Cold)','unit'=>'pc', 'unit_price'=>4.0000,'supplier'=>'Marketplace'],
            ['sku'=>'RM-012','name'=>'Paper Straw',     'unit'=>'pc', 'unit_price'=>0.4600,'supplier'=>'Marketplace'],
        ];
        DB::table('raw_materials')->insert(array_map(fn($m) => array_merge($m, [
            'created_at'=>now(),'updated_at'=>now()
        ]), $materials));

        // ── RECIPES (from Recipe_ sheets in COSTING_MATRIX_COFFEE.xlsx) ──
        // Coffee Beans = 7g per drink, based on Recipe_ sheets
        DB::table('product_recipes')->truncate();
        $recipes = [
            // Espresso: 7g coffee, 50ml water, hot cup
            'Espresso'          => [['RM-001',7],['RM-009',50],['RM-010',1]],
            // Americano: 7g coffee, 150ml water, hot cup
            'Americano'         => [['RM-001',7],['RM-009',150],['RM-010',1]],
            // Long Black: 7g coffee, 225ml water, 50g ice, hot cup
            'Long Black'        => [['RM-001',7],['RM-009',225],['RM-008',50],['RM-010',1]],
            // Double Shot: 7g coffee, 50ml water, hot cup
            'Double Shot'       => [['RM-001',7],['RM-009',50],['RM-010',1]],
            // Cappuccino: 7g coffee, 120ml milk (steamed), 20ml water, hot cup
            'Cappuccino'        => [['RM-001',7],['RM-002',120],['RM-009',20],['RM-010',1]],
            // Latte: 7g coffee, 150ml milk, 20ml water, hot cup
            'Latte'             => [['RM-001',7],['RM-002',150],['RM-009',20],['RM-010',1]],
            // Macchiato: 7g coffee, 10ml milk foam, 50ml water, 50g ice, hot cup
            'Macchiato'         => [['RM-001',7],['RM-002',10],['RM-009',50],['RM-008',50],['RM-010',1]],
            // Caramel Macchiato: 7g coffee, 70ml milk, 15ml caramel, 50g ice, cold cup, straw
            'Caramel Macchiato' => [['RM-001',7],['RM-002',70],['RM-005',15],['RM-008',50],['RM-011',1],['RM-012',1]],
            // Piccolo Latte: 7g coffee, 90ml milk steamed, 30ml water, 50g ice, hot cup
            'Piccolo'           => [['RM-001',7],['RM-002',90],['RM-009',30],['RM-008',50],['RM-010',1]],
            // Cortado: 7g coffee, 30ml milk, 50ml water, hot cup
            'Cortado'           => [['RM-001',7],['RM-002',30],['RM-009',50],['RM-010',1]],
            // Mocha: 7g coffee, 120ml milk, 20ml choc syrup, 20ml water, cold cup, straw
            'Mocha'             => [['RM-001',7],['RM-002',120],['RM-004',20],['RM-009',20],['RM-011',1],['RM-012',1]],
            // Spanish Latte: 7g coffee, 70ml milk, 15g sugar, 30ml water, 50g ice, cold cup, straw
            'Spanish Latte'     => [['RM-001',7],['RM-002',70],['RM-007',15],['RM-009',30],['RM-008',50],['RM-011',1],['RM-012',1]],
            // Vietnamese Latte: 7g coffee, 50ml water, 20g condensed milk, cold cup, straw
            'Vietnamese Latte'  => [['RM-001',7],['RM-009',50],['RM-003',20],['RM-011',1],['RM-012',1]],
            // Cafe Bombon: 7g coffee, 50ml water, 20g condensed milk, cold cup, straw
            'Cafe Bombon'       => [['RM-001',7],['RM-009',50],['RM-003',20],['RM-011',1],['RM-012',1]],
        ];

        foreach ($recipes as $productName => $ingredients) {
            $product = DB::table('products')->where('name', $productName)->first();
            if (!$product) {
                echo "⚠️  Product not found: $productName\n";
                continue;
            }

            // Insert recipe lines
            foreach ($ingredients as [$sku, $qty]) {
                DB::table('product_recipes')->insert([
                    'product_id'       => $product->id,
                    'raw_material_sku' => $sku,
                    'qty'              => $qty,
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ]);
            }

            // Recalculate material cost
            $totalCost = DB::table('product_recipes as pr')
                ->join('raw_materials as rm','pr.raw_material_sku','=','rm.sku')
                ->where('pr.product_id', $product->id)
                ->sum(DB::raw('pr.qty * rm.unit_price'));

            DB::table('products')->where('id', $product->id)
                ->update(['material_cost' => round($totalCost, 2), 'updated_at' => now()]);

            echo "✅ $productName → material cost: ₱" . round($totalCost, 2) . "\n";
        }

        echo "\n✅ All done!\n";
    }
}
