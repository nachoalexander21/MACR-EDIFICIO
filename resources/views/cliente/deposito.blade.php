<!DOCTYPE html>
<html>

<head>

    <title>Depósito</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">

            <h3>Realizar Depósito</h3>

        </div>

        <div class="card-body">

            <form method="POST"
                  action="/cliente/deposito">

                @csrf

                <div class="mb-3">

                    <label>Monto</label>

                    <input
                        type="number"
                        step="0.01"
                        name="monto"
                        class="form-control"
                        required>

                </div>

                <button
                    type="submit"
                    class="btn btn-success">

                    Depositar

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