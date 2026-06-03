<?php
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

// Procesar el formulario cuando se envíe
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $correo = $conn->real_escape_string($_POST['correo']);
    $mensaje = $conn->real_escape_string($_POST['mensaje']);
    $sql = "INSERT INTO contactos (nombre, correo, mensaje) VALUES ('$nombre', '$correo', '$mensaje')";
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Mensaje enviado con éxito');</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #e8f5e9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            padding: 0;
            background-image: url("http://localhost/pagi2/image/medio.png");
            background-size: cover;
            background-position: center;
            box-sizing: border-box;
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
        .inicio-link:hover {
            background-color: #333;
        }
        .container {
            width: 90%;
            height: 90%;
            max-width: 500px;
            background-color: rgba(240, 255, 240, 0.85);
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px 30px;
            text-align: center;
            margin-top: 50px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .logo {
            display: block;
            margin: 0 auto 10px;
            max-width: 120px;
        }
        h1 {
            color: #2e7d32;
            margin-bottom: 10px;
        }
        .form-group label {
            color: #388e3c;
            font-weight: bold;
        }
        .form-group input, .form-group textarea {
            width: 100%;
            padding: 8px;
            border: 2px solid #81c784;
            border-radius: 5px;
            margin-bottom: 10px;
            font-size: 14px;
        }
        .btn-success {
            background-color: #388e3c;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            font-size: 14px;
            color: white;
            cursor: pointer;
        }
        .btn-success:hover {
            background-color: #2e7d32;
        }
        .contact-info {
            text-align: left;
            margin-top: 20px;
            width: 100%;
        }
        .contact-info p {
            margin: 0;
            color: #2e7d32;
            font-weight: bold;
        }
        /* Estilos responsivos */
        @media (max-width: 768px) {
            .container {
                width: 80%;
                padding: 20px;
            }
            .logo {
                max-width: 80px;
            }
            h1 {
                font-size: 1.2rem;
                margin-bottom: 10px;
            }
            .form-group input, .form-group textarea {
                font-size: 12px;
                padding: 6px;
            }
            .btn-success {
                font-size: 12px;
                padding: 6px 10px;
            }
            .contact-info {
                font-size: 12px;
            }
        }
        @media (max-width: 480px) {
            .container {
                width: 100%;
                padding: 10px;
            }
            .logo {
                max-width: 60px;
            }
            h1 {
                font-size: 1rem;
                margin-bottom: 5px;
            }
            .form-group input, .form-group textarea {
                font-size: 10px;
                padding: 4px;
            }
            .btn-success {
                font-size: 10px;
                padding: 4px 8px;
            }
            .contact-info {
                font-size: 10px;
            }
        }
    </style>
</head>
<body>
    <a href="http://localhost/pagi2/pagina_principal.php" class="inicio-link">Inicio</a>
    <div class="container">
        <img src="http://localhost/pagi2/image/Logo1.png" alt="Logo" class="logo">
        <h1>Contáctanos Aquí</h1>
        <form method="post" action="">
            <div class="form-group">
                <label for="nombre">Nombre Completo</label>
                <input type="text" id="nombre" name="nombre" required>
            </div>
            <div class="form-group">
                <label for="correo">Correo Electrónico</label>
                <input type="email" id="correo" name="correo" required>
            </div>
            <div class="form-group">
                <label for="mensaje">Mensaje</label>
                <textarea id="mensaje" name="mensaje" rows="5" required></textarea>
            </div>
            <button type="submit" class="btn btn-success">Enviar Mensaje</button>
        </form>
        <div class="contact-info">
            <p>Dirección: Calle 16 # 36 - 88</p>
            <p>Barrio: Ciudad Verde Soacha</p>
            <p>Correo: unionactivasas@hotmail.com</p>
            <p>Teléfono: +57 601 3389945</p>
        </div>
    </div>
</body>
</html>
