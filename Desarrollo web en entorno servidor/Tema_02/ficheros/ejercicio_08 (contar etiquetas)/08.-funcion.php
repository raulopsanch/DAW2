<?php
    function contarEtiquetas($etiqueta, $pagina) {
        $texto = file_get_contents($pagina);

        echo "En la página web <p><a target='_blank' href='$pagina'>";
        echo $pagina . "</a></p> tenemos " . substr_count($texto, $etiqueta) . " etiquetas $etiqueta<br />";
    }
?>