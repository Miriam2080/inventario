
<?php

require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/src/validaciones.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

//Obtener los datos del formulario
$nombre = $_POST['nombre'] ?? '';
$cantidad = $_POST['cantidad'] ?? '';
$precio = $_POST['precio'] ?? '';

// Comprobar que los datos tengan el tipo esperado
if (!is_string($nombre) || !is_string($cantidad) || !is_string($precio)) {
    $_SESSION['error'] = 'Los datos enviados no son válidos.';
    $_SESSION['old'] = [
        'nombre' => is_string($nombre) ? $nombre : '',
        'cantidad' => is_string($cantidad) ? $cantidad : '',
        'precio' => is_string($precio) ? $precio : ''
    ];
    header('Location: index.php?estado=incompleto');
    exit;
}

// Eliminar espacios innecesarios
$nombre = trim($nombre);
$cantidad = trim($cantidad);
$precio = trim($precio);

$redirigirConError = static function (string $mensaje) use ($nombre, $cantidad, $precio): void {
    $_SESSION['error'] = $mensaje;
    $_SESSION['old'] = [
        'nombre' => $nombre,
        'cantidad' => $cantidad,
        'precio' => $precio
    ];
    header('Location: index.php');
    exit;
};

// Verificar campos vacíos
if ($nombre === '' || $cantidad === '' || $precio === '') {
    $redirigirConError('Debe completar todos los campos.');
}

// Validar el nombre del producto
if (!validarNombreProducto($nombre)) {
    $redirigirConError('El nombre debe tener entre 3 y 50 caracteres.');
}

// Validar la cantidad
if (!validarCantidadProducto($cantidad)) {
    $redirigirConError('La cantidad debe ser un entero entre 1 y 2147483647.');
}

if (!validarPrecioProducto($precio)) {
    $redirigirConError('El precio debe ser mayor a cero y tener hasta dos decimales, sin exceder $99,999,999.99.');
}

try {
    $sentencia = $conexion->prepare(
        'INSERT INTO productos (nombre, cantidad, precio)
         VALUES (:nombre, :cantidad, :precio)'
    );
    $sentencia->execute([
        'nombre' => $nombre,
        'cantidad' => (int) $cantidad,
        'precio' => $precio
    ]);
} catch (PDOException $error) {
    error_log('Error al registrar producto: ' . $error->getMessage());
    header('Location: index.php?estado=error_bd');
    exit;
}

header('Location: index.php?estado=guardado');
exit;
