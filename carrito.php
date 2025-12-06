<?php
session_start();
include 'db.php';

// Crear carrito si no existe
if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}


// ===============================
// AGREGAR PRODUCTO
// ===============================
if (isset($_GET['agregar'])) {
    $id = (int) $_GET['agregar'];
    $_SESSION['carrito'][$id] = ($_SESSION['carrito'][$id] ?? 0) + 1;

    header("Location: carrito.php?added=1");
    exit();
}


// ===============================
// RESTAR CANTIDAD
// ===============================
if (isset($_GET['restar'])) {
    $id = (int) $_GET['restar'];

    if (isset($_SESSION['carrito'][$id])) {
        $_SESSION['carrito'][$id]--;
        if ($_SESSION['carrito'][$id] <= 0) {
            unset($_SESSION['carrito'][$id]);
        }
    }

    header("Location: carrito.php?updated=1");
    exit();
}


// ===============================
// ELIMINAR PRODUCTO
// ===============================
if (isset($_GET['eliminar'])) {
    $id = (int) $_GET['eliminar'];
    unset($_SESSION['carrito'][$id]);

    header("Location: carrito.php?removed=1");
    exit();
}


// ===============================
// VACIAR CARRITO (ARREGLADO)
// ===============================
if (isset($_GET['vaciar'])) {
    $_SESSION['carrito'] = [];
    header("Location: carrito.php?cleared=1"); // << SIN BUCLE
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Mi carrito</title>

<style>
body {
    background: #f5f5f5;
    font-family: Poppins, Arial;
    margin: 0;
    padding: 0;
}

h1 {
    text-align: center;
    padding: 25px 0;
    font-size: 34px;
    margin: 0;
}

.volver {
    margin-left: 40px;
    display: inline-block;
    margin-bottom: 15px;
    color: #555;
    font-size: 15px;
    text-decoration: none;
}

/* ALERTA GLOBAL */
#alerta-global {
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
#alerta-global.show {
    right: 25px;
    opacity: 1;
}

/* CONTENEDOR */
.carrito-container {
    display: flex;
    flex-direction: column;
    gap: 25px;
    max-width: 900px;
    margin: 30px auto;
}

/* ITEM */
.carrito-item {
    display: flex;
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    align-items: center;
    gap: 20px;
    transition: transform .2s ease;
}

.carrito-item.pop {
    transform: scale(1.04);
}

.carrito-img-box img {
    width: 120px;
    height: auto;
    border-radius: 10px;
    background: #fafafa;
    padding: 10px;
    border: 1px solid #eee;
}

/* INFO */
.carrito-info {
    flex: 1;
}

.carrito-info h2 {
    margin: 0 0 8px;
    font-size: 22px;
    font-weight: bold;
}

/* CONTROLES */
.carrito-controles {
    display: flex;
    gap: 10px;
    align-items: center;
    margin: 10px 0;
}

.carrito-btn-cant {
    background: #111;
    color: white;
    padding: 6px 14px;
    border-radius: 5px;
    font-size: 18px;
    text-decoration: none;
}

.carrito-cantidad {
    font-size: 18px;
    font-weight: bold;
}

.carrito-eliminar {
    color: red;
    text-decoration: none;
    margin-top: 8px;
    display: inline-block;
}

.carrito-subtotal {
    margin-top: 5px;
    font-size: 16px;
    font-weight: bold;
}

/* RESUMEN */
.carrito-resumen {
    max-width: 900px;
    margin: 30px auto;
    padding: 25px;
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    text-align: center;
}

.carrito-acciones {
    display: flex;
    justify-content: center;
    gap: 20px;
}

.btn {
    padding: 10px 20px;
    background: #000;
    color: white;
    text-decoration: none;
    border-radius: 6px;
}

.btn-secundario {
    background: #bbb;
    color: black;
}
</style>

</head>
<body>

<div id="alerta-global"></div>

<h1>Mi carrito</h1>

<a href="index.php" class="volver">← Seguir comprando</a>

<?php
if (empty($_SESSION['carrito'])) {
    echo "<p class='carrito-vacio'>Tu carrito está vacío.</p>";
    exit();
}
?>

<div class="carrito-container">
<?php
$total = 0;

foreach ($_SESSION['carrito'] as $id => $cantidad) {
    $resultado = $conexion->query("SELECT * FROM productos WHERE id = $id");

    if ($producto = $resultado->fetch_assoc()) {
        $subtotal = $producto['precio'] * $cantidad;
        $total += $subtotal;
?>
    <div class="carrito-item">
        <div class="carrito-img-box">
            <img src="img/<?php echo $producto['imagen']; ?>">
        </div>

        <div class="carrito-info">
            <h2><?php echo $producto['nombre']; ?></h2>

            <p class="carrito-precio-unit">Precio: L <?php echo $producto['precio']; ?></p>

            <div class="carrito-controles">
                <a href="carrito.php?restar=<?php echo $producto['id']; ?>" class="carrito-btn-cant">−</a>
                <span class="carrito-cantidad"><?php echo $cantidad; ?></span>
                <a href="carrito.php?agregar=<?php echo $producto['id']; ?>" class="carrito-btn-cant">+</a>
            </div>

            <p class="carrito-subtotal">Subtotal: L <?php echo number_format($subtotal, 2); ?></p>

            <a href="carrito.php?eliminar=<?php echo $producto['id']; ?>" class="carrito-eliminar">Eliminar</a>
        </div>
    </div>
<?php
    }
}
?>
</div>

<div class="carrito-resumen">
    <h2>Total: L <?php echo number_format($total, 2); ?></h2>

    <div class="carrito-acciones">
        <a href="carrito.php?vaciar=1" class="btn btn-secundario">Vaciar carrito</a>
        <a href="comprar.php" class="btn">Ir a pagar</a>
    </div>
</div>

<script>
// Animación al tocar +/- 
document.querySelectorAll(".carrito-btn-cant").forEach(btn => {
    btn.addEventListener("click", () => {
        const item = btn.closest(".carrito-item");
        item.classList.add("pop");
        setTimeout(() => item.classList.remove("pop"), 200);
    });
});


// ALERTAS
function mostrarAlerta(msg, tipo = "ok") {
    const alerta = document.getElementById("alerta-global");

    alerta.innerText = msg;

    if (tipo === "ok") alerta.style.background = "#22c55e";

    alerta.classList.add("show");

    setTimeout(() => {
        alerta.classList.remove("show");
    }, 2500);
}


// Detectar mensajes desde URL
const url = new URL(window.location.href);

if (url.searchParams.get("added") === "1") {
    mostrarAlerta("Producto añadido al carrito");
}

if (url.searchParams.get("updated") === "1") {
    mostrarAlerta("Cantidad actualizada");
}

if (url.searchParams.get("removed") === "1") {
    mostrarAlerta("Producto eliminado");
}

if (url.searchParams.get("cleared") === "1") {
    mostrarAlerta("Carrito vaciado");
}
</script>

</body>
</html>

