<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Superhéroes</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">
    <h2 class="mb-4">Superhéroes</h2>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Identidad Real</th>
                <th>Género</th>
            </tr>
        </thead>
        <tbody>
            @foreach($characters as $c)
            <tr>
                <td>{{ $c->id }}</td>
                <td>{{ $c->name }}</td>
                <td>{{ $c->real_name }}</td>
                <td>{{ $c->gender }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <a href="/universes" class="btn btn-secondary">Volver a Universos</a>
</body>
</html>