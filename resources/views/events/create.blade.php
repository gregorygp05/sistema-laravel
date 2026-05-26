<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Evento</title>
</head>
<body>
    <h1>Crear un Nuevo Evento</h1>

    <form action="/events" method="POST">
        @csrf 

        <label for="name">Nombre del Evento:</label><br>
        <input type="text" id="name" name="name" required><br><br>

        <label for="location">Ubicación:</label><br>
        <input type="text" id="location" name="location" required><br><br>

        <button type="submit">Guardar Evento</button>
    </form>
</body>
</html>