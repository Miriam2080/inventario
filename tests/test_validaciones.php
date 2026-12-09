<?php

require_once __DIR__ . '/../src/validaciones.php';

$casosNombre = [
    ['nombre válido: Teclado', 'Teclado', true],
    ['nombre vacío', '', false],
    ['nombre con espacios', '  ', false],
    ['nombre válido: Mouse', 'Mouse', true],
    ['nombre válido: Monitor', 'Monitor', true],
    ['nombre corto', 'ab', false],
    ['nombre límite de 50 caracteres', str_repeat('á', 50), true],
    ['nombre largo de 51 caracteres', str_repeat('á', 51), false],
];

$casosCantidad = [
    ['cantidad válida: 10', '10', true],
    ['cantidad válida: 1', '1', true],
    ['cantidad vacía', '', false],
    ['cantidad con espacios', '  ', false],
    ['cantidad cero', '0', false],
    ['cantidad negativa', '-5', false],
    ['cantidad con letras', 'abc', false],
    ['cantidad decimal', '2.5', false],
    ['cantidad máxima', '2147483647', true],
    ['cantidad fuera de rango SQL', '2147483648', false],
    ['cantidad arreglo', [], false],
    ['cantidad booleana', true, false],
];

$casosPrecio = [
    ['precio entero', '25', true],
    ['precio con dos decimales', '25.50', true],
    ['precio mínimo', '0.01', true],
    ['precio vacío', '', false],
    ['precio cero', '0.00', false],
    ['precio negativo', '-25.50', false],
    ['precio con tres decimales', '25.505', false],
    ['precio con letras', 'abc', false],
    ['precio máximo', '99999999.99', true],
    ['precio fuera de rango', '100000000.00', false],
];

$grupos = [
    ['NOMBRE', 'validarNombreProducto', $casosNombre],
    ['CANTIDAD', 'validarCantidadProducto', $casosCantidad],
    ['PRECIO', 'validarPrecioProducto', $casosPrecio],
];

$correctas = 0;
$fallidas = 0;

foreach ($grupos as [$campo, $validar, $casos]) {
    echo "\n----- PRUEBAS DE $campo -----\n";

    foreach ($casos as [$descripcion, $entrada, $esperado]) {
        $obtenido = $validar($entrada);

        if ($obtenido === $esperado) {
            echo "PASS - $descripcion\n";
            $correctas++;
        } else {
            echo "FAIL - $descripcion\n";
            echo ' Esperado: ' . var_export($esperado, true) . PHP_EOL;
            echo ' Obtenido: ' . var_export($obtenido, true) . PHP_EOL;
            $fallidas++;
        }
    }
}

echo "\n----- PRUEBAS DE IDENTIFICADOR -----\n";

$casosId = [
    ['1', true], ['1.5', false], ['1e2', false], ['0', false],
    ['-1', false], [[], false], ['4294967295', true], ['4294967296', false],
];

foreach ($casosId as [$entrada, $esperado]) {
    if (validarIdProducto($entrada) === $esperado) {
        echo 'PASS - identificador: ' . var_export($entrada, true) . PHP_EOL;
        $correctas++;
    } else {
        echo 'FAIL - identificador: ' . var_export($entrada, true) . PHP_EOL;
        $fallidas++;
    }
}

echo "\n------- RESUMEN -------\n";
echo 'Total: ' . ($correctas + $fallidas) . PHP_EOL;
echo "Correctas: $correctas\n";
echo "Fallidas: $fallidas\n";

exit($fallidas > 0 ? 1 : 0);