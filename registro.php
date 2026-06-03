<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Cuenta</title>
    <link rel="stylesheet" href="http://localhost/pagi2/style.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-image: url("http://localhost/pagi2/image/medio.png");
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .register-container {
            background-color: #d7ecd7;
            padding: 30px 50px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 300px;
            max-width: 90%;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .register-container:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
        }

        .logo {
            width: 150px;
            margin-bottom: 10px;
        }

        h2 {
            margin-bottom: 20px;
            color: #486741;
            font-weight: 700;
        }

        .input-box {
            margin-bottom: 20px;
            text-align: left;
        }

        .input-box input {
            width: 100%;
            padding: 12px;
            border: 1px solid #a4ca9b;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .input-box input:focus {
            border-color: #00796b;
            box-shadow: 0 0 5px rgba(71, 71, 111, 0.5);
            outline: none;
        }

        .register-btn {
            width: 90%;
            padding: 12px;
            background-color: #42716b;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .register-btn:hover {
            background-color: #dee2e9;
            transform: translateY(-2px);
        }

        header {
            position: absolute;
            top: 0;
            width: 100%;
            background-color: #333;
            color: #fff;
            padding: 10px 20px;
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }

        header a {
            color: #fff;
            text-decoration: none;
            background-color: #000;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        header a:hover {
            background-color: #555;
        }

        .centered-container {
            text-align: center;
            padding: 20px;
            border: 1px solid #ddd;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        .centered-container a {
            display: inline-block;
            padding: 10px 20px;
            margin-top: 10px;
            font-size: 18px;
            color: #fff;
            background-color: #3e8b3e;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .centered-container a:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <header>
        <a href="http://localhost/pagi2/pagina_principal.php">Inicio</a>
    </header>
    <div class="register-container">
        <img src="http://localhost/pagi2/image/Logo1.png" alt="Logo" class="logo">
        <h2>Crear Cuenta</h2>
        <form action="" method="post">
            <div class="input-box">
                <label for="cedula">Cédula</label>
                <input type="text" id="cedula" name="cedula" placeholder="Cédula" required>
            </div>
            <div class="input-box">
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre" placeholder="Nombre Completo" required>
            </div>
            <div class="input-box">
                <label for="fecha_nacimiento">Fecha de Nacimiento</label>
                <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" required>
            </div>
            <div class="input-box">
                <label for="email">Correo Electrónico</label>
                <input type="email" id="email" name="email" placeholder="Correo Electrónico" required>
            </div>
            <button type="submit" class="register-btn">Registrarse</button>
        </form>
        <p>Si ya tiene contraseña, haga click <a href="http://localhost/pagi2/index.php">AQUÍ</a>.</p>
    </div>

    <?php
    require 'db.php';

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $cedula = $_POST['cedula'];
        $nombre = $_POST['nombre'];
        $fecha_nacimiento = $_POST['fecha_nacimiento'];
        $email = $_POST['email'];

        // Proteger contra SQL injection
        $cedula = $conn->real_escape_string($cedula);
        $nombre = $conn->real_escape_string($nombre);
        $fecha_nacimiento = $conn->real_escape_string($fecha_nacimiento);
        $email = $conn->real_escape_string($email);

        // Generar contraseña automática
        $password = bin2hex(random_bytes(4)); // 8 caracteres aleatorios
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insertar los datos en la base de datos
        $sql = "INSERT INTO usuarios (cedula, nombre, fecha_nacimiento, email, password)
                VALUES ('$cedula', '$nombre', '$fecha_nacimiento', '$email', '$hashed_password')";

if ($conn->query($sql) === TRUE) {
    echo "
    <div class='floating-message'>
        <div class='floating-content'>
            <p>Cuenta creada exitosamente. Tu contraseña es: $password.</p>
            <a href='http://localhost/pagi2/index.php'>Ir a la página de Inicio de Sesión</a>
        </div>
    </div>
    <style>
        .floating-message {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 9999;
        }
        .floating-content {
            background-color: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 90%;
            width: 300px;
        }
        .floating-content p {
            margin-bottom: 20px;
            font-size: 16px;
            color: #333;
        }
        .floating-content a {
            display: inline-block;
            padding: 10px 20px;
            font-size: 16px;
            color: #fff;
            background-color: #3e8b3e;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .floating-content a:hover {
            background-color: #0056b3;
        }
    </style>
    ";

        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }

        $conn->close();
    }
    ?>
</body>
</html>
