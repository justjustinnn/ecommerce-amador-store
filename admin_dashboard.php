<?php
include 'proteger_admin.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin</title>
    <link rel="stylesheet" href="estilos.css">

    <style>
        body {
            font-family: Poppins, Arial;
            background: #f5f5f5;
            margin: 0;
            padding: 40px;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 28px;
            font-weight: 600;
        }

        ul {
            list-style: none;
            padding: 0;
            max-width: 400px;
            margin: auto;
        }

        li {
            margin-bottom: 15px;
        }

        .btn {
            display: block;
            text-align: center;
            padding: 14px;
            background: #111;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            transition: .25s ease;
            font-size: 16px;
        }

        .btn:hover {
            background: #333;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<h1>Bienvenido, <?php echo $_SESSION['user_nombre']; ?> (Admin)</h1>

<ul>
    <!-- Historial -->
    <li><a href="ordenes.php" class="btn">📦 Historial de órdenes</a></li>

    <!-- PANEL DE PRODUCTOS (Nuevo / Centralizado) -->
    <li><a href="admin_productos.php" class="btn">🛒 Gestionar productos</a></li>

    <!-- Volver a tienda -->
    <li><a href="index.php" class="btn">🏬 Volver a la tienda</a></li>

    <!-- Logout -->
    <li><a href="logout.php" class="btn">🚪 Cerrar sesión</a></li>
</ul>

</body>
</html>
