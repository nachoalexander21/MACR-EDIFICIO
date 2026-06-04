<!DOCTYPE html>
<html>

<head>

    <title>Transferencia</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-info text-white">

            <h3>
                Transferencia Bancaria
            </h3>

        </div>

        <div class="card-body">

            @if(session('error'))

                <div class="alert alert-danger">

                    {{ session('error') }}

                </div>

            @endif

            <form method="POST"
                  action="/cliente/transferencia">

                @csrf

                <div class="mb-3">

                    <label>
                        Cuenta Destino
                    </label>

                    <input
                        type="text"
                        name="cuenta_destino"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label>
                        Monto
                    </label>

                    <input
                        type="number"
                        step="0.01"
                        name="monto"
                        class="form-control"
                        required>

                </div>

                <div class="mb-3">

                    <label>
                        Concepto
                    </label>

                    <input
                        type="text"
                        name="concepto"
                        class="form-control">

                </div>

                <button
                    class="btn btn-info">

                    Transferir

                </button>

                <a href="/cliente/dashboard"
                   class="btn btn-secondary">

                    Volver

                </a>

            </form>

        </div>

    </div>

</div>

</body>

</html>