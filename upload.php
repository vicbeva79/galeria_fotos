<?php
require_once __DIR__ . '/database/database.php';

if (isset($_FILES['imagen'])) {
    $nombre = $_FILES['imagen']['name'];
    $tmp = $_FILES['imagen']['tmp_name'];
    $ruta = "images/" . basename($nombre);

    if (move_uploaded_file($tmp, $ruta)) {
        $conexion->query("INSERT INTO fotos (nombre, ruta) VALUES ('$nombre', '$ruta')");
        header("Location: index.php");
    } else {
        echo "Error al subir la imagen.";
    }
}
?>
