<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreComunicadoRequest;
use App\DTOs\ComunicadoData;
use App\Services\ComunicadoService;
use Illuminate\Http\JsonResponse;

class ComunicadoController extends Controller
{
    public function __construct(
        protected ComunicadoService $service
    ) {}

    // GET /api/v1/comunicados
    public function index(): JsonResponse
    {
        $comunicados = $this->service->listarVigentes();
        return response()->json(['data' => $comunicados]);
    }

    // POST /api/v1/comunicados
    public function store(StoreComunicadoRequest $request): JsonResponse
    {
        // Aquí luego agregaremos validación de Rol (Solo Admin/Dirección)

        $dto = new ComunicadoData(
            titulo: $request->validated('titulo'),
            contenido: $request->validated('contenido'),
            publicadoPorId: $request->user()->id
        );

        $comunicado = $this->service->publicar($dto);

        return response()->json([
            'message' => 'Comunicado publicado exitosamente',
            'data' => $comunicado
        ], 201);
    }
}
