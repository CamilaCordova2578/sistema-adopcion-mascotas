<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 🚨 La ejecución debe ser ordenada por dependencia:
        // 1. Los Roles deben existir antes de poder asignarlos.
        // 2. Las Personas deben existir antes de poder crear un Usuario que las referencie.
        
        $this->call([
            RoleSeeder::class,
            PersonaSeeder::class,
            UserSeeder::class,
            UbicacionSeeder::class,
            MascotaSeeder::class,
            MovimientoSeeder::class,
            ConsultaMedicaSeeder::class,
            SolicitudAdopcionSeeder::class,
            AdopcionSeeder::class, // ← Agregar al final porque depende de solicitudes
        ]);
    }
}
