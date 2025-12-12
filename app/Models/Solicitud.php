<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Solicitud extends Model
{
    use HasFactory;

    // ¡ESTA LÍNEA ARREGLA EL ERROR!
    // Le decimos a Laravel: "No busques 'solicituds', busca 'solicitudes'"
    protected $table = 'solicitudes';

    protected $fillable = [
        'user_id',
        'tipo',
        'fecha_inicio',
        'fecha_fin',
        'hora_inicio',
        'hora_fin',
        'motivo',
        'estado',
        'fecha_aprobacion_jefe',
        'jefe_aprobador_id',
        'fecha_aprobacion_direccion',
        'direccion_aprobador_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jefeAprobador()
    {
        return $this->belongsTo(User::class, 'jefe_aprobador_id');
    }

    public function direccionAprobador()
    {
        return $this->belongsTo(User::class, 'direccion_aprobador_id');
    }
}
