<?php
    function escribirAmpliar($numeros, $valor) {
        if (strcmp(strtolower($valor), "sobreescribir") == 0) {
            $archivo = fopen("datosEscribirAmpliar.txt", "w");

            for($i = 0; $i < count($numeros); $i++) {
                fwrite($archivo, $numeros[$i] . PHP_EOL);
            }

            fclose($archivo);
            echo "<p style='color: blue';>Se ha sobreescrito correctamente</p>";
        } elseif (strcmp(strtolower($valor), "ampliar") == 0) {
            $archivo = fopen("datosEscribirAmpliar.txt", "a");

            for($i = 0; $i < count($numeros); $i++) {
                fwrite($archivo, $numeros[$i] . PHP_EOL);
            }
            fclose($archivo);
            echo "<p style='color: blue';>Se ha ampliado correctamente</p>";
        } else {
            echo "<p style='color: red';>Ha escrito un valor no válido</p>";
        }
    }

    function leerDocumento($ruta) {
        if(!file_exists($ruta)) {
            return false;
        }

        return file_get_contents($ruta);
    }
?>