<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Campos del Anexo (PDF)
            $table->string('tipo_contrato')->nullable(); 
            $table->string('departamento')->nullable();
            $table->string('lugar_trabajo')->nullable();

            // SEGURIDAD (RF1): Roles para definir permisos
            // Valores permitidos: admin, director, jefe, funcionario
            $table->enum('role', ['admin', 'director', 'jefe', 'funcionario'])
                  ->default('funcionario');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'tipo_contrato', 
                'departamento', 
                'lugar_trabajo',
                'role' // <--- Borramos el rol si deshacemos la migración
            ]);
        });
    }
};
