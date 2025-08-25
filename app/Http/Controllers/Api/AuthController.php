<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\GenerarTokenRequest;
use App\Http\Controllers\Controller;
use App\Models\User;


class AuthController extends Controller
{
    public function generarToken(GenerarTokenRequest $request)
    {
        // buscamos usuario en sec_users
        $user = User::byLogin($request->usuario)->first();

        if (!$user) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        // generar token Sanctum
        $token = $user->createToken('scriptcase_token')->plainTextToken;

        return response()->json([
            'token' => $token,
        ]);
    }
}