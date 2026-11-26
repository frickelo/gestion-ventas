<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Crear el Admin (Dueño)
        User::create([
            'name' => 'Admin Dueño',
            'email' => 'admin@test.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
        ]);

        // 2. Crear el Vendedor (Cajero)
        User::create([
            'name' => 'Vendedor Cajero',
            'email' => 'vendedor@test.com',
            'password' => Hash::make('12345678'),
            'role' => 'vendedor',
        ]);
    }
}