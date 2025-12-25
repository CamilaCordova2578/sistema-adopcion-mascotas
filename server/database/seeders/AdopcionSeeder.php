<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Adopcion;
use App\Models\SolicitudAdopcion;
use App\Models\User;
use Illuminate\Support\Carbon;

class AdopcionSeeder extends Seeder
{
    public function run()
    {
        // Obtener usuarios admin/cuidadores para realizar adopciones
        $admin = User::where('email', 'admin@mascotas.com')->first();
        $cuidador1 = User::where('email', 'maria.cuidador@mascotas.com')->first();
        $cuidador2 = User::where('email', 'carlos.cuidador@mascotas.com')->first();

        // Obtener solicitudes aprobadas para crear adopciones
        $solicitudesAprobadas = SolicitudAdopcion::where('estado', 'aprobada')->get();

        $adopciones = [];

        foreach ($solicitudesAprobadas as $solicitud) {
            // Determinar quién realiza la adopción (admin o cuidador de la mascota)
            $realizadoPor = $solicitud->mascota->cuidador_id == $cuidador1->id ? $cuidador1->id : 
                           ($solicitud->mascota->cuidador_id == $cuidador2->id ? $cuidador2->id : $admin->id);

            $fechaAdopcion = $solicitud->fecha_solicitud->addDays(rand(3, 10));

            $adopciones[] = [
                'solicitud_id' => $solicitud->id_solicitud,
                'fecha_adopcion' => $fechaAdopcion,
                'condiciones_adopcion' => $this->generarCondicionesAdopcion($solicitud->mascota->tipo),
                'acuerdos_seguimiento' => $this->generarAcuerdosSeguimiento(),
                'estado_seguimiento' => $this->determinarEstadoSeguimiento($fechaAdopcion),
                'contrato_path' => 'contratos/adopcion_' . $solicitud->id_solicitud . '.pdf',
                'contrato_firmado' => true,
                'realizado_por' => $realizadoPor,
                'created_at' => $fechaAdopcion,
                'updated_at' => $fechaAdopcion,
            ];

            // Actualizar el estado de la mascota a "adoptado"
            $solicitud->mascota; // Esto activará el accesor que calcula el estado
        }

        // Adopciones históricas adicionales (mascotas ya adoptadas anteriormente)
        $adopcionesHistoricas = [
            [
                'solicitud_id' => $this->crearSolicitudHistorica(1, 6), // Mascota 6 adoptada
                'fecha_adopcion' => Carbon::now()->subMonths(3),
                'condiciones_adopcion' => 'Control veterinario cada 6 meses. Notificar cualquier cambio de domicilio.',
                'acuerdos_seguimiento' => 'Seguimiento telefónico a los 15 días y visita domiciliaria al mes.',
                'estado_seguimiento' => 'realizado',
                'contrato_path' => 'contratos/adopcion_historica_1.pdf',
                'contrato_firmado' => true,
                'realizado_por' => $cuidador1->id,
                'created_at' => Carbon::now()->subMonths(3),
                'updated_at' => Carbon::now()->subMonths(2),
            ],
            [
                'solicitud_id' => $this->crearSolicitudHistorica(2, 7), // Mascota 7 adoptada
                'fecha_adopcion' => Carbon::now()->subMonths(2),
                'condiciones_adopcion' => 'Alimentación premium. Ejercicio diario. Vacunación al día.',
                'acuerdos_seguimiento' => 'Seguimiento mensual durante 3 meses.',
                'estado_seguimiento' => 'realizado',
                'contrato_path' => 'contratos/adopcion_historica_2.pdf',
                'contrato_firmado' => true,
                'realizado_por' => $cuidador2->id,
                'created_at' => Carbon::now()->subMonths(2),
                'updated_at' => Carbon::now()->subMonth(),
            ],
            [
                'solicitud_id' => $this->crearSolicitudHistorica(3, 8), // Mascota 8 adoptada
                'fecha_adopcion' => Carbon::now()->subMonth(),
                'condiciones_adopcion' => 'Espacio interior adecuado. Control de peso mensual.',
                'acuerdos_seguimiento' => 'Seguimiento pendiente de segunda visita.',
                'estado_seguimiento' => 'pendiente',
                'contrato_path' => 'contratos/adopcion_historica_3.pdf',
                'contrato_firmado' => true,
                'realizado_por' => $admin->id,
                'created_at' => Carbon::now()->subMonth(),
                'updated_at' => Carbon::now()->subMonth(),
            ],
        ];

        $adopciones = array_merge($adopciones, $adopcionesHistoricas);

        // Crear las adopciones
        foreach ($adopciones as $adopcion) {
            Adopcion::create($adopcion);
        }

        $this->command->info('✅ Adopciones creadas exitosamente:');
        $this->command->info('   - ' . count($adopciones) . ' adopciones registradas');
        $this->command->info('   - Incluyen adopciones actuales e históricas');
        $this->command->info('   - Diferentes estados de seguimiento');
    }

