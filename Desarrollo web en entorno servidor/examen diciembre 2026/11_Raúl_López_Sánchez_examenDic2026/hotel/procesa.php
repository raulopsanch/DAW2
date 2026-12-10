<!--11 RAÚL LÑOPEZ SÁNCHEZ -->

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Resultado de la reserva</title>
<link rel="stylesheet" href="./css/procesa.css">
<style>

</style>
</head>

<body>
<?php

?>
<div class="contenedor">

<h1>Resultado de la reserva</h1>



    <div class="error">
        <h2>Se han encontrado errores</h2>
     </div>



    <div class="bloque">
        <h2>Datos del cliente</h2>

        <div class="datos">
            <p><strong>Número de reserva:</strong> </p>
            <p><strong>Nombre:</strong> </p>
            <p><strong>Apellidos:</strong> </p>
            <p><strong>DNI:</strong> </p>
            <p><strong>Fecha de nacimiento:</strong> </p>
            <p><strong>Edad en el año actual:</strong>  años</p>
            <p><strong>Teléfono:</strong> </p>
        </div>
        <?php
            if ($_GET['nombre'] === "" || $_GET['apellidos'] === "" || $_GET['dni'] == "" || $_GET['fecha'] == "" || $_GET['telefono'] == "") {
                echo "Error. Introduce todos los datos personales";
            }
        ?>
    </div>

    <div class="bloque">
        <h2>Datos de la estancia</h2>

        <div class="datos">
            <p><strong>Habitación:<?php $_GET['habitacion']; ?></strong> </p>
            <p><strong>Tipo de estancia:<?php $_GET['estancia']; ?></strong> </p>
            <p><strong>Número de noches: </strong>
            <?php 
                if ($_GET['noches'] <= 0 || $_Get['noches']  ) {
                    echo "Error. Introduzca un número mayor a 0";
                } else {
                    $_GET['noches'];
                }
            ?> </p>
            <p><strong>Precio habitación: </strong> 
            <?php
                    if (strtolower($_GET['habitacion']) == "individual") {
                    ?>      40
                <?php }elseif (strtolower($_GET['habitacion']) == "doble") {
                ?>         65
                <?php }elseif (strtolower($_GET['habitacion']) == "triple") {
                ?>          85
                <?php }elseif (strtolower($_Get['habitacion']) == "suite") {?>
                            120
                <?php }else {
                            echo "Debe seleccionar un tipo de habitación";
                }
                ?>€</p>
            <p><strong>Suplemento estancia:</strong> 
            <?php
                if (strtolower($_Get['estancia']) == "alojamiento") {
                    ?> 5
               <?php }elseif(strtolower($_Get['estancia']) == "media pensión") {
                ?> 15
              <?php }elseif (strtolower($_Get['estancia']) == "pensión completa"){
                ?> 25
             <?php }else {
                echo "Debe introducir la estancia";
             }?>€</p>
            <p><strong>Precio por noche:</strong>  €</p>
        </div>
        
            
            
    </div>

    <div class="bloque">
        <h2>Servicios seleccionados</h2>
            <?php

                $servicios = array(
                    "Desayuno" => 8,
                    "Comida" => 15,
                    "Cena" => 18,
                    "Spa" => 20,
                    "Parking" => 10
                    )

                if (isset($_GET["servicio"]) && is_array($_GET["servicio"])) {
                    $servicios = $_GET["servicio"];


                    foreach($servicios as $servicio => $valor) {
                            ?><p>
                            <?php echo $servicio . ": " . $valor . "€<br />;" ?>
                            </p>

                    <?php } else {
                        ?><p>No se ha seleccionado ningún servicio.</p>
                    <?php } ?>
            
    </div>

    <div class="bloque">
        <h2>Importe de la reserva</h2>
        <p>Precio por noche:  €</p>
        <p>Número de noches: </p>
        <p class="precio">TOTAL:  €</p>
    </div>



<a href="Reserva.php" class="boton">Volver al formulario</a>

</div>

</body>
</html>
