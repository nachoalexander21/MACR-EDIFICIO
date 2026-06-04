<!DOCTYPE html>
<html>

<head>

    <title>Consultar Saldo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-success text-white">

            <h3>
                CONSULTA DE SALDO
            </h3>

        </div>

        <div class="card-body">

            <h4>
                Cliente:
                {{ $cliente->nombre }}
            </h4>

            <hr>

            <h1 class="text-success">

                Bs
                {{ number_format($cliente->saldo,2) }}

            </h1>

            <hr>

            <a href="/cliente/dashboard"
               class="btn btn-primary">

                Volver

            </a>

        </div>

    </div>

</div>

</body>
</html>