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

<style>
.btn-eliminar {
    background:#d00;
    color:white;
    padding:8px 12px;
    border-radius:6px;
    text-decoration:none;
    font-weight:500;
}
.btn-eliminar:hover {
    background:#a00;
}
.btn-ver {
    background:#111;
    color:white;
    padding:8px 12px;
    border-radius:6px;
    text-decoration:none;
}
.btn-ver:hover {
    background:#333;
}
.alerta {
    background:#22c55e;
    color:white;
    padding:12px 18px;
    border-radius:8px;
    width:fit-content;
    margin:20px auto;
    font-size:16px;
}
</style>

</head>
<body>

<h1>Historial de órdenes</h1>

<!-- MENSAJE DE ELIMINACIÓN EXITOSA -->
<?php if (isset($_GET['deleted'])): ?>
    <div class="alerta">✔ Orden eliminada correctamente</div>
<?php endif; ?>

<!-- BOTÓN VOLVER -->
<div style="text-align:center; margin-bottom:20px;">
    <a href="admin_dashboard.php" 
       style="
           background:#111;
           color:white;
           padding:10px 18px;
           border-radius:8px;
           text-decoration:none;
           font-weight:500;
           display:inline-block;
           transition:.2s;
       "
       onmouseover="this.style.background='#333'"
       onmouseout="this.style.background='#111'">
        ← Volver al panel de administrador
    </a>
</div>


<div class="ordenes-table">

<table>
    <tr>
        <th>ID</th>
        <th>Cliente</th>
        <th>Teléfono</th>
        <th>Total</th>
        <th>Método</th>
        <th>Fecha</th>
        <th>Acciones</th>
    </tr>

    <?php while ($orden = $resultado->fetch_assoc()): ?>
        <tr>
            <td>#<?= $orden['id']; ?></td>
            <td><?= $orden['nombre']; ?></td>
            <td><?= $orden['telefono']; ?></td>
            <td>L <?= number_format($orden['total'], 2); ?></td>
            <td><?= $orden['metodo_pago']; ?></td>
            <td><?= $orden['fecha']; ?></td>

            <td>
                <!-- VER -->
                <a class="btn-ver" href="orden_detalle.php?id=<?= $orden['id']; ?>">Ver</a>

                <!-- ELIMINAR -->
                <a class="btn-eliminar"
                   href="orden_eliminar.php?id=<?= $orden['id']; ?>"
                   onclick="return confirm('¿Seguro que deseas eliminar esta orden? Esta acción no se puede deshacer.');">
                   Eliminar
                </a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

</div>

</body>
</html>
