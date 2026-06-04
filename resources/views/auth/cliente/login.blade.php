<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Cajero ATM</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .atm {
            width: 420px;
            border-radius: 25px;
            background: #0b1220;
            box-shadow: 0 0 40px rgba(0, 255, 200, 0.15);
            overflow: hidden;
        }

        .atm-header {
            background: #111827;
            padding: 15px;
            text-align: center;
            font-weight: bold;
            color: #38bdf8;
            letter-spacing: 2px;
            font-size: 18px;
        }

        .atm-screen {
            padding: 20px;
            background: #0f172a;
            color: white;
        }

        .screen-box {
            background: #0b1220;
            border: 1px solid #1f2937;
            border-radius: 15px;
            padding: 20px;
        }

        .form-control {
            background: #111827;
            border: 1px solid #334155;
            color: white;
        }

        .form-control:focus {
            background: #111827;
            color: white;
            box-shadow: none;
            border-color: #38bdf8;
        }

        .keypad {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-top: 20px;
        }

        .keypad button {
            padding: 18px;
            font-size: 18px;
            border-radius: 12px;
            border: none;
            background: #1f2937;
            color: white;
            transition: 0.2s;
        }

        .keypad button:hover {
            background: #38bdf8;
            color: black;
            transform: scale(1.05);
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-atm {
            flex: 1;
            padding: 12px;
            border-radius: 12px;
            font-weight: bold;
            border: none;
        }

        .btn-enter {
            background: #22c55e;
            color: white;
        }

        .btn-clear {
            background: #ef4444;
            color: white;
        }

        .hint {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 8px;
        }
    </style>
</head>

<body>

<div class="atm">

    <!-- HEADER -->
    <div class="atm-header">
        🏦 CAJERO AUTOMÁTICO
    </div>

    <!-- SCREEN -->
    <div class="atm-screen">

        <div class="screen-box">

            <form method="POST" action="/cliente/login" id="atmForm">
                @csrf

                <!-- CUENTA -->
                <div class="mb-3">
                    <label class="form-label">Número de Cuenta</label>
                    <input type="text" name="cuenta" id="cuenta" class="form-control"
                           placeholder="Ingrese su cuenta">
                </div>

                <!-- ATM SELECT 🔥 NUEVO -->
                <div class="mb-3">
                    <label class="form-label">🏧 Selecciona ATM</label>
                    <select name="atm_id" class="form-control" required>
                        <option value="">-- Seleccione ATM --</option>

                        @foreach($atms as $atm)
                            <option value="{{ $atm->id }}">
                                {{ $atm->codigo }} - {{ $atm->nombre }}
                                (Bs {{ $atm->efectivo_actual }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- PIN -->
                <div class="mb-2">
                    <label class="form-label">PIN de Seguridad</label>
                    <input type="password" name="pin" id="pin" class="form-control"
                           placeholder="••••" readonly>
                    <div class="hint">Use el teclado del cajero</div>
                </div>

            </form>

            <!-- KEYPAD -->
            <div class="keypad">
                <button onclick="add(1)">1</button>
                <button onclick="add(2)">2</button>
                <button onclick="add(3)">3</button>

                <button onclick="add(4)">4</button>
                <button onclick="add(5)">5</button>
                <button onclick="add(6)">6</button>

                <button onclick="add(7)">7</button>
                <button onclick="add(8)">8</button>
                <button onclick="add(9)">9</button>

                <button onclick="clearPin()">C</button>
                <button onclick="add(0)">0</button>
                <button onclick="backspace()">⌫</button>
            </div>

            <!-- ACTIONS -->
            <div class="actions">
                <button class="btn-atm btn-enter"
                        onclick="document.getElementById('atmForm').submit();">
                    INGRESAR
                </button>

                <button class="btn-atm btn-clear" onclick="resetAll()">
                    LIMPIAR
                </button>
            </div>

        </div>

    </div>
</div>

<script>
    function add(num) {
        let pin = document.getElementById("pin");
        pin.value += num;
    }

    function clearPin() {
        document.getElementById("pin").value = "";
    }

    function backspace() {
        let pin = document.getElementById("pin");
        pin.value = pin.value.slice(0, -1);
    }

    function resetAll() {
        document.getElementById("cuenta").value = "";
        document.getElementById("pin").value = "";
    }
</script>

</body>
</html>