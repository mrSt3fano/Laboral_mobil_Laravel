<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Algo no salió como esperábamos | IBHunter</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white text-gray-600 flex items-center justify-center min-h-screen p-6">

    <div class="max-w-md w-full text-center">
        <div class="mb-8 flex justify-center">
            <img src="https://illustrations.popsy.co/gray/crashed-error.svg"
                 alt="Error de conexión"
                 class="w-64 h-64 object-contain opacity-80">
        </div>

        <h1 class="text-4xl font-bold text-gray-800 mb-4">
            ¡Ups! {{ $text ?? 'Algo ha salido mal.' }}
        </h1>

        <p class="text-lg text-gray-500 mb-8 leading-relaxed">
            Parece que el servidor está procesando demasiada información o hubo un breve corte en la conexión con la API. No te preocupes, verifica tus datos en la sección Actualizar mi perfil.
        </p>

        <div class="flex flex-col gap-3">

            <a href="/"
               class="bg-gray-800 hover:bg-gray-900 text-white font-semibold py-3 px-6 rounded-lg transition duration-300 ease-in-out">
                Regresar al inicio
            </a>
        </div>

        <footer class="mt-12 pt-8 border-t border-gray-100">
            <p class="text-xs text-gray-400 uppercase tracking-widest">
                IBHUNTER: <span class="font-mono">Version 3.0.1</span>
            </p>
        </footer>
    </div>

</body>
</html>
