<?php
    if(file_exists("tienda.txt")) {
        $productos = file("tienda.txt", FILE_IGNORE_NEW_LINES);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Datos almacenados</h2>
    <table border='1'>
        <tr>
            <th>NOMBRE</th>
            <th>PRECIO</th>
            <th>STOCK</th>
        </tr>
        <?php
            foreach($productos as $producto) {
                $datos = explode("|", trim($producto));
                $nombre = str_replace("Nombre: ", "", $datos[0] ?? "");
                $precio = str_replace("Precio: ", "", $datos[1] ?? "");
                $stock = str_replace("Stock: ", "", $datos[2] ?? "");
        ?>
            <tr>
                <td><?= $nombre ?></td>
                <td><?= $precio ?></td>
                <td><?= $stock ?></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>