<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Persona;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Obtener roles
        $adminRole = Role::where('name', 'admin')->first();
        $cuidadorRole = Role::where('name', 'cuidador')->first();
        $veterinarioRole = Role::where('name', 'veterinario')->first();
        $adoptanteRole = Role::where('name', 'adoptante')->first();

        // ==================== ADMINISTRADORES ====================
        
        // Admin 1
        $personaAdmin1 = Persona::where('ci', '1234567')->first();
        $userAdmin1 = User::create([
            'persona_id' => $personaAdmin1->id_persona,
            'email' => 'admin@mascotas.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $userAdmin1->roles()->attach($adminRole->id);

        // Admin 2
        $personaAdmin2 = Persona::where('ci', '1234568')->first();
        $userAdmin2 = User::create([
            'persona_id' => $personaAdmin2->id_persona,
            'email' => 'luis.admin@mascotas.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $userAdmin2->roles()->attach($adminRole->id);

        // ==================== CUIDADORES ====================
        
        // Cuidador 1
        $personaCuidador1 = Persona::where('ci', '2234567')->first();
        $userCuidador1 = User::create([
            'persona_id' => $personaCuidador1->id_persona,
            'email' => 'maria.cuidador@mascotas.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $userCuidador1->roles()->attach($cuidadorRole->id);

        // Cuidador 2
        $personaCuidador2 = Persona::where('ci', '2234568')->first();
        $userCuidador2 = User::create([
            'persona_id' => $personaCuidador2->id_persona,
            'email' => 'carlos.cuidador@mascotas.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $userCuidador2->roles()->attach($cuidadorRole->id);

        // Cuidador 3
        $personaCuidador3 = Persona::where('ci', '2234569')->first();
        $userCuidador3 = User::create([
            'persona_id' => $personaCuidador3->id_persona,
            'email' => 'elena.cuidador@mascotas.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $userCuidador3->roles()->attach($cuidadorRole->id);

        // ==================== VETERINARIOS ====================
        
        // Veterinario 1
        $personaVet1 = Persona::where('ci', '3234567')->first();
        $userVet1 = User::create([
            'persona_id' => $personaVet1->id_persona,
            'email' => 'roberto.vet@mascotas.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $userVet1->roles()->attach($veterinarioRole->id);

        // Veterinario 2
        $personaVet2 = Persona::where('ci', '3234568')->first();
        $userVet2 = User::create([
            'persona_id' => $personaVet2->id_persona,
            'email' => 'sofia.vet@mascotas.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $userVet2->roles()->attach($veterinarioRole->id);

        // ==================== ADOPTANTES ====================
        
        // Adoptante 1
        $personaAdoptante1 = Persona::where('ci', '4234567')->first();
        $userAdoptante1 = User::create([
            'persona_id' => $personaAdoptante1->id_persona,
            'email' => 'juan.adoptante@mascotas.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $userAdoptante1->roles()->attach($adoptanteRole->id);

        // Adoptante 2
        $personaAdoptante2 = Persona::where('ci', '4234568')->first();
        $userAdoptante2 = User::create([
            'persona_id' => $personaAdoptante2->id_persona,
            'email' => 'laura.adoptante@mascotas.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $userAdoptante2->roles()->attach($adoptanteRole->id);

        // Adoptante 3
        $personaAdoptante3 = Persona::where('ci', '4234569')->first();
        $userAdoptante3 = User::create([
            'persona_id' => $personaAdoptante3->id_persona,
            'email' => 'miguel.adoptante@mascotas.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $userAdoptante3->roles()->attach($adoptanteRole->id);

        // Adoptante 4
        $personaAdoptante4 = Persona::where('ci', '4234570')->first();
        $userAdoptante4 = User::create([
            'persona_id' => $personaAdoptante4->id_persona,
            'email' => 'carmen.adoptante@mascotas.com',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);
        $userAdoptante4->roles()->attach($adoptanteRole->id);

        $this->command->info('✅ Usuarios creados exitosamente:');
        $this->command->info('   - 2 Administradores');
        $this->command->info('   - 3 Cuidadores');
        $this->command->info('   - 2 Veterinarios');
        $this->command->info('   - 4 Adoptantes');
        $this->command->info('');
        $this->command->info('🔐 Credenciales de acceso:');
        $this->command->info('   Email: [cualquier usuario]@mascotas.com');
        $this->command->info('   Password: password123');
    }
}
