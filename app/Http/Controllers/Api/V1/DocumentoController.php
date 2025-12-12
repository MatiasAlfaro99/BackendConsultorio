<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDocumentoRequest;
use App\Services\DocumentoService;
use App\DTOs\DocumentoData;
use Illuminate\Http\JsonResponse;

class DocumentoController extends Controller
{
    public function __construct(
        protected DocumentoService $service
    ) {}

    // RF2: Consultar y descargar documentos internos (Todos pueden ver)
    public function index(): JsonResponse
    {
        $documentos = $this->service->listarDocumentos();
        return response()->json(['data' => $documentos]);
    }

    // RF2: Subir y almacenar documentos (Solo Admin/Director)
    public function store(StoreDocumentoRequest $request): JsonResponse
    {
        // 1. Crear DTO con el archivo cargado
        $dto = new DocumentoData(
            nombre: $request->validated('nombre'),
            archivo: $request->file('archivo'), // Objeto de archivo
            categoria: $request->validated('categoria'),
            subidoPorId: $request->user()->id
        );

        // 2. Ejecutar la lógica de guardado de archivo en el Service
        $documento = $this->service->subirDocumento($dto);

        return response()->json([
            'message' => 'Documento cargado exitosamente',
            'data' => $documento
        ], 201);
    }
}
