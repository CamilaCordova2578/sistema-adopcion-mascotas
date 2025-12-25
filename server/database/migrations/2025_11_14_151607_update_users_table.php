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
        Schema::table('users', function (Blueprint $table) {
            // 1️⃣ Eliminar columnas que no tienen dependencias
            if (Schema::hasColumn('users', 'name')) {
                $table->dropColumn('name');
            }

            // 2️⃣ Agregar nuevas columnas
            if (!Schema::hasColumn('users', 'persona_id')) {
                $table->foreignId('persona_id')->nullable()->constrained('personas', 'id_persona')->cascadeOnDelete();
            }

            if (!Schema::hasColumn('users', 'password')) {
                $table->string('password');
            }

            if (!Schema::hasColumn('users', 'email_verified_at')) {
                $table->timestamp('email_verified_at')->nullable();
            }

            if (!Schema::hasColumn('users', 'remember_token')) {
                $table->rememberToken();
            }

            // 3️⃣ Asegurar que email exista y sea único
            if (!Schema::hasColumn('users', 'email')) {
                $table->string('email')->unique();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::table('users', function (Blueprint $table) {
            // Revertir cambios
            if (Schema::hasColumn('users', 'persona_id')) {
                $table->dropForeign(['persona_id']);
                $table->dropColumn('persona_id');
            }

            if (Schema::hasColumn('users', 'password')) {
                $table->dropColumn('password');
            }

            if (Schema::hasColumn('users', 'email_verified_at')) {
                $table->dropColumn('email_verified_at');
            }

            if (Schema::hasColumn('users', 'remember_token')) {
                $table->dropColumn('remember_token');
            }

            if (!Schema::hasColumn('users', 'name')) {
                $table->string('name');
            }
        });
    }
};
