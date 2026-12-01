
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de datos</title>
</head>
<body>

    <h2>Introducir datos personales</h2>

    <form action="procesa(2).php" method="POST">

        <label>Nombre:</label>
        <input type="text" name="nombre" required>
        <br><br>

        <label>Apellidos:</label>
        <input type="text" name="apellidos" required>
        <br><br>

        <label>Edad:</label>
        <input type="number" name="edad" min="0" required>
        <br><br>

        <input type="submit" value="Guardar">

    </form>
    <h2>Consultar datos</h2>

    <form action="verdatos(2).php" method="GET">
        <input type="submit" value="Ver archivo">
    </form>
    <form action="update(4).php" method="GET">
        <input type="submit" value="Actualizar edad +5">
    </form>
</body>
</html>
