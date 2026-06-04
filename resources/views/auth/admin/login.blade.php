<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Admin Banco</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #0b1220, #111827);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-box {
            width: 420px;
            background: #0f172a;
            border-radius: 20px;
            box-shadow: 0 0 45px rgba(0, 255, 200, 0.12);
            overflow: hidden;
        }

        .login-header {
            background: #111827;
            padding: 18px;
            text-align: center;
            color: #38bdf8;
            font-weight: bold;
            letter-spacing: 2px;
        }

        .login-body {
            padding: 25px;
            color: white;
        }

        .form-control {
            background: #111827;
            border: 1px solid #334155;
            color: white;
        }

        .form-control:focus {
            background: #111827;
            color: white;
            border-color: #38bdf8;
            box-shadow: none;
        }

        .btn-admin {
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            font-weight: bold;
            background: #22c55e;
            border: none;
        }

        .btn-admin:hover {
            background: #16a34a;
        }

        .error-box {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid #ef4444;
            color: #f87171;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .icon {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .subtitle {
            font-size: 12px;
            color: #94a3b8;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<div class="login-box">

    <!-- HEADER -->
    <div class="login-header">
        🏦 ADMIN PANEL BANCO
    </div>

    <div class="login-body">

        <div class="text-center">
            <div class="icon">🔐</div>
            <div class="subtitle">Acceso seguro para administradores</div>
        </div>

        <!-- ERROR -->
        @if(session('error'))
            <div class="error-box">
                {{ session('error') }}
            </div>
        @endif

        <!-- FORM -->
        <form method="POST" action="/admin/login">
            @csrf

            <div class="mb-3">
                <label class="form-label">Usuario Administrador</label>
                <input type="text"
                       name="usuario"
                       class="form-control"
                       placeholder="Ingrese usuario">
            </div>

            <div class="mb-3">
                <label class="form-label">PIN de Seguridad</label>
                <input type="password"
                       name="pin"
                       class="form-control"
                       placeholder="••••">
            </div>

            <button type="submit" class="btn btn-admin">
                INGRESAR AL PANEL
            </button>
        </form>

    </div>

</div>

</body>
</html>