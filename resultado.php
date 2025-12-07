<!-- Documento HTML5 -->
<!DOCTYPE html>
<!-- Inicio del HTML, idioma español -->
<html lang="es">
<head>
    <!-- Codificación de caracteres -->
    <meta charset="UTF-8">
    <!-- Título de la pestaña -->
    <title>Resultado</title>
</head>
<body>
    <?php
        // Obtiene el valor enviado por GET con el nombre "nombre"
        // Si no viene nada, usa cadena vacía para evitar errores
        $nombre = isset($_GET['nombre']) ? $_GET['nombre'] : '';
    ?>
    <!-- Muestra el mensaje de bienvenida con el nombre recibido -->
    <!-- htmlspecialchars evita problemas si el usuario escribe caracteres especiales -->
    <h1>Bienvenido <?php echo htmlspecialchars($nombre); ?></h1>
</body>
</html>
