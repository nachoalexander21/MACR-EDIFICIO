<!DOCTYPE html>
<html>

<head>

    <title>Historial</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-dark text-white">

            <h3>
                HISTORIAL DE MOVIMIENTOS
            </h3>

        </div>

        <div class="card-body">

            <table class="table table-bordered">

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Tipo</th>
                        <th>Monto</th>
                        <th>Fecha</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($movimientos as $movimiento)

                    <tr>

                        <td>{{ $movimiento->id }}</td>

                        <td>
                            {{ $movimiento->tipo }}
                        </td>

                        <td>
                            Bs {{ number_format($movimiento->monto,2) }}
                        </td>

                        <td>
                            {{ $movimiento->fecha }}
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4">

                            Sin movimientos registrados

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

            <a href="/cliente/dashboard"
               class="btn btn-primary">

                Volver

            </a>

        </div>

    </div>

</div>

</body>
</html>