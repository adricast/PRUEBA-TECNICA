<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'usuario' => 'nahincastro',
            'email' => 'nahin.castro@example.com', // ✅ Agregado email
            'primerNombre' => 'Nahin',
            'segundoNombre' => 'Adrian',
            'primerApellido' => 'Castro',
            'segundoApellido' => 'Lopez',
            'idDepartamento' => 1,
            'idCargo' => 1,
        ]);

        User::create([
            'usuario' => 'mariaj',
            'email' => 'maria.jimenez@example.com',
            'primerNombre' => 'Maria',
            'segundoNombre' => 'Josefina',
            'primerApellido' => 'Jimenez',
            'segundoApellido' => 'Torres',
            'idDepartamento' => 2,
            'idCargo' => 2,
        ]);

        User::create([
            'usuario' => 'pedror',
            'email' => 'pedro.rodriguez@example.com',
            'primerNombre' => 'Pedro',
            'segundoNombre' => 'Alberto',
            'primerApellido' => 'Rodriguez',
            'segundoApellido' => 'Sanchez',
            'idDepartamento' => 3,
            'idCargo' => 3,
        ]);
    }
}
