<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Método GET</title>
</head>
<body>

    <h1>Navegación con Método GET</h1>

    <a href="get.php?seccion=Inicio">Inicio</a> |
    <a href="get.php?seccion=Unidades">Unidades</a> |
    <a href="get.php?seccion=Contacto">Contacto</a>

    <hr>

    <?php

    if(isset($_GET['seccion']))
    {
        $seccion = $_GET['seccion'];

        echo "<h2>Se ha seleccionado la sección: $seccion</h2>";
    }
    else
    {
        echo "<h2>No se ha seleccionado ninguna sección.</h2>";
    }

    ?>

    <br>
    <a href="index.php">Volver al inicio</a>

</body>
</html>