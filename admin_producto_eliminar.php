<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
include 'db.php';

if (!isset($_GET['id'])) {
    header("Location: admin_productos.php");
    exit();
}

$id = intval($_GET['id']);

// 1️⃣ ELIMINAR EN WISHLIST PRIMERO
$conexion->query("DELETE FROM wishlist WHERE producto_id = $id");

// 2️⃣ OBTENER IMAGEN
$res = $conexion->query("SELECT imagen FROM productos WHERE id = $id");
if ($res && $res->num_rows > 0) {
    $row = $res->fetch_assoc();
    $ruta = 'img/' . $row['imagen'];

    if (!empty($row['imagen']) && file_exists($ruta)) {
        unlink($ruta);
    }
}

// 3️⃣ ELIMINAR PRODUCTO
$conexion->query("DELETE FROM productos WHERE id = $id");

// 4️⃣ REDIRIGIR
header("Location: admin_productos.php?deleted=1");
exit();
