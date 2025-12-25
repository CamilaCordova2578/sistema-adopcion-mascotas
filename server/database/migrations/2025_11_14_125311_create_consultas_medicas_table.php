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
         Schema::create('consultas_medicas', function (Blueprint $table) {
            $table->id('id_consulta');
             $table->foreignId('mascota_id')->constrained('mascotas', 'id_mascota')->onDelete('cascade');
            $table->foreignId('veterinario_id')->constrained('users')->onDelete('cascade');
            //diagnostico-- estado mascota
            $table->text('diagnostico');
            //
            $table->text('tratamiento')->nullable();
            
            //$table->text('medicamentos_recetados')->nullable();
            $table->text('observaciones')->nullable();
            $table->decimal('peso', 5, 2)->nullable(); // peso en kg
            $table->decimal('temperatura', 4, 2)->nullable(); // temperatura corporal
            $table->date('fecha_consulta');
            $table->date('proxima_consulta')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultas_medicas');
    }
};
