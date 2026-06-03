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

// Obtener los productos del carrito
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

// Guardar los productos pagados en la base de datos y mostrar ventana flotante
$pago_realizado = false;
if (isset($_GET['pago'])) {
    $metodo_pago = $_GET['pago'];
    $fecha = date('Y-m-d H:i:s'); // Obtener la fecha actual

    foreach ($productos as $producto) {
        $producto_id = $producto['id'];
        $cantidad = $producto['cantidad'];
        $precio = $producto['precio'];

        // Insertar en la tabla de pagos
        $sql_pago = "INSERT INTO pagos (producto_id, cantidad, precio, fecha, metodo_pago) 
                     VALUES ('$producto_id', '$cantidad', '$precio', '$fecha', '$metodo_pago')";
        $conn->query($sql_pago);
    }

    $pago_realizado = true;

    // Limpiar el carrito después del pago
    unset($_SESSION['carrito']);
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago en Línea</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-image: url("http://localhost/pagi2/image/medio.png");
            background-size: cover;
            background-position: center;
            color: #004d40;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            padding: 0;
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
            max-width: 600px;
            width: 90%;
            background: rgba(240, 255, 240, 0.85);
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 30px;
            text-align: center;
        }

        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .logo img {
            max-width: 200px;
            height: auto;
        }

        h1, h4 {
            text-align: center;
            color: #004d40;
        }

        .list-group-item {
            background-color: rgba(255, 255, 255, 0.8);
            border: none;
            color: #004d40;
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

        .popup {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: rgba(240, 255, 240, 0.95);
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            padding: 30px;
            z-index: 1000;
            text-align: center;
        }

        .popup.active {
            display: block;
        }

        .cta-button {
            background-color: #76c7c0;
            border-color: #76c7c0;
            color: white;
            padding: 10px 20px;
            font-weight: bold;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .cta-button:hover {
            background-color: #5ba39e;
        }

        #close-popup {
            margin-top: 15px;
        }
    </style>
</head>
<body>

<!-- Enlace al inicio -->
<div>
    <a href="http://localhost/pagi2/pagina_principal.php" class="inicio-link">Inicio</a>
</div>

<div class="container">
    <div class="logo">
        <img src="http://localhost/pagi2/image/Logo1.png" alt="Logo de la empresa">
    </div>
    <h1>Pago en Línea</h1>
    <?php if (!empty($productos)): ?>
        <ul class="list-group mb-4">
            <?php foreach ($productos as $producto): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <?php echo $producto['nombre']; ?> - $<?php echo number_format($producto['precio'], 2); ?>
                    <div>
                        <span class="badge badge-primary">Cantidad: <?php echo $producto['cantidad']; ?></span>
                        <span class="badge badge-success">Subtotal: $<?php echo number_format($producto['subtotal'], 2); ?></span>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
        <div class="text-center">
            <h4>Total: $<?php echo number_format($total, 2); ?></h4>
            <a href="?pago=PSE" class="btn btn-primary mr-2">Pagar por PSE</a>
            <a href="?pago=Efecty" class="btn btn-success">Pagar Efecty</a>
        </div>
    <?php else: ?>
        <p>No hay productos en el carrito.</p>
    <?php endif; ?>
</div>

<!-- Ventana flotante -->
<div id="popup" class="popup">
    <h4>Su factura electrónica será enviada al correo registrado.</h4>
    <a href="encuesta.php" class="cta-button">Contestar Encuesta</a>
    <br>
    <button id="close-popup" class="btn btn-secondary">Cerrar</button>
</div>

<script>
    // Mostrar la ventana flotante si se realizó el pago
    <?php if ($pago_realizado): ?>
        document.getElementById('popup').classList.add('active');
    <?php endif; ?>

    // Redirigir a la página principal al hacer clic en "Cerrar"
    document.getElementById('close-popup').onclick = function() {
        window.location.href = 'http://localhost/pagi2/pagina_principal.php'; // Redirige a la página principal
    };
</script>

</body>
</html>
