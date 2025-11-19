<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Service;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Admin Account
        User::create([
            'name' => 'Admin ServisADZ03',
            'email' => 'admin@servisadz03.com',
            'phone' => '081234567890',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Owner Account
        User::create([
            'name' => 'Owner ServisADZ03',
            'email' => 'owner@servisadz03.com',
            'phone' => '081234567891',
            'password' => Hash::make('owner123'),
            'role' => 'owner',
        ]);

        // Sample Services
        $services = [
            [
                'name' => 'Servis Rutin',
                'description' => 'Ganti oli mesin, filter oli, filter udara, dan pengecekan rutin kendaraan secara menyeluruh',
                'price' => 150000,
                'duration_minutes' => 60,
            ],
            [
                'name' => 'Tune Up Mesin',
                'description' => 'Pembersihan dan penyetelan mesin kendaraan untuk performa optimal',
                'price' => 300000,
                'duration_minutes' => 120,
            ],
            [
                'name' => 'Ganti Ban',
                'description' => 'Penggantian ban kendaraan dengan balancing dan spooring',
                'price' => 500000,
                'duration_minutes' => 45,
            ],
            [
                'name' => 'Servis AC',
                'description' => 'Pembersihan evaporator, pengecekan freon, dan pengisian freon AC mobil',
                'price' => 250000,
                'duration_minutes' => 90,
            ],
            [
                'name' => 'Ganti Kampas Rem',
                'description' => 'Penggantian kampas rem depan dan belakang untuk keamanan berkendara',
                'price' => 350000,
                'duration_minutes' => 75,
            ],
            [
                'name' => 'Cuci Mobil Premium',
                'description' => 'Cuci mobil lengkap dengan wax, semir ban, dan pembersihan interior',
                'price' => 100000,
                'duration_minutes' => 45,
            ],
            [
                'name' => 'Ganti Oli Transmisi',
                'description' => 'Penggantian oli transmisi otomatis atau manual untuk performa maksimal',
                'price' => 200000,
                'duration_minutes' => 60,
            ],
            [
                'name' => 'Spooring & Balancing',
                'description' => 'Penyetelan geometri roda dan balancing untuk kenyamanan berkendara',
                'price' => 150000,
                'duration_minutes' => 50,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}