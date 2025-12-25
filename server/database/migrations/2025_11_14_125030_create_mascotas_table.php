<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        
        Schema::create('mascotas', function (Blueprint $table) {
            $table->id('id_mascota');
            $table->string('nombre', 100);
            $table->string('raza', 100);
            $table->enum('genero', ['macho', 'hembra']); // ← Del diagrama "Género"
            $table->enum('tipo', ['perro', 'gato', 'ave', 'otro']);
            //$table->enum('estado_salud', ['sano', 'enfermo', 'en_tratamiento'])->default('sano');
            ///$table->enum('estado_adopcion', ['disponible', 'en_proceso', 'adoptado'])->default('disponible');
            $table->string('chip', 15)->unique()->nullable();

            
            // Relación con cuidador
            $table->foreignId('cuidador_id')->constrained('users')->onDelete('cascade');
            
            $table->timestamps();
        });

        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mascotas');
    }
};
