<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ConsultaMedica;
use App\Models\Mascota;
use App\Models\User;
use Illuminate\Support\Carbon;

class ConsultaMedicaSeeder extends Seeder
{
     public function run()
    {
        // Obtener veterinarios
        $vet1 = User::where('email', 'roberto.vet@mascotas.com')->first();
        $vet2 = User::where('email', 'sofia.vet@mascotas.com')->first();

        $consultas = [];

        // Obtener todas las mascotas
        $mascotas = Mascota::all();

        foreach ($mascotas as $mascota) {
            $fechaIngreso = $mascota->created_at;
            $veterinario = $mascota->id_mascota % 2 == 0 ? $vet1 : $vet2;

            // Consulta inicial para cada mascota
            $consultas[] = [
                'mascota_id' => $mascota->id_mascota,
                'veterinario_id' => $veterinario->id,
                'diagnostico' => $this->getDiagnosticoInicial($mascota->tipo),
                'tratamiento' => $this->getTratamientoInicial($mascota->tipo),
                'observaciones' => 'Examen general al ingreso. Estado de salud estable.',
                'peso' => $this->getPesoEstimado($mascota->tipo),
                'temperatura' => 38.5,
                'fecha_consulta' => $fechaIngreso->copy()->addDay(),
                'proxima_consulta' => $fechaIngreso->copy()->addDays(15),
                'created_at' => $fechaIngreso->copy()->addDay(),
            ];

            // Segunda consulta para mascotas con más tiempo
            if ($fechaIngreso->lt(Carbon::now()->subMonths(2))) {
                $consultas[] = [
                    'mascota_id' => $mascota->id_mascota,
                    'veterinario_id' => $veterinario->id,
                    'diagnostico' => 'Control de rutina. Vacunación completada.',
                    'tratamiento' => 'Continuar con alimentación balanceada.',
                    'observaciones' => 'Mascota muestra buena adaptación. Peso estable.',
                    'peso' => $this->getPesoEstimado($mascota->tipo) + 0.5,
                    'temperatura' => 38.3,
                    'fecha_consulta' => $fechaIngreso->copy()->addDays(30),
                    'proxima_consulta' => $fechaIngreso->copy()->addDays(60),
                    'created_at' => $fechaIngreso->copy()->addDays(30),
                ];
            }

            // Consulta reciente para algunas mascotas
            if ($mascota->id_mascota % 3 == 0) {
                $consultas[] = [
                    'mascota_id' => $mascota->id_mascota,
                    'veterinario_id' => $veterinario->id,
                    'diagnostico' => 'Control de vacunación. Aplicar refuerzo.',
                    'tratamiento' => 'Vacuna múltiple aplicada. Observar por 24 horas.',
                    'observaciones' => 'Mascota toleró bien el procedimiento.',
                    'peso' => $this->getPesoEstimado($mascota->tipo) + 0.8,
                    'temperatura' => 38.7,
                    'fecha_consulta' => Carbon::now()->subDays(7),
                    'proxima_consulta' => Carbon::now()->addDays(21),
                    'created_at' => Carbon::now()->subDays(7),
                ];
            }

            // Consulta urgente para una mascota específica
            if ($mascota->id_mascota == 3) { // Rocky
                $consultas[] = [
                    'mascota_id' => $mascota->id_mascota,
                    'veterinario_id' => $vet1->id,
                    'diagnostico' => 'Problema digestivo leve. Posible intolerancia alimentaria. Caso URGENTE para monitoreo.',
                    'tratamiento' => 'Cambio de dieta. Administrar probióticos. Monitorear estrechamente.',
                    'observaciones' => 'Presentó vómitos ocasionales. Mantener en observación.',
                    'peso' => 8.5,
                    'temperatura' => 39.1,
                    'fecha_consulta' => Carbon::now()->subDays(2),
                    'proxima_consulta' => Carbon::now()->addDays(3),
                    'created_at' => Carbon::now()->subDays(2),
                ];
            }
        }

        // Insertar todas las consultas
        foreach ($consultas as $consulta) {
            ConsultaMedica::create($consulta);
        }

        $this->command->info('✅ Consultas médicas creadas exitosamente:');
        $this->command->info('   - ' . count($consultas) . ' consultas registradas');
        $this->command->info('   - Incluyen 1 caso urgente (Rocky)');
        $this->command->info('   - Distribuidas entre 2 veterinarios');
    }

    private function getDiagnosticoInicial($tipo)
    {
        $diagnosticos = [
            'perro' => 'Examen físico completo. Buen estado general. Programar vacunación.',
            'gato' => 'Control felino. Estado saludable. Desparasitación aplicada.',
            'ave' => 'Revisión aviar. Plumaje en buen estado. Adaptándose al ambiente.'
        ];

        return $diagnosticos[$tipo] ?? 'Examen general satisfactorio.';
    }

    private function getTratamientoInicial($tipo)
    {
        $tratamientos = [
            'perro' => 'Vacuna múltiple aplicada. Desparasitante interno.',
            'gato' => 'Vacuna triple felina. Control de pulgas.',
            'ave' => 'Suplemento vitamínico. Dieta balanceada.'
        ];

        return $tratamientos[$tipo] ?? 'Seguimiento rutinario.';
    }

    private function getPesoEstimado($tipo)
    {
        return match($tipo) {
            'perro' => rand(8, 25) + (rand(0, 9) / 10),
            'gato' => rand(3, 6) + (rand(0, 9) / 10),
            'ave' => rand(0, 1) + (rand(0, 9) / 10),
            default => rand(5, 15)
        };
    }
}
