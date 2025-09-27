<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Estudiantes</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 4px; font-size: 12px; }
        th { background: #eee; }
    </style>
</head>
<body>
    <h2>Reporte de Estudiantes</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Carnet</th>
                <th>Nombre</th>
                <th>DPI</th>
                <th>Tipo</th>
                <th>Facultad</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $s)
            <tr>
                <td>{{ $s->id }}</td>
                <td>{{ $s->carnet }}</td>
                <td>{{ $s->first_name }} {{ $s->last_name }}</td>
                <td>{{ $s->dpi }}</td>
                <td>{{ $s->type }}</td>
                <td>{{ $s->faculty ? $s->faculty->name : '' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
