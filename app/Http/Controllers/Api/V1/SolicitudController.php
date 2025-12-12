<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSolicitudRequest;
use App\DTOs\SolicitudData;
use App\Services\SolicitudService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SolicitudController extends Controller
{
    public function __construct(
        protected SolicitudService $service
    ) {}

public function store(StoreSolicitudRequest $request): JsonResponse
    {
        $dto = new SolicitudData(
            userId: $request->user()->id,
            tipo: $request->validated('tipo'),
            fechaInicio: $request->validated('fecha_inicio'),
            fechaFin: $request->validated('fecha_fin'),
            horaInicio: $request->validated('hora_inicio'), // Nuevo
            horaFin: $request->validated('hora_fin'),       // Nuevo
            motivo: $request->validated('motivo')
        );

        try {
            $solicitud = $this->service->crearSolicitud($dto);

            return response()->json([
                'message' => 'Solicitud creada correctamente',
                'data' => $solicitud
            ], 201);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al procesar la solicitud: ' . $e->getMessage()], 500);
        }
    }
    public function aprobarJefe(Request $request, int $id): JsonResponse
    {
        try {
            $solicitud = $this->service->aprobarJefe($id, $request->user()->id);
            return response()->json(['message' => 'Aprobado por jefatura', 'data' => $solicitud]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
    // ... métodos anteriores (store, aprobarJefe) ...

    public function aprobarDirector(Request $request, int $id): JsonResponse
    {
        try {
            // El usuario que llama a esto debe ser Dirección (validado por token)
            $solicitud = $this->service->aprobarDirector($id, $request->user()->id);

            return response()->json([
                'message' => 'Solicitud aprobada por Dirección. Proceso finalizado.',
                'data' => $solicitud
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function rechazar(Request $request, int $id): JsonResponse
    {
        try {
            $request->validate(['motivo' => 'required|string']); // Validamos motivo

            $solicitud = $this->service->rechazar(
                $id,
                $request->user()->id,
                $request->input('motivo')
            );

            return response()->json([
                'message' => 'Solicitud rechazada.',
                'data' => $solicitud
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
}
