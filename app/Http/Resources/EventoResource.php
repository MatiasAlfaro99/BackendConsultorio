<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EventoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            // ID único del evento
            'id' => $this->id,
            
            // Mapeo para librerías de Frontend (FullCalendar / V-Calendar)
            'title' => $this->titulo, 
            'start' => $this->fecha_inicio->toIso8601String(), // Formato ISO 8601 es universal
            'end'   => $this->fecha_fin->toIso8601String(),
            
            // Datos extra que tu calendario podría mostrar en un modal al hacer click
            'extendedProps' => [
                'description' => $this->descripcion,
                'location'    => $this->lugar,
                'created_by'  => $this->creado_por_id,
            ]
        ];
    }
}
