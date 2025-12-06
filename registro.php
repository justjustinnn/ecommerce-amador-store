<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = $_POST['nombre'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Comprobar que el email no exista
    $check = $conexion->prepare("SELECT id FROM usuarios WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check_result = $check->get_result();

    if ($check_result->num_rows > 0) {
        $error = "Este correo ya está registrado.";
    } else {

        // Insertar nuevo usuario (rol cliente)
        $stmt = $conexion->prepare("INSERT INTO usuarios (nombre, email, password, rol) 
                                    VALUES (?, ?, ?, 'cliente')");
        $stmt->bind_param("sss", $nombre, $email, $password);
        $stmt->execute();

        header("Location: login.php?registro=1");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registrarse | Amador Store</title>

<style>
    body {
        margin: 0;
        padding: 0;
        font-family: Poppins, Arial;
        background: linear-gradient(135deg, #111, #1a1a1a, #000);
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        color: white;
    }

    .register-container {
        width: 420px;
        background: rgba(255,255,255,0.08);
        backdrop-filter: blur(12px);
        border-radius: 18px;
        padding: 40px 35px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.25);
        text-align: center;
        animation: fadeIn .5s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    h1 {
        margin-bottom: 20px;
        font-size: 28px;
        letter-spacing: 1px;
    }

    label {
        display: block;
        text-align: left;
        margin-top: 15px;
        font-size: 14px;
        color: #ddd;
    }

    input {
        width: 100%;
        padding: 12px;
        margin-top: 6px;
        border: none;
        border-radius: 8px;
        background: rgba(255,255,255,0.15);
        color: white;
        outline: none;
        font-size: 15px;
    }

    input:focus {
        background: rgba(255,255,255,0.25);
    }

    .btn {
        width: 100%;
        margin-top: 25px;
        padding: 12px;
        border: none;
        border-radius: 8px;
        background: #ff3b3b;
        color: white;
        font-size: 16px;
        cursor: pointer;
        transition: .25s;
        letter-spacing: .5px;
    }

    .btn:hover {
        background: #e22e2e;
        transform: translateY(-2px);
    }

    .error {
        margin-top: 15px;
        color: #ff6b6b;
        font-size: 14px;
    }

    .link {
        margin-top: 20px;
        font-size: 14px;
        color: #bbb;
    }

    .link a {
        color: #ff3b3b;
        text-decoration: none;
    }

    .link a:hover {
        text-decoration: underline;
    }
</style>

</head>
<body>

<div class="register-container">
    <h1>Crear cuenta</h1>

    <form method="POST">

        <label>Nombre completo:</label>
        <input type="text" name="nombre" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Contraseña:</label>
        <input type="password" name="password" required>

        <button class="btn" type="submit">Registrarse</button>

        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

    </form>

    <p class="link">
        ¿Ya tienes cuenta?  
        <a href="login.php">Inicia sesión aquí</a>
    </p>
</div>

</body>
</html>
