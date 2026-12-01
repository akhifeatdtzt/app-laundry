<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin Default
        User::updateOrCreate(
            ['email' => 'admin@laundry.com'],
            [
                'name' => 'Admin Laundry',
                'password' => Hash::make('password'),
            ]
        );

        // Data Master Layanan Standar
        $services = [
            [
                'name' => 'Cuci Kering',
                'price_per_kg' => 5000,
                'estimated_days' => 2,
            ],
            [
                'name' => 'Cuci Setrika',
                'price_per_kg' => 7000,
                'estimated_days' => 3,
            ],
            [
                'name' => 'Setrika Saja',
                'price_per_kg' => 4000,
                'estimated_days' => 1,
            ],
            [
                'name' => 'Cuci Express',
                'price_per_kg' => 12000,
                'estimated_days' => 1,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['name' => $service['name']],
                [
                    'price_per_kg' => $service['price_per_kg'],
                    'estimated_days' => $service['estimated_days'],
                ]
            );
        }
    }
}