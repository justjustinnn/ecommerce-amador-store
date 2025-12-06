<?php
session_start();
include 'db.php';

// Si no está logueado => NOLOGIN
if (!isset($_SESSION['user_id'])) {
    echo "NOLOGIN";
    exit();
}

$user_id = $_SESSION['user_id'];
$producto_id = $_POST['producto_id'];

// Verificar si ya existe
$check = $conexion->query("SELECT * FROM wishlist WHERE usuario_id = $user_id AND producto_id = $producto_id");

if ($check->num_rows > 0) {
    // YA EXISTE -> quitarlo
    $conexion->query("DELETE FROM wishlist WHERE usuario_id = $user_id AND producto_id = $producto_id");
    echo "REMOVED";
    exit();

} else {
    // NO EXISTE -> agregarlo
    $conexion->query("INSERT INTO wishlist (usuario_id, producto_id) VALUES ($user_id, $producto_id)");
    echo "ADDED";
    exit();
}
?>
