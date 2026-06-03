<?php 
session_start(); // Iniciar sesión

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener los datos del formulario
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Proteger contra SQL injection y sanitizar los datos
    $username = $conn->real_escape_string(trim($username));

    // Consultar si el usuario existe en la tabla 'usuarios' y obtener la contraseña guardada
    $stmt = $conn->prepare("SELECT id, password FROM login1 WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($user_id, $hashed_password);
        $stmt->fetch();

        // Verificar la contraseña ingresada con la almacenada
        if (password_verify($password, $hashed_password)) {
            $_SESSION['username'] = $username;
            echo "<script>alert('Inicio de sesión exitoso.');</script>";
            header("Location: productos.php");
            exit();
        } else {
            echo "<script>alert('Contraseña incorrecta.');</script>";
        }
    } else {
        // Si el usuario no existe en login1, intentar guardarlo
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt_insert = $conn->prepare("INSERT INTO login1 (username, password) VALUES (?, ?)");
        $stmt_insert->bind_param("ss", $username, $hashed_password);

        if ($stmt_insert->execute()) {
            $_SESSION['username'] = $username;
            echo "<script>alert('Usuario registrado y sesión iniciada exitosamente.');</script>";
            header("Location: productos.php");
            exit();
        } else {
            echo "<script>alert('Error al guardar el usuario.');</script>";
        }

        $stmt_insert->close();
    }

    // Cerrar la declaración y la conexión
    $stmt->close();
    $conn->close();

    if(isset($_POST['recovery_email'])){
        $recovery_email = $_POST['recovery_email'];
        
        // Consultar si el correo electrónico existe en la tabla 'usuarios'
        $stmt = $conn->prepare("SELECT id, password FROM login1 WHERE email = ?");
        $stmt->bind_param("s", $recovery_email);
        $stmt->execute();
        $stmt->store_result();
    
        if ($stmt->num_rows > 0) {
            $stmt->bind_result($user_id, $hashed_password);
            $stmt->fetch();
    
            // Generar un token de recuperación aleatorio
            $token = bin2hex(random_bytes(16));
    
            // Actualizar la tabla 'login1' con el token de recuperación
            $stmt_update = $conn->prepare("UPDATE login1 SET recovery_token = ? WHERE email = ?");
            $stmt_update->bind_param("ss", $token, $recovery_email);
            $stmt_update->execute();
    
            // Enviar un correo electrónico al usuario con el token de recuperación
            $to = $recovery_email;
            $subject = 'Recuperación de contraseña';
            $message = "Para recuperar tu contraseña, haz clic en el siguiente enlace: http://localhost/pagi2/recuperar.php?token=$token";
            $headers = "From: info@pagi2.com" . "\r\n" .
                      "Reply-To: info@pagi2.com" . "\r\n" .
                      "X-Mailer: PHP/" . phpversion();
            mail($to, $subject, $message, $headers);
    
            // Mostrar un mensaje de éxito
            echo "<script>alert('Se ha enviado un correo electrónico con instrucciones para recuperar tu contraseña.');</script>";
        } else {
            // Mostrar un mensaje de error si el correo electrónico no existe
            echo "<script>alert('El correo electrónico no existe en nuestro sistema.');</script>";
        }
    
        $stmt->close();
        $stmt_update->close();
    }

}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio de Sesión</title>
    <style>
        /* Estilos CSS */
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

        .login-container {
            background-color: #d7ecd7;
            padding: 30px 40px;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 320px;
            max-width: 90%;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .login-container:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 8px rgba(0, 0, 0, 0);
        }

        .logo {
            width: 200px;
            margin-bottom: 10px;
        }

        h3 {
            margin-bottom: 25px;
            color: #2b7340;
            font-weight: 600;
        }

        .input-box {
            margin-bottom: 30px;
            text-align: left;
        }

        .input-box input {
            width: 100%;
            padding: 12px;
            border: 3px solid #dbf1d6;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .input-box input:focus {
            border-color: #327234;
            box-shadow: 0 0 5px rgba(76, 100, 80, 0.5);
            outline: none;
        }

        .input-box input#username:focus::before {
            content: 'Por favor, ingrese su correo electrónico.';
            display: block;
            color: #888;
            font-size: 12px;
            margin-bottom: 5px;
        }

        .login-btn {
            width: 100%;
            padding: 12px;
            background-color: #4a7b4c;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .login-btn:hover {
            background-color: #45a049;
            transform: translateY(-2px);
        }

        .no-password-link {
            margin-top: 15px;
            display: block;
            font-size: 14px;
            color: #2b7340;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .no-password-link:hover {
            color: #1e5128;
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 20px 20px;
                width: 100%;
                box-shadow: none;
            }

            .input-box input {
                padding: 10px;
                font-size: 14px;
            }

            .login-btn {
                padding: 10px;
                font-size: 10px;
            }
            .recuperar-container {
            background-color: #d7ecd7;
            padding: 30px 40px;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            text}
        }
    </style>
</head>
<body>
<div>
    <a href="http://localhost/pagi2/pagina_principal.php" class="inicio-link">Inicio</a>
    </div>
    <div class="login-container">
        <img src="http://localhost/pagi2/image/Logo1.png" alt="Logo" class="logo">
        <h3>Iniciar Sesión</h3>
        <form action="" method="post">
            <div class="input-box">
                <label for="username">Correo Electrónico</label>
                <input type="text" id="username" name="username" placeholder="Correo Electrónico" required>
            </div>
            <div class="input-box">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="Contraseña" required>
            </div>
            <button type="submit" class="login-btn">Ingresar</button>
        </form>
        <a href="http://localhost/pagi2/registro.php" class="no-password-link">Si no tienes cuenta puedes hacer clic AQUÍ</a>
        <a href="http://localhost/pagi2/token.php" class="recuperar-container" style="color: red">Recuperar contraseña</a>
    </div>
</body>
</html>