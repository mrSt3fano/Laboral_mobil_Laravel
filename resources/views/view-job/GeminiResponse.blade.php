<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Continuar Registro - IBHunter</title>
    <style>
        body {
            font-family: sans-serif;
            background: #f4f4f9;
            padding: 20px;
            color: #333;
        }

        .form-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
            color: #1e3a8a;
            margin-top: 20px;
        }

        h1 {
            border-bottom: 2px solid #eee;
            padding-bottom: 10px;
            color: #1e3a8a;
            margin-top: 20px;
        }

        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 10px;
        }

        .field {
            display: flex;
            flex-direction: column;
        }

        label {
            font-weight: bold;
            font-size: 0.9em;
            margin-bottom: 5px;
        }

        input {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            background: #fff;
        }

        .full {
            grid-column: 1 / -1;
        }

        .btn-continue {
            display: block;
            width: 100%;
            padding: 15px;
            margin-top: 30px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-continue:hover {
            background: #1d4ed8;
        }
    </style>
</head>

<body>

    <div class="form-container">
        <div class="view-container">
            <h1>DATOS EXTRAÍDOS</h1>

            <h2>Identificación y Ubicación</h2>
            <div class="grid">
                <div class="field">
                    <label>Nombres</label>
                    <input type="text" value="{{ $datosParaVista['datos_extraidos']['identificacion_ubicacion']['nombres_completos'] ?? '' }}" readonly>
                </div>
                <div class="field">
                    <label>Apellidos</label>
                    <input type="text" value="{{ $datosParaVista['datos_extraidos']['identificacion_ubicacion']['apellidos_todos'] ?? '' }}" readonly>
                </div>
                <div class="field">
                    <label>Distrito</label>
                    <input type="text" value="{{ $datosParaVista['datos_extraidos']['identificacion_ubicacion']['distrito'] ?? '' }}" readonly>
                </div>
                <div class="field">
                    <label>Departamento</label>
                    <input type="text" value="{{ $datosParaVista['datos_extraidos']['identificacion_ubicacion']['departamento_provincia'] ?? '' }}" readonly>
                </div>
            </div>

            <h2>Perfil Académico</h2>
            <div class="grid">
                <div class="field">
                    <label>Carrera</label>
                    <input type="text" value="{{ $datosParaVista['datos_extraidos']['perfil_academico']['carrera_profesional'] ?? '' }}" readonly>
                </div>
                <div class="field">
                    <label>Grado</label>
                    <input type="text" value="{{ $datosParaVista['datos_extraidos']['perfil_academico']['grado_academico'] ?? '' }}" readonly>
                </div>
            </div>

            <h2>Trayectoria Laboral</h2>
            <div class="grid">
                <div class="field">
                    <label>Años Exp. General</label>
                    <input type="text" value="{{ $datosParaVista['datos_extraidos']['trayectoria_laboral']['anios_experiencia_general'] ?? '' }}" readonly>
                </div>
                <div class="field">
                    <label>¿Trabajando actualmente?</label>
                    <input type="text" value="{{ ($datosParaVista['datos_extraidos']['trayectoria_laboral']['esta_trabajando'] ?? '') == 1 ? 'Sí' : 'No' }}" readonly>
                </div>

                <div class="field full">
                    <label>Último Cargo / Empresa</label>
                    <input type="text" value="{{ ($datosParaVista['datos_extraidos']['trayectoria_laboral']['ultimo_cargo']['cargo'] ?? '') }} en {{ ($datosParaVista['datos_extraidos']['trayectoria_laboral']['ultimo_cargo']['empresa'] ?? '') }}" readonly>
                </div>
            </div>

            <h2>Contacto</h2>
            <div class="grid">
                <div class="field">
                    <label>Email</label>
                    <input type="text" value="{{ $datosParaVista['datos_extraidos']['contacto']['correo_personal'] ?? '' }}" readonly>
                </div>
                <div class="field">
                    <label>Celular</label>
                    <input type="text" value="{{ $datosParaVista['datos_extraidos']['contacto']['celular'] ?? '' }}" readonly>
                </div>
                <div class="field full">
                    <label>LinkedIn</label>
                    <input type="text" value="{{ $datosParaVista['datos_extraidos']['contacto']['linkedin'] ?? '' }}" readonly>
                </div>
            </div>

            <div style="margin-top: 30px;">
                <a href="{{ route('usuarioName') }}" class="btn-continue" style="display: block; text-align: center; text-decoration: none;">
                    Continuar
                </a>
            </div>
        </div>
    </div>

</body>

</html>
