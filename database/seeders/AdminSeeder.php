<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat RW Default
        $rw = \App\Models\Rw::firstOrCreate(
            ['nomor' => '05'],
            [
                'nama_ketua' => 'Bpk. H. Ahmad',
                'is_active'  => true,
            ]
        );

        // 2. Buat RT Default di RW 05
        $rt = \App\Models\Rt::firstOrCreate(
            ['rw_id' => $rw->id, 'nomor' => '001'],
            [
                'nama_ketua' => 'Bpk. Budi',
                'is_active'  => true,
            ]
        );

        // 3. Buat Admin User
        User::updateOrCreate(
            ['email' => 'admin@sibeken.id'],
            [
                'name' => 'Administrator RW',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'rw_id' => $rw->id,
                'rt_id' => $rt->id,
                'is_active' => true,
            ]
        );
    }
}
