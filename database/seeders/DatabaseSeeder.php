<?php

namespace Database\Seeders;

use App\Models\User;// Import model User
use App\Models\Branch; // Import model Branch
use App\Models\Nasabah; // Import model Nasabah
use Illuminate\Support\Facades\Hash; // Untuk hashing password
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat 18 Cabang Otomatis
        for ($i = 1; $i <= 18; $i++) {
            Branch::create(['name' => 'Cabang Unit ' . $i]);
        }

        // 2. Akun Owner
        User::create([
            'name' => 'Pemilik',
            'email' => 'owner@wana.com',
            'password' => Hash::make('password'), // Passwordnya 'password'
            'role' => 'owner'
        ]);

        // 3. Akun Auditor
        User::create([
            'name' => 'Auditor',
            'email' => 'auditor@wana.com',
            'password' => Hash::make('password'),
            'role' => 'auditor'
        ]);

        // 4. Akun TU (Contoh di Cabang 1)
        User::create([
            'name' => 'Staff TU 1',
            'email' => 'tu@wana.com',
            'password' => Hash::make('password'),
            'role' => 'tu',
            'branch_id' => 1 // Terikat ke Cabang 1
        ]);

        // 5. Akun TU (Contoh di Cabang 2)
        User::create([
            'name' => 'Staff TU 2',
            'email' => 'tu2@wana.com',
            'password' => Hash::make('password'),
            'role' => 'tu',
            'branch_id' => 2 // Terikat ke Cabang 2
        ]);

        // 6. Akun TU (Contoh di Cabang 3)
        User::create([
            'name' => 'Staff TU 3',
            'email' => 'tu3@wana.com',
            'password' => Hash::make('password'),
            'role' => 'tu',
            'branch_id' => 3 // Terikat ke Cabang 3
        ]);

        // 7. Akun TU (Contoh di Cabang 4)
        User::create([
            'name' => 'Staff TU 4',
            'email' => 'tu4@wana.com',
            'password' => Hash::make('password'),
            'role' => 'tu',
            'branch_id' => 4 // Terikat ke Cabang 4
        ]);

        Nasabah::create([
            'branch_id' => 1,
            'name' => 'Siti Aminah',
            'account_number' => '1001-2024-002',
        ]);

        Nasabah::create([
            'branch_id' => 3,
            'name' => 'Sita',
            'account_number' => '1001-2024-003',
        ]);
    }
}
