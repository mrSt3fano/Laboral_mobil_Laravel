<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trabajo;
use App\Models\DetallesTrabajo;

class Publicar extends Controller
{
    public function store(Request $request)
    {
        $user = $request->user();

        $trabajo = Trabajo::create([
            'usuario_id'   => $user->id,
            'titulo'       => $request->input('titulo'),
            'empresa'      => $request->input('empresa'),
            'descripcion'  => $request->input('descripcion'),
            'requisitos'   => $request->input('requisitos'),
            'ubicacion'    => $request->input('ubicacion'),
            'departamento' => $request->input('departamento') ?: null,
            'salario'      => $request->input('salario'),
            'area'         => $request->input('area'),
            'web'          => $request->input('web') ?: null,
            'numContacto'  => $request->input('numContacto'),
            'estado'       => 'activo',
        ]);

        $detalles_trabajo = DetallesTrabajo::create([
            'trabajo_id'       => $trabajo->id,
            'modalidad'        => $request->input('modalidad'),
            'jornada'          => $request->input('jornada'),
            'fechaPublicacion' => $request->input('fechaPublicacion'),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Trabajo publicado con éxito',
                'trabajo' => $trabajo->load('detalles'),
            ], 201);
        }

        return redirect()->route('usuarioName');
    }
}