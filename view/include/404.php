<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error 404 - Página no encontrada</title>
    <style>
        /* Estilos generales */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            text-align: center;
        }

        /* Estilo para el error 404 */
        .error-text {
            margin-top: 90px;
            font-size: 50px;
            color: #57b572;
            margin-bottom: 20px;
        }

        /* Estilo para el botón de volver al inicio */
        .back-btn {
            background-color: #57b572;
            color: white;
            padding: 10px 20px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 18px;
            transition: background-color 0.3s, color 0.3s;
        }

        .back-btn:hover {
            background-color: white;
            color: #57b572;
            border-color: white;
        }

    </style>
</head>
<body>

<div class="container">
    <img src="/loto/assets/images/logo/logo-loto.png" alt="Logo de la empresa">
    <div class="error-text">Error 404</div>
    <p>La página que buscas no existe.</p>
    <a href="/loto/index.php" class="back-btn">Volver al inicio</a>
</div>

</body>
</html>
