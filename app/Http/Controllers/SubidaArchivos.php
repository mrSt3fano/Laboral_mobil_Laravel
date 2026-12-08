<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Google\Client;
use Illuminate\Support\Facades\Http; // Importante para la lectura de la IA
use Google\Service\Drive;
use Google\Service\Drive\DriveFile;

use App\Models\User;
use App\Models\Perfil;
use App\Models\Historial;
use App\Models\Ubicacion;
use App\Models\Contacto;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Exception;
use Illuminate\Support\Facades\Log;

class SubidaArchivos extends Controller
{
    public function subirADrive(Request $request)
    {
        //=========================================================================================
        //==================================== VALIDAR LIMITE DIARIO ==============================
        //=========================================================================================
        $valid = Auth::user();
        $intentos = User::where('id', $valid->id)->first();
        $hoy = Carbon::now()->toDateString();

        $intentos->enabled = null ? 1 : $intentos->enabled + 1;

        $actualizar = $intentos->fecha_referencia;

        if ($actualizar != $hoy) {
            $intentos->enabled = 1;
        }

        if ($intentos->enabled >= 5) {
            $intentos->enabled = ($actualizar == $hoy) ? 5 : 1;

            if ($intentos->enabled >= 5) {
                $text = ' ¡Ha superado el límite de envios de archivos por hoy!';
                return view('view-job.Error', compact('text'));
            }
        }




        //========================================================================================
        // =============================== PARTE 1: SUBIDA DE ARCHIVO A DRIVE =====================
        //=========================================================================================

        try {
            // 1. Validar que llegó el archivo
            if (!$request->hasFile('cv')) {
                $text = "No se seleccionó ningún archivo.";
                return view('view-job.Error', compact('text'));
            }

            $request->validate([
                'cv' => 'required|file|mimes:pdf|max:5120', // 'max' se define en kilobytes (5120 KB = 5MB)
            ]);

            $file = $request->file('cv');

            // 2. Configurar el Cliente de Google con OAuth 2.0
            $client = new Client();
            $client->setClientId(env('GOOGLE_CLIENT_ID'));
            $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
            $client->refreshToken(env('GOOGLE_REFRESH_TOKEN'));

            $service = new Drive($client);

            // 3. Definir Metadatos del archivo
            $fileMetadata = new DriveFile([
                'name' => time() . '_' . $file->getClientOriginalName(),
                'parents' => [env('GOOGLE_DRIVE_FOLDER_ID')]
            ]);

            // 4. Ejecutar la subida
            $content = file_get_contents($file->getRealPath());
            $archivoSubido = $service->files->create($fileMetadata, [
                'data' => $content,
                'mimeType' => $file->getMimeType(),
                'uploadType' => 'multipart',
                'fields' => 'id,name'
            ]);
        } catch (\Exception $e) {

            // Definimos el mensaje para la vista
            $text = "Hubo un problema al subir tu archivo al servidor de almacenamiento.";

            // Redirigimos a la vista de error
            return view('view-job.Error', compact('text'));
        }


        //===========================================================================================
        // ========================= PARTE 2: ANÁLISIS CON GEMINI 2.5 FLASH =========================
        //===========================================================================================
        try {


            $apiKey = env('GEMINI_API_KEY');

            // Convertimos el PDF a Base64 para enviarlo
            $base64File = base64_encode($content);

            // Generamos el prompt para Gemini
            $prompt = "TASK: Extract information from the attached CV into a strictly structured JSON.
           LANGUAGE: All string values (except names or company titles) must be in SPANISH.
           CONSTRAINT: If a data point is missing, set to null. Do not invent information.
            DATE FORMAT: Use strictly YYYY-MM-DD for all date fields.
           CONSTRAINT FOR DATE: if a date field use the format YYY-MM-DD but there is not exist in DD, set 01 in DD .


           JSON structure required:
           {
             \"identificacion_ubicacion\": {
                \"nombres_completos\": \"solo nombres de pila\",
                \"apellidos_todos\": \"paterno y/o materno\",
                \"distrito\": \"zona de residencia\",
                \"departamento_provincia\": \"región de procedencia\"
             },
             \"perfil_academico\": {
                \"carrera_profesional\": \"especialidad de estudios\",
                \"grado_academico\": \"ej. Titulado, Bachiller\",
                \"maestria_postgrados\": \"especialización adicional\",
                \"fecha_maestria_postgrado\": \"YYYY-MM-DD format or null\",
                \"lugar_obtencion\": \"universidad o instituto del postgrado\"
             },
             \"trayectoria_laboral\": {
                \"anios_experiencia_general\": \"total accumulated (integer only)\",

                \"ultimo_cargo\": {
                    \"cargo\": \"job title in SPANISH\",
                    \"sector\": \"industry sector in SPANISH\",
                    \"empresa\": \"company name\",
                    \"fecha_inicio\": \"YYYY-MM-DD\",
                    \"fecha_fin\": \"YYYY-MM or 'Actualidad'\"
                },
                \"penultimo_cargo\": {
                    \"cargo\": \"job title in SPANISH\",
                    \"sector\": \"industry sector in SPANISH\",
                    \"empresa\": \"company name\",
                    \"fecha_inicio\": \"YYYY-MM-DD\",
                    \"fecha_fin\": \"YYYY-MM-DD\"
                },
                \"antepenultimo_cargo\": {
                    \"cargo\": \"job title in SPANISH\",
                    \"sector\": \"industry sector in SPANISH\",
                    \"empresa\": \"company name\",
                    \"fecha_inicio\": \"YYYY-MM-DD\",
                    \"fecha_fin\": \"YYYY-MM-DD\"
                },
                \"esta_trabajando\": \"Output strictly 1 if currently working, 0 if not\"
             },
             \"contacto\": {
                \"correo_personal\": \"e-mail\",
                \"celular\": \"format +51 followed by number\",
                \"linkedin\": \"LinkedIn profile URL\"
             }
           }";

            // Preparamos en formato para recibir datos
            $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . $apiKey;
            $response = Http::post($url, [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                            [
                                'inline_data' => [
                                    'mime_type' => 'application/pdf',
                                    'data' => $base64File
                                ]
                            ]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'responseMimeType' => 'application/json',
                ]
            ])->throw();

            // Obtener respuesta
            $data = $response->json();

            // Verificamos si existe la llave 'candidates'
            if ($response->successful() && isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                $jsonString = $data['candidates'][0]['content']['parts'][0]['text'];
                $jsonString = str_replace(['```json', '```'], '', $jsonString);
                $datosCv = json_decode(trim($jsonString), true);





                //=============================================================================================
                //========================INICIA CARGA DE DATOS EN BASE DE DATOS===============================
                //=============================================================================================

                // Obtener al usuario que ya existe (Breeze)
                $user = Auth::user();

                // Ubicación: Actualizar si ya tiene o Crear si es null
                $ubi = Ubicacion::updateOrCreate(
                    ['id' => $user->id_ubicacion],
                    [
                        'distrito' => $datosCv['identificacion_ubicacion']['distrito'] ?? null,
                        'departamento' => $datosCv['identificacion_ubicacion']['departamento_provincia'] ?? null
                    ]
                );


                // Usuario: Actualizar los campos que eran null
                $usuario = User::updateOrCreate(
                    [
                        'id' => auth()->id()
                    ],

                    [
                        'id_ubicacion' => $ubi->id,
                        'name' => $datosCv['identificacion_ubicacion']['nombres_completos'] ?? null,
                        'apellidos' => $datosCv['identificacion_ubicacion']['apellidos_todos'] ?? null,
                        'codigo' => 'D' . $user->id,
                        'pdf' => $archivoSubido->name,
                        'enabled' => $intentos->enabled,
                        'fecha_referencia' => $hoy
                    ]
                );


                //opcional llenar para actualizar
                $perfil = Perfil::updateOrCreate(
                    ['usuario_id' => $user->id], // si encuentra el id de la sesion actual
                    [ //actualiza esto
                        'carrera' => $datosCv['perfil_academico']['carrera_profesional'] ?? null,
                        'grado' => $datosCv['perfil_academico']['grado_academico'] ?? null,
                        'posgrado' => $datosCv['perfil_academico']['maestria_postgrados'] ?? null,
                        'fechaPosgrado' => $datosCv['perfil_academico']['fecha_maestria_postgrado'],
                        'universidad' => $datosCv['perfil_academico']['lugar_obtencion'] ?? null,
                        'disponibilidad' => $datosCv['trayectoria_laboral']['esta_trabajando'] ?? null,
                        'añosExperienciaGeneral' => $datosCv['trayectoria_laboral']['anios_experiencia_general'] ?? null
                    ]
                );


                //================= ULTIMO CARGO ======================
                try {
                    $rawInicio = $datosCv['trayectoria_laboral']['ultimo_cargo']['fecha_inicio'] ?? null;
                    $rawFin = $datosCv['trayectoria_laboral']['ultimo_cargo']['fecha_fin'] ?? null;

                    // Carbon::make intenta crear el objeto. Si el formato es basura, devuelve null.
                    $fechaInicio = \Illuminate\Support\Carbon::make($rawInicio);
                    $fechaFin = \Illuminate\Support\Carbon::make($rawFin);

                    // Si la fecha de fin falló (es "Actualidad", "null" o texto), usamos hoy para el cálculo
                    $fechaFinCalculo = $fechaFin ?? now();

                    // Calculamos solo si tenemos al menos la fecha de inicio válida
                    $duracionanios = ($fechaInicio)
                        ? round($fechaInicio->diffInMonths($fechaFinCalculo) / 12, 1)
                        : 0;

                    // Limpiamos los strings para la base de datos (si no es fecha válida, va como null)
                    $fechaInicioStr = $fechaInicio ? $fechaInicio->format('Y-m-d') : null;
                    $fechaFinStr = $fechaFin ? $fechaFin->format('Y-m-d') : null;
                } catch (\Exception $e) {
                    $fechaInicioStr = null;
                    $fechaFinStr = null;
                    $duracionanios = 0;
                }

                //debe rellenarse para crear nuevo historial(no se actualiza)
                Historial::create([
                    'perfil_id' => $perfil->id,
                    'empresa' => $datosCv['trayectoria_laboral']['ultimo_cargo']['empresa'] ?? null,
                    'cargo' => $datosCv['trayectoria_laboral']['ultimo_cargo']['cargo'] ?? null,
                    'sector' => $datosCv['trayectoria_laboral']['ultimo_cargo']['sector'] ?? null,
                    'fecha_inicio' => $fechaInicioStr,
                    'fecha_fin'    => $fechaFinStr,
                    'añosExperienciaEspecifica' => $duracionanios
                ]);


                // //=================PENULTIMO CARGO======================
                try {
                    $rawInicio2 = $datosCv['trayectoria_laboral']['penultimo_cargo']['fecha_inicio'] ?? null;
                    $rawFin2 = $datosCv['trayectoria_laboral']['penultimo_cargo']['fecha_fin'] ?? null;

                    // Carbon::make intenta crear el objeto. Si el formato es basura, devuelve null.
                    $fechaInicio2 = \Illuminate\Support\Carbon::make($rawInicio2);
                    $fechaFin2 = \Illuminate\Support\Carbon::make($rawFin2);

                    // Si la fecha de fin falló (es "Actualidad", "null" o texto), usamos hoy para el cálculo
                    $fechaFinCalculo2 = $fechaFin2 ?? now();

                    // Calculamos solo si tenemos al menos la fecha de inicio válida
                    $duracionanios2 = ($fechaInicio2)
                        ? round($fechaInicio2->diffInMonths($fechaFinCalculo2) / 12, 1)
                        : 0;

                    // Limpiamos los strings para la base de datos (si no es fecha válida, va como null)
                    $fechaInicioStr2 = $fechaInicio2 ? $fechaInicio2->format('Y-m-d') : null;
                    $fechaFinStr2 = $fechaFin2 ? $fechaFin2->format('Y-m-d') : null;
                } catch (\Exception $e) {
                    $fechaInicioStr2 = null;
                    $fechaFinStr2 = null;
                    $duracionanios2 = 0;
                }

                //debe rellenarse para crear nuevo historial(no se actualiza)
                Historial::create([
                    'perfil_id' => $perfil->id,
                    'empresa' => $datosCv['trayectoria_laboral']['penultimo_cargo']['empresa'] ?? null,
                    'cargo' => $datosCv['trayectoria_laboral']['penultimo_cargo']['cargo'] ?? null,
                    'sector' => $datosCv['trayectoria_laboral']['penultimo_cargo']['sector'] ?? null,
                    'fecha_inicio' => $fechaInicioStr2,
                    'fecha_fin'    => $fechaFinStr2,
                    'añosExperienciaEspecifica' => $duracionanios2
                ]);


                // //=================ANTEPENULTIMO CARGO======================
                try {
                    $rawInicio3 = $datosCv['trayectoria_laboral']['antepenultimo_cargo']['fecha_inicio'] ?? null;
                    $rawFin3 = $datosCv['trayectoria_laboral']['antepenultimo_cargo']['fecha_fin'] ?? null;

                    // Carbon::make intenta crear el objeto. Si el formato es basura, devuelve null.
                    $fechaInicio3 = \Illuminate\Support\Carbon::make($rawInicio3);
                    $fechaFin3 = \Illuminate\Support\Carbon::make($rawFin3);

                    // Si la fecha de fin falló (es "Actualidad", "null" o texto), usamos hoy para el cálculo
                    $fechaFinCalculo3 = $fechaFin3 ?? now();

                    // Calculamos solo si tenemos al menos la fecha de inicio válida
                    $duracionanios3 = ($fechaInicio3)
                        ? round($fechaInicio3->diffInMonths($fechaFinCalculo3) / 12, 1)
                        : 0;

                    // Limpiamos los strings para la base de datos (si no es fecha válida, va como null)
                    $fechaInicioStr3 = $fechaInicio3 ? $fechaInicio3->format('Y-m-d') : null;
                    $fechaFinStr3 = $fechaFin3 ? $fechaFin3->format('Y-m-d') : null;
                } catch (\Exception $e) {
                    $fechaInicioStr3 = null;
                    $fechaFinStr3 = null;
                    $duracionanios3 = 0;
                }

                //debe rellenarse para crear nuevo historial(no se actualiza)
                Historial::create([
                    'perfil_id' => $perfil->id,
                    'empresa' => $datosCv['trayectoria_laboral']['antepenultimo_cargo']['empresa'] ?? null,
                    'cargo' => $datosCv['trayectoria_laboral']['antepenultimo_cargo']['cargo'] ?? null,
                    'sector' => $datosCv['trayectoria_laboral']['antepenultimo_cargo']['sector'] ?? null,
                    'fecha_inicio' => $fechaInicioStr3,
                    'fecha_fin'    => $fechaFinStr3,
                    'añosExperienciaEspecifica' => $duracionanios3
                ]);



                //1:1
                Contacto::updateOrCreate(
                    ['usuario_id' => $user->id],
                    [
                        'celular' => $datosCv['contacto']['celular'] ?? null,
                        'correo' => $datosCv['contacto']['correo_personal'] ?? null,
                        'linkedin' => $datosCv['contacto']['linkedin'] ?? null
                    ]
                );
                //===============================================================================================
                //=========================TERMINA CARGA DE DATOS EN BASE DE DATOS===============================
                //===============================================================================================




                $datosParaVista = [
                    'mensaje' => 'CV procesado con éxito',
                    'drive_id' => $archivoSubido->id,
                    'datos_extraidos' => $datosCv
                ];


                // ... después de guardar todo en la DB ...

                return view('view-job.GeminiResponse', compact('datosParaVista'));
            }
            throw new Exception("Estructura JSON no válida");
        } catch (Exception $e) {
            // Logueamos el error exacto para revisarlo en storage/logs/laravel.log
            Log::error("Error en procesamiento de CV: " . $e->getMessage());

            // Identificamos si es un error de límite de cuota (429)
            if (str_contains($e->getMessage(), '429') || str_contains($e->getMessage(), 'RESOURCE_EXHAUSTED')) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'El servidor de IA esta saturado. Por favor, intentalo mas tarde.'
                ], 429);
            }

            // Error genérico
            return redirect()->route('error');
        }











        // SI FALLA: Vamos a ver qué respondió Google realmente
        dd([
            'error' => 'No se recibió la estructura esperada de Gemini',
            'status_http' => $response->status(),
            'respuesta_completa' => $data
        ]);
    }
}
