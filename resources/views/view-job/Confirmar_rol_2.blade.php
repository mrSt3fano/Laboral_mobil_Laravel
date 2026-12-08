<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmar Publicación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card-confirm {
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }
        .btn-confirm {
            background-color: #0d6efd;
            border: none;
            padding: 12px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-confirm:hover {
            background-color: #0b5ed7;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
        }
        .icon-box {
            width: 80px;
            height: 80px;
            background: #e7f1ff;
            color: #0d6efd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2rem;
        }
    </style>
</head>
<body>

<nav>
    @include('Navegacion')
</nav>
<div class="container vh-100 d-flex align-items-center justify-content-center">
    <div class="card card-confirm p-4 text-center" style="max-width: 450px;">
        <div class="card-body">

            <h2 class="fw-bold text-dark mb-3">¿Está seguro que desea publicar?</h2>

            <p class="text-muted mb-4 px-3">
                Su cuenta será actualizada automáticamente al Nivel 2.
            </p>

            <div class="d-grid gap-2">
                <a href="{{ route('subir') }}" class="btn btn-primary btn-confirm shadow-sm">
                    Continuar y actualizar
                </a>
                <a href="javascript:history.back()" class="btn btn-link text-decoration-none text-secondary mt-2">
                    Cancelar
                </a>
            </div>
        </div>
    </div>
</div>

</body>
@include('Footer')
</html>
