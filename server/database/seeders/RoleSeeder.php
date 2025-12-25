<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $roles = [
            [
                'name' => 'admin',
                'label' => 'Administrador del Sistema'
            ],
            [
                'name' => 'cuidador',
                'label' => 'Cuidador de Mascotas'
            ],
            [
                'name' => 'veterinario', 
                'label' => 'Veterinario'
            ],
            [
                'name' => 'adoptante',
                'label' => 'Adoptante'
            ]
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }

        $this->command->info('✅ Roles creados exitosamente:');
        $this->command->info('   - Admin');
        $this->command->info('   - Cuidador');
        $this->command->info('   - Veterinario');
        $this->command->info('   - Adoptante');
    }
}
