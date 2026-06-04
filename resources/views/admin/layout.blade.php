<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Admin - Banco CATE</title>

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
            padding: 10px;
            margin-bottom: 10px;
            text-decoration: none;
            border-radius: 8px;
        }

        .sidebar a:hover {
            background: #2563eb;
        }

        .content {
            padding: 20px;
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
            <a href="#">👤 Clientes</a>
            <a href="#">🏧 ATM</a>
            <a href="#">💸 Transferencias</a>
            <a href="#">📄 Reportes</a>
            <a href="#">🔔 Notificaciones</a>

            <hr>

            <a href="/admin/logout" class="text-danger">🚪 Salir</a>

        </div>

        <!-- CONTENIDO -->
        <div class="col-md-10 content">

            @yield('content')

        </div>

    </div>

</div>

</body>
</html>