<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'];
    $password = $_POST['password'];

    // Buscar usuario por email
    $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {
        $user = $resultado->fetch_assoc();

        if ($password === $user['password']) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nombre'] = $user['nombre'];
            $_SESSION['user_rol'] = $user['rol'];

            if ($user['rol'] === 'admin') {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit();

        } else {
            $error = "Contraseña incorrecta.";
        }

    } else {
        $error = "Correo no encontrado.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login | Amador Store</title>

<style>
    body {
        margin: 0;
        padding: 0;
        font-family: Poppins, Arial;
        background: linear-gradient(135deg, #111, #222, #000);
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        color: white;
    }

    .login-container {
        width: 380px;
        background: rgba(255,255,255,0.08);
        backdrop-filter: blur(12px);
        border-radius: 18px;
        padding: 40px 35px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.25);
        text-align: center;
    }

    h1 {
        margin-bottom: 20px;
        letter-spacing: 1px;
        font-size: 28px;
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

    .success {
        margin-top: 15px;
        color: #66ff99;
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

<div class="login-container">
    <h1>Iniciar sesión</h1>

    <form method="POST">

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Contraseña:</label>
        <input type="password" name="password" required>

        <button class="btn" type="submit">Entrar</button>

        <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
        <?php if (isset($_GET['registro'])) echo "<p class='success'>Cuenta creada con éxito ✔️</p>"; ?>

    </form>

    <p class="link">
        ¿No tienes cuenta?
        <a href="registro.php">Regístrate aquí</a>
    </p>
</div>

</body>
</html>
