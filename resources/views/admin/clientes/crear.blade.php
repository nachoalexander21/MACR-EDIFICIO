<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Crear Cliente</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #0f172a;
        }

        .card {
            border-radius: 15px;
        }

        .header {
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
            color: white;
            padding: 20px;
            border-radius: 15px 15px 0 0;
        }

        .form-label {
            font-weight: 600;
        }
    </style>
</head>

<body>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-8">

            <div class="card shadow">

                <div class="header text-center">
                    <h3>🏦 Crear Nuevo Cliente</h3>
                    <p class="mb-0">BANCO CATE ENTERPRISE PLUS</p>
                </div>

                <div class="card-body p-4">

                    <form method="POST" action="/admin/clientes/crear">

                        @csrf

                        <div class="row">

                            <!-- CUENTA -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Cuenta</label>
                                <input type="text" name="cuenta" class="form-control" required>
                            </div>

                            <!-- NOMBRE -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nombre</label>
                                <input type="text" name="nombre" class="form-control" required>
                            </div>

                            <!-- BANCO -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Banco</label>
                                <input type="text" name="banco" class="form-control" value="Banco Cate">
                            </div>

                            <!-- SALDO -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Saldo</label>
                                <input type="number" name="saldo" class="form-control" value="0">
                            </div>

                            <!-- PIN -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">PIN</label>
                                <input type="number" name="pin" class="form-control" required>
                            </div>

                            <!-- EMAIL -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control">
                            </div>

                            <!-- PASSWORD -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>

                            <!-- ESTADO -->
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Estado</label>
                                <select name="estado" class="form-control">
                                    <option value="ACTIVO">ACTIVO</option>
                                    <option value="INACTIVO">INACTIVO</option>
                                    <option value="BAJA">BAJA</option>
                                </select>
                            </div>

                        </div>

                        <div class="d-flex justify-content-between">

                            <a href="/admin/clientes" class="btn btn-secondary">
                                ← Volver
                            </a>

                            <button type="submit" class="btn btn-success">
                                💾 Guardar Cliente
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>