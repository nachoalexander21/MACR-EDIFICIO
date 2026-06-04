<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>M/M/s - Banco CATE</title>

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
        <h2>⏱️ Modelo M/M/s - Teoría de Colas ATM</h2>
        <p>Simulación de atención en cajeros automáticos</p>
    </div>

    <div class="card p-4 shadow">

        <form method="POST" action="/admin/io/mms/calcular">
            @csrf

            <!-- LAMBDA -->
            <div class="mb-3">
                <label>📥 λ (Clientes por hora)</label>
                <input type="number" step="any" name="lambda" class="form-control" placeholder="Ej: 12" required>
            </div>

            <!-- MU -->
            <div class="mb-3">
                <label>⚙️ μ (Atención por hora por ATM)</label>
                <input type="number" step="any" name="mu" class="form-control" placeholder="Ej: 5" required>
            </div>

            <!-- SERVIDORES -->
            <div class="mb-3">
                <label>🏧 Número de ATM (s)</label>
                <input type="number" step="any" name="s" class="form-control" placeholder="Ej: 3" required>
            </div>

            <button type="submit" class="btn btn-primary mt-3">
                📊 Calcular M/M/s
            </button>

        </form>

    </div>

</div>

</body>
</html>