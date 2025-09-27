<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Menú básico */
        .menu {
            background: #333;
            padding: 10px 0;
            text-align: center;
        }
        .menu a, .menu .dropdown {
            color: #fff;
            text-decoration: none;
            margin: 0 20px;
            font-weight: bold;
            transition: color 0.2s;
            position: relative;
            display: inline-block;
        }
        .menu a:hover, .menu .dropdown:hover > a {
            color: #ffd700;
        }
        /* Estilos para el menú desplegable */
        .dropdown-content {
            display: none;
            position: absolute;
            background: #444;
            min-width: 180px;
            z-index: 1;
            left: 0;
            top: 100%;
            text-align: left;
            border-radius: 0 0 6px 6px;
        }
        .dropdown-content a {
            color: #fff;
            padding: 10px 20px;
            display: block;
            margin: 0;
            font-weight: normal;
        }
        .dropdown-content a:hover {
            background: #222;
            color: #ffd700;
        }
        .dropdown:hover .dropdown-content {
            display: block;
        }
    </style>
</head>
<body>
    <nav class="menu">
        <?php if ($user === 'admin'): ?>
            <div class="dropdown">
                <a href="#">Menú ▼</a>
                <div class="dropdown-content">
                    <a href="registro_dictamen.php" target="_blank">Registro de dictámenes</a>
                    <a href="consultas.php" target="_blank">Consultas</a>
                    <a href="#">Reportes</a>
                </div>
            </div>
            <div class="dropdown">
                <a href="#">Perfil ▼</a>
                <div class="dropdown-content">
                    <a href="actualizar_datos.php">Actualizar email</a>
                    <a href="cambiar_contrasena.php">Cambiar contraseña</a>
                </div>
            </div>
            <a href="#">Configuración</a>
        <?php elseif ($user === 'user'): ?>
            <div class="dropdown">
                <a href="#">Principal ▼</a>
                <div class="dropdown-content">
                    <a href="consultas.php" target="_blank">Consultas</a>
                    <a href="#">Ayuda</a>
                </div>
            </div>
            <div class="dropdown">
                <a href="#">Mi perfil ▼</a>
                <div class="dropdown-content">
                    <a href="actualizar_datos.php">Actualizar email</a>
                    <a href="cambiar_contrasena.php">Cambiar contraseña</a>
                </div>
            </div>
        <?php endif; ?>
        <a href="logout.php">Cerrar sesión</a>
    </nav>
    <div class="content">
        <h1>Bienvenido, <?php echo htmlspecialchars($user); ?>!</h1>
        <p>Este es tu panel principal.</p>
    </div>
</body>
</html>