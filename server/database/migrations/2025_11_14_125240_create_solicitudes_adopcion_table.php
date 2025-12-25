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
        Schema::create('solicitudes_adopcion', function (Blueprint $table) {
            $table->id('id_solicitud');
            $table->foreignId('adoptante_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('mascota_id')->constrained('mascotas', 'id_mascota')->onDelete('cascade');
            
            $table->text('motivo_adopcion');

            $table->enum('estado', ['pendiente', 'aprobada', 'rechazada'])->default('pendiente');
            
            $table->date('fecha_solicitud');
            
            // Información adicional del adoptante para la solicitud
            $table->text('experiencia_mascotas')->nullable();
            $table->string('vivienda', 50)->nullable(); // casa, departamento, etc.
            $table->boolean('otros_animales')->default(false);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('solicitudes_adopcion');
    }
};
