<?php

namespace Database\Seeders;

use App\Models\Cargo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CargoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        Cargo::create([
            'codigo' => 'CAR001',
            'nombre' => 'Gerente',
            'activo' => true,
            'idUsuarioCreacion' => 1
        ]);

        Cargo::create([
            'codigo' => 'CAR002',
            'nombre' => 'Analista',
            'activo' => true,
            'idUsuarioCreacion' => 1
        ]);

        Cargo::create([
            'codigo' => 'CAR003',
            'nombre' => 'Asistente',
            'activo' => true,
            'idUsuarioCreacion' => 1
        ]);
    }
}
