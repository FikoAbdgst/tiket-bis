<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin123@gmail.com',
            'password' => Hash::make('password'),
            'phone' => '1234567890',
            'address' => '123 Admin Street',
            'avatar' => 'default-avatar.png',
            'role' => 'admin', // Set role to admin
        ]);
        User::create([
            'name' => 'Owner',
            'email' => 'owner123@gmail.com',
            'password' => Hash::make('password'),
            'phone' => '0987654321',
            'address' => '456 Owner Avenue',
            'avatar' => 'default-avatar.png',
            'role' => 'owner', // Set role to owner
        ]);
        User::create([
            'name' => 'User',
            'email' => 'user123@gmail.com',
            'password' => Hash::make('password'),
            'phone' => '1122334455',
            'address' => '789 User Lane',
            'avatar' => 'default-avatar.png',
            'role' => 'user', // Set role to user
        ]);
    }
}
