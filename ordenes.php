<?php
include 'db.php';

// Obtener todas las órdenes
$resultado = $conexion->query("SELECT * FROM ordenes ORDER BY fecha DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Órdenes registradas</title>
<link rel="stylesheet" href="estilos.css">
</head>
<body>

<h1>Historial de órdenes</h1>

<a href="index.php" class="volver">← Volver al inicio</a>

<div class="ordenes-table">

<table>
    <tr>
        <th>ID</th>
        <th>Cliente</th>
        <th>Teléfono</th>
        <th>Total</th>
        <th>Método</th>
        <th>Fecha</th>
        <th>Ver</th>
    </tr>

    <?php while ($orden = $resultado->fetch_assoc()): ?>
        <tr>
            <td>#<?php echo $orden['id']; ?></td>
            <td><?php echo $orden['nombre']; ?></td>
            <td><?php echo $orden['telefono']; ?></td>
            <td>L <?php echo number_format($orden['total'], 2); ?></td>
            <td><?php echo $orden['metodo_pago']; ?></td>
            <td><?php echo $orden['fecha']; ?></td>
            <td><a class="btn" href="orden_detalle.php?id=<?php echo $orden['id']; ?>">Ver</a></td>
        </tr>
    <?php endwhile; ?>
</table>

</div>

</body>
</html>
