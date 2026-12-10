<?php
    include "08.-funcion.php"
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $pagina = 'https://www.google.es/';
        $etiqueta = 'h2';
        contarEtiquetas($etiqueta, $pagina);
        echo "<br />";

        $pagina = 'http://www.aemet.es/es/eltiempo/prediccion/municipios/horas/villafranca-de-los-barros-id06149';
        contarEtiquetas($etiqueta, $pagina);
        echo "<br />";
        
        $pagina = 'https://www.hoy.es/';
        contarEtiquetas($etiqueta, $pagina);
    ?>
</body>
</html>