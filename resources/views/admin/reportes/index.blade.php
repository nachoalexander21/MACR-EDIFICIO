<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reportes - Banco CATE</title>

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

        table {
            color: white;
        }

        .badge-deposito {
            background: #16a34a;
        }

        .badge-retiro {
            background: #dc2626;
        }

        .badge-transferencia {
            background: #2563eb;
        }
    </style>
</head>

<body>

<div class="container mt-5">

    <h2>📄 Reporte de Movimientos del Sistema</h2>
    <p>Historial completo de operaciones bancarias</p>

    <div class="card p-3">

        <table class="table table-dark table-hover">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cuenta</th>
                    <th>Tipo</th>
                    <th>Monto</th>
                    <th>Fecha</th>
                </tr>
            </thead>

            <tbody>

                @foreach($movimientos as $m)

                    <tr>
                        <td>{{ $m->id }}</td>
                        <td>{{ $m->cuenta }}</td>

                        <td>
                            @if($m->tipo == 'DEPOSITO')
                                <span class="badge badge-deposito">Depósito</span>
                            @elseif($m->tipo == 'RETIRO')
                                <span class="badge badge-retiro">Retiro</span>
                            @else
                                <span class="badge badge-transferencia">Transferencia</span>
                            @endif
                        </td>

                        <td>Bs {{ number_format($m->monto, 2) }}</td>
                        <td>{{ $m->fecha }}</td>
                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

</body>
</html>