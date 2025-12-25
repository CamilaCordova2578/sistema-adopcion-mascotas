<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Ubicacion;
use App\Models\User;

class UbicacionSeeder extends Seeder
{
     public function run()
    {
        // Obtener cuidadores para asignar como encargados
        $cuidador1 = User::where('email', 'maria.cuidador@mascotas.com')->first();
        $cuidador2 = User::where('email', 'carlos.cuidador@mascotas.com')->first();
        $cuidador3 = User::where('email', 'elena.cuidador@mascotas.com')->first();

        $ubicaciones = [
            // Ubicaciones del cuidador 1 (Maria)
            [
                'nombre_recinto' => 'Cuarentena - Ala Norte',
                'tipo_ubicacion' => 'cuarentena',
                'capacidad' => 5,
                'ocupacion_actual' => 2,
                'disponible' => true,
                'descripcion' => 'Área de aislamiento para nuevos ingresos y observación médica',
                'encargado_id' => $cuidador1->id,
                'created_at' => now()->subMonths(3),
            ],
            [
                'nombre_recinto' => 'Adopciones - Sala Principal',
                'tipo_ubicacion' => 'adopcion',
                'capacidad' => 8,
                'ocupacion_actual' => 5,
                'disponible' => true,
                'descripcion' => 'Área principal para mascotas disponibles para adopción',
                'encargado_id' => $cuidador1->id,
                'created_at' => now()->subMonths(3),
            ],
            [
                'nombre_recinto' => 'Socialización - Zona A',
                'tipo_ubicacion' => 'socializacion',
                'capacidad' => 6,
                'ocupacion_actual' => 3,
                'disponible' => true,
                'descripcion' => 'Espacio controlado para interacción entre mascotas',
                'encargado_id' => $cuidador1->id,
                'created_at' => now()->subMonths(2),
            ],

            // Ubicaciones del cuidador 2 (Carlos)
            [
                'nombre_recinto' => 'Enfermería - Pabellón Central',
                'tipo_ubicacion' => 'enfermeria',
                'capacidad' => 6,
                'ocupacion_actual' => 3,
                'disponible' => true,
                'descripcion' => 'Área médica para mascotas en tratamiento y recuperación',
                'encargado_id' => $cuidador2->id,
                'created_at' => now()->subMonths(3),
            ],
            [
                'nombre_recinto' => 'Ejercicio - Patio Grande',
                'tipo_ubicacion' => 'ejercicio',
                'capacidad' => 12,
                'ocupacion_actual' => 0,
                'disponible' => true,
                'descripcion' => 'Área amplia para ejercicio y actividad física',
                'encargado_id' => $cuidador2->id,
                'created_at' => now()->subMonths(2),
            ],
            [
                'nombre_recinto' => 'Descanso - Dormitorio 1',
                'tipo_ubicacion' => 'descanso',
                'capacidad' => 10,
                'ocupacion_actual' => 7,
                'disponible' => true,
                'descripcion' => 'Área tranquila para descanso nocturno',
                'encargado_id' => $cuidador2->id,
                'created_at' => now()->subMonths(2),
            ],

            // Ubicaciones del cuidador 3 (Elena)
            [
                'nombre_recinto' => 'Adopciones - Sala Secundaria',
                'tipo_ubicacion' => 'adopcion',
                'capacidad' => 6,
                'ocupacion_actual' => 4,
                'disponible' => true,
                'descripcion' => 'Sala adicional para mascotas en proceso de adopción',
                'encargado_id' => $cuidador3->id,
                'created_at' => now()->subMonths(2),
            ],
            [
                'nombre_recinto' => 'Cuarentena - Ala Sur',
                'tipo_ubicacion' => 'cuarentena',
                'capacidad' => 4,
                'ocupacion_actual' => 1,
                'disponible' => true,
                'descripcion' => 'Área secundaria de cuarentena para casos especiales',
                'encargado_id' => $cuidador3->id,
                'created_at' => now()->subMonth(),
            ],
            [
                'nombre_recinto' => 'Socialización - Zona B',
                'tipo_ubicacion' => 'socializacion',
                'capacidad' => 5,
                'ocupacion_actual' => 2,
                'disponible' => true,
                'descripcion' => 'Segunda área de socialización para grupos pequeños',
                'encargado_id' => $cuidador3->id,
                'created_at' => now()->subMonth(),
            ],
            [
                'nombre_recinto' => 'Enfermería - Observación',
                'tipo_ubicacion' => 'enfermeria',
                'capacidad' => 3,
                'ocupacion_actual' => 0,
                'disponible' => true,
                'descripcion' => 'Área de observación intensiva para casos graves',
                'encargado_id' => $cuidador3->id,
                'created_at' => now()->subWeeks(2),
            ],
        ];

        foreach ($ubicaciones as $ubicacion) {
            Ubicacion::create($ubicacion);
        }

        $this->command->info('✅ Ubicaciones creadas exitosamente:');
        $this->command->info('   - 10 ubicaciones en total');
        $this->command->info('   - Distribuidas entre 3 cuidadores');
        $this->command->info('   - Tipos: Cuarentena, Adopción, Enfermería, Socialización, Ejercicio, Descanso');
    }
}
