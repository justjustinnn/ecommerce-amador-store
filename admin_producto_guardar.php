<?php
include 'proteger_admin.php';
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = $_POST['nombre'];
    $precio = $_POST['precio'];

    // ==============================
    // PROCESAR IMAGEN SUBIDA
    // ==============================
    $nombreArchivo = $_FILES['imagen']['name'];
    $tmp = $_FILES['imagen']['tmp_name'];

    // Ruta donde se guardará la imagen
    $destino = "img/" . $nombreArchivo;

    // Guardar imagen en /img/
    move_uploaded_file($tmp, $destino);

    // ==============================
    // GUARDAR EN BASE DE DATOS
    // ==============================
    $sql = "INSERT INTO productos (nombre, precio, imagen)
            VALUES ('$nombre', '$precio', '$nombreArchivo')";

    if ($conexion->query($sql)) {
        header("Location: admin_productos.php?created=1");
        exit();
    } else {
        echo "Error al guardar producto: " . $conexion->error;
    }
}
?>
