
<?php

// Comprobar que los datos llegan mediante POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recoger los datos del formulario
    $nombre = trim($_POST["nombre"]);
    $apellidos = trim($_POST["apellidos"]);
    $edad = $_POST["edad"];

    // Preparar los datos para guardar
    $datos = $nombre ."!".$apellidos."!".$edad.PHP_EOL;
  
    // Guardar los datos en el archivo
    file_put_contents("datos.txt", $datos, FILE_APPEND | LOCK_EX);

    echo "<h2>Datos guardados correctamente</h2>";
    echo "<a href='formulario.php'>Volver al formulario</a>";

} else {
    echo "Acceso no permitido.";
}

?>
