<?php

namespace Database\Seeders;

use App\Models\Departamento;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartamentoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
         Departamento::create([
            'codigo' => 'DEP001',
            'nombre' => 'Recursos Humanos',
            'activo' => true,
            'idUsuarioCreacion' => 1
        ]);

        Departamento::create([
            'codigo' => 'DEP002',
            'nombre' => 'Tecnología',
            'activo' => true,
            'idUsuarioCreacion' => 1
        ]);

        Departamento::create([
            'codigo' => 'DEP003',
            'nombre' => 'Finanzas',
            'activo' => true,
            'idUsuarioCreacion' => 1
        ]);
    }
}
