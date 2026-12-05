<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <style>
            table {
                border-collapse: collapse;
                width: 100%;
            }

            th, td {
                border: 1px solid #333;
                padding: 8px 12px;
                text-align: left;
            }

            th {
                background-color: #f2f2f2;
            }
        </style>
    </head>
    <body>
        <?php
            ini_set('display_errors', '1');
            ini_set('display_startup_errors', '1');
            error_reporting(E_ALL);

            function grabarDatos() {
                if (trim($_GET['nombre']) == "" || trim($_GET['apellidos']) == "") {
                    return "Error. Debes de introducir nombre y apellido";
                } else {
                    $nombre = trim($_GET['nombre']);
                    $apellidos = trim($_GET['apellidos']);
                    $sexo = $_GET['sexo'] ?? '';
                    $dia = $_GET['dia'] ?? '';
                    $mes = $_GET['mes'] ?? '';
                    $anho = $_GET['anho'] ?? "";
                    $modulos = isset($_GET['modulo']) && is_array($_GET['modulo']) ? implode(', ', $_GET['modulo']) : 'Ninguno';
                    $previos = $_GET['previos'] ?? '';

                    $linea = sprintf(
                        "Nombre: %s | Apellidos: %s | Sexo: %s | Fecha: %s/%s/%s | Módulos: %s | Estudios Previos: %s%s",
                        $nombre,
                        $apellidos,
                        $sexo,
                        $dia,
                        $mes,
                        $anho,
                        $modulos,
                        $previos,
                        PHP_EOL
                    );

                    $archivo = fopen("datos.txt", "a");

                    fwrite($archivo, $linea);
                    fclose($archivo);
                    
                    return "<p>Datos guardados correctamente</p>";
                }
                
            }

            function verContenido() {
                if(!file_exists("datos.txt")) {
                    return "<p>El archivo no existe</p>";
                }

                $tamanho = filesize("datos.txt");
                if ($tamanho === 0) {
                    return "El archivo está vacío";
                }

                $archivo = fopen("datos.txt", "r");
                if ($archivo === false) {
                    return "<p>Error al abrir el archivo</p>";
                }

                $contenido = fread($archivo, $tamanho);
                fclose($archivo);

                $html = "<table>";
                $html .= "<tr>";
                $html .= "<th>Nombre</th><th>Apellidos</th><th>Sexo</th><th>Fecha de nacimiento</th><th>Módulos matriculados</th><th>Estudios previos</th>";
                $html .= "</tr>";

                $lineas = preg_split('/\R+/', trim($contenido));

                foreach ($lineas as $linea) {
                    if(trim($linea) === "") {
                        continue;
                    }

                    $partes = explode(" | ", $linea);
                    $html.= "<tr>";
                    
                    foreach ($partes as $parte) {
                        $pos = strpos($parte, ":");
                        $valor = $pos !== false ? trim(substr($parte, $pos + 1)) : trim($parte);
                        $html .= "<td>" . htmlspecialchars($valor, ENT_QUOTES, "UTF-8") . "</td>";
                    }
                    
                    $html .= "</tr>";
                }
                
                
                $html .= "</table>";

                return $html;
            }

            if($_GET['accion'] === 'Grabar') {
                echo grabarDatos();
            } elseif($_GET['accion'] === "Ver Contenido") {
                echo verContenido();
            }
        ?>
    </body>
</html>