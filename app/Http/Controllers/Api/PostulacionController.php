<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Aplicacion;
use App\Models\Trabajo;
use Illuminate\Http\Request;

class PostulacionController extends Controller
{
    public function index(Request $request)
    {
        $postulaciones = Aplicacion::with('trabajo.detalles')
            ->where('usuario_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json($postulaciones, 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'trabajo_id' => 'required|exists:trabajo,id',
        ]);

        $trabajo = Trabajo::findOrFail($request->trabajo_id);
        if ($trabajo->estado !== 'activo') {
            return response()->json(['message' => 'Esta oferta ya no está disponible.'], 422);
        }

        $existe = Aplicacion::where('usuario_id', $request->user()->id)
            ->where('trabajo_id', $request->trabajo_id)
            ->exists();

        if ($existe) {
            return response()->json(['message' => 'Ya has postulado a esta oferta anteriormente.'], 409);
        }

        Aplicacion::create([
            'usuario_id' => $request->user()->id,
            'trabajo_id' => $request->trabajo_id,
            'estado' => 'postulado',
            'mensaje' => null,
        ]);

        return response()->json(['message' => 'Postulación registrada correctamente.'], 201);
    }

    public function byTrabajo(Request $request, $trabajoId)
    {
        if ((int) $request->user()->rol !== 1) {
            return response()->json(['message' => 'No autorizado para ver postulantes.'], 403);
        }

        $postulaciones = Aplicacion::with('usuario.ubicacion')
            ->where('trabajo_id', $trabajoId)
            ->latest()
            ->get();

        return response()->json($postulaciones, 200);
    }

    public function updateEstado(Request $request, $id)
    {
        if ((int) $request->user()->rol !== 1) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        $validated = $request->validate([
            'estado' => 'required|in:postulado,aceptado,rechazado',
        ]);

        $aplicacion = Aplicacion::findOrFail($id);
        $aplicacion->estado = $validated['estado'];
        $aplicacion->save();

        return response()->json([
            'message' => 'Estado de postulación actualizado.',
            'estado' => $aplicacion->estado,
        ], 200);
    }
}