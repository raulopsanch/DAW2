<?php
    function obtenerArrayNum($nomb) {
        $archivo = fopen($nomb, "r");

        while (!feof($archivo)) {
            $arra[] = fgets($archivo);
        }
        fclose($archivo);

        return $arra;
    }
?>