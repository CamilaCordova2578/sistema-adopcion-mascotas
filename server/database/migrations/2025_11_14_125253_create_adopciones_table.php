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
        Schema::create('adopciones', function (Blueprint $table) {
            $table->id('id_adopcion');
            $table->foreignId('solicitud_id')->constrained('solicitudes_adopcion', 'id_solicitud')->onDelete('cascade');
            $table->date('fecha_adopcion');
            $table->text('condiciones_adopcion')->nullable();
            $table->text('acuerdos_seguimiento')->nullable();
            $table->string('estado_seguimiento', 50)->default('pendiente'); // pendiente, realizado, cancelado
            
            // Documentos/contrato
            $table->string('contrato_path')->nullable();
            $table->boolean('contrato_firmado')->default(false);
            
            // Quién realizó la adopción formalmente
            $table->foreignId('realizado_por')->constrained('users')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adopciones');
    }
};
