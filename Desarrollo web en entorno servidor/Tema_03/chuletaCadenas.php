<?php
echo "<h2>Chuleta rápida de funciones de string en PHP (2025)</h2>";

$funciones = [
    ["strlen(\$str)", "Longitud de la cadena", 'strlen("Hola")', strlen("Hola")],
    ["strtoupper(\$str)", "Convierte a MAYÚSCULAS", 'strtoupper("hola")', strtoupper("hola")],
    ["strtolower(\$str)", "Convierte a minúsculas", 'strtolower("HOLA")', strtolower("HOLA")],
    ["ucfirst(\$str)", "Primera letra en mayúscula", 'ucfirst("hola mundo")', ucfirst("hola mundo")],
    ["ucwords(\$str)", "Primera letra de cada palabra", 'ucwords("hola mundo")', ucwords("hola mundo")],
    ["trim(\$str)", "Quita espacios al inicio y final", 'trim(" hola ")', trim(" hola ")],
    ["substr(\$str, ini, len)", "Extrae parte de la cadena", 'substr("Hola Mundo", 0, 4)', substr("Hola Mundo", 0, 4)],
    ["strpos(\$str, busca)", "Posición de texto (primera vez)", 'strpos("Hola", "l")', strpos("Hola", "l")],
    ["str_replace(b, r, s)", "Reemplaza texto", 'str_replace("Mundo","PHP","Hola Mundo")', str_replace("Mundo", "PHP", "Hola Mundo")],
    ["explode(sep, str)", "Divide texto en array", 'explode(",", "rojo,verde,azul")', implode(", ", explode(",", "rojo,verde,azul"))],
    ["implode(sep, arr)", "Une array en string", 'implode("-", ["rojo","verde"])', implode("-", ["rojo","verde"])],
    ["strrev(\$str)", "Invierte la cadena", 'strrev("Hola")', strrev("Hola")],
    ["strcmp(a,b)", "Compara cadenas (sensible)", 'strcmp("a","A")', strcmp("a", "A")],
    ["strcasecmp(a,b)", "Compara sin mayúsculas", 'strcasecmp("a","A")', strcasecmp("a", "A")],
    ["nl2br(\$str)", "Convierte \\n en <br>", 'nl2br("Hola\\nMundo")', nl2br("Hola\nMundo")],
    ["number_format(n,2,',','.')", "Formatea números", 'number_format(1234.5,2,",",".")', number_format(1234.5, 2, ",", ".")],
];

echo "<table border='1' cellpadding='6' cellspacing='0' style='border-collapse: collapse; font-family: Arial;'>";
echo "<tr style='background-color: #f2f2f2; font-weight: bold;'>
        <th>Función</th>
        <th>Descripción</th>
        <th>Ejemplo</th>
        <th>Resultado</th>
      </tr>";

foreach ($funciones as $f) {
    echo "<tr>";
    echo "<td><code>{$f[0]}</code></td>";
    echo "<td>{$f[1]}</td>";
    echo "<td><code>{$f[2]}</code></td>";
    echo "<td>{$f[3]}</td>";
    echo "</tr>";
}

echo "</table>";
?>
