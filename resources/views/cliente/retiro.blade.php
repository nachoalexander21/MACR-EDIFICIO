<!DOCTYPE html>
<html>

<head>

    <title>Retiro ATM</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-warning">

            <h3>Retirar Dinero</h3>

        </div>

        <div class="card-body">

            @if(session('error'))

                <div class="alert alert-danger">

                    {{ session('error') }}

                </div>

            @endif

            <form method="POST"
                  action="/cliente/retiro">

                @csrf

                <div class="mb-3">

                    <label>ATM</label>

                    <select
                        name="atm_id"
                        class="form-control">

                        @foreach($atms as $atm)

                            <option
                                value="{{ $atm->id }}">

                                {{ $atm->nombre }}
                                -
                                Bs {{ number_format($atm->efectivo_actual,2) }}

                            </option>

                        @endforeach

                    </select>

                </div>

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
                    class="btn btn-warning">

                    Retirar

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