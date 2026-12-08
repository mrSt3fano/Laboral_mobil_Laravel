<?php

use App\Http\Controllers\CambiarRol;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EnvioController;
use App\Http\Controllers\Postulaciones;
use App\Http\Controllers\Publicar;
use App\Http\Controllers\Formulario;
use App\Http\Controllers\JSON;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;
use App\Http\Middleware\SuperAdmin;
use App\Http\Middleware\Admin;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\PostulacionesController;
use App\Http\Controllers\PublicadorController;
use App\Http\Controllers\SubidaArchivos;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('index');
})->name('index');




//==============RUTAS PROTEGIDAS==================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    //Guardar postulacion de usuario
    Route::post('/postulaciones', [Postulaciones::class, 'store']);
    Route::get('/postulaciones', function () {
        return redirect('/');
    });

    //Actualizar datos de formulario
    Route::put('/reenvia', [Formulario::class, 'store']);
    Route::get('/reenvia', function () {
        return redirect('/');
    });

    //Rellenar datos de formulario
    Route::put('/reenvia2', [Formulario::class, 'store2']);
    Route::get('/reenvia2', function () {
        return redirect('/');
    });

    //Rellenar datos de trabajos y detalles_trabajos
    Route::post('/publicar', [Publicar::class, 'store']);
    Route::get('/publicar', function () {
        return redirect('/');
    });

    //Subir nivel a administrador
    Route::get('/cambiar', [CambiarRol::class, 'cambiorol'])->name('subir');

    //Actualizar datos personales
    Route::get('/actualizarDatos', [Formulario::class, 'index'])->name('actualizarDatos');

    //Subir Archivo
    Route::get('/subir', function () {
        return view('view-job.SubirArchivo');
    })->name('SubirArchivo');


    //ruta para usuario
    Route::get('/pregunta', function () {
        return view('view-job.Confirmar_rol_2');
    })->name('pregunta');



    //ruta para gerente
    Route::view('gerencia', 'view-job.gerencia.gerente')
        ->middleware([\App\Http\Middleware\SuperAdmin::class]) // Nota la S y A mayúsculas
        ->name('gerenciaName');
    //ruta para administrador
    Route::view('publicador', 'view-job.publicador.publicar')
        ->middleware([\App\Http\Middleware\Admin::class]) // Nota la A mayúscula
        ->name('administradorName');

    Route::get('/error', function () {
        return view('view-job.Error');
    })->name('error');
});

//Obtener JSON con trabajos de la bd
Route::get('/axvbsdhe', [JSON::class, 'show']);




//ruta para usuario
Route::get('/trabajos', function () {
    return view('view-job.jobs');
})->name('usuarioName');




Route::post('/', [EnvioController::class, 'store'])->name('contact');


Route::post('/procesar-cv', [SubidaArchivos::class, 'subirADrive'])->name('cv.enviar');
Route::get('/procesar-cv', function () {
        return redirect('/');
    });


Route::get('/exportar-registro', [PerfilController::class, 'exportarExcel'])
    ->name('exportar.registro')
    ->middleware([\App\Http\Middleware\SuperAdmin::class]);

Route::get('/exportar-aplicacion', [PostulacionesController::class, 'exportarExcel'])
    ->name('exportar.aplicacion')
    ->middleware([\App\Http\Middleware\SuperAdmin::class]);

Route::get('/exportar-publicador', [PublicadorController::class, 'exportarExcel'])
    ->name('exportar.publicador')
    ->middleware([\App\Http\Middleware\SuperAdmin::class]);



require __DIR__ . '/auth.php';
