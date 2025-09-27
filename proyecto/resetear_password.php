<?php
require_once 'conexion.php';
$token = $_GET['token'] ?? null;
$mensaje = '';

// 1. Verificar que se proporcionó un token en la URL
if (!$token) {
    die("Token no proporcionado. El enlace parece estar incompleto.");
}

// 2. Buscar el token en la base de datos para asegurarse de que es válido y no ha expirado
// Nota: Usamos Id_usuario para que coincida con tu columna en la base de datos
$stmt = $conn->prepare("SELECT Id_usuario FROM usuarios WHERE reset_token = ? AND reset_expires > NOW()");
$stmt->bind_param("s", $token);
$stmt->execute();
$stmt->store_result();

// Si no se encuentra el token, el enlace ya no es válido
if ($stmt->num_rows === 0) {
    die("El token no es válido o ha expirado. Por favor, solicita un nuevo enlace de recuperación.");
}

// 3. Si el token es válido y se envía el formulario, procesar la nueva contraseña
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nueva_pass = $_POST['password'];
    $confirmar_pass = $_POST['password_confirm'];

    if (strlen($nueva_pass) < 8) {
        $mensaje = "La contraseña debe tener al menos 8 caracteres.";
    } elseif ($nueva_pass !== $confirmar_pass) {
        $mensaje = "Las contraseñas no coinciden.";
    } else {
        // Hashear la nueva contraseña antes de guardarla
        $hash = password_hash($nueva_pass, PASSWORD_BCRYPT);

        // Actualizar la contraseña del usuario y limpiar el token para que no se pueda reutilizar
        $stmt_update = $conn->prepare("UPDATE usuarios SET password = ?, reset_token = NULL, reset_expires = NULL WHERE reset_token = ?");
        $stmt_update->bind_param("ss", $hash, $token);
        $stmt_update->execute();

        $mensaje = "¡Tu contraseña ha sido actualizada exitosamente! Ya puedes <a href='login.php'>iniciar sesión</a>.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Restablecer Contraseña</title>
    <link rel="stylesheet" href="style.css"> </head>
<body>
    <form class="login-form" method="post">
        <h2>Restablecer Contraseña</h2>
        
        <?php if($mensaje): ?>
            <div class="mensaje" style="color: green;"><?php echo $mensaje; ?></div>
        <?php else: ?>
            <p>Ingresa tu nueva contraseña.</p>
            <input type="password" name="password" placeholder="Nueva contraseña" required>
            <input type="password" name="password_confirm" placeholder="Confirmar nueva contraseña" required>
            <button type="submit">Cambiar Contraseña</button>
        <?php endif; ?>
    </form>
</body>
</html>