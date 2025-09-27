<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
$mensaje = "";

// Obtener datos del usuario
$stmt = $conn->prepare("SELECT username, email FROM usuarios WHERE username = ?");
$stmt->bind_param("s", $user);
$stmt->execute();
$stmt->bind_result($username, $email);
$stmt->fetch();
$stmt->close();

// Actualizar email si se envía el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nuevo_email = $_POST['email'];

    $stmt = $conn->prepare("UPDATE usuarios SET email = ? WHERE username = ?");
    $stmt->bind_param("ss", $nuevo_email, $user);
    if ($stmt->execute()) {
        $mensaje = "Email actualizado correctamente.";
        $email = $nuevo_email;
    } else {
        $mensaje = "Error al actualizar el email.";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Actualizar Datos</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .perfil-form {
            max-width: 400px;
            margin: 40px auto;
            padding: 20px;
            background: #f5f5f5;
            border-radius: 8px;
        }
        .perfil-form input {
            width: 100%;
            margin-bottom: 12px;
            padding: 8px;
        }
        .perfil-form button {
            width: 100%;
            padding: 8px;
            background: #333;
            color: #fff;
            border: none;
            border-radius: 4px;
        }
        .mensaje {
            color: #007700;
            margin-bottom: 10px;
            text-align: center;
        }
        .btn-regresar {
            display: block;
            margin: 30px auto 0 auto;
            padding: 10px 30px;
            background: #333;
            color: #fff;
            border: none;
            border-radius: 4px;
            text-align: center;
            text-decoration: none;
            font-size: 16px;
            cursor: pointer;
            width: fit-content;
        }
        .btn-regresar:hover {
            background: #222;
        }
    </style>
</head>
<body>
    <form class="perfil-form" method="post" action="">
        <h2>Actualizar Datos</h2>
        <?php if ($mensaje): ?>
            <div class="mensaje"><?php echo $mensaje; ?></div>
        <?php endif; ?>
        <label>Usuario</label>
        <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>" readonly>
        <label>Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
        <button type="submit">Actualizar</button>
    </form>
    <a href="dashboard.php" class="btn-regresar">Regresar al menú principal</a>
</body>
</html>