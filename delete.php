<?php
require_once __DIR__ . '/database/database.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $foto = $conexion->query("SELECT * FROM fotos WHERE id=$id")->fetch_assoc();

    if ($foto) {
        unlink($foto['ruta']);
        $conexion->query("DELETE FROM fotos WHERE id=$id");
    }
}
header("Location: index.php");
?>
