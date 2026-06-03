<?php
session_start();

// Conectar a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tienda1";

$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Función para agregar o actualizar productos en el carrito
if (isset($_POST['agregar'])) {
    $id = $_POST['producto_id'];
    $cantidad = isset($_POST['cantidad']) ? (int)$_POST['cantidad'] : 1;

    if (!isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = array();
    }

    if (isset($_SESSION['carrito'][$id])) {
        $_SESSION['carrito'][$id] += $cantidad;
    } else {
        $_SESSION['carrito'][$id] = $cantidad;
    }

    header("Location: carro.php");
    exit();
}

// Función para eliminar productos del carrito
if (isset($_POST['eliminar'])) {
    $id = $_POST['producto_id'];
    unset($_SESSION['carrito'][$id]);
    header("Location: carro.php");
    exit();
}

$productos = array();
$total = 0;

if (isset($_SESSION['carrito']) && count($_SESSION['carrito']) > 0) {
    $ids = implode(',', array_keys($_SESSION['carrito']));
    $sql = "SELECT * FROM productos WHERE id IN ($ids)";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $row['cantidad'] = $_SESSION['carrito'][$row['id']];
            $row['subtotal'] = $row['precio'] * $row['cantidad'];
            $productos[] = $row;
            $total += $row['subtotal'];
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url("http://localhost/pagi2/image/medio.png");
            background-size: cover;
            background-position: center;
            color: #2f4f4f;
            font-family: Arial, sans-serif;
        }
        .inicio-link {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: black;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
        }

        .container {
            background-color: rgba(240, 255, 240, 0.8); /* Fondo verde translúcido */
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            color: #004d40;
            max-width: 700px;
            margin-top: 40px;
        }
        .logo {
            width: 200px;
            display: block;
            margin: 0 auto 20px;
        }
        h1 {
            text-align: center;
            color: #004d40;
        }
        .list-group-item {
            background-color: rgba(255, 255, 255, 0.8);
            border: none;
            color: #2f4f4f;
        }
        .btn-primary, .btn-success {
            background-color: #004d40;
            border-color: #004d40;
        }
        .btn-danger {
            background-color: #c0392b;
            border-color: #c0392b;
        }
        .btn-primary:hover, .btn-success:hover, .btn-danger:hover {
            opacity: 0.8;
        }
        .quantity-input {
            width: 60px;
            text-align: center;
        }
    </style>
</head>
<body>
<div>
    <a href="http://localhost/pagi2/pagina_principal.php" class="inicio-link">Inicio</a>
    </div>

    <div class="container">
        <img src="http://localhost/pagi2/image/Logo1.png" alt="Logo" class="logo">
        <h1>Carrito de Compras</h1>
        <?php if (!empty($productos)): ?>
            <ul class="list-group mb-4">
                <?php foreach ($productos as $producto): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <?php echo $producto['nombre']; ?> - $<?php echo number_format($producto['precio'], 2); ?> 
                        <div>
                            <form method="post" class="mb-0 d-inline">
                                <input type="hidden" name="producto_id" value="<?php echo $producto['id']; ?>">
                                <input type="number" name="cantidad" value="<?php echo $producto['cantidad']; ?>" class="quantity-input" min="1">
                                <button type="submit" name="agregar" class="btn btn-primary btn-sm">Adicionar</button>
                            </form>
                            <form method="post" class="mb-0 d-inline">
                                <input type="hidden" name="producto_id" value="<?php echo $producto['id']; ?>">
                                <button type="submit" name="eliminar" class="btn btn-danger btn-sm">Eliminar</button>
                            </form>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="text-center">
                <h4>Total: $<?php echo number_format($total, 2); ?></h4>
                <a href="http://localhost/pagi2/PRODU.php" class="btn btn-primary mr-2">Seguir Comprando</a>
                <a href="pagos.php" class="btn btn-success">Ir a Pagar</a>
            </div>
        <?php else: ?>
            <p class="text-center">Tu carrito está vacío.</p>
            <div class="text-center">
                <a href="http://localhost/pagi2/PRODU.php" class="btn btn-primary">Seguir Comprando</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
