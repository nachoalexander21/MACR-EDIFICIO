<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Gestión de Clientes - Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #0f172a;
            color: white;
        }

        .card {
            background: #111827;
            color: white;
            border: none;
        }

        table {
            color: white;
        }

        a {
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>👤 Gestión de Clientes</h2>

        <a href="/admin/dashboard" class="btn btn-secondary">
            ← Volver al Dashboard
        </a>

    </div>

    <a href="/admin/clientes/crear" class="btn btn-success mb-3">
        ➕ Crear Cliente
    </a>

    <div class="card p-3">

        <table class="table table-dark table-hover">

            <thead>
                <tr>
                    <th>Cuenta</th>
                    <th>Nombre</th>
                    <th>Banco</th>
                    <th>Saldo</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                @foreach($clientes as $c)

                <tr>
                    <td>{{ $c->cuenta }}</td>
                    <td>{{ $c->nombre }}</td>
                    <td>{{ $c->banco }}</td>
                    <td>Bs {{ number_format($c->saldo,2) }}</td>
                    <td>{{ $c->estado }}</td>

                    <td>

                        <a href="/admin/clientes/editar/{{ $c->cuenta }}"
                           class="btn btn-primary btn-sm">
                            Editar
                        </a>

                        <a href="/admin/clientes/bloquear/{{ $c->cuenta }}"
                           class="btn btn-warning btn-sm">
                            Bloquear
                        </a>

                        <a href="/admin/clientes/desbloquear/{{ $c->cuenta }}"
                           class="btn btn-success btn-sm">
                            Desbloquear
                        </a>

                        <a href="/admin/clientes/baja/{{ $c->cuenta }}"
                           class="btn btn-danger btn-sm">
                            Baja
                        </a>

                    </td>
                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

</body>

</html>