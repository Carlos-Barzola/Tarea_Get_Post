<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Datos recibidos</title>
</head>
<body>

    <h1>Datos enviados desde el formulario</h1>

    <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            echo "<p><strong>Nombre:</strong> " . $_POST["nombre"] . "</p>";
            echo "<p><strong>Correo:</strong> " . $_POST["correo"] . "</p>";
        } else {
            echo "<p>No se enviaron datos.</p>";
        }
    ?>

    <br>
    <a href="index.php">Volver al inicio</a>

</body>
</html>
