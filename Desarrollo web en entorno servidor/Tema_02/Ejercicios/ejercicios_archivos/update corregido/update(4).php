<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de datos</title>
</head>
<body>
 <h2>Datos almacenados</h2>
<?php

    if (file_exists("datos(2).txt")) {
            $archivo = fopen("datos(2).txt", "r");
            $archivoW = fopen("datos(4).txt", "w");
             while (($linea = fgets($archivo)) !== false) {
                $datos = explode("!", trim($linea));
                $datos[2]+=5;
                $lineaW=$datos[0]."!". $datos[1]."!".$datos[2].PHP_EOL;
                fputs($archivoW,$lineaW);
             }
             fclose($archivo);
             fclose($archivoW);
            if (unlink("datos(2).txt")) {
                 echo "Fichero original eliminado";
                 echo "<br> Fichero cambiado de nombre al original";
                 copy("datos(4).txt", "datos(2).txt");
                 unlink("datos(4).txt");

        } else {
            echo "No se pudo eliminar el original";
        }
 

    } else {
        echo "Imposible abrir el fichero";
    }


?>

<br>
<a href="formulario(4).php">Volver al formulario</a>
