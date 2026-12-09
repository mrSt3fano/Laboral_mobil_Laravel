<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ubicacion;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::with('ubicacion')->where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Credenciales inválidas'], 401);
        }

        if ($user->enabled !== null && (int) $user->enabled === 0) {
            return response()->json(['message' => 'Tu cuenta ha sido suspendida.'], 403);
        }

        $token = $user->createToken('mobile_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ], 200);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:2|max:100',
            'apellidos' => 'required|string|min:2|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'distrito' => 'nullable|string|max:100',
            'departamento' => 'nullable|string|max:100',
        ]);

        $ubicacionId = null;
        if (!empty($validated['distrito']) || !empty($validated['departamento'])) {
            $ubicacion = Ubicacion::create([
                'distrito' => $validated['distrito'] ?? null,
                'departamento' => $validated['departamento'] ?? null,
            ]);
            $ubicacionId = $ubicacion->id;
        }

        $user = User::forceCreate([
            'name' => $validated['name'],
            'apellidos' => $validated['apellidos'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'id_ubicacion' => $ubicacionId,
            'rol' => 3,
            'enabled' => 1,
        ]);

        $user->load('ubicacion');
        $token = $user->createToken('mobile_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ], 201);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['message' => 'Sesión cerrada'], 200);
    }
}