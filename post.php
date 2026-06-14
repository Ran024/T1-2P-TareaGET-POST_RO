<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Método POST</title>
</head>
<body>

    <h1>Formulario de Contacto</h1>

    <form action="procesar_post.php" method="POST">

        <label>Nombre:</label>
        <br>
        <input type="text" name="nombre" required>

        <br><br>

        <label>Correo Electrónico:</label>
        <br>
        <input type="email" name="correo" required>

        <br><br>

        <input type="submit" value="Enviar">

    </form>

    <br>
    <a href="index.php">Volver al inicio</a>

</body>
</html>