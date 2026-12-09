<?php

require_once __DIR__ . '/config/conexion.php';
require_once __DIR__ . '/src/validaciones.php';

$id = $_GET['id'] ?? null;

if (!validarIdProducto($id)) {
    header('Location: index.php');
    exit;
}

$consulta = $conexion->prepare(
    'SELECT id, nombre, cantidad, precio
     FROM productos
     WHERE id = ?'
);

$consulta->execute([$id]);

$producto = $consulta->fetch(PDO::FETCH_ASSOC);

if (!$producto) {
    header('Location: index.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Editar producto</title>

    <link rel="stylesheet" href="css/estilos.css">
</head>

<body>

    <header class="encabezado">
        <div class="contenido-encabezado">
            <p class="etiqueta">GPDS</p>
            <h1>EDITAR PRODUCTO</h1>
            <p>Modifica la información del producto</p>
        </div>
    </header>

    <main class="contenedor">

        <section class="tarjeta formulario">

            <h2>Editar producto</h2>

            <p class="descripcion">
                Modifica el nombre, la cantidad o el precio del producto.
            </p>

            <form action="actualizar.php" method="POST">

                <input
                    type="hidden"
                    name="id"
                    value="<?php echo $producto['id']; ?>"
                >

                <div class="campo">
                    <label for="nombre">
                        Nombre del producto
                    </label>

                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        minlength="3"
                        maxlength="50"
                        value="<?php
                        echo htmlspecialchars($producto['nombre']);
                        ?>"
                        required
                    >
                </div>

                <div class="campo">
                    <label for="cantidad">
                        Cantidad
                    </label>

                    <input
                        type="number"
                        id="cantidad"
                        name="cantidad"
                        min="0"
                        max="2147483647"
                        step="1"
                        value="<?php echo $producto['cantidad']; ?>"
                        required
                    >
                </div>

                <div class="campo">
                    <label for="precio">
                        Precio unitario (MXN)
                    </label>

                    <input
                        type="number"
                        id="precio"
                        name="precio"
                        min="0.01"
                        step="0.01"
                        placeholder="Ejemplo: 25.50"
                        value="<?php echo htmlspecialchars((string) ($producto['precio'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>"
                        required
                    >
                </div>

                <button type="submit">
                    Guardar cambios
                </button>
<br>
<br>
                <a href="index.php" class="btn-cancelar">
                    Cancelar
                </a>

            </form>

        </section>

    </main>

</body>
</html>