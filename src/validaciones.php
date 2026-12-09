
<?php

function validarNombreProducto(string $nombre): bool
{
    $nombre = trim($nombre);

    return mb_strlen($nombre, 'UTF-8') >= 3
        && mb_strlen($nombre, 'UTF-8') <= 50;
}

function validarCantidadProducto($cantidad): bool
{
    if (!is_int($cantidad) && !is_string($cantidad)) {
        return false;
    }

    return filter_var(
        $cantidad,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 2147483647]]
    ) !== false;
}

function validarPrecioProducto($precio): bool
{
    if (!is_string($precio) && !is_int($precio)) {
        return false;
    }

    $precio = (string) $precio;

    if (!preg_match('/\A([0-9]+)(?:\.([0-9]{1,2}))?\z/', $precio, $partes)) {
        return false;
    }

    $parteEntera = ltrim($partes[1], '0');
    $parteEntera = $parteEntera === '' ? '0' : $parteEntera;
    $parteDecimal = $partes[2] ?? '';

    if ($parteEntera === '0' && ($parteDecimal === '' || (int) $parteDecimal === 0)) {
        return false;
    }

    if (strlen($parteEntera) > 8) {
        return false;
    }

    return strlen($parteEntera) < 8 || $parteEntera <= '99999999';
}


function validarIdProducto($id): bool
{
    return (is_string($id) || is_int($id))
        && filter_var($id, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 4294967295]
        ]) !== false;
}
