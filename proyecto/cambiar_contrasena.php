<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];
$mensaje = "";

// Función para detectar sucesiones (sin cambios)
function tiene_sucesion($password) {
    $len = strlen($password);
    for ($i = 0; $i < $len - 2; $i++) {
        $a = ord($password[$i]);
        $b = ord($password[$i + 1]);
        $c = ord($password[$i + 2]);
        if (($b === $a + 1 && $c === $b + 1) || ($b === $a - 1 && $c === $b - 1)) return true;
    }
    return false;
}

// Procesar el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $actual = $_POST['contrasena_actual'];
    $nueva = $_POST['contrasena_nueva'];
    $confirmar = $_POST['contrasena_confirmar'];

    // Obtener el hash actual de la base de datos
    $stmt = $conn->prepare("SELECT password FROM usuarios WHERE username = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $stmt->bind_result($hash_bd);
    $stmt->fetch();
    $stmt->close();

    // AHORA: Verificar contraseña actual usando password_verify()
    if (!password_verify($actual, $hash_bd)) {
        $mensaje = "La contraseña actual es incorrecta.";
    } elseif (strlen($nueva) < 8 || !preg_match('/[A-Za-z]/', $nueva) || !preg_match('/[0-9]/', $nueva)) {
        $mensaje = "La contraseña debe tener al menos 8 caracteres, incluir letras y números.";
    } elseif (tiene_sucesion($nueva)) {
        $mensaje = "La contraseña no debe contener sucesiones de letras o números.";
    } elseif ($nueva !== $confirmar) {
        $mensaje = "Las contraseñas nuevas no coinciden.";
    } elseif (empty($nueva)) {
        $mensaje = "La nueva contraseña no puede estar vacía.";
    } else {
        // AHORA: Cifrar la nueva contraseña antes de guardarla
        $nuevo_hash = password_hash($nueva, PASSWORD_BCRYPT);

        // Actualizar con el nuevo hash
        $stmt = $conn->prepare("UPDATE usuarios SET password = ? WHERE username = ?");
        $stmt->bind_param("ss", $nuevo_hash, $user);
        
        if ($stmt->execute()) {
            $mensaje = "¡Contraseña cambiada exitosamente!";
        } else {
            $mensaje = "Error al cambiar la contraseña.";
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cambiar Contraseña</title>
    <link rel="stylesheet" href="style.css">
    <style>
    /* Estilos generales del formulario (los tuyos estaban bien) */
    .form-cambiar {
        max-width: 350px;
        margin: 40px auto;
        padding: 20px;
        background: #f5f5f5;
        border-radius: 8px;
    }
    .mensaje {
        color: #d00;
        margin-bottom: 10px;
        text-align: center;
    }
    .form-cambiar button[type="submit"] {
        width: 100%;
        padding: 8px;
        background: #333;
        color: #fff;
        border: none;
        border-radius: 4px;
        margin-top: 10px; /* Pequeño ajuste */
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

    .input-group {
        position: relative; 
        margin-bottom: 15px; 
    }

    .input-group input {
        width: 100%;
        padding: 8px 40px 8px 12px; 
        box-sizing: border-box; 
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    .ver-toggle {
        position: absolute; 
        right: 10px;       
        top: 50%;         
        transform: translateY(-50%); 
        background: none;
        border: none;
        cursor: pointer;
        color: #555;
        font-size: 20px;
        padding: 0;
    }
</style>
</head>
<body>
    <form class="form-cambiar" method="post" action="">
        <h2>Cambiar Contraseña</h2>
        <?php if ($mensaje): ?>
            <div class="mensaje"><?php echo $mensaje; ?></div>
        <?php endif; ?>

        <div class="input-group">
            <input type="password" name="contrasena_actual" id="contrasena_actual" placeholder="Contraseña actual" required>
            <button type="button" class="ver-toggle" onclick="togglePassword('contrasena_actual', this)">👁️</button>
        </div>
        <div class="input-group">
            <input type="password" name="contrasena_nueva" id="contrasena_nueva" placeholder="Nueva contraseña" required>
            <button type="button" class="ver-toggle" onclick="togglePassword('contrasena_nueva', this)">👁️</button>
        </div>
        <div class="input-group">
            <input type="password" name="contrasena_confirmar" id="contrasena_confirmar" placeholder="Confirmar nueva contraseña" required>
            <button type="button" class="ver-toggle" onclick="togglePassword('contrasena_confirmar', this)">👁️</button>
        </div>

        <button type="submit">Cambiar</button>
    </form>

    <a href="dashboard.php" class="btn-regresar">Regresar al menú principal</a>

    <script>
        function togglePassword(id, btn) {
            const input = document.getElementById(id);
            if (input.type === "password") {
                input.type = "text";
                btn.textContent = "🙈";
            } else {
                input.type = "password";
                btn.textContent = "👁️";
            }
        }
    </script>
</body>
</html>