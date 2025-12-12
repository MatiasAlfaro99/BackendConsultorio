<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solicitudes', function (Blueprint $table) {
            $table->id();
            
            // Funcionario solicitante
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Tipos de permiso según el Anexo
            $table->enum('tipo', [
                'administrativo', 
                'vacaciones', 
                'feriado_legal', 
                'con_goce', 
                'sin_goce', 
                'devolucion_tiempo',
                'otro'
            ]);
            
            // Fechas (Requeridas)
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            
            // Horas (Opcionales, para permisos parciales)
            $table->time('hora_inicio')->nullable();
            $table->time('hora_fin')->nullable();
            
            $table->text('motivo')->nullable(); 

            // ESTADOS DEL FLUJO
            $table->enum('estado', [
                'pendiente', 
                'aprobado_jefatura', 
                'aprobado_final', 
                'rechazado'
            ])->default('pendiente');

            // AUDITORÍA DE APROBACIONES
            // 1. Aprobación Jefatura
            $table->dateTime('fecha_aprobacion_jefe')->nullable();
            $table->foreignId('jefe_aprobador_id')->nullable()->constrained('users');
            
            // 2. Aprobación Dirección (Instancia final)
            $table->dateTime('fecha_aprobacion_direccion')->nullable();
            $table->foreignId('direccion_aprobador_id')->nullable()->constrained('users');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solicitudes');
    }
};
