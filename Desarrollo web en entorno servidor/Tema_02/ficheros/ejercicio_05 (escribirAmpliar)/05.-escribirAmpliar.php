<?php
    include "05.-funcion.php";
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
        escribirAmpliar(array(38, 24, 68, 62), "sobreescribir");

        echo "Contenido de archivo <br />";
        echo leerDocumento("datosEscribirAmpliar.txt");


        escribirAmpliar(array(76, 48, 136, 124), "ampliar");

        echo "<p></p>";
        echo "Contenido de archivo<br />";
        echo leerDocumento("datosEscribirAmpliar.txt");
    ?>
</body>
</html>