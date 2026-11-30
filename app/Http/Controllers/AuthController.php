<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\Rol;
use App\Services\UsuarioService;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;

class AuthController extends Controller implements HasMiddleware
{
    public function __construct(private UsuarioService $usuarioService) {}

    public static function middleware(): array
    {
        return [
            new Middleware('auth:api', only: ['me', 'logout'])
        ];
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        $rol = Rol::where('name', 'usuario')->first();

        if (!$rol) {
            return response()->json([
                'message' => 'Rol usuario no configurado.'
            ], 409);
        }

        $datos = $request->validated();

        $datos['role_id'] = $rol->id;

        $usuario = $this->usuarioService->create($datos);

        return response()->json([
            'message' => 'Usuario registrado correctamente.',
            'data' => $usuario
        ], 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        try {
            $token = auth('api')->attempt(
                $request->validated()
            );

            if (!$token) {
                return response()->json([
                    'message' => 'Credenciales incorrectas.'
                ], 401);
            }

            return $this->respondWithToken($token);

        } catch (JWTException $e) {
            return response()->json([
                'message' => 'No se pudo generar el token.'
            ], 500);
        }
    }

    public function me(): JsonResponse
    {
        $usuario = auth('api')->user();

        if (!$usuario) {
            return response()->json([
                'message' => 'Usuario no autenticado.'
            ], 401);
        }

        $usuario->load('role');

        return response()->json([
            'message' => 'Usuario autenticado correctamente.',
            'data' => $usuario,
            'role' => $usuario->getRoleName(),
            'permissions' => $usuario->getPermissions()
        ], 200);
    }

    public function logout(): JsonResponse
    {
        auth('api')->logout();

        return response()->json([
            'message' => 'Sesión cerrada correctamente.'
        ], 200);
    }

    public function refresh(): JsonResponse
    {
        try {
            $token = auth('api')->refresh();

            return $this->respondWithToken($token);

        } catch (JWTException $e) {
            return response()->json([
                'message' => 'Token inválido o no renovable.'
            ], 401);
        }
    }

    protected function respondWithToken(string $token): JsonResponse
    {
        return response()->json([
            'message' => 'Token generado correctamente.',
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60
        ], 200);
    }
}