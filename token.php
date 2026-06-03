<?php 
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];

    // Verificar si el correo existe en la base de datos
    $stmt = $conn->prepare("SELECT id FROM login1 WHERE username = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($user_id);
        $stmt->fetch();

        // Generar una nueva contraseña segura
        $new_password = bin2hex(random_bytes(4));  // 8 caracteres aleatorios
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        // Actualizar la contraseña en la base de datos
        $stmt_update = $conn->prepare("UPDATE login1 SET password = ? WHERE id = ?");
        $stmt_update->bind_param("si", $hashed_password, $user_id);
        $stmt_update->execute();
        
        // Mostrar la nueva contraseña al usuario en un mensaje flotante
        echo "<script>alert('Tu nueva contraseña es: $new_password');</script>";
    } else {
        // Mostrar un mensaje de error si el correo no se encuentra
        echo "<script>alert('El correo ingresado no se encuentra en nuestros registros.');</script>";
    }

    $stmt->close();
    $stmt_update->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña</title>
    <style>
        /* Estilos CSS */
        html, body {
            height: 100vh;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-image: url("http://localhost/pagi2/image/medio.png");
            background-color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #recuperar-container {
            width: 500px;
            padding: 20px;
            background-color: #e6fff2;; /* Verde pastel semitransparente */
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        #recuperar-header h2, #recuperar-body p, #recuperar-footer a {
            color: #000; /* Letra negra */
        }

        #recuperar-header {
            text-align: center;
            margin-bottom: 40px;
        }

        #recuperar-header h2 {
            font-weight: 600;
            margin-bottom: 10px;
        }

        #recuperar-header p {
            font-size: 20px;
        }

        #recuperar-body input[type="email"] {
            width:95%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 8px;
            background-color: #ffffff; /* Verde pastel semitransparente */
            color: #000;
            font-size: 16px;
            margin-bottom: 20px;
            transition: background-color 0.3s ease;
        }

        #recuperar-body input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #00f279; /* Verde  */
            border: none;
            color: #000;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        #recuperar-body input[type="submit"]:hover {
            background-color: #fdcfc1;
        }

        #recuperar-footer {
            text-align: center;
            margin-top: 20px;
        }

        #recuperar-footer a {
            text-decoration: none;
            font-weight: 600;
            color: #ffffff;
            background-color: #006600;
            padding: 10px 20px;
            border-radius: 8px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        #recuperar-footer a:hover {
            background-color: #006600;;
        }
    </style>
</head>
<body>
    <div id="recuperar-container">
        <div id="recuperar-header">
            <h2>Recuperar Contraseña</h2>
            <p>Introduce tu correo electrónico para recuperar tu contraseña.</p>
        </div>
        <div id="recuperar-body">
            <form action="" method="post">
                <input type="email" name="email" placeholder="Correo electrónico" required>
                <input type="submit" value="Recuperar contraseña">
            </form>
        </div>
        <div id="recuperar-footer">
            <a href="http://localhost/pagi2/index.php" class="close-btn">Inicio sesión</a>
        </div>
    </div>
</body>
</html>
