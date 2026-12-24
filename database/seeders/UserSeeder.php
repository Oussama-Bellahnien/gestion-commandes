<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Comptes de demonstration : un administrateur et plusieurs clients.
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        // --- Administrateur ------------------------------------------------
        User::updateOrCreate(
            ['email' => 'admin@shopmanager.ma'],
            [
                'name'              => 'Ayoub Administrateur',
                'password'          => 'admin1234',   // hache automatiquement (cast "hashed")
                'role'              => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        // --- Client de demonstration --------------------------------------
        User::updateOrCreate(
            ['email' => 'client@shopmanager.ma'],
            [
                'name'              => 'Sara Client',
                'password'          => 'client1234',
                'role'              => User::ROLE_USER,
                'email_verified_at' => now(),
            ]
        );

        // --- Quelques clients supplementaires pour les statistiques --------
        $others = [
            ['name' => 'Youssef El Amrani', 'email' => 'youssef@example.ma'],
            ['name' => 'Imane Benali',      'email' => 'imane@example.ma'],
            ['name' => 'Karim Tazi',        'email' => 'karim@example.ma'],
        ];

        foreach ($others as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name'              => $data['name'],
                    'password'          => 'password',
                    'role'              => User::ROLE_USER,
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
