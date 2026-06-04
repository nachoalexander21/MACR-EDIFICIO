<!DOCTYPE html>
<html>

<head>

    <title>Comprobante</title>

</head>

<body>

<h2>
    BANCO CATE ENTERPRISE PLUS
</h2>

<hr>

<p>
    Transferencia Nº:
    {{ $transferencia->id }}
</p>

<p>
    Cuenta Origen:
    {{ $transferencia->cuenta_origen }}
</p>

<p>
    Cuenta Destino:
    {{ $transferencia->cuenta_destino }}
</p>

<p>
    Monto:
    Bs {{ number_format($transferencia->monto,2) }}
</p>

<p>
    Concepto:
    {{ $transferencia->concepto }}
</p>

</body>

</html>