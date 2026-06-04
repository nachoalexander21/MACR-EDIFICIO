<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Monitoreo ATM</title>

    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #0f172a;
            color: white;
        }

        #map {
            height: 650px;
            border-radius: 12px;
        }
    </style>
</head>

<body>

<div class="container mt-4">

    <h3>🗺️ Monitoreo en Tiempo Real de ATM</h3>

    <a href="/admin/dashboard" class="btn btn-secondary mb-3">
        ⬅ Volver
    </a>

    <div id="map"></div>

</div>

<script>
    // 📍 CENTRO (La Paz por defecto)
    var map = L.map('map').setView([-16.4897, -68.1193], 12);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19
    }).addTo(map);

    // 🔴 ICONOS SEGÚN ESTADO
    function getColor(estado) {
        if (estado === 'ACTIVO') return "green";
        if (estado === 'SIN_EFECTIVO') return "red";
        if (estado === 'MANTENIMIENTO') return "orange";
        return "gray";
    }

    @foreach($atms as $atm)

        @if($atm->latitud && $atm->longitud)

            L.circleMarker([{{ $atm->latitud }}, {{ $atm->longitud }}], {
                radius: 10,
                color: getColor("{{ $atm->estado }}"),
                fillOpacity: 0.8
            })
            .addTo(map)
            .bindPopup(
                "<b>🏧 {{ $atm->nombre }}</b><br>" +
                "Código: {{ $atm->codigo }}<br>" +
                "Estado: {{ $atm->estado }}<br>" +
                "💰 Bs {{ number_format($atm->efectivo_actual, 2) }}"
            );

        @endif

    @endforeach
</script>

</body>
</html>