<?php
include ("12.-funciones.php");

	
   
	


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet"  href="12.-miEstilo2.css">
    <title>Rellenar Archivo</title>
</head>
<body>
<div>
<form action="<?php echo $_SERVER['PHP_SELF'];?> " method="get">
	<h1>Introducir contenido</h1>
	<label for="">Introducir contenido</label>
	<input type="text" name="frmContenido" size="15" placeholder="Teclee el contenido">
	<p>
        <table>
            <tr>
                 <td colspan="2"> <label for="">Desea continuar¿     (S/N)    ?</label> </td>  
            </tr> 
            <tr>
	        <td><input type="submit" value="(Si)" size="4" name="frmSi"></td>
            <td><input type="submit" value="(No)" name="frmNo"></td>
            </tr>
        </table>    
</p>
<?php
if(isset($_REQUEST['frmSi'])){
        echo "grabado";
        escribirWrite("fichero.txt",$_REQUEST["frmContenido"]);
       }
if(isset($_REQUEST['frmNo'])){
        $arrayContenido=rellenarArrayFichero("fichero.txt");
        echo "<pre>";
        mostrarArray($arrayContenido);
        echo "</pre>";
    }
       ?>
</form>

</div>

</body>
</html>