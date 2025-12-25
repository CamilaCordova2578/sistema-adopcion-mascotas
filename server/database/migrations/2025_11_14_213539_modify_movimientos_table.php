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
        Schema::table('movimientos', function (Blueprint $table) {
            // Eliminar la columna antigua 'ubicacion'
            $table->dropColumn('ubicacion');
            
            // Agregar la nueva columna 'id_ubicacion' como FK
            $table->foreignId('id_ubicacion')
                  ->constrained('ubicaciones', 'id_ubicacion')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        
        Schema::table('movimientos', function (Blueprint $table) {
            // Revertir los cambios
            $table->dropForeign(['id_ubicacion']);
            $table->dropColumn('id_ubicacion');
            
            // Recuperar la columna antigua
            $table->string('ubicacion', 200);
        });
    }
};
