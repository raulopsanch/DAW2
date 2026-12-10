<?php
    function obtenerArrNum2($ruta) {
        $archivo = fopen($ruta, "r");

        while (!feof($archivo)) {
            $array[] = fgets($archivo);
        }
        fclose($archivo);

        return $array;
    }
?>