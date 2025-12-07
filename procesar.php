<?php
// Archivo: procesar.php
// Se encarga de AGREGAR, LISTAR, MODIFICAR y ELIMINAR registros
// en la tabla "persona" de la base de datos.

// Incluye el archivo de conexión para poder usar $conexion
require 'conexion.php';

// Lee la acción enviada por la URL (ej: ?accion=listar)
// Si no viene nada en GET['accion'], usa cadena vacía
$accion = isset($_GET['accion']) ? $_GET['accion'] : '';

// Evalúa el valor de $accion para decidir qué operación realizar
switch ($accion) {

    // ===================== AGREGAR =====================
    case 'agregar':
        // Verifica que los campos nombre y apellido vengan completos por POST
        if (!empty($_POST['nombre']) && !empty($_POST['apellido'])) {
            // Toma los datos enviados desde un formulario (campo nombre)
            $nombre   = $_POST['nombre'];
            // Toma el apellido enviado por formulario
            $apellido = $_POST['apellido'];

            // Arma la consulta SQL para insertar un nuevo registro en la tabla persona
            $sql = "INSERT INTO persona (nombre, apellido) VALUES ('$nombre', '$apellido')";
            // Ejecuta la consulta en la base de datos
            mysqli_query($conexion, $sql);
        }
        // Después de agregar, redirige al inicio (index.html)
        header('Location: index.html');
        // Termina el script para que no siga ejecutando nada más
        exit;
        break;

    // ===================== LISTAR =====================
    case 'listar':
        // Consulta todos los registros de la tabla persona
        $sql = "SELECT * FROM persona";
        // Ejecuta la consulta y guarda el resultado
        $resultado = mysqli_query($conexion, $sql);

        // Título en la página
        echo "<h1>Listado de personas</h1>";
        // Inicio de la tabla HTML para mostrar los datos
        echo "<table border='1' cellpadding='5' cellspacing='0'>";
        // Encabezado de la tabla (ID, Nombre, Apellido)
        echo "<tr><th>ID</th><th>Nombre</th><th>Apellido</th></tr>";

        // Recorre cada fila devuelta por la consulta
        while ($fila = mysqli_fetch_assoc($resultado)) {
            echo "<tr>";
            // Muestra el ID
            echo "<td>" . $fila['id'] . "</td>";
            // Muestra el nombre
            echo "<td>" . $fila['nombre'] . "</td>";
            // Muestra el apellido
            echo "<td>" . $fila['apellido'] . "</td>";
            echo "</tr>";
        }

        // Cierre de la tabla HTML
        echo "</table>";

        // Mensaje informando que volverá al inicio
        echo "<p>Serás redirigido al inicio...</p>";

        // Meta tag que redirige automáticamente a index.html después de 3 segundos
        echo "<meta http-equiv='refresh' content='3;url=index.html'>";
        break;

    // ===================== MODIFICAR =====================
    case 'modificar':
        // Verifica que se hayan enviado id, nombre y apellido por POST
        if (!empty($_POST['id']) && !empty($_POST['nombre']) && !empty($_POST['apellido'])) {
            // ID del registro a modificar
            $id       = $_POST['id'];
            // Nuevo nombre
            $nombre   = $_POST['nombre'];
            // Nuevo apellido
            $apellido = $_POST['apellido'];

            // Consulta SQL para actualizar el registro con el ID indicado
            $sql = "UPDATE persona 
                    SET nombre = '$nombre', apellido = '$apellido'
                    WHERE id = $id";
            // Ejecuta la consulta
            mysqli_query($conexion, $sql);
        }
        // Después de modificar, redirige al inicio
        header('Location: index.html');
        exit;
        break;

    // ===================== ELIMINAR =====================
    case 'eliminar':
        // Verifica que se haya enviado un ID por POST
        if (!empty($_POST['id'])) {
            // ID del registro a eliminar
            $id = $_POST['id'];

            // Consulta SQL para borrar el registro con ese ID
            $sql = "DELETE FROM persona WHERE id = $id";
            // Ejecuta la consulta
            mysqli_query($conexion, $sql);
        }
        // Después de eliminar, redirige al inicio
        header('Location: index.html');
        exit;
        break;

    // ===================== ACCIÓN DESCONOCIDA =====================
    default:
        // Mensaje si la acción no coincide con ninguna de las anteriores
        echo "Acción no válida.";
        // Redirige al inicio luego de 3 segundos
        echo "<meta http-equiv='refresh' content='3;url=index.html'>";
        break;
}

