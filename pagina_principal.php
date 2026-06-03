<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>U.A.D 3.0</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url('http://localhost/pagi2/image/medio.png');
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
            background-attachment: fixed;
            color: #ece4df;
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background-color: rgba(0, 0, 0, 0.9);
        }

        .navbar-brand img {
            max-width: 180px;
            margin-right: 20px;
        }

        .navbar-nav .nav-link {
            color: #dae417 !important;
        }

        .navbar-nav .nav-link:hover {
            color: #fff !important;
        }

        .dropdown-menu {
            background-color: rgba(0, 0, 0, 0.8);
            border: none;
        }

        .dropdown-item {
            color: #dae417 !important;
        }

        .dropdown-item:hover {
            background-color: #2c469c;
            color: #fff !important;
        }

        .content {
            padding: 80px 15px;
            text-align: center;
        }

        .content h1, .content h2 {
            margin-bottom: 20px;
            color: #fff;
        }

        .btn-custom {
            padding: 15px 30px;
            border-radius: 10px;
            font-size: larger;
            text-transform: uppercase;
            transition: background-color 0.3s ease, transform 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-custom:hover {
            transform: translateY(-5px);
        }

        .btn-primary-custom {
            background-color: #2c469c;
            color: #ece4df;
        }

        .btn-primary-custom:hover {
            background-color: #1f3470;
        }

        .btn-success-custom {
            background-color: #3e8b3e;
            color: #f4f1ec;
        }

        .btn-success-custom:hover {
            background-color: #2c6232;
        }

        footer {
            background-color: rgba(0, 0, 0, 0.9);
            color: #dae417;
            padding: 20px 0;
            text-align: center;
        }

        footer p {
            margin: 0;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="http://localhost/pagi2/image/logo1.png" alt="Logo de la empresa">
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="http://localhost/pagi2/quienes_somos.php">Quienes somos</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Productos
                        </a>
                        <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                            <a class="dropdown-item" href="http://localhost/pagi2/PRO1.php">Limpieza</a>
                            <a class="dropdown-item" href="http://localhost/pagi2/PRO2.php">Hogar</a>
                            <a class="dropdown-item" href="http://localhost/pagi2/PRO3.php">Energía sostenible</a>
                            
                            
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="http://localhost/pagi2/registro.php">Registro</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="http://localhost/pagi2/CONTACTO.php">Contacto</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="content">
        <div class="container">
            <h1>¡Productos pensados en el cuidado ambiental!</h1>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <img src="http://localhost/pagi2/image/7.png" alt="Imagen de productos ambientales" class="img-fluid mb-4">
                </div>
            </div>
            <h2>Encuentra los mejores productos ambientales, con la mejor garantía.</h2>
            <div class="btn-group">
                <a href="http://localhost/pagi2/index.php" class="btn btn-success-custom btn-custom">Hacer un Pedido</a>
                <a href="http://localhost/pagi2/CONTACTO.php" class="btn btn-primary-custom btn-custom">Solicitar Información</a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2024 U.A.D 3.0. Todos los derechos reservados.</p>
        </div>
    </footer>

    <!-- Bootstrap JS, Popper.js, and jQuery -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

       
        
    