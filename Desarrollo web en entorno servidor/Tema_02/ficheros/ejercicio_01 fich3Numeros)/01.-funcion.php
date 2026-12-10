<?php
    function escribirTresNumeros($n1, $n2, $n3) {
        if (!file_exists("01.-datos.txt")) {
            $archivo = fopen("01.-datos.txt", "w");
            
            fwrite($archivo, $n1 . PHP_EOL. $n2 . PHP_EOL . $n3);
    
            fclose($archivo);
        }
        
    }
?>