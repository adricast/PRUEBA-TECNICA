<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Llamamos a los seeders que creamos
        $this->call([
            DepartamentoSeeder::class,
            CargoSeeder::class,
            UserSeeder::class,
        ]);
    }
}
