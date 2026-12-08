<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Trabajo;
use App\Models\DetallesTrabajo;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class CambiarRol extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() {}

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {

    }




    /**
     * Display the specified resource.
     */
    public function cambiorol()
{
    // Traemos TODOS los trabajos junto con su relación 'detalle'
    // La relación 'detalle' inyectará los datos de la tabla detalles_trabajos automáticamente

    $user = User::find(Auth::id());

    if ($user) {
        $user->rol = 2;
        $user->save();
    }

    return redirect('/trabajos');
}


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
