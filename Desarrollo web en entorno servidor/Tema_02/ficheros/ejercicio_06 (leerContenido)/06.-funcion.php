<?php
    function leerContenidoFichero($ruta) {
        if(!file_exists($ruta)) {
            echo "<p style='color: red';>No existe el archivo</p>";

            return "";
        }

        $archivo = fopen($ruta, "r");

        $contenido = fread($archivo, filesize($ruta));

        fclose($archivo);

        return $contenido;
    }
?>