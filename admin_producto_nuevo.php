<?php
session_start();
include 'db.php';
// include 'proteger_admin.php';

if (!isset($_GET['id'])) {
    header("Location: admin_dashboard.php");
    exit();
}

$id = (int) $_GET['id'];
$res = $conexion->query("SELECT * FROM productos WHERE id = $id");
if ($res->num_rows === 0) {
    header("Location: admin_dashboard.php");
    exit();
}
$producto = $res->fetch_assoc();
$errores = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $precio = floatval($_POST['precio'] ?? 0);
    $descripcion = trim($_POST['descripcion'] ?? '');
    $imagenActual = $producto['imagen'];

    if ($nombre === '' || $precio <= 0) {
        $errores = 'Nombre y precio son obligatorios.';
    } else {
        // Si subió nueva imagen
        if (!empty($_FILES['imagen']['name'])) {
            $ext = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
            $nuevoNombre = uniqid('prod_') . '.' . $ext;
            if (move_uploaded_file($_FILES['imagen']['tmp_name'], 'img/' . $nuevoNombre)) {
                // opcional: borrar imagen anterior
                if ($imagenActual && file_exists('img/' . $imagenActual)) {
                    @unlink('img/' . $imagenActual);
                }
                $imagenActual = $nuevoNombre;
            }
        }

        $stmt = $conexion->prepare("UPDATE productos SET nombre=?, precio=?, imagen=?, descripcion=? WHERE id=?");
        $stmt->bind_param("sdssi", $nombre, $precio, $imagenActual, $descripcion, $id);
        $stmt->execute();

        header("Location: admin_dashboard.php?updated=1");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar producto | Admin</title>
<link rel="stylesheet" href="estilos.css">
<style>
    body {
        margin: 0;
        font-family: Poppins, Arial;
        background: linear-gradient(135deg,#e0f2fe,#fee2e2);
    }
    .wrap {
        max-width: 700px;
        margin: 40px auto;
        background: white;
        padding: 25px 30px;
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(15,23,42,.18);
    }
    h1 { margin-top:0; font-size:24px; }
    label { display:block; margin-top:12px; font-size:14px; font-weight:500; }
    input[type="text"],
    input[type="number"],
    textarea {
        width:100%;
        padding:9px 10px;
        border-radius:10px;
        border:1px solid #d1d5db;
        margin-top:5px;
        font-size:14px;
    }
    textarea {min-height:90px;}
    .preview {
        margin-top:10px;
    }
    .preview img {
        width:120px;
        border-radius:12px;
        background:#f3f4f6;
        padding:4px;
    }
    .btns {
        margin-top:20px;
        display:flex;
        gap:10px;
    }
    .btn-main {
        background:#0ea5e9;
        color:white;
        padding:9px 16px;
        border-radius:999px;
        border:none;
        cursor:pointer;
        font-size:14px;
    }
    .btn-back {
        background:#e5e7eb;
        color:#111827;
        padding:9px 16px;
        border-radius:999px;
        text-decoration:none;
        font-size:14px;
    }
    .error { margin-top:10px; color:#b91c1c; font-size:14px; }
</style>
</head>
<body>

<div class="wrap">
    <h1>Editar producto #<?= $producto['id'] ?></h1>

    <?php if ($errores): ?>
        <div class="error"><?= htmlspecialchars($errores) ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <label>Nombre</label>
        <input type="text" name="nombre" value="<?= htmlspecialchars($producto['nombre']) ?>" required>
<label>Imagen del producto:</label>
<input type="file" name="imagen" required>

        <label>Precio (L)</label>
        <input type="number" name="precio" step="0.01" min="0" value="<?= htmlspecialchars($producto['precio']) ?>" required>

        <label>Descripción (opcional)</label>
        <textarea name="descripcion"><?= htmlspecialchars($producto['descripcion'] ?? '') ?></textarea>

        <label>Imagen (si subes una nueva, reemplaza la actual)</label>
        <input type="file" name="imagen" accept="image/*">
        <?php if ($producto['imagen']) { ?>
            <div class="preview">
                <p>Actual:</p>
                <img src="img/<?= htmlspecialchars($producto['imagen']) ?>" alt="">
            </div>
        <?php } ?>

        <div class="btns">
            <button type="submit" class="btn-main">Guardar cambios</button>
            <a href="admin_dashboard.php" class="btn-back">Cancelar</a>
        </div>
    </form>
</div>

</body>
</html>
