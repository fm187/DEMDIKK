<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;                    // ← ajouter
use Illuminate\Support\Facades\Hash;   // ← ajouter

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@transport.sn',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Receveur 1
        User::create([
            'name'     => 'Mamadou Ba',
            'email'    => 'mamadou@transport.sn',
            'password' => Hash::make('password'),
            'role'     => 'receveur',
        ]);

        // Receveur 2
        User::create([
            'name'     => 'Fatou Diallo',
            'email'    => 'fatou@transport.sn',
            'password' => Hash::make('password'),
            'role'     => 'receveur',
        ]);
    }
}