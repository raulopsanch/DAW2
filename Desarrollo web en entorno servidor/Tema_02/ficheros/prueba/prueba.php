<?php
    $tienda = [
                ["nombre" =>"ordenador", "precio" => 1500, "stock" => 15],
                ["nombre" => "teclado", "precio" => 50, "stock" => 250],
                ["nombre" => "raton", "precio" => 25, "stock" => 150],
                ["nombre" => "pantalla", "precio" => 750, "stock" => 80]
            ];


    $archivo = fopen("tienda.txt", "w");


    foreach($tienda as $item) {
        fwrite($archivo, "Nombre: {$item['nombre']} | Precio: {$item['precio']}€ | Stock: {$item['stock']}" . PHP_EOL);
    }

    fclose($archivo);
    
    echo "Datos guardados";        
?>