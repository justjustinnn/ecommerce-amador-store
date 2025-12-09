<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$order_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

$orden = $conexion->query("
    SELECT * FROM ordenes 
    WHERE id=$order_id AND usuario_id=$user_id
");

if ($orden->num_rows == 0) {
    die("Orden no encontrada.");
}

$data = $orden->fetch_assoc();

$items = $conexion->query("
    SELECT p.nombre, p.imagen, d.cantidad, d.precio
    FROM orden_detalle d 
    JOIN productos p ON p.id = d.producto_id
    WHERE d.orden_id = $order_id
");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Orden #<?= $data['id'] ?></title>

<style>
body {
    background:#f5f5f5;
    font-family:Poppins;
    padding:40px;
}

.box {
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
    max-width:800px;
    margin:auto;
}

.item {
    display:flex;
    gap:20px;
    margin-bottom:15px;
}

.item img {
    width:90px;
    border-radius:10px;
}

.total {
    margin-top:20px;
    font-size:22px;
    font-weight:bold;
}
</style>
</head>
<body>

<div class="box">
    <h2>Orden #<?= $data['id'] ?></h2>
    <p><strong>Fecha:</strong> <?= $data['fecha'] ?></p>
    <p><strong>Estado:</strong> <?= $data['estado'] ?></p>

    <hr>

    <?php while ($i = $items->fetch_assoc()) { ?>
    <div class="item">
        <img src="img/<?= $i['imagen'] ?>" alt="">
        <div>
            <p><strong><?= $i['nombre'] ?></strong></p>
            <p>Cantidad: <?= $i['cantidad'] ?></p>
            <p>Precio: L <?= number_format($i['precio'],2) ?></p>
        </div>
    </div>
    <?php } ?>

    <p class="total">Total: L <?= number_format($data['total'],2) ?></p>
</div>

</body>
</html>
