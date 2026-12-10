<?php
    include "funcion.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $nombre = "03.-docs.txt";
        $contenido = obtenerArrayNum($nombre);

        echo "<h2>Contenido del array</h2>";

        echo "<pre>";
        print_r($contenido);
        echo "</pre>";
    ?>
</body>
</html>