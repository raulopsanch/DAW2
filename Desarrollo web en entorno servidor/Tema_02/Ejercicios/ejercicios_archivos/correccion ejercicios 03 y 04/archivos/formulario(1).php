
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de datos</title>
</head>
<body>

    <h2>Introducir datos personales</h2>

    <form action="procesa(1).php" method="POST">

        <label>Nombre:</label>
        <input type="text" name="nombre" required>
        <br><br>

        <label>Apellidos:</label>
        <input type="text" name="apellidos" required>
        <br><br>

        <label>Edad:</label>
        <input type="number" name="edad" min="0" required>
        <br><br>

        <input type="submit" value="Enviar">

    </form>
    <h2>Consultar datos</h2>

    <form action="verdatos(1).php" method="GET">
        <input type="submit" value="Ver datos guardados">
    </form>

</body>
</html>
