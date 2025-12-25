<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SolicitudAdopcion;
use App\Models\Mascota;
use App\Models\User;
use Illuminate\Support\Carbon;

class SolicitudAdopcionSeeder extends Seeder
{
    public function run()
    {
        // Obtener adoptantes
        $adoptante1 = User::where('email', 'juan.adoptante@mascotas.com')->first();
        $adoptante2 = User::where('email', 'laura.adoptante@mascotas.com')->first();
        $adoptante3 = User::where('email', 'miguel.adoptante@mascotas.com')->first();
        $adoptante4 = User::where('email', 'carmen.adoptante@mascotas.com')->first();

        $solicitudes = [
            // ==================== SOLICITUDES PENDIENTES ====================
            
            // Adoptante 1 - Pendiente
            [
                'adoptante_id' => $adoptante1->id,
                'mascota_id' => 1, // Max
                'motivo_adopcion' => 'Busco un compañero para mi familia. Tenemos una casa con patio grande y mucho amor para dar. Queremos enseñar a nuestros hijos sobre la responsabilidad de cuidar una mascota.',
                'estado' => 'pendiente',
                'fecha_solicitud' => Carbon::now()->subDays(5),
                'experiencia_mascotas' => 'Crecí con perros en casa. Tuve un labrador por 12 años.',
                'vivienda' => 'casa',
                'otros_animales' => false,
                'created_at' => Carbon::now()->subDays(5),
            ],

            // Adoptante 2 - Pendiente
            [
                'adoptante_id' => $adoptante2->id,
                'mascota_id' => 2, // Luna
                'motivo_adopcion' => 'Soy una persona que trabaja desde casa y busco la compañía de un gato. Siempre he admirado la elegancia de los gatos siameses y su carácter juguetón.',
                'estado' => 'pendiente',
                'fecha_solicitud' => Carbon::now()->subDays(3),
                'experiencia_mascotas' => 'He tenido gatos toda mi vida. Mi último gato vivió 18 años.',
                'vivienda' => 'departamento',
                'otros_animales' => false,
                'created_at' => Carbon::now()->subDays(3),
            ],

            // ==================== SOLICITUDES APROBADAS ====================
            
            // Adoptante 3 - Aprobada
            [
                'adoptante_id' => $adoptante3->id,
                'mascota_id' => 4, // Bella
                'motivo_adopcion' => 'Perdí a mi golden retriever hace 6 meses después de 14 años juntos. Estoy listo para darle un hogar a otra mascota que necesite amor. Tengo experiencia con razas grandes.',
                'estado' => 'aprobada',
                'fecha_solicitud' => Carbon::now()->subDays(10),
                'experiencia_mascotas' => 'Más de 20 años de experiencia con perros de raza grande.',
                'vivienda' => 'casa',
                'otros_animales' => false,
                'created_at' => Carbon::now()->subDays(10),
            ],

            // ==================== SOLICITUDES RECHAZADAS ====================
            
            // Adoptante 4 - Rechazada
            [
                'adoptante_id' => $adoptante4->id,
                'mascota_id' => 5, // Simba
                'motivo_adopcion' => 'Quiero un gato para que cace ratones en mi negocio.',
                'estado' => 'rechazada',
                'fecha_solicitud' => Carbon::now()->subDays(8),
                'experiencia_mascotas' => 'Nunca he tenido mascotas propias.',
                'vivienda' => 'otro',
                'otros_animales' => true,
                'created_at' => Carbon::now()->subDays(8),
            ],

            // ==================== MÚLTIPLES SOLICITUDES ====================
            
            // Adoptante 1 - Segunda solicitud (pendiente)
            [
                'adoptante_id' => $adoptante1->id,
                'mascota_id' => 8, // Thor
                'motivo_adopcion' => 'Si Max no está disponible, estaría interesado en Thor. Me encantan los pastores alemanes y tengo espacio suficiente para que corra y juegue.',
                'estado' => 'pendiente',
                'fecha_solicitud' => Carbon::now()->subDays(2),
                'experiencia_mascotas' => 'Crecí con perros en casa. Tuve un labrador por 12 años.',
                'vivienda' => 'casa',
                'otros_animales' => false,
                'created_at' => Carbon::now()->subDays(2),
            ],

            // Adoptante 3 - Segunda solicitud (pendiente)
            [
                'adoptante_id' => $adoptante3->id,
                'mascota_id' => 9, // Mimi
                'motivo_adopcion' => 'Busco un gato para que haga compañía a Bella. Quiero que socialice con otros animales.',
                'estado' => 'pendiente',
                'fecha_solicitud' => Carbon::now()->subDays(1),
                'experiencia_mascotas' => 'Más de 20 años de experiencia con perros de raza grande.',
                'vivienda' => 'casa',
                'otros_animales' => true,
                'created_at' => Carbon::now()->subDays(1),
            ],
        ];

        foreach ($solicitudes as $solicitud) {
            SolicitudAdopcion::create($solicitud);
        }

        $this->command->info('✅ Solicitudes de adopción creadas exitosamente:');
        $this->command->info('   - ' . count($solicitudes) . ' solicitudes registradas');
        $this->command->info('   - 3 pendientes, 1 aprobada, 1 rechazada');
        $this->command->info('   - Algunos adoptantes tienen múltiples solicitudes');
    }
}
