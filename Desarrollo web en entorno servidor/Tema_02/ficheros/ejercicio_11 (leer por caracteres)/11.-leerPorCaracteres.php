<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>nl2br ----> Inserta saltos de línea HTML antes de todas las nuevas líneas de un string</h2>
    <?php
        $file = fopen("11.-Archivo.txt", "w");

        fwrite($file, "Esto es una nueva línea de texto" . PHP_EOL);
        fwrite($file, "Esto es la segunda línea de texto" . PHP_EOL);
        fwrite($file, "Esto es la tercera línea de texto" . PHP_EOL);

        fclose($file);

        $fp = fopen("11.-Archivo.txt", "r");

        while (!feof($fp)) {
            $result = fread($fp, 1);
            echo nl2br($result);
        }
        fclose($fp);
    ?>
</body>
</html>