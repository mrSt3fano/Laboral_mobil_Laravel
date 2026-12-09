<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ubicacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        return response()->json($request->user()->load('ubicacion'), 200);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => 'required|string|min:2|max:100',
            'apellidos' => 'required|string|min:2|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'distrito' => 'nullable|string|max:100',
            'departamento' => 'nullable|string|max:100',
        ]);

        if (!empty($validated['distrito']) || !empty($validated['departamento'])) {
            if ($user->id_ubicacion) {
                Ubicacion::where('id', $user->id_ubicacion)->update([
                    'distrito' => $validated['distrito'] ?? null,
                    'departamento' => $validated['departamento'] ?? null,
                ]);
            } else {
                $ubicacion = Ubicacion::create([
                    'distrito' => $validated['distrito'] ?? null,
                    'departamento' => $validated['departamento'] ?? null,
                ]);
                $user->id_ubicacion = $ubicacion->id;
            }
        }

        $user->name = $validated['name'];
        $user->apellidos = $validated['apellidos'];
        $user->email = $validated['email'];
        $user->save();

        return response()->json([
            'message' => 'Perfil actualizado',
            'user' => $user->load('ubicacion'),
        ], 200);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json(['message' => 'La contraseña actual es incorrecta.'], 422);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return response()->json(['message' => 'Contraseña actualizada'], 200);
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ]);

        $user = $request->user();

        if (!Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Contraseña incorrecta.'], 422);
        }

        $user->tokens()->delete();
        $user->delete();

        return response()->json(['message' => 'Cuenta eliminada'], 200);
    }
}