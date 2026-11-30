<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestProyecto;
use App\Services\ProyectoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ProyectoController extends Controller implements HasMiddleware
{
    public function __construct(private ProyectoService $proyectoService) {}

    public static function middleware(): array
    {
        return [
            'auth:api',

            new Middleware('permission:proyecto.view', only: ['index', 'show']),
            new Middleware('permission:proyecto.create', only: ['store']),
            new Middleware('permission:proyecto.update', only: ['update']),
            new Middleware('permission:proyecto.delete', only: ['destroy']),
        ];
    }

    public function index(): JsonResponse
    {
        $registros = $this->proyectoService->getAll();

        return response()->json([
            'message' => 'Proyectos obtenidos correctamente.',
            'data' => $registros
        ], 200);
    }

    public function show(int $id): JsonResponse
    {
        $registro = $this->proyectoService->getById($id);

        if (!$registro) {
            return response()->json([
                'message' => 'Proyecto no encontrado.'
            ], 404);
        }

        return response()->json([
            'message' => 'Proyecto obtenido correctamente.',
            'data' => $registro
        ], 200);
    }

    public function store(RequestProyecto $request): JsonResponse
    {
        $registro = $this->proyectoService->create(
            $request->validated()
        );

        return response()->json([
            'message' => 'Proyecto creado correctamente.',
            'data' => $registro
        ], 201);
    }

    public function update(RequestProyecto $request, int $id): JsonResponse
    {
        $registro = $this->proyectoService->getById($id);

        if (!$registro) {
            return response()->json([
                'message' => 'Proyecto no encontrado.'
            ], 404);
        }

        $registroActualizado = $this->proyectoService->update(
            $id,
            $request->validated()
        );

        return response()->json([
            'message' => 'Proyecto actualizado correctamente.',
            'data' => $registroActualizado
        ], 200);
    }

    public function destroy(int $id): JsonResponse
    {
        $registro = $this->proyectoService->getById($id);

        if (!$registro) {
            return response()->json([
                'message' => 'Proyecto no encontrado.'
            ], 404);
        }

        $this->proyectoService->delete($id);

        return response()->json([
            'message' => 'Proyecto eliminado correctamente.'
        ], 200);
    }
}