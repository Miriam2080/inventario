<?php

$conexion = null;
$correctas = 0;
$fallidas = 0;

function comprobar($descripcion, $resultado)
{
    global $correctas, $fallidas;

    if ($resultado) {
        echo "PASS - $descripcion" . PHP_EOL;
        $correctas++;
    } else {
        echo "FAIL - $descripcion" . PHP_EOL;
        $fallidas++;
    }
}

try {
    require __DIR__ . '/conexion_pruebas.php';

    echo "Conexion exitosa a la base de datos." . PHP_EOL;

    $conexion->beginTransaction();

    echo PHP_EOL;
    echo "----- PRUEBAS DE INTEGRACION -----" . PHP_EOL;

    // PRUEBA 1: Registrar producto con precio.
    $consulta = $conexion->prepare(
        'INSERT INTO productos (nombre, cantidad, precio)
         VALUES (:nombre, :cantidad, :precio)'
    );

    $consulta->execute([
        'nombre' => 'Producto de prueba',
        'cantidad' => 10,
        'precio' => '50.00'
    ]);

    $id = $conexion->lastInsertId();

    comprobar(
        'PI-01: Registrar producto con precio',
        (int) $id > 0 && $consulta->rowCount() === 1
    );

    // PRUEBA 2: Consultar los datos registrados.
    $consulta = $conexion->prepare(
        'SELECT nombre, cantidad, precio
         FROM productos WHERE id = :id'
    );

    $consulta->execute(['id' => $id]);

    $producto = $consulta->fetch();

    comprobar(
        'PI-02: Consultar producto y verificar precio',
        $producto !== false &&
        $producto['nombre'] === 'Producto de prueba' &&
        (int) $producto['cantidad'] === 10 &&
        (string) $producto['precio'] === '50.00'
    );

    // PRUEBA 3: Actualizar el precio.
    $consulta = $conexion->prepare(
        'UPDATE productos SET precio = :precio
         WHERE id = :id'
    );

    $consulta->execute([
        'precio' => '75.00',
        'id' => $id
    ]);

    $consulta = $conexion->prepare(
        'SELECT precio FROM productos WHERE id = :id'
    );

    $consulta->execute(['id' => $id]);

    comprobar(
        'PI-03: Actualizar precio del producto',
        (string) $consulta->fetchColumn() === '75.00'
    );

    // PRUEBA 4: Almacenar un precio decimal.
    $consulta = $conexion->prepare(
        'UPDATE productos SET precio = :precio
         WHERE id = :id'
    );

    $consulta->execute([
        'precio' => '99.99',
        'id' => $id
    ]);

    $consulta = $conexion->prepare(
        'SELECT precio FROM productos WHERE id = :id'
    );

    $consulta->execute(['id' => $id]);

    comprobar(
        'PI-04: Almacenar precio con dos decimales',
        (string) $consulta->fetchColumn() === '99.99'
    );

    // PRUEBA 5: Eliminar el producto registrado.
    $consulta = $conexion->prepare(
        'DELETE FROM productos WHERE id = :id'
    );

    $consulta->execute(['id' => $id]);

    $eliminados = $consulta->rowCount();

    $consulta = $conexion->prepare(
        'SELECT COUNT(*) FROM productos WHERE id = :id'
    );

    $consulta->execute(['id' => $id]);

    comprobar(
        'PI-05: Eliminar producto con precio',
        $eliminados === 1 &&
        (int) $consulta->fetchColumn() === 0
    );

} catch (Throwable $error) {

    echo "ERROR: " . $error->getMessage() . PHP_EOL;
    $fallidas++;

} finally {

    if ($conexion !== null && $conexion->inTransaction()) {
        $conexion->rollBack();

        echo PHP_EOL;
        echo "Limpieza: transaccion revertida." . PHP_EOL;
    }
}

echo PHP_EOL;
echo "------- RESUMEN -------" . PHP_EOL;
echo "Total ejecutadas: " . ($correctas + $fallidas) . PHP_EOL;
echo "Correctas: $correctas" . PHP_EOL;
echo "Fallidas: $fallidas" . PHP_EOL;

exit($fallidas === 0 && $correctas === 5 ? 0 : 1);