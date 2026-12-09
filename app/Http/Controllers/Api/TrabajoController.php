<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DetallesTrabajo;
use App\Models\Trabajo;
use Illuminate\Http\Request;

class TrabajoController extends Controller
{
    public function index(Request $request)
    {
        $query = Trabajo::with('detalles')->latest();

        // Rol 3 solo ve ofertas activas; Rol 1 y 2 ven todas para poder reactivar
        if ((int) $request->user()->rol === 3) {
            $query->where('estado', 'activo');
        }

        return response()->json($query->get(), 200);
    }

    public function store(Request $request)
    {
        if (!in_array((int) $request->user()->rol, [1, 2])) {
            return response()->json(['message' => 'No autorizado para publicar.'], 403);
        }

        $validated = $request->validate([
            'titulo' => 'required|string|min:3|max:50',
            'empresa' => 'required|string|max:255',
            'descripcion' => 'required|string|min:10',
            'requisitos' => 'required|string|min:5',
            'ubicacion' => 'required|string|max:80',
            'departamento' => 'nullable|string',
            'salario' => 'nullable|numeric|min:0',
            'area' => 'required|in:ventas,callcenter,atencion,almacen,produccion,administracion',
            'web' => 'nullable|string|max:80',
            'numContacto' => 'required|digits:9',
            'modalidad' => 'required|in:presencial,remoto,hibrido',
            'jornada' => 'required|in:tiempo_completo,medio_tiempo',
            'fechaPublicacion' => 'nullable|date',
        ]);

        $trabajo = Trabajo::create([
            'usuario_id' => $request->user()->id,
            'titulo' => $validated['titulo'],
            'empresa' => $validated['empresa'],
            'descripcion' => $validated['descripcion'],
            'requisitos' => $validated['requisitos'],
            'ubicacion' => $validated['ubicacion'],
            'departamento' => $validated['departamento'] ?? null,
            'salario' => $validated['salario'] ?? null,
            'area' => $validated['area'],
            'web' => $validated['web'] ?? null,
            'numContacto' => $validated['numContacto'],
            'estado' => 'activo',
        ]);

        DetallesTrabajo::create([
            'trabajo_id' => $trabajo->id,
            'modalidad' => $validated['modalidad'],
            'jornada' => $validated['jornada'],
            'fechaPublicacion' => $validated['fechaPublicacion'] ?? now(),
        ]);

        return response()->json($trabajo->load('detalles'), 201);
    }

    public function update(Request $request, $id)
    {
        if (!in_array((int) $request->user()->rol, [1, 2])) {
            return response()->json(['message' => 'No autorizado para editar.'], 403);
        }

        $trabajo = Trabajo::with('detalles')->findOrFail($id);

        $validated = $request->validate([
            'titulo' => 'required|string|min:3|max:50',
            'empresa' => 'required|string|max:255',
            'descripcion' => 'required|string|min:10',
            'requisitos' => 'required|string|min:5',
            'ubicacion' => 'required|string|max:80',
            'departamento' => 'nullable|string',
            'salario' => 'nullable|numeric|min:0',
            'area' => 'required|in:ventas,callcenter,atencion,almacen,produccion,administracion',
            'web' => 'nullable|string|max:80',
            'numContacto' => 'required|digits:9',
            'modalidad' => 'required|in:presencial,remoto,hibrido',
            'jornada' => 'required|in:tiempo_completo,medio_tiempo',
        ]);

        $trabajo->update([
            'titulo' => $validated['titulo'],
            'empresa' => $validated['empresa'],
            'descripcion' => $validated['descripcion'],
            'requisitos' => $validated['requisitos'],
            'ubicacion' => $validated['ubicacion'],
            'departamento' => $validated['departamento'] ?? null,
            'salario' => $validated['salario'] ?? null,
            'area' => $validated['area'],
            'web' => $validated['web'] ?? null,
            'numContacto' => $validated['numContacto'],
        ]);

        DetallesTrabajo::updateOrCreate(
            ['trabajo_id' => $trabajo->id],
            [
                'modalidad' => $validated['modalidad'],
                'jornada' => $validated['jornada'],
            ]
        );

        return response()->json($trabajo->fresh('detalles'), 200);
    }

    public function toggleEstado(Request $request, $id)
    {
        if (!in_array((int) $request->user()->rol, [1, 2])) {
            return response()->json(['message' => 'No autorizado.'], 403);
        }

        $trabajo = Trabajo::findOrFail($id);
        $trabajo->estado = $trabajo->estado === 'activo' ? 'inactivo' : 'activo';
        $trabajo->save();

        return response()->json([
            'message' => 'Estado actualizado',
            'estado' => $trabajo->estado,
        ], 200);
    }

    public function destroy(Request $request, $id)
    {
        if (!in_array((int) $request->user()->rol, [1, 2])) {
            return response()->json(['message' => 'No autorizado para eliminar.'], 403);
        }

        $trabajo = Trabajo::findOrFail($id);
        $trabajo->delete();

        return response()->json(['message' => 'Oferta eliminada'], 200);
    }
}