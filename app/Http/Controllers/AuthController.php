<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'device_name' => ['nullable', 'string'] 
        ]);

        $user = User::where('email', $data['email'])->first();
        if (!$user || !Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Credenciales Invalidas'], 401);
        }


        $abilities = match ($user->role->name ?? null) {
            'Admin'      => ['*'],
            'Supervisor' => ['clients:read', 'clients:write', 'visits:read', 'visits:write'],
            'Tecnico' => ['visits:read', 'visits:check', 'attachments:write'],
            default      => []
        };

        $token = $user->createToken($data['device_name'] ?? 'api-token', $abilities);

        return response()->json([
            'token' => $token->plainTextToken,
            'user'  => [
                'id' => $user->id,
                'name' => $user->name,
                'role' => $user->role->name ?? null,
            ]
        ]);
    }

    public function me(Request $request)
    {
        return response()->json($request->user()->only('id', 'name', 'email') + [
            'role' => $request->user()->role->name ?? null
        ]);
    }
    //  QUITAR TOKENS
    public function logout(Request $request)
    {
        $token = $request->user()?->currentAccessToken();

        if (!$token) {
            return response()->json(['message' => 'No Autenticado.'], 401);
        }

        $token->delete();
        return response()->json(['message' => 'Sesion Cerrada']);
    }

    public function logoutAll(Request $request)
    {

        $request->user()->tokens()->delete();
        return response()->json(['message' => 'Todos los tokens removidos']);
    }
}
