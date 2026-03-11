<?php

namespace Database\Seeders;

use App\Models\Stand;
use Illuminate\Database\Seeder;

class StandSeeder extends Seeder
{
    public function run(): void
    {
        $stands = [
            'Kantin 1',
            'Kantin 2',
            'Kantin 3',
            'Kantin 4',
            'Kantin 5',
            'Kantin 6',
        ];

        foreach ($stands as $name) {
            Stand::firstOrCreate(['name' => $name]);
        }
    }
}
