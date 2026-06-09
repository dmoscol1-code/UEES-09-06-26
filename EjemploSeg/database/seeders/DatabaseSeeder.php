<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Interes;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Create sample interests
        Interes::create([
            'nombre' => 'Programación',
            'descripcion' => 'Desarrollo de software y programación en general',
        ]);

        Interes::create([
            'nombre' => 'Diseño Web',
            'descripcion' => 'Diseño de interfaces y experiencia de usuario',
        ]);

        Interes::create([
            'nombre' => 'Bases de Datos',
            'descripcion' => 'Diseño y gestión de bases de datos',
        ]);

        Interes::create([
            'nombre' => 'DevOps',
            'descripcion' => 'Deployment, infraestructura y operaciones',
        ]);

        Interes::create([
            'nombre' => 'Seguridad',
            'descripcion' => 'Seguridad informática y ciberseguridad',
        ]);

        Interes::create([
            'nombre' => 'Cloud Computing',
            'descripcion' => 'Servicios en la nube y infraestructura en la nube',
        ]);
    }
}
