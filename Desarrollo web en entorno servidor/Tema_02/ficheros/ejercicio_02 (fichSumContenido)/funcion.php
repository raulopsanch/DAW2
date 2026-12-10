<?php
    function obtenerSuma($nombre) {
        $total = 0;
        $archivo = fopen($nombre, "r");
        while (!feof($archivo)) {
            $total += intval(fgets($archivo));
        }
        fclose($archivo);

        return $total;
    }
?>