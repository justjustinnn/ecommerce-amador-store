<?php
include 'db.php';

if (!isset($_GET['id'])) {
    echo "Orden no encontrada.";
    exit();
}

$id = $_GET['id'];

// Obtener datos principales de la orden
$orden = $conexion->query("SELECT * FROM ordenes WHERE id = $id")->fetch_assoc();

// Obtener items de la orden
$items = $conexion->query("
    SELECT oi.*, p.nombre 
    FROM orden_items oi
    JOIN productos p ON p.id = oi.producto_id
    WHERE oi.orden_id = $id
");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Detalle de orden #<?php echo $id; ?></title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>

<h1>Detalle de orden #<?php echo $id; ?></h1>

<a href="ordenes.php" class="volver">← Volver al historial</a>

<div class="detalle-orden-box">

<h2>Datos del cliente</h2>
<p><strong>Nombre:</strong> <?php echo $orden['nombre']; ?></p>
<p><strong>Teléfono:</strong> <?php echo $orden['telefono']; ?></p>
<p><strong>Dirección:</strong> <?php echo $orden['direccion']; ?></p>
<p><strong>Método de pago:</strong> <?php echo $orden['metodo_pago']; ?></p>
<p><strong>Total pagado:</strong> L <?php echo number_format($orden['total'], 2); ?></p>

<hr>

<h2>Productos comprados</h2>

<table>
    <tr>
        <th>Producto</th>
        <th>Cantidad</th>
        <th>Subtotal</th>
    </tr>

    <?php while ($item = $items->fetch_assoc()): ?>
        <tr>
            <td><?php echo $item['nombre']; ?></td>
            <td><?php echo $item['cantidad']; ?></td>
            <td>L <?php echo number_format($item['subtotal'], 2); ?></td>
        </tr>
    <?php endwhile; ?>
</table>

</div>

</body>
</html>
