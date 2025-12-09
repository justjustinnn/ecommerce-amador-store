<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Obtener todas las órdenes del usuario
$ordenes = $conexion->query("
    SELECT * FROM ordenes 
    WHERE usuario_id = $user_id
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
    margin-bottom:30px;
}

table {
    width:100%;
    background:white;
    border-collapse:collapse;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
    margin-bottom:35px;
}

th,td {
    padding:15px;
    border-bottom:1px solid #ddd;
}

th {
    background:#eee;
    font-weight:600;
}

tr:hover {
    background:#fafafa;
}

.detalle-box {
    background:white;
    padding:15px;
    border-radius:10px;
    margin-top:-15px;
    margin-bottom:35px;
    box-shadow:0 4px 10px rgba(0,0,0,0.06);
}

.producto {
    display:flex;
    align-items:center;
    gap:15px;
    padding:10px 5px;
    border-bottom:1px solid #eee;
}

.producto img {
    width:60px;
    border-radius:8px;
}

.sub {
    font-weight:600;
    color:#333;
}
</style>
</head>

<body>

<h1>Mis órdenes</h1>

<?php if ($ordenes->num_rows === 0): ?>
    <p style="text-align:center; padding:25px; background:white; border-radius:12px;">
        No tienes órdenes todavía 🛒
    </p>
<?php endif; ?>

<?php while ($o = $ordenes->fetch_assoc()): ?>

<table>
    <tr>
        <th>ID</th>
        <th>Fecha</th>
        <th>Total</th>
        <th>Estado</th>
    </tr>

    <tr>
        <td>#<?= $o['id'] ?></td>
        <td><?= $o['fecha'] ?></td>
        <td>L <?= number_format($o['total'],2) ?></td>
        <td><?= $o['estado'] ?></td>
    </tr>
</table>

<!-- DETALLE DE PRODUCTOS DE ESTA ORDEN -->
<?php
$detalle = $conexion->query("
    SELECT od.*, p.nombre, p.imagen 
    FROM orden_detalle od
    INNER JOIN productos p ON od.producto_id = p.id
    WHERE od.orden_id = {$o['id']}
");
?>

<div class="detalle-box">
    <h3>Productos de esta orden:</h3>

    <?php while ($d = $detalle->fetch_assoc()): ?>
        <div class="producto">
            <img src="img/<?= $d['imagen'] ?>">
            
            <div>
                <strong><?= $d['nombre'] ?></strong><br>
                Cantidad: <?= $d['cantidad'] ?><br>
                Precio unidad: L <?= number_format($d['precio'],2) ?><br>
                <span class="sub">Subtotal: L <?= number_format($d['cantidad'] * $d['precio'],2) ?></span>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<?php endwhile; ?>

</body>
</html>
