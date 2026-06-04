<!DOCTYPE html>
<html>

<head>
    <title>Historial Completo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-dark text-white">

            <h3>Historial Completo de Movimientos</h3>

        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Tipo</th>
                        <th>Monto</th>
                        <th>Fecha</th>
                    </tr>

                </thead>

                <tbody>

                    @foreach($historial as $h)

                        <tr>
                            <td>{{ $h->id }}</td>
                            <td>{{ $h->tipo }}</td>
                            <td>Bs {{ number_format($h->monto, 2) }}</td>
                            <td>{{ $h->fecha }}</td>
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