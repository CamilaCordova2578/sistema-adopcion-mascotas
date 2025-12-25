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
        Schema::create('movimientos', function (Blueprint $table) {
            $table->id('id_movimiento');
            //a cual mascota pertenece 
            $table->foreignId('mascota_id')->constrained('mascotas', 'id_mascota')->onDelete('cascade');

            $table->string('ubicacion', 200); // ← Del diagrama "Ubicación"
            $table->text('observaciones')->nullable();
            $table->timestamp('fecha_movimiento');
            $table->string('tipo_movimiento', 50); // ingreso, traslado, etc.
            
            // Quién registró el movimiento
            $table->foreignId('registrado_por')->constrained('users')->onDelete('cascade');
            
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimientos');
    }
};
