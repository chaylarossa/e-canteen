<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Stand;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $stands = Stand::all();

        foreach ($stands as $stand) {
            $items = [
                // Makanan
                ['name' => 'Nasi Bakar', 'price' => 4000, 'type' => 'makanan', 'status' => 'available'],
                ['name' => 'Nasi Uduk', 'price' => 5000, 'type' => 'makanan', 'status' => 'available'],
                ['name' => 'Mie Instan', 'price' => 6000, 'type' => 'makanan', 'status' => 'available'],
                // Jajanan
                ['name' => 'Roti Bakar', 'price' => 3000, 'type' => 'jajanan', 'status' => 'available'],
                ['name' => 'Pisang Goreng', 'price' => 2000, 'type' => 'jajanan', 'status' => 'available'],
                // Minuman
                ['name' => 'Es Teh', 'price' => 3000, 'type' => 'minuman', 'status' => 'available'],
                ['name' => 'Es Jeruk', 'price' => 4000, 'type' => 'minuman', 'status' => 'available'],
            ];

            foreach ($items as $item) {
                Menu::firstOrCreate(
                    ['name' => $item['name'] . ' ' . $stand->name, 'stand_id' => $stand->id],
                    [
                        'price' => $item['price'],
                        'type' => $item['type'],
                        'status' => $item['status'],
                        'stock' => 5,
                    ]
                );
            }
        }
    }
}
