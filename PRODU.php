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

if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    // Insertar o actualizar el carrito
    $sql = "INSERT INTO carrito (product_id, quantity) VALUES ('$product_id', '$quantity') 
            ON DUPLICATE KEY UPDATE quantity = quantity + '$quantity'";

    if ($conn->query($sql) === TRUE) {
        // Redirigir directamente al carrito sin mostrar una alerta
        header("Location: ver_carrito.php");
        exit(); // Asegurarse de que el script se detiene después de la redirección
    } else {
        // Mostrar un mensaje de error si la consulta falla
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Obtener productos de la base de datos
$sql = "SELECT * FROM productos";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body 
        {
            background-image: url("http://localhost/pagi2/image/medio.png");
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
            background-attachment: fixed;
            font-family: Arial, sans-serif;
            color: #333;
        }

        .product-card {
            border: 1px solid #dc2929;
            border-radius: 10px;
            margin: 15px;
            padding: 20px;
            text-align: center;
            background-color: #ffffff;
            transition: transform 0.2s;
        }

        .product-card img {
            max-width: 100%;
            height: auto;
            margin-bottom: 15px;
        }

        .product-card h2 {
            color: #dc2929;
            margin-bottom: 10px;
        }

        .product-card p {
            font-size: 18px;
            color: #666;
            margin-bottom: 20px;
        }

        .cta-button {
            padding: 10px 20px;
            background-color: #1f7231;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            font-size: 16px;
            transition: background-color 0.3s;
        }

        .cta-button:hover {
            background-color: #145322;
        }

        .bg {
            background-color: #f7f7f7;
            padding: 30px 0;
        }

        .enlace {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: black;
            color: white;
            padding: 10px 15px;
            border-radius: 5px;
            text-decoration: none;
        }

        .enlace a {
            color: #c9e7e8;
            text-decoration: none;
        }

        .enlace a:hover {
            text-decoration: underline;
        }

        .user-profile{
            position: fixed;
            top: 10px;
            left: ;: 10px;
            width:250px;
            background-color: #c9e7e8; /* Verde pastel semitransparente */
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
            text-decoration: underline;
        }

    </style>
</head>
<body>
  <!-- Perfil del usuario -->
  <div class="user-profile">
        <h4><?php echo $_SESSION['username']; ?></h4>
        <img src="http://localhost/pagi2/image/C4.png" alt="Mi perfil" id="profile-pic">
        <form action="upload_profile_pic.php" method="post" enctype="multipart/form-data">
        </div>  

    <div class="enlace">
        |  <a href="http://localhost/pagi2/ver_carrito.php">Ver Carrito</a> 
        |  <a href="http://localhost/pagi2/index.php">Cerrar sesión</a> | 
       
    </div>

    <div class="container">
        <div class="text-center my-4">
            <img src="http://localhost/pagi2/image/Logo1.png" alt="Logo de la empresa" width="280">
            <h1 class="my-3" style="color:rgb(220, 204, 184)">P R O D U C T O S</h1>
        </div>

        <div class="bg">
            <div class="row">
                <?php
                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo '<div class="col-md-4">';
                        echo '<div class="product-card">';
                        echo '<img src="http://localhost/pagi2/' . $row["imagen"] . '" alt="' . $row["nombre"] . '">';
                        echo '<h2>' . $row["nombre"] . '</h2>';
                        echo '<p>$' . number_format($row["precio"], 2) . '</p>';
                        echo '<form method="post" action="">';
                        echo '<input type="hidden" name="product_id" value="' . $row["id"] . '">';
                        echo '<label for="quantity">Cantidad:</label>';
                        echo '<input type="number" id="quantity" name="quantity" min="1" value="1" class="form-control mb-3">';
                        echo '<a href="carro.php?id=' . $row["id"] . '" class="cta-button">Ir al Carrito</a>';
                        echo '</form>';
                        echo '</div>';
                        echo '</div>';
                    }
                } else {
                    echo '<p>No hay productos disponibles.</p>';
                }
                $conn->close();
                ?>
            </div>
        </div>
    </div>