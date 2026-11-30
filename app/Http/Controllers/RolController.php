<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestRol;
use App\Services\RolService;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class RolController extends Controller implements HasMiddleware
{
    public function __construct(private RolService $rolService) {}

    public static function middleware(): array
    {
        return [
            'auth:api',

            new Middleware('permission:rol.view', only: ['index', 'show']),
            new Middleware('permission:rol.create', only: ['store']),
            new Middleware('permission:rol.update', only: ['update']),
            new Middleware('permission:rol.delete', only: ['destroy']),
        ];
    }

    public function index(): JsonResponse
    {
        $registros = $this->rolService->getAll();

        return response()->json([
            'message' => 'Roles obtenidos correctamente.',
            'data' => $registros
        ], 200);
    }

    public function show(int $id): JsonResponse
    {
        $registro = $this->rolService->getById($id);

        if (!$registro) {
            return response()->json([
                'message' => 'Rol no encontrado.'
            ], 404);
        }

        return response()->json([
            'message' => 'Rol obtenido correctamente.',
            'data' => $registro
        ], 200);
    }

    public function store(RequestRol $request): JsonResponse
    {
        $registro = $this->rolService->create(
            $request->validated()
        );

        return response()->json([
            'message' => 'Rol creado correctamente.',
            'data' => $registro
        ], 201);
    }

    public function update(RequestRol $request, int $id): JsonResponse
    {
        $registro = $this->rolService->getById($id);

        if (!$registro) {
            return response()->json([
                'message' => 'Rol no encontrado.'
            ], 404);
        }

        $registroActualizado = $this->rolService->update(
            $id,
            $request->validated()
        );

        return response()->json([
            'message' => 'Rol actualizado correctamente.',
            'data' => $registroActualizado
        ], 200);
    }

    public function destroy(int $id): JsonResponse
    {
        $registro = $this->rolService->getById($id);

        if (!$registro) {
            return response()->json([
                'message' => 'Rol no encontrado.'
            ], 404);
        }

        if ($registro->usuario()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar un rol asociado a usuarios.'
            ], 409);
        }

        $this->rolService->delete($id);

        return response()->json([
            'message' => 'Rol eliminado correctamente.'
        ], 200);
    }
}