<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>ATM - BANCO CATE ENTERPRISE PLUS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #1b1f2a;
            color: white;
        }

        .atm-container {
            max-width: 1100px;
            margin: 40px auto;
        }

        .atm-body {
            background: #2b2f3a;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 0 25px rgba(0,0,0,0.6);
        }

        .screen {
            background: #0f172a;
            border-radius: 15px;
            padding: 25px;
            min-height: 420px;
        }

        .balance {
            font-size: 28px;
            color: #22c55e;
        }

        .display {
            font-size: 38px;
            background: black;
            padding: 15px;
            border-radius: 10px;
            margin: 15px 0;
            text-align: right;
            letter-spacing: 3px;
        }

        .keypad button {
            width: 70px;
            height: 70px;
            font-size: 20px;
            margin: 5px;
            border-radius: 10px;
        }

        .btn-atm {
            width: 100%;
            margin-bottom: 10px;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="atm-container">

    <div class="atm-body">

        <div class="text-center mb-3">
            <h3>🏧 BANCO CATE ENTERPRISE PLUS ATM</h3>
        </div>

        <div class="row">

            <!-- PANTALLA -->
            <div class="col-md-8">

                <div class="screen">

                    <h4>Bienvenido: {{ $cliente->nombre }}</h4>

                    <p><strong>Cuenta:</strong> {{ $cliente->cuenta }}</p>
                    <p><strong>Banco:</strong> {{ $cliente->banco }}</p>

                    <hr>

                    <!-- MENSAJE DE LARAVEL -->
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- SALDO REAL -->
                    <div class="balance">
                        💰 Bs {{ number_format($cliente->saldo, 2) }}
                    </div>

                    <!-- DISPLAY TECLADO -->
                    <div class="display" id="display">0</div>

                    <!-- FORMULARIO OCULTO -->
                    <form id="atmForm" method="POST">
                        @csrf
                        <input type="hidden" name="monto" id="montoInput">
                    </form>

                    <hr>

                    <h5>Operaciones rápidas ATM</h5>

                    <div class="row">

                        <!-- DEPÓSITO -->
                        <div class="col-md-4">
                            <button class="btn btn-primary btn-atm"
                                    onclick="execute('deposito')">
                                💵 Depositar
                            </button>
                        </div>

                        <!-- RETIRO -->
                        <div class="col-md-4">
                            <button class="btn btn-warning btn-atm"
                                    onclick="execute('retiro')">
                                💸 Retirar
                            </button>
                        </div>

                        <!-- TRANSFERENCIA (PÁGINA NORMAL) -->
                        <div class="col-md-4">
                            <a href="/cliente/transferencia"
                               class="btn btn-info btn-atm">
                                🔁 Transferir
                            </a>
                        </div>

                    </div>

                    <hr>

                    <!-- BOTONES NORMALES -->
                    <div class="row">

                        <div class="col-md-3">
                            <a href="/cliente/saldo" class="btn btn-success w-100">Saldo</a>
                        </div>

                        <div class="col-md-3">
                            <a href="/cliente/historial-completo" class="btn btn-secondary w-100">Historial</a>
                        </div>

                        <div class="col-md-3">
                            <a href="/cliente/notificaciones" class="btn btn-warning w-100">Notificaciones</a>
                        </div>

                        <div class="col-md-3">
                            <a href="/cliente/logout" class="btn btn-danger w-100">Salir</a>
                        </div>

                    </div>

                </div>

            </div>

            <!-- TECLADO -->
            <div class="col-md-4 text-center">

                <h5>TECLADO ATM</h5>

                <div class="keypad">

                    <div>
                        <button onclick="press(1)" class="btn btn-light">1</button>
                        <button onclick="press(2)" class="btn btn-light">2</button>
                        <button onclick="press(3)" class="btn btn-light">3</button>
                    </div>

                    <div>
                        <button onclick="press(4)" class="btn btn-light">4</button>
                        <button onclick="press(5)" class="btn btn-light">5</button>
                        <button onclick="press(6)" class="btn btn-light">6</button>
                    </div>

                    <div>
                        <button onclick="press(7)" class="btn btn-light">7</button>
                        <button onclick="press(8)" class="btn btn-light">8</button>
                        <button onclick="press(9)" class="btn btn-light">9</button>
                    </div>

                    <div>
                        <button onclick="clearAll()" class="btn btn-danger">C</button>
                        <button onclick="press(0)" class="btn btn-light">0</button>
                        <button onclick="back()" class="btn btn-warning">←</button>
                    </div>

                </div>

                <p class="text-muted mt-3">
                    Inserte monto con teclado
                </p>

            </div>

        </div>

    </div>

</div>

<script>
    let value = "";

    function press(num) {
        value += num;
        update();
    }

    function clearAll() {
        value = "";
        update();
    }

    function back() {
        value = value.slice(0, -1);
        update();
    }

    function update() {
        document.getElementById("display").innerText = value || 0;
        document.getElementById("montoInput").value = value;
    }

    function execute(type) {

        if (value === "" || value === "0") {
            alert("Ingrese un monto");
            return;
        }

        let form = document.getElementById("atmForm");

        if (type === 'deposito') {
            form.action = "/cliente/deposito";
        }

        if (type === 'retiro') {
            form.action = "/cliente/retiro";
        }

        form.submit();
    }
</script>

</body>
</html>