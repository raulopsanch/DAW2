<!--11 RAÚL LÓPEZ SÁNCHEZ -->
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reservas Hotel</title>
<link rel="stylesheet" href="./css/reserva.css">
</head>

<body>
<div class="contenedor">
    <div class="cabecera">
        <h1>🏨 RESERVAS HOTEL</h1>
        <p>Gestión de reservas de habitaciones TU NUMERO NOMBRE y APELLIDOS</p>
        <p></p>
    </div>
    <div class="numero">
        Número de reserva: 
    </div>
    <form action="" method="GET" autocomplete="off">
        <!-- DATOS PERSONALES -->
        <fieldset>
            <legend>👤 Datos personales</legend>
            <div class="fila">
                <div class="campo">
                    <label>Nombre</label>
                    <input type="text" name="nombre" required>
                </div>
                <div class="campo">
                    <label>Apellidos</label>
                    <input type="text" name="apellidos" required>
                </div>
            </div>
            <div class="fila-tres">
                <div class="campo">
                    <label>DNI</label>
                    <input type="text" name="dni" required>
                </div>

                <div class="campo">
                    <label>Fecha de nacimiento</label>
                    <input type="date" name="fecha" required>
                </div>
                <div class="campo">
                    <label>Teléfono</label>
                    <input type="text" name="telefono" required>
                </div>
            </div>
        </fieldset>
        <?php
            
        ?>
        <br>
        <!-- HABITACION Y SERVICIOS -->
        <div class="fila">
            <fieldset>
                <legend>🛏️ Tipo de habitación</legend>
                <div class="opcion">
                    <input type="radio" name="habitacion"
                    value="Individual" required>
                    <label>Individual</label>
                </div>
                <div class="opcion">
                    <input type="radio" name="habitacion"
                    value="Doble">
                    <label>Doble</label>
                </div>
                <div class="opcion">
                    <input type="radio" name="habitacion"
                    value="Triple">
                    <label>Triple</label>
                </div>
                <div class="opcion">
                    <input type="radio" name="habitacion"
                    value="Suite">
                    <label>Suite</label>
                </div>

            </fieldset>
            
            <fieldset>

                <legend>✨ Servicios adicionales</legend>

                <div class="lista-servicios">
                    <div class="opcion"> 
                        <input type="checkbox" name="servicio[]" value='Desayuno'><label>Desayuno</label>
                    </div>
                    <div class="opcion"> 
                        <input type="checkbox" name="servicio[]" value='Comida'><label>Comida</label>
                    </div>
                    <div class="opcion"> 
                        <input type="checkbox" name="servicio[]" value='Cena'><label>Cena</label>
                     </div>
                    <div class="opcion"> 
                        <input type="checkbox" name="servicio[]" value='Spa'><label>Spa</label>
                     </div>
                    <div class="opcion"> 
                        <input type="checkbox" name="servicio[]" value='Parking'><label>Parking</label>
                    </div>
                </div>
            </fieldset>
        </div>
        <!-- ESTANCIA Y NOCHES -->
        <div class="fila">
            <fieldset>
                <legend>🍽️ Suplemento de estancia</legend>
                <div class="opcion">
                    <input type="radio" name="estancia"
                    value="Alojamiento y desayuno" required>
                    <label>Alojamiento y desayuno</label>
                </div>

                <div class="opcion">
                    <input type="radio" name="estancia"
                    value="Media pensión">
                    <label>Media pensión</label>
                </div>

                <div class="opcion">
                    <input type="radio" name="estancia"
                    value="Pensión completa">
                    <label>Pensión completa</label>
                </div>
            </fieldset>
            
            <fieldset>
                <legend>🌙 Duración de la estancia</legend>
                <div class="campo">
                    <label>Número de noches</label>
                    <input type="number" name="noches"
                    min="1" step="1" required>
                </div>
            </fieldset>
            
        </div>
        <!-- BOTONES -->
        <div class="botones">
            <input type="reset" value="Borrar">
            <input type="submit" value="Enviar reserva">
            <a href="ver.php" class="boton">Ver reservas</a>
        </div>
    </form>
    <div class="pie">
        Sistema de gestión de reservas · Hotel
    </div>
</div>
</body>
</html>
