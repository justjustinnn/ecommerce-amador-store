<?php
session_start();
include 'db.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Amador Online Store</title>
    <link rel="stylesheet" href="estilos.css">

    <style>
        body {
            background: #f5f5f5;
            font-family: Poppins, Arial;
            margin: 0;
            padding: 0;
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

        /* NAVBAR */
        .navbar {
            width: 100%;
            background: white;
            padding: 15px 40px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-content {
            max-width: 1200px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 28px;
            padding: 0;
            margin: 0;
        }

        .nav-links a {
            text-decoration: none;
            font-size: 16px;
            color: #333;
            font-weight: 500;
            padding: 6px 10px;
            border-radius: 6px;
            transition: 0.25s ease;
        }

        .nav-links a:hover {
            background: #111;
            color: white;
        }

        /* BOTÓN PANEL ADMIN */
        .admin-btn {
            background: #111;
            color: white !important;
            padding: 6px 14px;
            border-radius: 8px;
            font-weight: 500;
            transition: .25s;
        }
        .admin-btn:hover {
            background: #333;
        }

        /* HERO */
        .hero {
            background: linear-gradient(135deg, #000, #222);
            color: white;
            padding: 60px 30px;
            text-align: center;
        }
        .hero h1 { font-size: 48px; }
        .hero p { font-size: 20px; opacity: .8; }

        /* PRODUCTOS GRID */
        .productos {
            max-width: 1100px;
            margin: 50px auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }

        .producto {
            background: white;
            border-radius: 14px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0,0,0,.07);
            transition: transform .2s;
            position: relative;
        }
        .producto:hover { transform: translateY(-5px); }

        .producto img {
            width: 100%;
            height: 250px;
            object-fit: contain;
        }

        .precio { font-size: 18px; font-weight: bold; }

        .fav-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 24px;
            background:none;
            border:none;
            cursor:pointer;
        }
        .fav-btn.active { color:red; }

        .btn {
            background: black;
            color: white;
            padding: 10px 18px;
            border-radius: 8px;
            display: inline-block;
            margin-top: 10px;
            text-decoration: none;
        }
    </style>
</head>

<body>

<!-- ALERTA GLOBAL -->
<div id="alerta-global"></div>

<!-- NAVBAR -->
<nav class="navbar">
    <div class="nav-content">
        <ul class="nav-links">
            <li><a href="index.php">Inicio</a></li>
            <li><a href="wishlist.php">Favoritos ❤️</a></li>
            <li><a href="carrito.php">Carrito 🛒</a></li>
            <li><a href="mis_ordenes.php">Mis pedidos 📦</a></li>

            <!-- SOLO ADMIN -->
            <?php if(isset($_SESSION['user_rol']) && $_SESSION['user_rol'] === 'admin'): ?>
                <li><a href="admin_dashboard.php" class="admin-btn">⬅️ Panel Admin</a></li>
            <?php endif; ?>

            <!-- LOGIN / PERFIL -->
            <?php if(isset($_SESSION['user_id'])): ?>
                <li><a href="perfil.php">Perfil 👤</a></li>
                <li><a href="logout.php?logout=1" style="color:#d00; font-weight:600;">Cerrar sesión ⛔</a></li>
            <?php else: ?>
                <li><a href="login.php">Ingresar</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<!-- BUSCADOR -->
<form method="GET" style="text-align:center; margin:25px 0;">
    <input 
        type="text" 
        name="buscar" 
        placeholder="Buscar productos..." 
        value="<?= $_GET['buscar'] ?? '' ?>"
        style="padding:12px; width:260px; border-radius:10px; border:1px solid #ccc;"
    >
    <button style="padding:12px 18px; background:black; color:white; border:none; border-radius:10px; cursor:pointer;">
        Buscar
    </button>
</form>

<!-- HERO -->
<div class="hero">
    <h1>Amador Online Store</h1>
    <p>La mejor selección de productos — calidad, estilo y comodidad</p>
</div>

<!-- PRODUCTOS -->
<div class="productos">
<?php
$condicion = "";
if (!empty($_GET['buscar'])) {
    $busqueda = $conexion->real_escape_string($_GET['buscar']);
    $condicion = "WHERE nombre LIKE '%$busqueda%'";
}

$consulta = $conexion->query("SELECT * FROM productos $condicion ORDER BY id DESC");

if ($consulta->num_rows === 0) {
    echo "<p style='grid-column:1/-1; text-align:center; font-size:20px;'>No se encontraron productos.</p>";
}

while ($fila = $consulta->fetch_assoc()):
    $isFav = false;

    if (isset($_SESSION['user_id'])) {
        $uid = $_SESSION['user_id'];
        $pid = $fila['id'];
        $check = $conexion->query("SELECT * FROM wishlist WHERE usuario_id=$uid AND producto_id=$pid");
        if ($check->num_rows > 0) $isFav = true;
    }
?>
    <div class="producto">
        <button class="fav-btn <?= $isFav ? 'active' : '' ?>" data-id="<?= $fila['id'] ?>">❤️</button>

        <img src="img/<?= $fila['imagen'] ?>" alt="">
        <h2><?= $fila['nombre'] ?></h2>
        <p class="precio">L <?= $fila['precio'] ?></p>

        <a href="producto.php?id=<?= $fila['id'] ?>" class="btn">Ver más</a>
        <a href="carrito.php?agregar=<?= $fila['id'] ?>&msg=added" class="btn">Agregar al carrito</a>
    </div>

<?php endwhile; ?>
</div>

<script>
// --- WISHLIST ---
document.querySelectorAll('.fav-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        fetch("wishlist_toggle.php", {
            method: "POST",
            headers: {"Content-Type": "application/x-www-form-urlencoded"},
            body: "producto_id=" + btn.dataset.id
        })
        .then(res => res.text())
        .then(r => {
            if (r === "ADDED") {
                btn.classList.add("active");
                mostrarAlerta("Añadido a favoritos");
            } else {
                btn.classList.remove("active");
                mostrarAlerta("Quitado de favoritos");
            }
        });
    });
});

// --- ALERTAS GLOBALES ---
function mostrarAlerta(msg) {
    const alerta = document.getElementById("alerta-global");
    alerta.innerText = msg;
    alerta.classList.add("show");
    setTimeout(() => alerta.classList.remove("show"), 2500);
}

const url = new URL(window.location.href);

if (url.searchParams.get("msg") === "added")
    mostrarAlerta("Producto añadido al carrito");

if (url.searchParams.get("logout") === "1")
    mostrarAlerta("Sesión cerrada correctamente");
</script>

</body>
</html>
