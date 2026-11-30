
<?php

$archivo = "datos.txt";

echo "<h2>Datos almacenados</h2>";

if (file_exists($archivo)) {

    // Leer el contenido del archivo
    $contenido = file_get_contents($archivo);

    // Mostrar el contenido respetando los saltos de línea
    echo "<pre>";
    //echo htmlspecialchars($contenido);
    echo $contenido;
    echo "</pre>";

} else {

    echo "Todavía no hay datos guardados.";

}

//--------------------------------------------------------------------------------



$contenido = file_get_contents("datos.txt");

$lineas = explode("\n", $contenido);

echo "<table border='1'>";
echo "<tr>
        <th>Nombre</th>
        <th>Edad</th>
        <th>Ciudad</th>
      </tr>";

foreach ($lineas as $linea) {
    if (trim($linea) == "") continue;

    $datos = explode("!", trim($linea));

    echo "<tr>";

    foreach ($datos as $dato) {
        echo "<td>" . htmlspecialchars($dato) . "</td>";
    }

    echo "</tr>";
}

echo "</table>";









?>

<br>
<a href="formulario.php">Volver al formulario</a>
