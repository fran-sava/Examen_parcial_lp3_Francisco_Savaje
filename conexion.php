<?php
// Archivo de conexión con la base de datos MySQL usando mysqli

// Nombre o dirección del servidor de base de datos (localhost en WAMP)
$vhost = 'localhost';

// Usuario de MySQL (por defecto, root en WAMP)
$vuser = 'root';

// Contraseña del usuario de MySQL (vacía por defecto en WAMP)
$vpass = '';

// Nombre de la base de datos que se usará en este proyecto
$vbd   = 'examen_parcial_lp3_francisco_savaje';

// Crea la conexión a MySQL pasando host, usuario, contraseña y base de datos
$conexion = mysqli_connect($vhost, $vuser, $vpass, $vbd);

// Verifica si hubo algún error al intentar conectar
if (!$conexion) {
    // Si la conexión falla, detiene el script y muestra el mensaje de error
    die('Error de conexión: ' . mysqli_connect_error());
}

// Si la conexión funciona, el script continúa normalmente.
// No mostramos mensaje de éxito para no generar salida innecesaria.
