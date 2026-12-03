<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (!Auth::attempt($request->only('email','password') + ['es_activo' => 1]))
        {
            return response()->json(['message' => 'Acceso No Autorizado'], 401);
        }

        $user=User::where('email', $request->email)->where('es_activo','1')->firstOrFail();

        //Eliminamos Tokens Antiguos
        $user->tokens()->delete();

        // Crear token: Crea un personal_access_token
        $token=$user->createToken('auth_token')->plainTextToken;

        return response()->json([
                             'message' => 'BIENVENIDO '.$user->name,
                             'accessToken' => $token,
                             'token_type' => 'Bearer',
                             'user' => $user,
                            ]);
    }

    public function logout(Request $request)
    {
        // Elimina el token que se usó para autenticar la solicitud actual
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Sesión cerrada exitosamente'], 200);
    }


}
