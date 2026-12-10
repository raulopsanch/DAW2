<?php
    function leerContenidoFichero($archivo) {
        $fp = fopen($archivo, "r");

        while(!feof($fp)) {
            $result = fread($fp, 1);
            echo $result;

            if(($result) == "\n") {
                echo "<br />";
            }
        }
    }

    function escribirContenidoFichero($archivo) {
        $fp = fopen($archivo, "w");
        fwrite($fp, $cadena . PHP_EOL);
        fwrite($fp, $cadena . PHP_EOL);
        fwrite($fp, $cadena . PHP_EOL);
        fclose($fp);
    }
?>