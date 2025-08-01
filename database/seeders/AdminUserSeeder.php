<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@alquranstore.com',
            'phone' => '081234567890',
            'password' => Hash::make('admin123'),
            'role_id' => 1, // Role admin
            'is_active' => true,
        ]);
    }
}
