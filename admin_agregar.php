<?php
include 'proteger_admin.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar producto</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<h1>Agregar nuevo producto</h1>

<form action="admin_agregar_guardar.php" method="POST" enctype="multipart/form-data" class="form-admin">

    <label>Nombre del producto:</label>
    <input type="text" name="nombre" required>

    <label>Precio:</label>
    <input type="number" name="precio" step="0.01" required>

    <label>Imagen:</label>
    <input type="file" name="imagen" required>

    <button type="submit" class="btn">Guardar producto</button>
</form>

<a href="admin_dashboard.php" class="btn">Volver al panel</a>

</body>
</html>
