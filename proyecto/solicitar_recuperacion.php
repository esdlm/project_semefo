<?php
require_once 'conexion.php';
$mensaje = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    $stmt = $conn->prepare("SELECT Id_usuario FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Generar un token seguro y único
        $token = bin2hex(random_bytes(50));
        // Establecer una fecha de expiración (ej. 1 hora)
        $expires = new DateTime();
        $expires->add(new DateInterval('PT1H'));
        $expires_str = $expires->format('Y-m-d H:i:s');

        // Guardar el token y la fecha en la base de datos
        $stmt_update = $conn->prepare("UPDATE usuarios SET reset_token = ?, reset_expires = ? WHERE email = ?");
        $stmt_update->bind_param("sss", $token, $expires_str, $email);
        $stmt_update->execute();

        // Enviar el correo (simulación)
        // En un servidor real, aquí usarías una librería como PHPMailer
        $enlace = "http://localhost/proyecto/resetear_password.php?token=" . $token;
        $mensaje = "Se ha enviado un enlace de recuperación a tu correo. <br><strong>(Simulación)</strong> Haz clic aquí: <a href='$enlace'>$enlace</a>";
        
    } else {
        $mensaje = "No se encontró ninguna cuenta con ese correo electrónico.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recuperar Contraseña</title>
    <link rel="stylesheet" href="style.css"> </head>
<body>
    <form class="login-form" method="post">
        <h2>Recuperar Contraseña</h2>
        <p>Ingresa tu correo electrónico y te enviaremos un enlace para restablecer tu contraseña.</p>
        
        <?php if($mensaje): ?>
            <div class="mensaje"><?php echo $mensaje; ?></div>
        <?php endif; ?>

        <input type="email" name="email" placeholder="Correo electrónico" required>
        <button type="submit">Enviar enlace</button>
        <div style="text-align: center; margin-top: 15px;">
            <a href="login.php">Volver al inicio de sesión</a>
        </div>
    </form>
</body>
</html>