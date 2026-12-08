<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Perfil;
use App\Models\Historial;
use App\Models\Ubicacion;
use App\Models\Contacto;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class Formulario extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $user = Auth::user();

        // Buscamos la ubicación guardada del usuario
        $ubi = Ubicacion::find($user->id_ubicacion);
        $perfil = Perfil::where('usuario_id', $user->id)->first();
        $contacto = Contacto::where('usuario_id', $user->id)->first();

        // Retornamos la vista con los datos de la BD
        return view('view-job.ActualizarPerfil', compact('ubi','user','perfil','contacto'));
    }




    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        // Obtener al usuario que ya existe (Breeze)
        $user = Auth::user();

        // Ubicación: Actualizar si ya tiene o Crear si es null
        $ubi = Ubicacion::updateOrCreate(
            ['id' => $user->id_ubicacion],
            [
                'distrito' => $request->input('distrito'),
                'departamento' => $request->input('departamento')
            ]
        );

        // Usuario: Actualizar los campos que eran null
        $usuario = User::updateOrCreate(
            [
                'id' => auth()->id()
            ],

            [
                'id_ubicacion' => $ubi->id,
                'apellidos' => $request->input('apellidos'),
                'codigo' => 'D' . $user->id,
                'pdf' => '/ruta-del-pdf-en-cpanel'
            ]
        );


        //1:1
        Contacto::updateOrCreate(
            ['usuario_id' => $user->id],
            [
                'celular' => $request->input('celular'),
                'linkedin' => $request->input('linkedin')
            ]
        );



        return redirect()->route('usuarioName');
    }


    public function store2(Request $request)
    {

        $user = Auth::user();

        //opcional llenar para actualizar
        $perfil = Perfil::updateOrCreate(
            ['usuario_id' => $user->id], // si encuentra el id de la sesion actual
            [ //actualiza esto
                'carrera' => $request->input('carrera_profesional'),
                'grado' => $request->input('grado_academico'),
                'posgrado' => $request->input('maestria_postgrado'),
                'fechaPosgrado' => $request->input('fecha_maestria'),
                'universidad' => $request->input('lugar_obtenido'),
                'disponibilidad' => $request->input('trabajando'),
                'añosExperienciaGeneral' => $request->input('años_experiencia_general')
            ]
        );


        $fechaInicio = Carbon::parse($request->input('fecha_inicio') . '-01');
        $fechaFin = Carbon::parse($request->input('fecha_fin') . '-01');
        $duracionMeses = $fechaInicio->diffInMonths($fechaFin);
        $duracionanios = $duracionMeses / 12;
        //debe rellenarse para crear nuevo historial(no se actualiza)
        Historial::create([
            'perfil_id' => $perfil->id,
            'empresa' => $request->input('empresa'),
            'cargo' => $request->input('cargo'),
            'sector' => $request->input('sector'),
            'fecha_inicio' => $request->input('fecha_inicio'),
            'fecha_fin' => $request->input('fecha_fin'),
            'añosExperienciaEspecifica' => $duracionanios
        ]);


        return redirect()->route('usuarioName');
    }




    /**
     * Display the specified resource.
     */
    public function show() {}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit() {}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy() {}
}
