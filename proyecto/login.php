<?php
session_start();
require_once 'conexion.php';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // 1. Busca al usuario por su nombre de usuario
    $stmt = $conn->prepare("SELECT password FROM usuarios WHERE username = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($hash_bd);
        $stmt->fetch();

        // 2. Verifica la contraseña ingresada contra el hash guardado en la BD
        if (password_verify($pass, $hash_bd)) {
            // Contraseña correcta -> Inicia sesión
            $_SESSION['user'] = $user;
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Usuario o contraseña incorrectos";
        }
    } else {
        $error = "Usuario o contraseña incorrectos";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form class="login-form" method="post" action="">
        <img src="imagenes/logo.png" alt="Logo" style="display:block;margin:0 auto 20px auto;width:100px;height:auto;">
        <h2>Iniciar Sesión</h2>
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        <input type="text" name="username" placeholder="Usuario" required>
        <input type="password" name="password" placeholder="Contraseña" required>
        <button type="submit" style="background-color: #333; color: #fff;">Entrar</button>
        <div style="text-align: center; margin-top: 15px;">
    <a href="solicitar_recuperacion.php">¿Olvidaste tu contraseña?</a>
</div>
    </form>
</body>
</html>