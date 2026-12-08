<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Contacto desde IBhunter</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            padding: 20px;
            margin: 0;
        }

        .container {
            max-width: 650px;
            margin: 0 auto;
            background-color: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
            padding: 30px;
        }

        .header {
            text-align: left;
            padding-bottom: 20px;
        }

        .header img {
            max-height: 60px;
        }

        .header h1 {
            font-size: 24px;
            color: rgb(15, 61, 129);
        }

        .content h2 {
            font-size: 18px;
            margin-top: 0;
            color: rgb(10, 43, 94);
        }

        .content p {
            margin: 4px 0 12px;
            font-size: 15px;
        }

        .footer {
            margin-top: 30px;
            font-size: 12px;
            text-align: center;
            color: #888;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Nuevo contacto recibido</h1>
        </div>

        <div class="content">
            <h2>Fecha de solicitud: {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</h2>
            <p><strong>Nombre:</strong> {{ $mensaje['nombape'] }}</p>
            <p><strong>Teléfono fijo:</strong> {{ $mensaje['tlfFijo'] }}</p>
            <p><strong>Celular:</strong> {{ $mensaje['telefono'] }}</p>
            <p><strong>Correo:</strong> {{ $mensaje['email'] }}</p>
            <p><strong>Empresa:</strong> {{ $mensaje['empresa'] }}</p>
            <p><strong>Rubro:</strong> {{ $mensaje['rubro'] }}</p>
            <p><strong>RUC:</strong> {{ $mensaje['ruc'] }}</p>
            <p><strong>Cargo:</strong> {{ $mensaje['cargo'] }}</p>
            <p><strong>Cantidad de puestos a buscar:</strong> {{ $mensaje['cntPuestos'] }}</p>
            <p><strong>Tipo de puesto:</strong> {{ $mensaje['tipoPuesto'] }}</p>
            <p><strong>Mensaje:</strong> {{ $mensaje['mensaje'] }}</p>
        </div>

        <div class="footer">
            <img src="{{ asset('img/IBGroup.png') }}" alt="Logo IBhunter">
            <p>Enviado desde el formulario de contacto de IBhunter</p>
            <p>Av. Circunvalación Golf Los Incas Nro 208, Torre 3 oficina 602B, Santiago de Surco</p>
            <a href="mailto:contacto@ibmaximiza.com">contacto@ibmaximiza.com</a>
        </div>
    </div>
</body>

</html>
