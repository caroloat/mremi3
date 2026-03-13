<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\HasApiTokens;

class AuthController extends Controller
{
    /**
     * Login del usuario y obtención de token Sanctum.
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $usuario = Usuario::where('username', $request->username)->first();

        if (!$usuario || !Hash::check($request->password, $usuario->hashedPassword)) {
            throw ValidationException::withMessages([
                'username' => ['Las credenciales proporcionadas son incorrectas.'],
            ]);
        }

        // Verificar que el usuario esté activo
        if ($usuario->estado !== 'activo') {
            throw ValidationException::withMessages([
                'username' => ['El usuario está inactivo. Contacte al administrador.'],
            ]);
        }

        // Crear token Sanctum
        $token = $usuario->createToken('auth-token')->plainTextToken;

        return response()->json([
            'message' => 'Login exitoso',
            'usuario' => [
                'id' => $usuario->idUsuario,
                'nombre' => $usuario->nombre,
                'username' => $usuario->username,
                'rol' => $usuario->rolUsuario,
            ],
            'token' => $token,
        ]);
    }

    /**
     * Logout del usuario (revocar tokens).
     */
    public function logout(Request $request)
    {
        // Revocar todos los tokens del usuario
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout exitoso',
        ]);
    }

    /**
     * Obtener información del usuario autenticado.
     */
    public function me(Request $request)
    {
        $usuario = $request->user();

        return response()->json([
            'id' => $usuario->idUsuario,
            'nombre' => $usuario->nombre,
            'username' => $usuario->username,
            'rol' => $usuario->rolUsuario,
            'estado' => $usuario->estado,
        ]);
    }
}
