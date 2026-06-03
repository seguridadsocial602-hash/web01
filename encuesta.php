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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $q1 = $_POST['q1'] ?? '';
    $q2 = $_POST['q2'] ?? '';
    $q3 = $_POST['q3'] ?? '';

    // Validar que todas las preguntas han sido respondidas
    if ($q1 && $q2 && $q3) {
        $stmt = $conn->prepare("INSERT INTO respuestas (q1, q2, q3) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $q1, $q2, $q3);
        
        if ($stmt->execute()) {
            echo "<script>
                alert('Gracias por completar la encuesta. Tu opinión es muy importante para nosotros.');
                window.location.href = 'pagina_principal.php';
                 </script>";
        } else {
            echo "<script>
                alert('Hubo un error al guardar tus respuestas. Por favor, intenta de nuevo.');
                window.location.href = 'pagina_principal.php'; 
            </script>";
        }
        
        $stmt->close();
    } else {
        echo "<script>alert('Por favor, responde todas las preguntas.');</script>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Encuesta de productos</title>
    <style>
        /* Estilos generales */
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

        .container {
            width: 90%;
            max-width: 450px;
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            padding: 20px;
            text-align: center;
        }

        .logo {
            width: 150px;
            display: block;
            margin: 0 auto 20px auto;
        }

        h1 {
            color: #256029;
            margin-bottom: 10px;
        }

        h2 {
            color: #3e8f47;
            background-color: #d4e9d4;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        h4 {
            color: #497749;
            margin-bottom: 20px;
        }

        form {
            background-color: #f5fdf5;
            border-radius: 10px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        .question {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: bold;
            color: #2f5d32;
            margin-bottom: 10px;
        }

        .options {
            display: flex;
            justify-content: space-around;
            align-items: center;
        }

        .option {
            text-align: center;
        }

        .option label {
            display: flex;
            flex-direction: column;
            align-items: center;
            cursor: pointer;
        }

        .option input {
            margin-bottom: 10px;
        }

        .option img {
            width: 50px;
            height: 50px;
        }

        #submit {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 5px;
            background-color: #3e8f47;
            color: #ffffff;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        #submit:hover {
            background-color: #2f6c35;
        }
    </style>
</head>
<body>
    <div class="container">
        <img src="http://localhost/pagi2/image/Logo1.png" alt="Logo" class="logo">
        <h1>Productos Unión Activa</h1>
        <h2>¡Gracias por su compra!</h2>
        <h4>Nos gustaría saber su opinión sobre los productos.</h4>
        <form id="survey-form" method="POST" action="">
            <div class="question">
                <label for="q1">¿El proceso de pago fue eficiente y rápido?</label>
                <div class="options">
                    <div class="option">
                        <input type="radio" name="q1" value="Muy satisfecho" id="q1-1" required>
                        <label for="q1-1">
                            <img src="http://localhost/pagi2/image/C1.png" alt="Muy satisfecho">
                            Muy satisfecho
                        </label>
                    </div>
                    <div class="option">
                        <input type="radio" name="q1" value="Satisfecho" id="q1-2">
                        <label for="q1-2">
                            <img src="http://localhost/pagi2/image/C2.png" alt="Satisfecho">
                            Satisfecho
                        </label>
                    </div>
                    <div class="option">
                        <input type="radio" name="q1" value="Poco satisfecho" id="q1-3">
                        <label for="q1-3">
                            <img src="http://localhost/pagi2/image/C3.png" alt="Poco satisfecho">
                            Poco satisfecho
                        </label>
                    </div>
                </div>
            </div>

            <div class="question">
                <label for="q2">¿Recomendaría este medio para realizar compras?</label>
                <div class="options">
                    <div class="option">
                        <input type="radio" name="q2" value="Muy satisfecho" id="q2-1" required>
                        <label for="q2-1">
                            <img src="http://localhost/pagi2/image/C1.png" alt="Muy satisfecho">
                            Muy satisfecho
                        </label>
                    </div>
                    <div class="option">
                        <input type="radio" name="q2" value="Satisfecho" id="q2-2">
                        <label for="q2-2">
                            <img src="http://localhost/pagi2/image/C2.png" alt="Satisfecho">
                            Satisfecho
                        </label>
                    </div>
                    <div class="option">
                        <input type="radio" name="q2" value="Poco satisfecho" id="q2-3">
                        <label for="q2-3">
                            <img src="http://localhost/pagi2/image/C3.png" alt="Poco satisfecho">
                            Poco satisfecho
                        </label>
                    </div>
                </div>
            </div>

            <div class="question">
                <label for="q3">¿Recomendaría nuestros productos?</label>
                <div class="options">
                    <div class="option">
                        <input type="radio" name="q3" value="Muy satisfecho" id="q3-1" required>
                        <label for="q3-1">
                            <img src="http://localhost/pagi2/image/C1.png" alt="Muy satisfecho">
                            Muy satisfecho
                        </label>
                    </div>
                    <div class="option">
                        <input type="radio" name="q3" value="Satisfecho" id="q3-2">
                        <label for="q3-2">
                            <img src="http://localhost/pagi2/image/C2.png" alt="Satisfecho">
                            Satisfecho
                        </label>
                    </div>
                    <div class="option">
                        <input type="radio" name="q3" value="Poco satisfecho" id="q3-3">
                        <label for="q3-3">
                            <img src="http://localhost/pagi2/image/C3.png" alt="Poco satisfecho">
                            Poco satisfecho
                        </label>
                    </div>
                </div>
            </div>

            <button type="submit" id="submit">Enviar encuesta</button>
        </form>
    </div>
</body>
</html>
