<!DOCTYPE html>
<html>
<head>
    <title>Crear ATM</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">➕ Registrar ATM</h4>

            <a href="/admin/atm" class="btn btn-light btn-sm">
                ⬅ Volver
            </a>
        </div>

        <div class="card-body">

            <form method="POST" action="/admin/atm/crear">

                @csrf

                <!-- Código -->
                <div class="mb-3">
                    <label class="form-label">Código</label>
                    <input type="text" name="codigo" class="form-control" required>
                </div>

                <!-- Nombre -->
                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre" class="form-control" required>
                </div>

                <!-- Efectivo -->
                <div class="mb-3">
                    <label class="form-label">Efectivo inicial (Bs)</label>
                    <input type="number" name="efectivo_actual" class="form-control" required>
                </div>

                <!-- LATITUD -->
                <div class="mb-3">
                    <label class="form-label">Latitud</label>
                    <input type="text" name="latitud" class="form-control" required>
                </div>

                <!-- LONGITUD -->
                <div class="mb-3">
                    <label class="form-label">Longitud</label>
                    <input type="text" name="longitud" class="form-control" required>
                </div>

                <!-- BOTÓN -->
                <button class="btn btn-success w-100">
                    Guardar ATM
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>