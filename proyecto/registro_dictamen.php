<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$mensaje = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['documento']) && $_FILES['documento']['error'] === UPLOAD_ERR_OK) {
        $nombreArchivo = $_FILES['documento']['name'];
        $rutaDestino = 'uploads/' . basename($nombreArchivo);

        // Crear la carpeta uploads si no existe
        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }

        if (move_uploaded_file($_FILES['documento']['tmp_name'], $rutaDestino)) {
            $mensaje = "Documento cargado exitosamente.";
        } else {
            $mensaje = "Error al cargar el documento.";
        }
    } else {
        $mensaje = "Por favor selecciona un documento para cargar.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Dictamen</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .formulario-carga {
            max-width: 400px;
            margin: 40px auto;
            padding: 20px;
            background: #f5f5f5;
            border-radius: 8px;
        }
        .formulario-carga input[type="file"] {
            margin-bottom: 15px;
        }
        .formulario-carga button {
            padding: 8px 20px;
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
    <form class="formulario-carga" method="post" enctype="multipart/form-data">
        <h2>Cargar Documento de Dictamen</h2>
        <?php if ($mensaje): ?>
            <div class="mensaje"><?php echo $mensaje; ?></div>
        <?php endif; ?>
        <input type="file" name="documento" required>
        <button type="submit">Cargar</button>
    </form>
    <a href="dashboard.php" class="btn-regresar">Menú principal</a>
</body>
</html>