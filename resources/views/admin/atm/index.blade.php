<!DOCTYPE html>
<html>
<head>
    <title>Gestión ATM</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">

        <h3>🏧 Gestión de ATM</h3>

        <div>

            <!-- BOTÓN VOLVER -->
            <a href="/admin/dashboard" class="btn btn-secondary">
                ⬅ Volver al Dashboard
            </a>

            <!-- BOTÓN CREAR -->
            <a href="/admin/atm/crear" class="btn btn-primary">
                ➕ Nuevo ATM
            </a>

        </div>

    </div>

    <!-- TABLA -->
    <div class="card shadow">

        <div class="card-body">

            <table class="table table-bordered table-hover">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Efectivo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($atms as $atm)

                        <tr>
                            <td>{{ $atm->id }}</td>
                            <td>{{ $atm->codigo }}</td>
                            <td>{{ $atm->nombre }}</td>
                            <td>Bs {{ number_format($atm->efectivo_actual,2) }}</td>
                            <td>{{ $atm->estado }}</td>

                            <td>

                                <a href="/admin/atm/editar/{{ $atm->id }}" class="btn btn-warning btn-sm">
                                    Editar
                                </a>

                                <form action="/admin/atm/recargar/{{ $atm->id }}" method="POST" style="display:inline;">
                                    @csrf
                                    <input type="number" name="monto" placeholder="Monto" required style="width:100px;">
                                    <button class="btn btn-success btn-sm">Recargar</button>
                                </form>

                                <a href="/admin/atm/mantenimiento/{{ $atm->id }}" class="btn btn-dark btn-sm">
                                    Mant.
                                </a>

                                <a href="/admin/atm/estado/{{ $atm->id }}/ACTIVO" class="btn btn-primary btn-sm">
                                    Activar
                                </a>

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>