<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'customer@jasadekat.test'],
            [
                'name' => 'Rani Customer',
                'password' => Hash::make('password'),
                'role' => UserRole::Customer,
                'phone' => '081200000001',
                'address' => 'Jl. Melati No. 8',
                'city' => 'Depok',
            ]
        );

        User::updateOrCreate(
            ['email' => 'budi@jasadekat.test'],
            [
                'name' => 'Budi Pratama',
                'password' => Hash::make('password'),
                'role' => UserRole::Customer,
                'phone' => '081200000002',
                'address' => 'Jl. Anggrek No. 14',
                'city' => 'Bekasi',
            ]
        );
    }
}

