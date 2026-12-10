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
        $ruta = "04.-docs.txt";

        echo "<h2 style= 'color: red';>Contenido del array</h2>";

        echo "<pre>";
        print_r(obtenerArrNum2($ruta));
        echo "</pre>";
    ?>
</body>
</html>