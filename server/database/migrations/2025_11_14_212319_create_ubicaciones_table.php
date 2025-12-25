<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
     public function up()
    {
        Schema::create('ubicaciones', function (Blueprint $table) {
            $table->id('id_ubicacion');
            $table->string('nombre_recinto', 200);
            $table->enum('tipo_ubicacion', ['cuarentena', 'adopcion', 'enfermeria', 'socializacion', 'ejercicio', 'descanso', 'otro']);
            $table->integer('capacidad')->default(1);
            $table->integer('ocupacion_actual')->default(0);
            $table->boolean('disponible')->default(true);
            $table->text('descripcion')->nullable();
            
            // Encargado responsable
            $table->foreignId('encargado_id')->constrained('users')->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ubicaciones');
    }
};
