<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['user_id'];
$nombre = $_POST['nombre'];
$email = $_POST['email'];

$conexion->query("UPDATE usuarios SET nombre='$nombre', email='$email' WHERE id=$id");

header("Location: perfil.php?saved=1");
exit();
