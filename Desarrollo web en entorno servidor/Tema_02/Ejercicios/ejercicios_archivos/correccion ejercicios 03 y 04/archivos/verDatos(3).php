<?php
if (file_exists("datos(2).txt")) {
    $alumnos = file("datos(2).txt", FILE_IGNORE_NEW_LINES);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de datos</title>
</head>
<body>
    <?php
        if (file_exists("datos(2).txt")) {
           $alumnos = file("datos(2).txt", FILE_IGNORE_NEW_LINES);
           echo "<pre>";
            print_r($alumnos);
            echo "</pre>";
           ?>
          
            <h2>Datos almacenados</h2>
            <table border='1'>
            <tr> <th>Nombre</th><th>Apellidos</th><th>Edad</th></tr>
            <?php 
            foreach ($alumnos as $alumno) {
                $datos = explode("!", trim($alumno));?>
                <tr>
                <td><?= ($datos[0]);?> </td>
                <td><?= ($datos[1]);?> </td>
                <td><?= ($datos[2]);?> </td>
                </tr>
             <?php   } ?>
             </table>
             <?php } 
             else {
        echo "Imposible abrir el fichero";
    }
}

?>

<br>
<a href="formulario(1).php">Volver al formulario</a>
