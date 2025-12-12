<?php

namespace App\Services;

use App\DTOs\SolicitudData;
use App\Models\Solicitud;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SolicitudService
{
    /**
     * Paso 1: Funcionario crea la solicitud
     */
    public function crearSolicitud(SolicitudData $data): Solicitud
    {
        return DB::transaction(function () use ($data) {
            return Solicitud::create([
                'user_id' => $data->userId,
                'tipo' => $data->tipo,
                'fecha_inicio' => $data->fechaInicio,
                'fecha_fin' => $data->fechaFin,
                'hora_inicio' => $data->horaInicio,
                'hora_fin' => $data->horaFin,
                'motivo' => $data->motivo,
                'estado' => 'pendiente',
            ]);
        });
    }

    /**
     * Paso 2: Jefe Directo aprueba
     */
    public function aprobarJefe(int $solicitudId, int $jefeId): Solicitud
    {
        $solicitud = Solicitud::findOrFail($solicitudId);

        if ($solicitud->estado !== 'pendiente') {
            throw new \Exception("Esta solicitud ya no está pendiente (Estado actual: {$solicitud->estado}).");
        }

        $solicitud->update([
            'estado' => 'aprobado_jefatura',
            'fecha_aprobacion_jefe' => now(),
            'jefe_aprobador_id' => $jefeId,
        ]);

        return $solicitud;
    }

    /**
     * Paso 3: Dirección aprueba (Final)
     */
    public function aprobarDirector(int $solicitudId, int $directorId): Solicitud
    {
        $solicitud = Solicitud::findOrFail($solicitudId);

        if ($solicitud->estado !== 'aprobado_jefatura') {
            throw new \Exception("La dirección solo puede aprobar solicitudes ya visadas por la jefatura.");
        }

        $solicitud->update([
            'estado' => 'aprobado_final',
            'fecha_aprobacion_direccion' => now(),
            'direccion_aprobador_id' => $directorId,
        ]);
        
        // Log para simular el envío de correo automático exigido en el PDF
        Log::info("Solicitud #{$solicitud->id} finalizada. Correo enviado al funcionario.");

        return $solicitud;
    }

    /**
     * Rechazo (Cualquier nivel)
     */
    public function rechazar(int $solicitudId, int $userId, string $motivo = null): Solicitud
    {
        $solicitud = Solicitud::findOrFail($solicitudId);
        
        if (in_array($solicitud->estado, ['aprobado_final', 'rechazado'])) {
            throw new \Exception("No se puede rechazar una solicitud cerrada.");
        }

        $solicitud->update([
            'estado' => 'rechazado',
        ]);

        return $solicitud;
    }
}
