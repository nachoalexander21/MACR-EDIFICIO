<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Resultado EOQ</title>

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
            padding: 20px;
        }

        .result {
            font-size: 30px;
            font-weight: bold;
            color: #22c55e;
        }

        .info {
            color: #cbd5e1;
        }
    </style>
</head>

<body>

<div class="container mt-5">

    <div class="card">

        <h2>📦 Resultado EOQ</h2>

        <hr>

        <p class="info">📊 Demanda anual: {{ $request->demanda }}</p>
        <p class="info">💰 Costo por orden: {{ $request->costo_orden }}</p>
        <p class="info">📉 Costo mantenimiento: {{ $request->costo_mantenimiento }}</p>

        <hr>

        <p class="result">📦 EOQ: {{ round($eoq, 2) }}</p>

        <hr>

        @if($eoq < 1000)
            <div class="alert alert-warning">
                🟡 Nivel bajo de inventario óptimo
            </div>
        @elseif($eoq < 10000)
            <div class="alert alert-info">
                🔵 Nivel medio de reposición
            </div>
        @else
            <div class="alert alert-success">
                🟢 Alta eficiencia en compras
            </div>
        @endif

        <a href="/admin/io/eoq" class="btn btn-primary mt-3">
            ⬅ Volver
        </a>

    </div>

</div>

</body>
</html>