
<?php


echo "<h2>Datos almacenados</h2>";

if (file_exists("datos(1).txt")) {
        $archivo = fopen("datos(1).txt", "r");
        echo "<table border='1'>";
        echo "<tr> <th>Nombre</th><th>Edad</th><th>Ciudad</th></tr>";
        while (($linea = fgets($archivo)) !== false) {
              $datos = explode("!", trim($linea));
              echo "<tr>";
                foreach ($datos as $dato) {
                    echo "<td>" . htmlspecialchars($dato) . "</td>";
                 }
                echo "</tr>";
        }    
        echo "</table>";
    } else {
        echo "Imposible abrir el fichero";
    }


?>

<br>
<a href="formulario(1).php">Volver al formulario</a>
