<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Point d'entree des donnees de demonstration.
 *
 * Lancer avec :  php artisan db:seed
 * ou en une fois : php artisan migrate:fresh --seed
 *
 * Remarque : le trait WithoutModelEvents n'est volontairement pas utilise,
 * car les modeles Category et Product generent leur slug via un evenement
 * "saving".
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,    // 1. comptes admin et clients
            CatalogSeeder::class, // 2. categories et produits (+ images)
            OrderSeeder::class,   // 3. commandes de demonstration
        ]);

        $this->command?->newLine();
        $this->command?->info('Comptes de demonstration :');
        $this->command?->line('  Administrateur : admin@shopmanager.ma  /  admin1234');
        $this->command?->line('  Client         : client@shopmanager.ma /  client1234');
    }
}
