<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRODUCTOS</title>
    <style>
        body {
            background-image: url('http://localhost/pagi2/image/medio.png');
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
            background-attachment: fixed;
            color: #333;
            font-family: 'Arial', sans-serif;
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

        .product-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            padding: 20px;
        }

        .product-card {
            background-color: rgba(255, 255, 255, 0.9);
            border: 1px solid #ccc;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            width: 200px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s;
        }

        .product-card img {
            width: 150px;
            height: 150px;
            object-fit: contain;
            margin-bottom: 15px;
        }

        .product-card h2 {
            font-size: 1.2rem;
            margin-bottom: 10px;
            color: #333;
        }

        .product-card p {
            font-size: 1rem;
            color: #007b5e;
            margin-bottom: 15px;
        }

        .product-card .quantity-input {
            margin-bottom: 10px;
        }

        .product-card .quantity-input input {
            width: 60px;
            padding: 5px;
            text-align: center;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .cta-button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #1f7231;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            font-size: larger;
            transition: background-color 0.3s ease;
        }

        .cta-button:hover {
            background-color: #145a23;
        }

        .product-card:hover {
            transform: translateY(-5px);
        }

        
        header {
            text-align: center;
            padding: 20px;
        }

        header img {
            width: 280px;
            margin-bottom: 20px;
        }

        header h1 {
            color: rgb(220, 204, 184);
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div>
    <a href="http://localhost/pagi2/pagina_principal.php" class="inicio-link">Inicio</a>
    </div>

    <header>
        <img src="http://localhost/pagi2/image/logo1.png" alt="Logo de la empresa">
        <h1>PRODUCTOS PARA EL HOGAR</h1>
    </header>

    <div class="product-container">
        
        
        <div class="product-card">
            <img src="http://localhost/pagi2/image/3.png" alt="Vajillas">
            <h2>Vajillas</h2>
            <p>$ 80.000</p>
            <div class="quantity-input">
                <label for="quantity-vajillas">Cantidad:</label>
                <input type="number" id="quantity-vajillas" name="quantity-vajillas" min="1" value="1">
            </div>
            <a href="http://localhost/pagi2/index.php" class="cta-button" target="_blank">Comprar</a>
        </div>

           
        <div class="product-card">
            <img src="http://localhost/pagi2/image/6.png" alt="Cajas">
            <h2>Cajas</h2>
            <p>$ 65.000</p>
            <div class="quantity-input">
                <label for="quantity-cajas">Cantidad:</label>
                <input type="number" id="quantity-cajas" name="quantity-cajas" min="1" value="1">
            </div>
            <a href="http://localhost/pagi2/index.php" class="cta-button" target="_blank">Comprar</a>
        </div>
    </div>
</body>
</html>
