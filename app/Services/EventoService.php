<?php

namespace App\Services;

use App\DTOs\EventoData;
use App\Models\Evento;

class EventoService
{
    public function crearEvento(EventoData $data): Evento
    {
        return Evento::create([
            'titulo' => $data->titulo,
            'descripcion' => $data->descripcion,
            'fecha_inicio' => $data->fechaInicio,
            'fecha_fin' => $data->fechaFin,
            'lugar' => $data->lugar,
            'creado_por_id' => $data->creadoPorId,
        ]);
    }

    public function listarProximos()
    {
        // Traemos las futuras ordenadas por fecha
        return Evento::where('fecha_inicio', '>=', now())
            ->orderBy('fecha_inicio', 'asc')
            ->get();
    }
}
