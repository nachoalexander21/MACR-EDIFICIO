<!DOCTYPE html>
<html>

<head>
    <title>Notificaciones</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<div class="container mt-5">

    <div class="card">

        <div class="card-header bg-warning">
            <h3>Notificaciones</h3>
        </div>

        <div class="card-body">

            @foreach($notificaciones as $n)

                <div class="alert alert-info">

                    <strong>{{ $n->titulo }}</strong><br>

                    {{ $n->mensaje }}<br>

                    <small>{{ $n->created_at }}</small>

                </div>

            @endforeach

        </div>

    </div>

</div>

</body>
</html>