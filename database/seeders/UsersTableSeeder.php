<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        // Créer un éditeur
        User::create([
            'nom' => 'techEditor',
            'email' => 'editor@tech.com',
            'password' => Hash::make('12345678'),
            'role' => 'Éditeur',
            'date_inscription' => now(),
        ]);
        for ($i = 1; $i <= 8; $i++) {
            User::create([
                'nom' => "tech Responsable $i",
                'email' => "responsable$i@tech.com",
                'password' => Hash::make('12345678'),
                'role' => 'Responsable de thème',
                'statut' => 'actif',
                'date_inscription' => now(),
            ]);
        }
        // Créer quelques abonnés
        for ($i = 1; $i <= 5; $i++) {
            User::create([
                'nom' => "tech User $i",
                'email' => "user$i@tech.com",
                'password' => Hash::make('12345678'),
                'role' => 'Abonné',
                'date_inscription' => now(),
            ]);
        }
    }
}
