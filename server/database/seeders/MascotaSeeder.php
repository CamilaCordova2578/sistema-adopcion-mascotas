<?php

namespace Database\Seeders;


use App\Models\Mascota;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class MascotaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Obtener cuidadores
        $cuidador1 = User::where('email', 'maria.cuidador@mascotas.com')->first();
        $cuidador2 = User::where('email', 'carlos.cuidador@mascotas.com')->first();
        $cuidador3 = User::where('email', 'elena.cuidador@mascotas.com')->first();

        $mascotas = [
            // Mascotas del cuidador 1 (Maria)
            [
                'nombre' => 'Max',
                'raza' => 'Labrador Retriever',
                'genero' => 'macho',
                'tipo' => 'perro',
                'chip' => 'CHIP001',
                'cuidador_id' => $cuidador1->id,
                'created_at' => Carbon::now()->subMonths(3),
            ],
            [
                'nombre' => 'Luna',
                'raza' => 'Siamés',
                'genero' => 'hembra',
                'tipo' => 'gato',
                'chip' => 'CHIP002',
                'cuidador_id' => $cuidador1->id,
                'created_at' => Carbon::now()->subMonths(2),
            ],
            [
                'nombre' => 'Rocky',
                'raza' => 'Bulldog Francés',
                'genero' => 'macho',
                'tipo' => 'perro',
                'chip' => null,
                'cuidador_id' => $cuidador1->id,
                'created_at' => Carbon::now()->subMonths(1),
            ],

            // Mascotas del cuidador 2 (Carlos)
            [
                'nombre' => 'Bella',
                'raza' => 'Golden Retriever',
                'genero' => 'hembra',
                'tipo' => 'perro',
                'chip' => 'CHIP003',
                'cuidador_id' => $cuidador2->id,
                'created_at' => Carbon::now()->subMonths(4),
            ],
            [
                'nombre' => 'Simba',
                'raza' => 'Mestizo',
                'genero' => 'macho',
                'tipo' => 'gato',
                'chip' => null,
                'cuidador_id' => $cuidador2->id,
                'created_at' => Carbon::now()->subMonths(2),
            ],
            [
                'nombre' => 'Coco',
                'raza' => 'Canario',
                'genero' => 'macho',
                'tipo' => 'ave',
                'chip' => null,
                'cuidador_id' => $cuidador2->id,
                'created_at' => Carbon::now()->subWeeks(2),
            ],

            // Mascotas del cuidador 3 (Elena)
            [
                'nombre' => 'Nala',
                'raza' => 'Persa',
                'genero' => 'hembra',
                'tipo' => 'gato',
                'chip' => 'CHIP004',
                'cuidador_id' => $cuidador3->id,
                'created_at' => Carbon::now()->subMonths(3),
            ],
            [
                'nombre' => 'Thor',
                'raza' => 'Pastor Alemán',
                'genero' => 'macho',
                'tipo' => 'perro',
                'chip' => 'CHIP005',
                'cuidador_id' => $cuidador3->id,
                'created_at' => Carbon::now()->subMonths(1),
            ],
            [
                'nombre' => 'Mimi',
                'raza' => 'Angora',
                'genero' => 'hembra',
                'tipo' => 'gato',
                'chip' => null,
                'cuidador_id' => $cuidador3->id,
                'created_at' => Carbon::now()->subWeeks(3),
            ],
            [
                'nombre' => 'Rex',
                'raza' => 'Mestizo',
                'genero' => 'macho',
                'tipo' => 'perro',
                'chip' => null,
                'cuidador_id' => $cuidador3->id,
                'created_at' => Carbon::now()->subDays(5),
            ],
        ];

        foreach ($mascotas as $mascota) {
            Mascota::create($mascota);
        }

        $this->command->info('✅ Mascotas creadas exitosamente:');
        $this->command->info('   - 10 mascotas en total');
        $this->command->info('   - 5 perros, 5 gatos, 1 ave');
        $this->command->info('   - Distribuidas entre 3 cuidadores');
    }
}
