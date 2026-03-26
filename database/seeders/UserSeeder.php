<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'      => 'Admin Lunivo',
            'email'     => 'admin@lunivo.com',
            'password'  => Hash::make('password'),
            'role'      => 'owner',
            'timezone'  => 'Asia/Jakarta',
            'is_active' => true,
        ]);

        User::create([
            'name'      => 'Budi Santoso',
            'email'     => 'budi@lunivo.com',
            'password'  => Hash::make('password'),
            'role'      => 'member',
            'timezone'  => 'Asia/Jakarta',
            'is_active' => true,
        ]);
    }
}