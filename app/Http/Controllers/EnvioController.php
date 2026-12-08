<?php

namespace App\Http\Controllers;

use App\Mail\MessageRecive;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EnvioController extends Controller
{
    public function store(Request $request)
    {


        $mensaje = request()->validate([
            'nombape' => 'required',
            'tlfFijo' => 'required',
            'telefono' => 'required',
            'email' => 'required|email',
            'empresa' => 'required',
            'rubro' => 'required',
            'ruc' => 'required',
            'cargo' => 'required',
            'cntPuestos' => 'required',
            'tipoPuesto' => 'required',
            'mensaje' => 'required'
        ]);

        //logs
        \Log::info('Datos validados correctamente, enviando correo...');

        // Envío del correo electrónico
        try {
            Mail::to('alvaro2615ta@gmail.com')->send(new MessageRecive($mensaje));
            \Log::info('Correo enviado exitosamente.');
        } catch (\Exception $e) {
            \Log::error('Error enviando correo: ' . $e->getMessage());
        }
        // Procesar el formulario

        // Configurar el mensaje de sesión
        $request->session()->put('alert', 'Formulario procesado exitosamente');

        // Redireccionar a la vista o a donde sea necesario
        return redirect('/'); // Asegúrate de que 'prueba' sea el nombre correcto de tu vista
    }


}
