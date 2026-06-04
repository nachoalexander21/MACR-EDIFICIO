<!DOCTYPE html>
<html>
<head>
    <title>Editar ATM</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-warning">
            <h4>✏️ Editar ATM</h4>
        </div>

        <div class="card-body">

            <form method="POST" action="/admin/atm/editar/{{ $atm->id }}">

                @csrf

                <div class="mb-3">
                    <label>Código</label>
                    <input type="text" name="codigo" class="form-control"
                           value="{{ $atm->codigo }}" required>
                </div>

                <div class="mb-3">
                    <label>Nombre</label>
                    <input type="text" name="nombre" class="form-control"
                           value="{{ $atm->nombre }}" required>
                </div>

                <div class="mb-3">
                    <label>Efectivo actual</label>
                    <input type="number" name="efectivo_actual" class="form-control"
                           value="{{ $atm->efectivo_actual }}" required>
                </div>

                <button class="btn btn-primary w-100">
                    Actualizar ATM
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>