<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aplicacion;
use App\Models\Trabajo;

class Postulaciones extends Controller
{
    public function index(Request $request)
    {
        $postulaciones = Aplicacion::with('trabajo')
            ->where('usuario_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json($postulaciones, 200);
    }

    public function store(Request $request)
    {
        try {
            $id = $request->input('trabajo_id');
            $trabajoId = ($id && $id !== 'null') ? (int) $id : null;
            $trabajo = $trabajoId ? Trabajo::find($trabajoId) : null;
            $valu = $trabajo ? $trabajo->titulo : '';
            $userId = $request->user()->id;

            $existe = Aplicacion::where('usuario_id', $userId)
                ->where('trabajo_id', $trabajoId)
                ->first();

            if ($existe) {
                return response()->json([
                    'message' => 'Usted ya ha postulado a esta vacante anteriormente.',
                ], 200);
            }

            Aplicacion::create([
                'usuario_id' => $userId,
                'trabajo_id' => $trabajoId,
                'estado'     => 'postulado',
                'mensaje'    => 'Postulación enviada',
            ]);

            return response()->json([
                'message' => '¡Trabajo ' . $valu . ' enviado con éxito, ¡Recuerde llenar su CV!',
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error real: ' . $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
            ], 500);
        }
    }

    public function byTrabajo(Request $request, $trabajoId)
    {
        if ((int) $request->user()->rol !== 1) {
            return response()->json([
                'message' => 'No autorizado para ver postulantes.',
            ], 403);
        }

        $postulaciones = Aplicacion::with('usuario:id,name,email')
            ->where('trabajo_id', $trabajoId)
            ->latest()
            ->get();

        return response()->json($postulaciones, 200);
    }
}