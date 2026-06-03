<?php

session_start();

// Verificar si el carrito está inicializado
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = array();
}

// Obtener el ID del producto y la acción desde la URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$accion = isset($_GET['accion']) ? $_GET['accion'] : 'agregar';
$cantidad = isset($_GET['cantidad']) ? intval($_GET['cantidad']) : 1;

if ($id > 0) {
    switch ($accion) {
        case 'agregar':
            // Añadir el producto al carrito o actualizar la cantidad
            if (isset($_SESSION['carrito'][$id])) {
                $_SESSION['carrito'][$id] += $cantidad;
            } else {
                $_SESSION['carrito'][$id] = $cantidad;
            }
            break;

        case 'eliminar':
            // Eliminar el producto del carrito
            if (isset($_SESSION['carrito'][$id])) {
                unset($_SESSION['carrito'][$id]);
            }
            break;

        case 'adicionar':
            // adicionar la cantidad de un producto
            if (isset($_SESSION['carrito'][$id])) {
                if ($cantidad > 0) {
                    $_SESSION['carrito'][$id] = $cantidad;
                } else {
                    // Si la cantidad es 0, eliminar el producto
                    unset($_SESSION['carrito'][$id]);
                }
            }
            break;

        default:
            // Acción no reconocida, no hacer nada
            break;
    }
}

// Redirigir a la página del carrito
header("Location: ver_carrito.php");
exit();
?>
