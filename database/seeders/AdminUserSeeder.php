<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@jasadekat.test'],
            [
                'name' => 'Admin JasaDekat',
                'password' => Hash::make('password'),
                'role' => UserRole::Admin,
                'phone' => '081100000001',
                'city' => 'Jakarta',
            ]
        );
    }
}

