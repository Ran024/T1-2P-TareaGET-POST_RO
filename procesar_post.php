<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado POST</title>
</head>
<body>

    <h1>Datos Recibidos</h1>

    <?php

    if($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $nombre = $_POST['nombre'];
        $correo = $_POST['correo'];

        echo "<p><strong>Nombre:</strong> $nombre</p>";
        echo "<p><strong>Correo:</strong> $correo</p>";
    }

    ?>

    <br>
    <a href="post.php">Volver al formulario</a>

</body>
</html>