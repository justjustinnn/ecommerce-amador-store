<?php
session_start();

// BORRAR TODA LA SESIÓN
session_unset();
session_destroy();

// Redirigir al login con mensaje
header("Location: login.php?logout=1");
exit();
?>
