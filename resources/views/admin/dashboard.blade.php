<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Banco CATE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #0f172a;
            color: white;
        }

        .sidebar {
            height: 100vh;
            background: #111827;
            padding: 20px;
        }

        .sidebar a {
            display: block;
            color: white;
            padding: 12px;
            margin-bottom: 10px;
            text-decoration: none;
            border-radius: 8px;
            background: #1f2937;
        }

        .sidebar a:hover {
            background: #2563eb;
        }

        .content {
            padding: 20px;
        }

        .card {
            border: none;
        }

        .kpi {
            border-radius: 12px;
            padding: 20px;
        }

        /* 🔥 NUEVO: selector idioma */
        .lang-dropdown {
            position: absolute;
            top: 15px;
            right: 20px;
        }
    </style>
</head>

<body>

<div class="container-fluid">

    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-md-2 sidebar">

            <h4>🏦 BANCO CATE</h4>
            <hr>

            <a href="/admin/dashboard">📊 Dashboard</a>
            <a href="/admin/clientes">👤 Clientes</a>
            <a href="/admin/atm">🏧 ATM</a>
            <a href="/admin/atm/mapa">🗺️ Mapa ATM</a>

            <a href="#">💸 Transferencias</a>
            <a href="/admin/reportes">📄 Reportes</a>
            <a href="#">🔔 Notificaciones</a>

            <a href="/admin/io">📊 Investigación Operativa</a>
            <a href="/admin/io/eoq">📦 EOQ</a>
            <a href="/admin/io/mms">⏱️ M/M/s</a>

            <hr>

            <a href="/admin/logout" style="color:#f87171;">🚪 Salir</a>

        </div>

        <!-- CONTENT -->
        <div class="col-md-10 content position-relative">

            <!-- 🔥 NUEVO: selector de idioma -->
            <div class="dropdown lang-dropdown">
                <button class="btn btn-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    🌐 Idioma
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="?lang=es">🇪🇸 Español</a></li>
                    <li><a class="dropdown-item" href="?lang=en">🇺🇸 English</a></li>
                </ul>
            </div>

            <h2>📊 Dashboard Ejecutivo</h2>
            <p>Bienvenido, {{ session('admin_nombre') }}</p>

            <hr>

            <!-- KPIs -->
            <div class="row">

                <div class="col-md-3">
                    <div class="card bg-primary text-white kpi">
                        <h6>Clientes</h6>
                        <h2>{{ $clientes }}</h2>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card bg-success text-white kpi">
                        <h6>ATM Activos</h6>
                        <h2>{{ $atmActivos }}</h2>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card bg-warning text-dark kpi">
                        <h6>ATM Sin Efectivo</h6>
                        <h2>{{ $atmSinEfectivo }}</h2>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card bg-info text-white kpi">
                        <h6>Dinero Total Banco</h6>
                        <h2>Bs {{ number_format($dineroBanco, 2) }}</h2>
                    </div>
                </div>

            </div>

            <br>

            <!-- MOVIMIENTOS -->
            <h4>📌 Últimos Movimientos</h4>

            <div class="card bg-dark text-white p-3">

                <table class="table table-dark table-hover">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cuenta</th>
                            <th>Tipo</th>
                            <th>Monto</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($movimientos as $m)
                            <tr>
                                <td>{{ $m->id }}</td>
                                <td>{{ $m->cuenta }}</td>
                                <td>{{ $m->tipo }}</td>
                                <td>Bs {{ number_format($m->monto,2) }}</td>
                                <td>{{ $m->fecha }}</td>
                            </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<!-- Bootstrap JS (IMPORTANTE para dropdown) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>