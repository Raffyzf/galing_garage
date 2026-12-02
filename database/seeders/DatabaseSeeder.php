<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Service;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@galinggarage.test'],
            [
                'name' => 'Admin GalingGarage',
                'phone' => '081200000001',
                'role' => 'admin',
                'password' => Hash::make('password123'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'mekanik@galinggarage.test'],
            [
                'name' => 'Mekanik Utama',
                'phone' => '081200000002',
                'role' => 'mechanic',
                'password' => Hash::make('password123'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'customer@galinggarage.test'],
            [
                'name' => 'Pelanggan Demo',
                'phone' => '081200000003',
                'role' => 'customer',
                'password' => Hash::make('password123'),
            ]
        );

        $services = [
            ['name' => 'Tune Up & Servis Berkala', 'description' => 'Pembersihan karburator/injektor, cek rem, rantai, dan tekanan ban.', 'estimated_duration_minutes' => 60, 'price' => 85000],
            ['name' => 'Ganti Oli Mesin & Gardan', 'description' => 'Penggantian oli mesin dan pengecekan kebocoran.', 'estimated_duration_minutes' => 30, 'price' => 65000],
            ['name' => 'Cek Kelistrikan & Aki', 'description' => 'Pemeriksaan aki, pengisian, lampu, dan jalur kabel.', 'estimated_duration_minutes' => 45, 'price' => 50000],
        ];

        foreach ($services as $service) {
            Service::firstOrCreate(['name' => $service['name']], $service);
        }
    }
}
