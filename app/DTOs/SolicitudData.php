<?php

namespace App\DTOs;

class SolicitudData
{
    public function __construct(
        public readonly int $userId,
        public readonly string $tipo,
        public readonly string $fechaInicio,
        public readonly string $fechaFin,
        public readonly ?string $horaInicio, // Nuevo campo del Anexo
        public readonly ?string $horaFin,    // Nuevo campo del Anexo
        public readonly ?string $motivo
    ) {}
}
