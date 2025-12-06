<?php
session_start();
include 'db.php';
// include 'proteger_admin.php';

if (!isset($_GET['id'])) {
    header("Location: admin_dashboard.php");
    exit();
}

$id = (int) $_GET['id'];

$res = $conexion->query("SELECT imagen FROM productos WHERE id = $id");
if ($res && $res->num_rows > 0) {
    $row = $res->fetch_assoc();
    // eliminar imagen física (opcional)
    if (!empty($row['imagen']) && file_exists('img/' . $row['imagen'])) {
        @unlink('img/' . $row['imagen']);
    }
}

// eliminar producto
$conexion->query("DELETE FROM productos WHERE id = $id");

header("Location: admin_dashboard.php?deleted=1");
exit();
