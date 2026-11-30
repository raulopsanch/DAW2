<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de datos</title>
</head>
<body>

<?php
if (file_exists("datos(2).txt")) {
        $archivo = fopen("datos(2).txt", "r");
?>

    <h2>Datos almacenados</h2>
<?php 
    if (file_exists("datos(2).txt")) {
            $archivo = fopen("datos(2).txt", "r");?>
        <table border='1'>
        <tr> <th>Nombre</th><th>Edad</th><th>Ciudad</th></tr>
        <?php 
        while (($linea = fgets($archivo)) !== false) {
              $datos = explode("!", trim($linea));
              ?><tr>
                <?php
              foreach ($datos as $dato) {?>
              <td><?= ($dato);?> </td>
              <?php   } ?>
             </tr>
        <?php }    ?>
        </table>
        <?php
    } else {
        echo "Imposible abrir el fichero";
    }
}

?>

<br>
<a href="formulario(1).php">Volver al formulario</a>
