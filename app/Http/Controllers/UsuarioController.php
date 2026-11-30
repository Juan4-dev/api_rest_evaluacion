<?php

namespace App\Http\Controllers;

use App\Http\Requests\RequestUsuario;
use App\Services\UsuarioService;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class UsuarioController extends Controller implements HasMiddleware
{
    public function __construct(private UsuarioService $usuarioService) {}

    public static function middleware(): array
    {
        return [
            'auth:api',

            new Middleware('permission:usuario.view', only: ['index', 'show']),
            new Middleware('permission:usuario.create', only: ['store']),
            new Middleware('permission:usuario.update', only: ['update']),
            new Middleware('permission:usuario.delete', only: ['destroy']),
        ];
    }

    public function index(): JsonResponse
    {
        $registros = $this->usuarioService->getAll();

        return response()->json([
            'message' => 'Usuarios obtenidos correctamente.',
            'data' => $registros
        ], 200);
    }

    public function show(int $id): JsonResponse
    {
        $registro = $this->usuarioService->getById($id);

        if (!$registro) {
            return response()->json([
                'message' => 'Usuario no encontrado.'
            ], 404);
        }

        return response()->json([
            'message' => 'Usuario obtenido correctamente.',
            'data' => $registro
        ], 200);
    }

    public function store(RequestUsuario $request): JsonResponse
    {
        $registro = $this->usuarioService->create(
            $request->validated()
        );

        return response()->json([
            'message' => 'Usuario creado correctamente.',
            'data' => $registro
        ], 201);
    }

    public function update(RequestUsuario $request, int $id): JsonResponse
    {
        $registro = $this->usuarioService->getById($id);

        if (!$registro) {
            return response()->json([
                'message' => 'Usuario no encontrado.'
            ], 404);
        }

        $registroActualizado = $this->usuarioService->update(
            $id,
            $request->validated()
        );

        return response()->json([
            'message' => 'Usuario actualizado correctamente.',
            'data' => $registroActualizado
        ], 200);
    }

    public function destroy(int $id): JsonResponse
    {
        $registro = $this->usuarioService->getById($id);

        if (!$registro) {
            return response()->json([
                'message' => 'Usuario no encontrado.'
            ], 404);
        }

        if ((int) auth('api')->id() === $id) {
            return response()->json([
                'message' => 'No puedes eliminar tu propio usuario.'
            ], 409);
        }

        if ($registro->proyectos()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar un usuario asociado a proyectos.'
            ], 409);
        }

        $this->usuarioService->delete($id);

        return response()->json([
            'message' => 'Usuario eliminado correctamente.'
        ], 200);
    }
}