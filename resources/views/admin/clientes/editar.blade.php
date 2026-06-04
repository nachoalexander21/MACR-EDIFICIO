<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Editar Cliente</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h3>✏️ Editar Cliente</h3>
        </div>

        <div class="card-body">

            <!-- RUTA CORRECTA CLIENTE -->
            <form method="POST" action="/admin/clientes/editar/{{ $cliente->cuenta }}">

                @csrf

                <!-- CUENTA (solo lectura) -->
                <div class="mb-3">
                    <label>Cuenta</label>
                    <input type="text"
                           class="form-control"
                           value="{{ $cliente->cuenta }}"
                           readonly>
                </div>

                <!-- NOMBRE -->
                <div class="mb-3">
                    <label>Nombre</label>
                    <input type="text"
                           name="nombre"
                           class="form-control"
                           value="{{ $cliente->nombre }}"
                           required>
                </div>

                <!-- BANCO -->
                <div class="mb-3">
                    <label>Banco</label>
                    <input type="text"
                           name="banco"
                           class="form-control"
                           value="{{ $cliente->banco }}"
                           required>
                </div>

                <!-- SALDO -->
                <div class="mb-3">
                    <label>Saldo</label>
                    <input type="number"
                           name="saldo"
                           class="form-control"
                           value="{{ $cliente->saldo }}"
                           step="0.01"
                           required>
                </div>

                <!-- EMAIL -->
                <div class="mb-3">
                    <label>Email</label>
                    <input type="email"
                           name="email"
                           class="form-control"
                           value="{{ $cliente->email }}">
                </div>

                <!-- ESTADO -->
                <div class="mb-3">
                    <label>Estado</label>
                    <select name="estado" class="form-control">

                        <option value="ACTIVO"
                            {{ $cliente->estado == 'ACTIVO' ? 'selected' : '' }}>
                            ACTIVO
                        </option>

                        <option value="INACTIVO"
                            {{ $cliente->estado == 'INACTIVO' ? 'selected' : '' }}>
                            INACTIVO
                        </option>

                        <option value="BAJA"
                            {{ $cliente->estado == 'BAJA' ? 'selected' : '' }}>
                            BAJA
                        </option>

                    </select>
                </div>

                <button class="btn btn-success">
                    Guardar Cambios
                </button>

                <a href="/admin/clientes" class="btn btn-secondary">
                    Cancelar
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>