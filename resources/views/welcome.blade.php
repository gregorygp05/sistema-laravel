<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Eventos</title>
    <style>
        table { width: 50%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #4CAF50; color: white; }
        .btn { display: inline-block; padding: 8px 12px; background: #008CBA; color: white; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>
    <h1>Panel de Control de Eventos</h1>
    
    <a href="/events/create" class="btn">+ Registrar Nuevo Evento</a>

    <h2>Eventos Registrados</h2>
    <table>
        <thead>
            <tr>
                <th>Nombre del Evento</th>
                <th>Ubicación</th>
            </tr>
        </thead>
        <tbody>
            @foreach($eventos as $evento)
                <tr>
                    <td>{{ $evento->name }}</td>
                    <td>{{ $evento->location }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>