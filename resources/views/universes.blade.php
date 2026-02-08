<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Universos</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h2 class="mb-4">Universos</h2>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Compañía</th>
                <th>Era (Age)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($universes as $u)
            <tr>
                <td>{{ $u->id }}</td>
                <td>{{ $u->universe }}</td>
                <td>{{ $u->company }}</td>
                <td>{{ $u->age }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <a href="/superheroes" class="btn btn-primary">Ver Superhéroes</a>
</body>
</html>