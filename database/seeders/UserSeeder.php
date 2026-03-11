<?php

namespace Database\Seeders;

use App\Models\Stand;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $stands = Stand::all();
        foreach ($stands as $stand) {
            User::firstOrCreate(
                ['email' => 'penjual' . $stand->id . '@example.com'],
                [
                    'name' => 'Penjual ' . $stand->name,
                    'password' => Hash::make('password'),
                    'role' => User::ROLE_PENJUAL,
                    'stand_id' => $stand->id,
                ]
            );
        }

        $siswa = [
            ['name' => 'Siswa Satu', 'email' => 'siswa1@example.com'],
            ['name' => 'Siswa Dua', 'email' => 'siswa2@example.com'],
            ['name' => 'Siswa Tiga', 'email' => 'siswa3@example.com'],
        ];

        foreach ($siswa as $index => $data) {
            User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'role' => User::ROLE_PEMBELI,
                    'balance' => 100000,
                ]
            );
        }
    }
}
