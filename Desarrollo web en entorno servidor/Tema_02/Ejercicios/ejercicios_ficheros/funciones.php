<?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    function escribirTresNumeros($num1, $num2, $num3) {
        $archivo = fopen("datos.txt", "w");

        fwrite($archivo, 38 . PHP_EOL . 37 . PHP_EOL . 36);

        fclose($archivo);
    }

    escribirTresNumeros(38, 37, 36);
    echo "Realizada la escritura con éxito";
?>

