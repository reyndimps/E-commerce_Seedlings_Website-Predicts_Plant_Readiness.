<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Plant;

class PlantSeeder extends Seeder
{
        /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 12 fruit plants for Efres Seedlings nursery
        $fruitPlants = [
            ['seed_type' => 'Mango', 'quantity' => 3, 'price' => 150.00],
            ['seed_type' => 'Avocado', 'quantity' => 2, 'price' => 120.00],
            ['seed_type' => 'Cacao', 'quantity' => 1, 'price' => 200.00],
            ['seed_type' => 'Durian', 'quantity' => 1, 'price' => 300.00],
            ['seed_type' => 'Lanzones', 'quantity' => 2, 'price' => 100.00],
            ['seed_type' => 'Rambutan', 'quantity' => 1, 'price' => 90.00],
            ['seed_type' => 'Guava', 'quantity' => 1, 'price' => 50.00],
            ['seed_type' => 'Calamansi', 'quantity' => 1, 'price' => 40.00],
        ];

        foreach ($fruitPlants as $plantData) {
            for ($i = 1; $i <= $plantData['quantity']; $i++) {
                Plant::create([
                    'seed_type' => $plantData['seed_type'],
                    'batch_number' => 'BATCH-' . strtoupper(substr($plantData['seed_type'], 0, 3)) . '-2025-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                    'date_planted' => now()->subDays(rand(30, 90)),
                    'status' => 'available',
                    'price' => $plantData['price'],
                    'stock' => 1,
                    'category' => 'Fruit Trees',
                    'plant_type' => $plantData['seed_type'],
                    'description' => 'Premium quality ' . strtolower($plantData['seed_type']) . ' seedling from Efres Seedlings nursery.'
                ]);
            }
        }
    }
} 