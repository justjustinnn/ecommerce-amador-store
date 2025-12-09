<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_SESSION['user_id'];

// Obtener datos del usuario
$u = $conexion->query("SELECT * FROM usuarios WHERE id=$id")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Mi Perfil | K&L Legacy</title>
<link rel="stylesheet" href="estilos.css">

<style>
body {
    font-family: Poppins, Arial;
    background: #f5f5f5;
    padding: 40px;
}

/* CONTENEDOR */
.perfil-box {
    max-width: 450px;
    margin: auto;
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.12);
}

/* INPUTS */
.perfil-box input {
    width: 100%;
    padding: 10px;
    margin-top: 6px;
    margin-bottom: 15px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 15px;
}

/* BOTONES */
.btn {
    background: #000;
    color: white;
    border-radius: 8px;
    padding: 12px;
    text-decoration: none;
    display: block;
    text-align: center;
    transition: .2s ease;
}
.btn:hover {
    background: #333;
}

.btn-secondary {
    background: #777;
}
.btn-secondary:hover {
    background: #555;
}

/* POPUP */
#alerta {
    position: fixed;
    top: 25px;
    right: -300px;
    background: #22c55e;
    color: white;
    padding: 14px 20px;
    border-radius: 10px;
    font-size: 16px;
    box-shadow: 0 4px 12px rgba(0,0,0,.25);
    opacity: 0;
    transition: all .35s ease;
    z-index: 99999;
}
#alerta.show {
    right: 25px;
    opacity: 1;
}
</style>
</head>
<body>

<div id="alerta">Datos actualizados correctamente ✔️</div>

<div class="perfil-box">
    <h2 style="text-align:center; margin-bottom:20px;">Mi Perfil</h2>

    <form action="perfil_guardar.php" method="POST">

        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?= $u['nombre'] ?>" required>

        <label>Email:</label>
        <input type="email" name="email" value="<?= $u['email'] ?>" required>

        <button class="btn" type="submit">Guardar cambios</button>
    </form>

    <br>

    <!-- BOTÓN REGRESAR -->
    <a class="btn btn-secondary" href="index.php">← Regresar a la tienda</a>
</div>

<script>
// Mostrar popup si saved=1
const url = new URL(window.location.href);
if (url.searchParams.get("saved") === "1") {
    const alerta = document.getElementById("alerta");
    alerta.classList.add("show");

    setTimeout(() => alerta.classList.remove("show"), 2500);
}
</script>

</body>
</html>
