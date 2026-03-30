<?php

namespace Database\Seeders;

use App\Models\User;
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
        // Akun Admin Demo untuk Render
        User::factory()->create([
            'name' => 'Administrator SI BEKEN',
            'email' => 'admin@sibeken.com',
            'password' => 'password', // Otomatis di-hash karena cast 'password' => 'hashed' di model
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Akun Warga Demo
        User::factory()->create([
            'name' => 'Warga Sampel',
            'email' => 'warga@example.com',
            'password' => 'password',
            'role' => 'warga',
            'is_active' => true,
        ]);
    }
}
