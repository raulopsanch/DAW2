
<?php

// Comprobar que los datos llegan mediante POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (file_exists("datos(2).txt")) {
        $archivo = fopen("datos(2).txt", "a");
    } else {
        $archivo = fopen("datos(2).txt", "w");
    }

    // Recoger los datos del formulario
    $nombre = trim($_POST["nombre"]);
    $apellidos = trim($_POST["apellidos"]);
    $edad = $_POST["edad"];

    // Preparar los datos para guardar
    $datos = $nombre ."!".$apellidos."!".$edad.PHP_EOL;
  
    // Guardar los datos en el archivo
    //fputs($archivo,$datos);
    fwrite($archivo,$datos);
    fclose($archivo);
    echo "<h2>Datos guardados correctamente</h2>";
    echo "<a href='formulario(2).php'>Volver al formulario</a>";

} else {
    echo "Acceso no permitido.";
}

?>
