<?php
require_once __DIR__ . '/database/database.php';
$resultado = $conexion->query("SELECT * FROM fotos ORDER BY fecha_subida DESC");
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Galería de Fotos</title>
    <style>
        body { font-family: Arial; background: #f5f5f5; margin: 40px; }
        h1 { text-align: center; }
        .galeria { display: flex; flex-wrap: wrap; gap: 15px; justify-content: center; }
        .foto { border: 1px solid #ccc; padding: 10px; background: #fff; width: 200px; text-align: center; }
        .foto img { width: 100%; height: 150px; object-fit: cover; }
        form { text-align: center; margin-bottom: 30px; }
    </style>
</head>
<body>
    <p>👋 Bienvenido, <?php echo $_SESSION['usuario_nombre']; ?> | <a href="logout.php">Cerrar sesión</a></p>
    <h1>📸 Galería de Fotos</h1>

    <form action="upload.php" method="POST" enctype="multipart/form-data">
        <input type="file" name="imagen" required>
        <button type="submit">Subir Foto</button>
    </form>


    <div class="galeria">
        <?php while($fila = $resultado->fetch_assoc()): ?>
            <div class="foto">
                <img src="<?php echo $fila['ruta']; ?>" alt="">
                <!-- <p><?php echo $fila['nombre']; ?></p> -->
                <a href="delete.php?id=<?php echo $fila['id']; ?>">🗑 Eliminar</a>
            </div>
        <?php endwhile; ?>
    </div>
</body>
</html>
