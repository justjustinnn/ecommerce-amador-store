<?php
session_start();
include 'db.php';

// Usuario debe haber iniciado sesión
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=loginrequired");
    exit();
}

$user_id = $_SESSION['user_id'];

// Obtener productos favoritos
$sql = "SELECT p.* FROM wishlist w 
        JOIN productos p ON w.producto_id = p.id
        WHERE w.usuario_id = $user_id";

$favoritos = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Mis Favoritos ❤️</title>
<link rel="stylesheet" href="estilos.css">
</head>

<body>

<h1 class="wishlist-title">Mis Favoritos ❤️</h1>

<a href="index.php" class="volver">← Volver a la tienda</a>

<div class="productos">
<?php
if ($favoritos->num_rows == 0) {
    echo "<p style='text-align:center;font-size:18px;margin-top:30px;'>No tienes productos favoritos aún.</p>";
} else {
    while ($fila = $favoritos->fetch_assoc()) { ?>
    
        <div class="producto">
            <button class="fav-btn active" data-id="<?php echo $fila['id']; ?>">❤️</button>

            <img src="img/<?php echo $fila['imagen']; ?>" alt="">
            
            <h2><?php echo $fila['nombre']; ?></h2>
            <p>L <?php echo $fila['precio']; ?></p>

            <a href="producto.php?id=<?php echo $fila['id']; ?>" class="btn">Ver más</a>
            <a href="carrito.php?agregar=<?php echo $fila['id']; ?>" class="btn">Agregar al carrito</a>
        </div>

<?php 
    }
}
?>
</div>

<!-- SCRIPT PARA ELIMINAR DE FAVORITOS EN VIVO -->
<script>
document.querySelectorAll('.fav-btn').forEach(btn => {
    btn.addEventListener('click', () => {

        const card = btn.closest(".producto");
        const pid = btn.getAttribute("data-id");

        fetch("wishlist_toggle.php", {
            method: "POST",
            headers: {"Content-Type": "application/x-www-form-urlencoded"},
            body: "producto_id=" + pid
        })
        .then(res => res.text())
        .then(resp => {
            if (resp === "REMOVED") {
                card.style.opacity = "0";
                setTimeout(() => card.remove(), 300);
            }
        });

    });
});
</script>

</body>
</html>
