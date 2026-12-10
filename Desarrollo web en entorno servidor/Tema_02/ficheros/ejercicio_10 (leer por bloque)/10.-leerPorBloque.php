<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>nl2br ----> Inserta saltos de línea HTML antes de todas las nuevas líneas de un string</h3>
    <?php
        $file = fopen("10.-archivo.txt", "w");

        fwrite($file, "Esto es una nueva linea de texto" . PHP_EOL);

        fwrite($file, "Otra más" . PHP_EOL);
        fclose($file);

        $file = fopen("10.-archivo.txt", "r");
        $texto=fread($file,filesize("10.-archivo.txt"));

        $texto = nl2br($texto);
        echo $texto;
    ?>
</body>
</html>