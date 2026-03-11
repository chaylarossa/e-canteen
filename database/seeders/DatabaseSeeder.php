<?php

namespace Database\Seeders;

use App\Models\Stand;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::transaction(function () {
            $stands = $this->seedStands();
            $this->seedUsers($stands);
        });

        $this->call([
            MenuSeeder::class,
        ]);
    }

    private function seedStands()
    {
        $standMap = [];

        foreach (range(1, 6) as $i) {
            $stand = Stand::updateOrCreate(
                ['name' => 'Kantin ' . $i],
                []
            );

            $standMap[$i] = $stand;
        }

        return $standMap;
    }

    private function seedUsers(array $stands): void
    {
        $password = 'password123';

        // Penjual accounts
        foreach (range(1, 6) as $i) {
            User::updateOrCreate(
                ['email' => 'kantin' . $i . '@ecanteen.test'],
                [
                    'name' => 'Penjual Kantin ' . $i,
                    'password' => $password,
                    'role' => 'penjual',
                    'stand_id' => $stands[$i]->id,
                ]
            );
        }

        // Pembeli accounts
        $pembelis = [
            ['name' => 'Pembeli Satu', 'email' => 'pembeli1@ecanteen.test'],
            ['name' => 'Pembeli Dua', 'email' => 'pembeli2@ecanteen.test'],
        ];

        foreach ($pembelis as $row) {
            User::updateOrCreate(
                ['email' => $row['email']],
                [
                    'name' => $row['name'],
                    'password' => $password,
                    'role' => 'pembeli',
                    'balance' => 50000,
                ]
            );
        }
    }
}

/*
|--------------------------------------------------------------------------
| DEMO LOGIN (Seeded)
|--------------------------------------------------------------------------
| Password semua akun: password123
|
| Penjual (role: penjual)
| - kantin1@ecanteen.test
| - kantin2@ecanteen.test
| - kantin3@ecanteen.test
| - kantin4@ecanteen.test
| - kantin5@ecanteen.test
| - kantin6@ecanteen.test
|
| Pembeli (role: pembeli)
| - pembeli1@ecanteen.test (balance 50000)
| - pembeli2@ecanteen.test (balance 50000)
|--------------------------------------------------------------------------
*/
