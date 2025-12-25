<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Persona;

class PersonaSeeder extends Seeder
{
    public function run()
    {
        $personas = [
            // Administradores
            [
                'nombre' => 'Ana',
                'paterno' => 'Garcia',
                'materno' => 'Lopez',
                'ci' => '1234567',
                'telefono' => '7771111',
                'direccion' => 'Av. Administración 123'
            ],
            [
                'nombre' => 'Luis',
                'paterno' => 'Martinez',
                'materno' => 'Rodriguez',
                'ci' => '1234568',
                'telefono' => '7771112',
                'direccion' => 'Calle Sistema 456'
            ],

            // Cuidadores
            [
                'nombre' => 'Maria',
                'paterno' => 'Fernandez',
                'materno' => 'Gutierrez',
                'ci' => '2234567',
                'telefono' => '7772222',
                'direccion' => 'Zona Refugio Animal 789'
            ],
            [
                'nombre' => 'Carlos',
                'paterno' => 'Diaz',
                'materno' => 'Silva',
                'ci' => '2234568',
                'telefono' => '7772223',
                'direccion' => 'Barrio Mascotas 321'
            ],
            [
                'nombre' => 'Elena',
                'paterno' => 'Castro',
                'materno' => 'Mendez',
                'ci' => '2234569',
                'telefono' => '7772224',
                'direccion' => 'Colonia Animales 654'
            ],

            // Veterinarios
            [
                'nombre' => 'Dr. Roberto',
                'paterno' => 'Vargas',
                'materno' => 'Perez',
                'ci' => '3234567',
                'telefono' => '7773333',
                'direccion' => 'Clínica Veterinaria Central'
            ],
            [
                'nombre' => 'Dra. Sofia',
                'paterno' => 'Rios',
                'materno' => 'Herrera',
                'ci' => '3234568',
                'telefono' => '7773334',
                'direccion' => 'Consultorio Veterinario Norte'
            ],

            // Adoptantes
            [
                'nombre' => 'Juan',
                'paterno' => 'Perez',
                'materno' => 'Gonzales',
                'ci' => '4234567',
                'telefono' => '7774444',
                'direccion' => 'Residencial Las Flores 123'
            ],
            [
                'nombre' => 'Laura',
                'paterno' => 'Torres',
                'materno' => 'Jimenez',
                'ci' => '4234568',
                'telefono' => '7774445',
                'direccion' => 'Urbanización Jardines 456'
            ],
            [
                'nombre' => 'Miguel',
                'paterno' => 'Sanchez',
                'materno' => 'Ruiz',
                'ci' => '4234569',
                'telefono' => '7774446',
                'direccion' => 'Condominio Los Pinos 789'
            ],
            [
                'nombre' => 'Carmen',
                'paterno' => 'Ortega',
                'materno' => 'Navarro',
                'ci' => '4234570',
                'telefono' => '7774447',
                'direccion' => 'Sector Campestre 321'
            ]
        ];

        foreach ($personas as $persona) {
            Persona::create($persona);
        }

        $this->command->info('✅ Personas creadas exitosamente:');
        $this->command->info('   - 2 Administradores');
        $this->command->info('   - 3 Cuidadores');
        $this->command->info('   - 2 Veterinarios');
        $this->command->info('   - 4 Adoptantes');
    }
    
}
