<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@freshcart.com'],
            [
                'name'     => 'Admin',
                'email'    => 'admin@freshcart.com',
                'password' => Hash::make('password123'),
                'is_admin' => 1,
                'role'     => 'admin',
            ]
        );
    }
}