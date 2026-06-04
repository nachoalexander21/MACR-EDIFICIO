<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>EOQ - Banco CATE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #0f172a;
            color: white;
        }

        .card {
            background: #111827;
            border: none;
            border-radius: 12px;
        }

        .form-control {
            background: #1f2937;
            border: 1px solid #374151;
            color: white;
        }

        .form-control:focus {
            background: #1f2937;
            color: white;
            border-color: #3b82f6;
            box-shadow: none;
        }

        label {
            margin-bottom: 6px;
            font-weight: 500;
        }

        .btn-primary {
            width: 100%;
            padding: 10px;
            font-weight: bold;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<div class="container mt-5">

    <div class="header">
        <h2>📦 Modelo EOQ - Optimización de Inventario ATM</h2>
        <p>Ingrese los parámetros para calcular el lote óptimo de reposición</p>
    </div>

    <div class="card p-4 shadow">

        <form method="POST" action="/admin/io/eoq/calcular">
            @csrf

            <!-- DEMANDA -->
            <div class="mb-3">
                <label>📊 Demanda anual (D)</label>
                <input type="number" step="any" name="demanda" class="form-control" placeholder="Ej: 60000" required>
            </div>

            <!-- COSTO ORDEN -->
            <div class="mb-3">
                <label>💰 Costo por orden (S)</label>
                <input type="number" step="any" name="costo_orden" class="form-control" placeholder="Ej: 250" required>
            </div>

            <!-- COSTO MANTENIMIENTO -->
            <div class="mb-3">
                <label>📦 Costo de mantenimiento (H)</label>
                <input type="number" step="any" name="costo_mantenimiento" class="form-control" placeholder="Ej: 0.03" required>
            </div>

            <button type="submit" class="btn btn-primary mt-3">
                📊 Calcular EOQ
            </button>

        </form>

    </div>

</div>

</body>
</html>