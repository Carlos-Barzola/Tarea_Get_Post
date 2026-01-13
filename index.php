<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sitio en PHP - GET y POST</title>
</head>
<body>

    <h1>Bienvenido al la tarea (GET - POST) </h1>

    <!-- ====== NAVEGACIÓN (GET) ====== -->
    <nav>
        <a href="index.php?seccion=Inicio">Inicio</a> |
        <a href="index.php?seccion=Unidades">Unidades</a> |
        <a href="index.php?seccion=Contacto">Contacto</a>
    </nav>

    <hr>

    <!-- ====== MOSTRAR SECCIÓN SELECCIONADA ====== -->
    <?php
        if (isset($_GET["seccion"])) {
            echo "<h2>Sección seleccionada:</h2>";
            echo "<p>" . $_GET["seccion"] . "</p>";
        } else {
            echo "<p>No se ha seleccionado ninguna sección.</p>";
        }
    ?>

    <hr>

    <!-- ====== FORMULARIO (POST) ====== -->
    <h2>Formulario de contacto</h2>

    <form action="contacto.php" method="POST">
        <label>Nombre:</label><br>
        <input type="text" name="nombre"><br><br>

        <label>Correo electrónico:</label><br>
        <input type="email" name="correo"><br><br>

        <button type="submit">Enviar</button>
    </form>

</body>
</html>