    /**
     * Generar condiciones de adopción según el tipo de mascota
     */
    private function generarCondicionesAdopcion($tipoMascota)
    {
        $condicionesBase = [
            'perro' => [
                'Ejercicio diario mínimo de 30 minutos',
                'Alimentación balanceada de calidad premium',
                'Control veterinario semestral obligatorio',
                'Espacio adecuado para su tamaño',
                'Identificación con placa siempre'
            ],
            'gato' => [
                'Alimentación específica para gatos',
                'Arena sanitaria limpia diariamente',
                'Control veterinario anual',
                'Espacio vertical para trepar',
                'Esterilización obligatoria si no está esterilizado'
            ],
            'ave' => [
                'Jaula de tamaño adecuado',
                'Alimentación especializada',
                'Limpieza diaria del espacio',
                'Control veterinario aviar cada 6 meses',
                'Protección de corrientes de aire'
            ]
        ];

        $condiciones = $condicionesBase[$tipoMascota] ?? $condicionesBase['perro'];
        
        return implode('. ', $condiciones) . '. Compromiso de cuidado por toda la vida del animal.';
    }

    /**
     * Generar acuerdos de seguimiento
     */
    private function generarAcuerdosSeguimiento()
    {
        $acuerdos = [
            'Seguimiento telefónico a la semana de la adopción',
            'Visita domiciliaria opcional al mes',
            'Reporte fotográfico cada 3 meses durante el primer año',
            'Disponibilidad para consultas y asesoramiento',
            'Compromiso de notificar cambios importantes'
        ];

        return implode('. ', $acuerdos) . '. El adoptante se compromete a mantener informado al refugio sobre el bienestar del animal.';
    }

    /**
     * Determinar estado de seguimiento basado en la fecha de adopción
     */
    private function determinarEstadoSeguimiento($fechaAdopcion)
    {
        $diasDesdeAdopcion = $fechaAdopcion->diffInDays(now());

        if ($diasDesdeAdopcion > 30) {
            return 'realizado'; // Seguimiento completado
        } elseif ($diasDesdeAdopcion > 15) {
            return 'pendiente'; // Seguimiento en proceso
        } else {
            return 'pendiente'; // Seguimiento reciente
        }
    }

    /**
     * Crear solicitud histórica para adopciones pasadas
     */
    private function crearSolicitudHistorica($adoptanteId, $mascotaId)
    {
        $adoptantes = User::whereHas('roles', function($q) {
            $q->where('name', 'adoptante');
        })->get();

        $solicitud = SolicitudAdopcion::create([
            'adoptante_id' => $adoptantes[$adoptanteId - 1]->id ?? $adoptantes->first()->id,
            'mascota_id' => $mascotaId,
            'motivo_adopcion' => 'Solicitud histórica - Adopción exitosa realizada ' . Carbon::now()->subMonths(rand(1, 6))->format('d/m/Y'),
            'estado' => 'aprobada',
            'fecha_solicitud' => Carbon::now()->subMonths(rand(2, 6)),
            'experiencia_mascotas' => 'Experiencia previa con mascotas similares. Comprometido con el cuidado animal.',
            'vivienda' => 'casa',
            'otros_animales' => false,
        ]);

        return $solicitud->id_solicitud;
    }
}
