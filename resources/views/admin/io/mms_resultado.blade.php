<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Resultado M/M/s</title>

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
            font-size: 26px;
            font-weight: bold;
            color: #38bdf8;
        }

        .alert {
            margin-top: 15px;
        }
    </style>
</head>

<body>

<div class="container mt-5">

    <div class="card">

        <h2>⏱️ Resultado M/M/s</h2>

        <hr>

        <p>📥 λ (clientes/hora): {{ $request->lambda }}</p>
        <p>⚙️ μ (servicio por ATM): {{ $request->mu }}</p>
        <p>🏧 s (ATM): {{ $request->s }}</p>

        <hr>

        <p class="result">📊 Utilización del sistema (ρ): {{ round($rho, 4) }}</p>

        @if($rho >= 1)
            <div class="alert alert-danger">
                🔴 Sistema saturado (colapso de colas)
            </div>
        @elseif($rho >= 0.8)
            <div class="alert alert-warning">
                🟡 Sistema cerca de saturación
            </div>
        @else
            <div class="alert alert-success">
                🟢 Sistema estable
            </div>
        @endif

        <a href="/admin/io/mms" class="btn btn-primary mt-3">
            ⬅ Volver
        </a>

    </div>

</div>

</body>
</html>