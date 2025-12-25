<?php




namespace Database\Seeders;

use App\Models\Movimiento;
use App\Models\Mascota;
use App\Models\Ubicacion;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class MovimientoSeeder extends Seeder
{
    public function run()
    {
        // Obtener algunas ubicaciones
        $cuarentenaNorte = Ubicacion::where('nombre_recinto', 'Cuarentena - Ala Norte')->first();
        $adopcionPrincipal = Ubicacion::where('nombre_recinto', 'Adopciones - Sala Principal')->first();
        $enfermeriaCentral = Ubicacion::where('nombre_recinto', 'Enfermería - Pabellón Central')->first();
        $socializacionA = Ubicacion::where('nombre_recinto', 'Socialización - Zona A')->first();
        $ejercicioPatio = Ubicacion::where('nombre_recinto', 'Ejercicio - Patio Grande')->first();
        $descanso1 = Ubicacion::where('nombre_recinto', 'Descanso - Dormitorio 1')->first();
        $adopcionSecundaria = Ubicacion::where('nombre_recinto', 'Adopciones - Sala Secundaria')->first();

        $movimientos = [];

        // Obtener todas las mascotas
        $mascotas = Mascota::all();

        foreach ($mascotas as $mascota) {
            $fechaIngreso = $mascota->created_at;
            
            // MOVIMIENTO 1: Ingreso a cuarentena
            $movimientos[] = [
                'mascota_id' => $mascota->id_mascota,
                'id_ubicacion' => $cuarentenaNorte->id_ubicacion,
                'observaciones' => 'Ingreso inicial al sistema. Período de observación de 15 días.',
                'fecha_movimiento' => $fechaIngreso,
                'tipo_movimiento' => 'ingreso',
                'registrado_por' => $mascota->cuidador_id,
                'created_at' => $fechaIngreso,
            ];

            // MOVIMIENTO 2: Traslado a área de adopción después de cuarentena
            if ($fechaIngreso->lt(Carbon::now()->subDays(10))) {
                $movimientos[] = [
                    'mascota_id' => $mascota->id_mascota,
                    'id_ubicacion' => $adopcionPrincipal->id_ubicacion,
                    'observaciones' => 'Traslado después de cuarentena exitosa. Listo para adopción.',
                    'fecha_movimiento' => $fechaIngreso->copy()->addDays(10),
                    'tipo_movimiento' => 'traslado',
                    'registrado_por' => $mascota->cuidador_id,
                    'created_at' => $fechaIngreso->copy()->addDays(10),
                ];
            }

            // MOVIMIENTO 3: Ejercicio diario (para mascotas con más de 1 semana)
            if ($fechaIngreso->lt(Carbon::now()->subWeek())) {
                $movimientos[] = [
                    'mascota_id' => $mascota->id_mascota,
                    'id_ubicacion' => $ejercicioPatio->id_ubicacion,
                    'observaciones' => 'Ejercicio matutino programado.',
                    'fecha_movimiento' => Carbon::now()->subDays(3)->setTime(9, 0),
                    'tipo_movimiento' => 'salida',
                    'registrado_por' => $mascota->cuidador_id,
                    'created_at' => Carbon::now()->subDays(3),
                ];

                $movimientos[] = [
                    'mascota_id' => $mascota->id_mascota,
                    'id_ubicacion' => $adopcionPrincipal->id_ubicacion,
                    'observaciones' => 'Retorno del ejercicio matutino.',
                    'fecha_movimiento' => Carbon::now()->subDays(3)->setTime(11, 0),
                    'tipo_movimiento' => 'retorno',
                    'registrado_por' => $mascota->cuidador_id,
                    'created_at' => Carbon::now()->subDays(3),
                ];
            }

            // MOVIMIENTO 4: Socialización (para mascotas específicas)
            if ($mascota->id_mascota % 2 == 0) { // Mascotas pares
                $movimientos[] = [
                    'mascota_id' => $mascota->id_mascota,
                    'id_ubicacion' => $socializacionA->id_ubicacion,
                    'observaciones' => 'Sesión de socialización grupal.',
                    'fecha_movimiento' => Carbon::now()->subDays(2)->setTime(14, 0),
                    'tipo_movimiento' => 'traslado',
                    'registrado_por' => $mascota->cuidador_id,
                    'created_at' => Carbon::now()->subDays(2),
                ];

                $movimientos[] = [
                    'mascota_id' => $mascota->id_mascota,
                    'id_ubicacion' => $adopcionPrincipal->id_ubicacion,
                    'observaciones' => 'Retorno de sesión de socialización.',
                    'fecha_movimiento' => Carbon::now()->subDays(2)->setTime(16, 0),
                    'tipo_movimiento' => 'traslado',
                    'registrado_por' => $mascota->cuidador_id,
                    'created_at' => Carbon::now()->subDays(2),
                ];
            }

            // MOVIMIENTO 5: Consulta médica (para algunas mascotas)
            if ($mascota->id_mascota % 3 == 0) {
                $movimientos[] = [
                    'mascota_id' => $mascota->id_mascota,
                    'id_ubicacion' => $enfermeriaCentral->id_ubicacion,
                    'observaciones' => 'Traslado para chequeo médico programado.',
                    'fecha_movimiento' => Carbon::today()->setTime(10, 30),
                    'tipo_movimiento' => 'traslado',
                    'registrado_por' => $mascota->cuidador_id,
                    'created_at' => Carbon::now(),
                ];
            }

            // MOVIMIENTO 6: Descanso nocturno
            $movimientos[] = [
                'mascota_id' => $mascota->id_mascota,
                'id_ubicacion' => $descanso1->id_ubicacion,
                'observaciones' => 'Traslado para descanso nocturno.',
                'fecha_movimiento' => Carbon::yesterday()->setTime(20, 0),
                'tipo_movimiento' => 'traslado',
                'registrado_por' => $mascota->cuidador_id,
                'created_at' => Carbon::yesterday()->setTime(20, 0),
            ];

            $movimientos[] = [
                'mascota_id' => $mascota->id_mascota,
                'id_ubicacion' => $adopcionPrincipal->id_ubicacion,
                'observaciones' => 'Retorno del área de descanso.',
                'fecha_movimiento' => Carbon::today()->setTime(7, 0),
                'tipo_movimiento' => 'traslado',
                'registrado_por' => $mascota->cuidador_id,
                'created_at' => Carbon::today()->setTime(7, 0),
            ];

            // MOVIMIENTO ESPECIAL: Mascota Rocky (id 3) a enfermería
            if ($mascota->id_mascota == 3) {
                $movimientos[] = [
                    'mascota_id' => $mascota->id_mascota,
                    'id_ubicacion' => $enfermeriaCentral->id_ubicacion,
                    'observaciones' => 'Traslado urgente por problemas digestivos. Requiere observación constante.',
                    'fecha_movimiento' => Carbon::now()->subDays(1)->setTime(15, 30),
                    'tipo_movimiento' => 'traslado',
                    'registrado_por' => $mascota->cuidador_id,
                    'created_at' => Carbon::now()->subDays(1),
                ];
            }

            // MOVIMIENTO ESPECIAL: Mascotas recientes a sala secundaria
            if ($mascota->created_at->gt(Carbon::now()->subWeeks(2))) {
                $movimientos[] = [
                    'mascota_id' => $mascota->id_mascota,
                    'id_ubicacion' => $adopcionSecundaria->id_ubicacion,
                    'observaciones' => 'Ubicación en sala secundaria por alta ocupación en principal.',
                    'fecha_movimiento' => $fechaIngreso->copy()->addDays(12),
                    'tipo_movimiento' => 'traslado',
                    'registrado_por' => $mascota->cuidador_id,
                    'created_at' => $fechaIngreso->copy()->addDays(12),
                ];
            }
        }

        // Insertar todos los movimientos
        foreach ($movimientos as $movimiento) {
            Movimiento::create($movimiento);
        }

        // Actualizar ocupaciones de ubicaciones basado en movimientos actuales
        $this->actualizarOcupacionesUbicaciones();

        $this->command->info('✅ Movimientos creados exitosamente:');
        $this->command->info('   - ' . count($movimientos) . ' movimientos registrados');
        $this->command->info('   - Incluyen ingresos, traslados, salidas y retornos');
        $this->command->info('   - Integrados con sistema de ubicaciones');
    }

    /**
     * Actualizar las ocupaciones de las ubicaciones basado en los movimientos más recientes
     */
    private function actualizarOcupacionesUbicaciones()
    {
        $ubicaciones = Ubicacion::all();

        foreach ($ubicaciones as $ubicacion) {
            // Obtener mascotas que actualmente están en esta ubicación
            $mascotasEnUbicacion = Movimiento::where('id_ubicacion', $ubicacion->id_ubicacion)
                ->whereIn('id_movimiento', function($query) {
                    $query->selectRaw('MAX(id_movimiento)')
                          ->from('movimientos')
                          ->groupBy('mascota_id');
                })
                ->count();

            $ubicacion->update([
                'ocupacion_actual' => $mascotasEnUbicacion,
                'disponible' => $mascotasEnUbicacion < $ubicacion->capacidad
            ]);
        }

        $this->command->info('   - Ocupaciones de ubicaciones actualizadas');
    }
}
