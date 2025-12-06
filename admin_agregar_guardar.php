<?php
include 'proteger_admin.php';
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];

    // ---- subir imagen ----
    $nombreImagen = $_FILES['imagen']['name'];
    $rutaTemp = $_FILES['imagen']['tmp_name'];

    move_uploaded_file($rutaTemp, "img/" . $nombreImagen);

    // ---- guardar en la BD ----
    $stmt = $conexion->prepare("INSERT INTO productos (nombre, precio, imagen) VALUES (?, ?, ?)");
    $stmt->bind_param("sis", $nombre, $precio, $nombreImagen);
    $stmt->execute();

    header("Location: admin_dashboard.php?ok=1");
    exit();
}
?>
