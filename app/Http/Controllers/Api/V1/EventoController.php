<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventoRequest;
use App\DTOs\EventoData;
use App\Services\EventoService;
use App\Http\Resources\EventoResource; // El traductor para Vue
use Illuminate\Http\JsonResponse;
use App\Models\Evento;


class EventoController extends Controller
{
    public function __construct(
        protected EventoService $service
    ) {}

    public function index(): JsonResponse
    {
        // GET: Listar eventos formateados para Vue.js
        $eventos = $this->service->listarProximos();
        
        return response()->json([
            'data' => EventoResource::collection($eventos)
        ]);
    }

    public function store(StoreEventoRequest $request): JsonResponse
    {
        // POST: Crear evento nuevo
        $dto = new EventoData(
            titulo: $request->validated('titulo'),
            descripcion: $request->validated('descripcion'),
            fechaInicio: $request->validated('fecha_inicio'),
            fechaFin: $request->validated('fecha_fin'),
            lugar: $request->validated('lugar'),
            creadoPorId: $request->user()->id
        );

        $evento = $this->service->crearEvento($dto);

        return response()->json([
            'message' => 'Evento agendado correctamente',
            'data' => new EventoResource($evento)
        ], 201);
    }
}
