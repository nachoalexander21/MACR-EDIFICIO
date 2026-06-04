<!DOCTYPE html>
<html>

<head>

    <title>Historial de Transferencias</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-info text-white">

            <h3 class="mb-0">
                Historial de Transferencias
            </h3>

        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Cuenta Origen</th>

                        <th>Cuenta Destino</th>

                        <th>Monto</th>

                        <th>Concepto</th>

                        <th>Fecha</th>

                        <th>PDF</th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($transferencias as $t)

                        <tr>

                            <td>{{ $t->id }}</td>

                            <td>{{ $t->cuenta_origen }}</td>

                            <td>{{ $t->cuenta_destino }}</td>

                            <td>Bs {{ number_format($t->monto, 2) }}</td>

                            <td>{{ $t->concepto }}</td>

                            <td>{{ $t->fecha ?? 'N/A' }}</td>

                            <td>

                                <a href="/cliente/pdf-transferencia/{{ $t->id }}"
                                   class="btn btn-danger btn-sm">

                                    PDF

                                </a>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

            <a href="/cliente/dashboard"
               class="btn btn-secondary">

                Volver

            </a>

        </div>

    </div>

</div>

</body>

</html>