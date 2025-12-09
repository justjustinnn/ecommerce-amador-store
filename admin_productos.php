<?php
include 'proteger_admin.php';
include 'db.php';

$productos = $conexion->query("SELECT * FROM productos ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestión de productos</title>
<link rel="stylesheet" href="estilos.css">

<style>
    body {
        font-family: Poppins, Arial;
        background: #f5f5f5;
        padding: 20px;
    }

    h1 {
        text-align: center;
        margin-bottom: 20px;
        font-size: 26px;
        font-weight: 600;
    }

    .top-bar {
        text-align: center;
        margin-bottom: 25px;
    }

    .btn-crear {
        background: #16a34a;
        padding: 10px 18px;
        color: white;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        transition: .2s ease;
    }

    .btn-crear:hover {
        background: #15803d;
    }

    table {
        width: 100%;
        background: white;
        border-radius: 12px;
        border-collapse: collapse;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,.08);
    }

    th, td {
        padding: 14px;
        border-bottom: 1px solid #eee;
        text-align: left;
    }

    th {
        background: #e5e7eb;
        font-size: 15px;
    }

    img {
        width: 60px;
        border-radius: 8px;
    }

    .acciones a {
        padding: 8px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 14px;
        margin-right: 6px;
        color: white;
        font-weight: 500;
    }

    .edit { background: #0284c7; }
    .edit:hover { background: #0369a1; }

    .del { background: #dc2626; }
    .del:hover { background: #b91c1c; }
</style>
</head>
<body>

<h1>Gestión de productos 🛒</h1>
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

<div class="top-bar">
    <!-- ARCHIVO CORRECTO PARA AGREGAR -->
    <a href="admin_agregar.php" class="btn-crear">+ Crear producto</a>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Imagen</th>
        <th>Nombre</th>
        <th>Precio</th>
        <th>Acciones</th>
    </tr>

    <?php while ($p = $productos->fetch_assoc()) { ?>
    <tr>
        <td>#<?= $p['id'] ?></td>
        <td><img src="img/<?= $p['imagen'] ?>"></td>
        <td><?= $p['nombre'] ?></td>
        <td>L <?= number_format($p['precio'], 2) ?></td>

        <td class="acciones">
            <a href="admin_producto_editar.php?id=<?= $p['id'] ?>" class="edit">Editar</a>

            <a href="admin_producto_eliminar.php?id=<?= $p['id'] ?>"
               class="del"
               onclick="return confirm('¿Seguro que deseas eliminar este producto?');">
               Eliminar
            </a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
