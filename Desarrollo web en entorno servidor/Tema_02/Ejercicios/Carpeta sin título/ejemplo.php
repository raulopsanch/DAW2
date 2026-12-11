<?php
$intentos = 0;
$maxIntentos = 3;

do {
    $intentos++;
    echo "Intento de conexión número: {$intentos} <br />";
} while ($intentos < $maxIntentos);
echo "<br />";
?>

<?php
$suma = 0;
echo "<br />";
for ($i = 2; $i <= 10; $i += 2) {
    $suma += $i;
    echo "Sumando {$i}, total acumulado: {$suma} <br />";
}

echo "Suma final de pares: {$suma}<br />";
echo "<br />";
?>

<?php
for ($i = 1; $i <= 6; $i++) {
    if ($i === 3) {
        echo "Número 3 omitido.<br />";
        continue; // Salta a la siguiente iteración
    }

    if ($i === 5) {
        echo "Bucle detenido en el número 5.<br />";
        break; // Cancela el bucle por completo
    }

    echo "Procesando número: {$i}<br />";
}
echo "<br />";
echo "<br />";
?>



<?php
$productos = [
    ["nombre" => "Laptop", "precio" => 850, "disponible" => true],
    ["nombre" => "Teclado", "precio" => 45, "disponible" => false],
    ["nombre" => "Monitor", "precio" => 200, "disponible" => true],
];
?>

<ul>
    <?php foreach ($productos as $item): ?>
        <?php if ($item['disponible']): ?>
            <li><strong><?= $item['nombre'] ?></strong> - $<?= $item['precio'] ?></li>
        <?php endif; ?>
    <?php endforeach; ?>
</ul>
<?php echo "<br />"; ?>
<?php echo "<br />"; ?>


<?php
$elementos = ["A", "B", "C", "D", "E"];

for ($i = 0, $j = count($elementos) - 1; $i <= $j; $i++, $j--) {
    echo "Frente: {$elementos[$i]} | Reverso: {$elementos[$j]}<br />";
}
?>

<?php echo "<br />"; ?>
<?php echo "<br />"; ?>


