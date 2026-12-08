<?php

namespace App\Http\Controllers;

use App\Models\Trabajo;

class JSON extends Controller
{
    public function show()
    {
        $trabajos = Trabajo::with('detalles')->get();

        return response()->json($trabajos, 200);
    }
}