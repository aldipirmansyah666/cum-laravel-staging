<?php

namespace Database\seeders;

use App\Models\Sale;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;

class KasirPosSaleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        // Try to migrate from JSON file if it exists
        $jsonPath = base_path('assets/json/sales.json');
        
        if (File::exists($jsonPath)) {
            $jsonData = json_decode(File::get($jsonPath), true);
            
            if (!empty($jsonData)) {
                foreach ($jsonData as $item) {
                    Sale::firstOrCreate(
                        ['transaction_id' => $item['transaction_id'] ?? uniqid()],
                        [
                            'product_id' => $item['product_id'] ?? 1,
                            'quantity' => $item['quantity'] ?? 1,
                            'total_price' => $item['total_price'] ?? 0,
                            'payment_method' => $item['payment_method'] ?? 'cash',
                            'transaction_date' => $item['transaction_date'] ?? now(),
                            'metadata' => $item['metadata'] ?? [],
                        ]
                    );
                }
            }
        } else {
            // Fallback: seed with sample data if JSON not found
            $this->command->info('JSON sales not found, using sample data...');
            
            // Assumes products with IDs 1, 2, 3 exist (from KasirPosProductSeeder)
            Sale::create([
                'product_id' => 1,
                'quantity' => 2,
                'total_price' => 20000,
                'payment_method' => 'cash',
                'transaction_date' => now(),
                'metadata' => ['item_name' => 'Produk A'],
            ]);
            
            Sale::create([
                'product_id' => 2,
                'quantity' => 1,
                'total_price' => 15000,
                'payment_method' => 'transfer',
                'transaction_date' => now(),
                'metadata' => ['item_name' => 'Produk B'],
            ]);
            
            Sale::create([
                'product_id' => 3,
                'quantity' => 3,
                'total_price' => 30000,
                'payment_method' => 'cash',
                'transaction_date' => now(),
                'metadata' => ['item_name' => 'Produk C'],
            ]);
        }
    }
}