
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adivina la palabra</title>
    <link rel="stylesheet" href="./css/intentos.css">
</head>

<body>

<div class="contenedor">

    <h1>🎯 ADIVINA LA PALABRA</h1>

    <p class="subtitulo">
        ¿Serás capaz de descubrir la palabra secreta?
    </p>
    <?php
        $puntuacion = 100;
        $intentos = 5
        $palabras = ["CASA", "PERRO", "COCHE", "MESA", "LIBRO", "GATO", "FLOR", "NUBE", "ARBOL", "PLAYA"];

        $secreta = array_rand($palabras);

        $archivoSecreta = fopen("secreta.txt", "a");
        fwrite($archivoSecreta, $secreta . PHP_EOL);
        fclose($archivoSecreta);

        
    ?>
 
        <div class="mensaje">

        </div>
   

    
        <?php $i= 0;
        do {
            $archivoIntentos = fopen("intentos.txt", "a");
            fwrite($archivoIntentos, $intentos  . PHP_EOL);
            fclose($archivoIntentos);

            $archivoPuntos = fopen("puntos.txt", "a");
            fwrite($archivoPuntos, $puntuacion  . PHP_EOL);
            fclose($archivoPuntos);
            ?>
        <form method="GET" class="formulario" autocomplete="off">
            <label>Introduce una palabra:</label>
            <input type="text" name="palabra" placeholder="Escribe tu respuesta..." required autofocus>
            <input type="submit" value="Comprobar palabra">
        </form>
        <?php
            if ($_GET['palabra'] == $secreta) {
                echo "Has averiguado la palabra secreta<br />";
                break;
            } else {
                $intentos--;
                $puntuacion -= 20;
        ?>

    <div class="marcador">

        <div class="dato">
            <p>❤️ Intentos restantes</p>
            <strong><?php$intentos?> </strong>
        </div>

        <div class="dato">
            <p>⭐ Puntuación</p>
            <strong><?php $puntuacion?></strong>
        </div>

    </div>
    <?php} while ($i < $intentos);?>
   

        <div class="final">

            <h2>
                
            </h2>

            <p>Partida finalizada</p>

            <p>
                Puntuación final:
                <strong><?php$puntuacion ?> puntos</strong>
            </p>

        </div>

    

</div>

</body>
</html>