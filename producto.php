<?php
include 'db.php';
session_start();

if (!isset($_GET['id'])) {
    echo "Producto no encontrado.";
    exit();
}

$id = (int) $_GET['id'];

$resultado = $conexion->query("SELECT * FROM productos WHERE id = $id");

if ($resultado->num_rows === 0) {
    echo "Producto no existe.";
    exit();
}

$producto = $resultado->fetch_assoc();

// ---------------------------
// VERIFICAR SI ES FAVORITO
// ---------------------------
$user_id = $_SESSION['user_id'] ?? null;
$esFavorito = false;

if ($user_id) {
    $check = $conexion->query("SELECT * FROM wishlist 
                               WHERE usuario_id = $user_id 
                               AND producto_id = $id");
    if ($check->num_rows > 0) {
        $esFavorito = true;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title><?php echo $producto['nombre']; ?></title>
<link rel="stylesheet" href="estilos.css">
</head>

<body>

<div class="detalle-container">

    <!-- ❤️ BOTÓN DINÁMICO CORRECTO -->
    <button class="fav-btn <?php echo $esFavorito ? 'active' : ''; ?>" 
            data-id="<?php echo $producto['id']; ?>">
        <?php echo $esFavorito ? "❤️" : "🤍"; ?>
    </button>

    <img src="img/<?php echo $producto['imagen']; ?>" class="detalle-img">

    <div class="detalle-info">
        <h1><?php echo $producto['nombre']; ?></h1>

        <p class="precio">L <?php echo $producto['precio']; ?></p>

        <a href="carrito.php?agregar=<?php echo $producto['id']; ?>" class="btn">Agregar al carrito</a>
        <a href="index.php" class="volver">← Regresar</a>
    </div>
</div>

<!-- SCRIPT DEL CORAZÓN -->
<script>
document.querySelectorAll('.fav-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const pid = btn.getAttribute('data-id');

        fetch("wishlist_toggle.php", {
            method: "POST",
            headers: {"Content-Type": "application/x-www-form-urlencoded"},
            body: "producto_id=" + pid
        })
        .then(res => res.text())
        .then(resp => {

            if (resp === "ADDED") {
                btn.classList.add("active");
                btn.textContent = "❤️";
            } 
            else if (resp === "REMOVED") {
                btn.classList.remove("active");
                btn.textContent = "🤍";
            } 
            else if (resp === "NOLOGIN") {
                alert("Debes iniciar sesión para guardar favoritos.");
            }

            console.log("Wishlist:", resp);
        });
    });
});
</script>

</body>
</html>
