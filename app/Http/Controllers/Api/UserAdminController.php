<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserAdminController extends Controller
{
    public function index(Request $request)
    {
        if ((int) $request->user()->rol !== 1) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        $usuarios = User::with('ubicacion')
            ->where('id', '!=', $request->user()->id)
            ->latest()
            ->get();

        return response()->json($usuarios, 200);
    }

    public function update(Request $request, $id)
    {
        if ((int) $request->user()->rol !== 1) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        $validated = $request->validate([
            'rol' => 'sometimes|integer|in:1,2,3',
            'enabled' => 'sometimes|integer|in:0,1',
        ]);

        $usuario = User::findOrFail($id);

        if (isset($validated['rol'])) {
            $usuario->rol = $validated['rol'];
        }
        if (isset($validated['enabled'])) {
            $usuario->enabled = $validated['enabled'];
            if ((int) $validated['enabled'] === 0) {
                $usuario->tokens()->delete();
            }
        }

        $usuario->save();

        return response()->json([
            'message' => 'Usuario actualizado.',
            'user' => $usuario->load('ubicacion'),
        ], 200);
    }
}