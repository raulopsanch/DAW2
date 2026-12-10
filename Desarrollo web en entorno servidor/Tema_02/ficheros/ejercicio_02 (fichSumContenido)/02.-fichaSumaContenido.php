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
        $nombre = "02.-datos.txt";

        echo "<h2>La suma total del contenido del fichero <span style='color:red';>$nombre</span> es: <span style ='color: blue';>" . obtenerSuma($nombre);
        echo "</span></h2>";
    ?>
</body>
</html>