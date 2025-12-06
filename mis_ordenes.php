<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_name = $_SESSION['user_nombre'];

$ordenes = $conexion->query("
    SELECT * FROM ordenes 
    WHERE nombre = '$user_name'
    ORDER BY fecha DESC

");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Mis órdenes</title>

<style>
body {
    background:#f5f5f5;
    font-family:Poppins,Arial;
    padding:40px;
}

h1 {
    text-align:center;
}

table {
    width:100%;
    background:white;
    border-collapse:collapse;
    border-radius:10px;
    overflow:hidden;
}

th,td {
    padding:15px;
    border-bottom:1px solid #ddd;
}

th {
    background:#eee;
}

.btn {
    padding:8px 12px;
    background:#111;
    color:white;
    border-radius:6px;
    text-decoration:none;
}
</style>
</head>

<body>

<h1>Mis órdenes</h1>

<table>
    <tr>
        <th>ID</th>
        <th>Fecha</th>
        <th>Total</th>
        <th>Estado</th>
        <th></th>
    </tr>

    <?php while ($o = $ordenes->fetch_assoc()) { ?>
    <tr>
        <td>#<?= $o['id'] ?></td>
        <td><?= $o['fecha'] ?></td>
        <td>L <?= number_format($o['total'],2) ?></td>
        <td><?= $o['estado'] ?></td>
        <td><a class="btn" href="ver_orden.php?id=<?= $o['id'] ?>">Ver</a></td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
