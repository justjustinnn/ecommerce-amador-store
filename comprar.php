<?php
ob_start();
session_start();
include 'db.php';

// Si venimos del éxito, mostramos mensaje sin validar carrito
if (isset($_GET['exito']) && isset($_SESSION['ultima_orden'])) {
    $ultima_orden = $_SESSION['ultima_orden'];
} else {
    // Validar carrito vacío SOLO antes de iniciar compra
    if (empty($_SESSION['carrito'])) {
        header("Location: index.php");
        exit();
    }
}

// Obtener productos del carrito
$total = 0;
$items = [];

if (!isset($_GET['exito'])) {
    foreach ($_SESSION['carrito'] as $id => $cantidad) {
        $resultado = $conexion->query("SELECT * FROM productos WHERE id = $id");
        if ($producto = $resultado->fetch_assoc()) {

            $subtotal = $producto['precio'] * $cantidad;
            $total += $subtotal;

            $items[] = [
                'id' => $producto['id'],
                'nombre' => $producto['nombre'],
                'precio' => $producto['precio'], // precio unitario
                'cantidad' => $cantidad,
                'subtotal' => $subtotal
            ];
        }
    }
}

// Procesar compra
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];
    $metodo = $_POST['metodo'];

    // Guardar ORDEN PRINCIPAL
 $usuario_id = $_SESSION['user_id'];

$stmt = $conexion->prepare("
    INSERT INTO ordenes (usuario_id, nombre, telefono, direccion, metodo_pago, total) 
    VALUES (?, ?, ?, ?, ?, ?)
");
$stmt->bind_param("issssd", $usuario_id, $nombre, $telefono, $direccion, $metodo, $total);
$stmt->execute();

$orden_id = $stmt->insert_id;


    // Guardar cada producto en orden_detalle
    foreach ($items as $item) {

        $stmt_item = $conexion->prepare("
            INSERT INTO orden_detalle (orden_id, producto_id, cantidad, precio)
            VALUES (?, ?, ?, ?)
        ");

        // precio unitario (NO subtotal)
        $stmt_item->bind_param("iiid", $orden_id, $item['id'], $item['cantidad'], $item['precio']);
        $stmt_item->execute();
    }

    // Guardar ID de la orden
    $_SESSION['ultima_orden'] = $orden_id;

    // Vaciar carrito
    $_SESSION['carrito'] = [];

    // Redirigir a éxito
    header("Location: comprar.php?exito=1");
    exit();
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Finalizar compra</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<h1>Finalizar compra</h1>

<a href="carrito.php" class="volver">← Volver al carrito</a>

<?php if (isset($_GET['exito'])): ?>
<div class="exito-box">
    <h2>¡Compra realizada con éxito! 🎉</h2>
    <p>Tu número de orden es: <strong>#<?= $_SESSION['ultima_orden']; ?></strong></p>
    <a href="index.php" class="btn">Volver al inicio</a>
</div>
<?php ob_end_flush(); exit(); endif; ?>

<div class="checkout-box">

    <form method="POST" class="checkout-form">
        <h2>Tus datos</h2>

        <label>Nombre completo</label>
        <input type="text" name="nombre" required>

        <label>Teléfono</label>
        <input type="text" name="telefono" required>

        <label>Dirección de entrega</label>
        <textarea name="direccion" required></textarea>

        <label>Método de pago</label>
        <select name="metodo" required>
            <option value="Efectivo">Efectivo</option>
            <option value="Transferencia">Transferencia</option>
            <option value="Tarjeta">Tarjeta</option>
        </select>

        <button type="submit" class="btn">Finalizar compra</button>
    </form>

    <div class="checkout-resumen">
        <h2>Resumen del pedido</h2>

        <?php foreach ($items as $item): ?>
        <div class="checkout-item">
            <span><?= $item['nombre']; ?> (x<?= $item['cantidad']; ?>)</span>
            <span>L <?= number_format($item['subtotal'], 2); ?></span>
        </div>
        <?php endforeach; ?>

        <hr>

        <div class="checkout-total">
            <strong>Total:</strong>
            <strong>L <?= number_format($total, 2); ?></strong>
        </div>
    </div>

</div>

<?php ob_end_flush(); ?>
</body>
</html>
