<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include 'db.php';

if (!isset($_SESSION['user_rol']) || $_SESSION['user_rol'] !== 'admin') {
    header("Location: index.php?error=forbidden");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: ordenes.php");
    exit();
}

$orden_id = intval($_GET['id']);

$conexion->query("DELETE FROM orden_detalle WHERE orden_id = $orden_id");
$conexion->query("DELETE FROM ordenes WHERE id = $orden_id");

header("Location: ordenes.php?deleted=1");
exit();
