<?php


function escribirWrite($nombreFich,$valor1){

    $fp = fopen("$nombreFich", "a");
    fwrite($fp, $valor1.PHP_EOL);
    fclose($fp);
} 


function rellenarArrayFichero($nombre){

    $archivo = fopen($nombre, "r");
    $arra=array();
    while (!feof($archivo)){
        //$arra[]= fgets($archivo);
        array_push($arra,fgets($archivo));
    }
    fclose($archivo);
    array_pop($arra);
    return $arra;
}

function  mostrarArray($arrayContenido){
    print_r($arrayContenido);

}




function validarFormulario($importe){
    
    if (empty($importe)){
        echo "<p class='azul'>* Escribe el importe </p>";
    } else{
        if (!is_numeric($importe)){
            echo "<p class='azul'>* El importe debe ser un numero</p>";
        }
        
    }

} //fin de validar
?>

