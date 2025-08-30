<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run(): void
{
    // Créer un administrateur
    User::create([
        'name' => 'Admin User',
        'email' => 'admin@example.com',
        'password' => bcrypt('password'), // mot de passe : "password"
        'role' => 'administrateur'
    ]);

    // Créer une secrétaire
    User::create([
        'name' => 'Secretaire User',
        'email' => 'secretaire@example.com',
        'password' => bcrypt('password'), // mot de passe : "password"
        'role' => 'secretaire'
    ]);

    // Créer un collaborateur simple
    User::create([
        'name' => 'Collaborateur User',
        'email' => 'collab@example.com',
        'password' => bcrypt('password'), // mot de passe : "password"
        'role' => 'collaborateur'
    ]);
}
}
