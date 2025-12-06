<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=login");
    exit();
}

if (!isset($_SESSION['user_rol']) || $_SESSION['user_rol'] !== 'admin') {
    header("Location: index.php?error=forbidden");
    exit();
}
?>
