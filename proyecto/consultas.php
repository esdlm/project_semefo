<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$archivos = [];
$directorio = 'uploads';

if (is_dir($directorio)) {
    $archivos = array_diff(scandir($directorio), ['.', '..']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consultas de Documentos</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .tabla-docs {
            margin: 40px auto;
            width: 80%;
            border-collapse: collapse;
        }
        .tabla-docs th, .tabla-docs td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        .tabla-docs th {
            background: #333;
            color: #fff;
        }
        .tabla-docs tr:nth-child(even) {
            background: #f5f5f5;
        }
        .tabla-docs a {
            color: #0074d9;
            text-decoration: underline;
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
    <h2 style="text-align:center;">Documentos Cargados</h2>
    <table class="tabla-docs">
        <tr>
            <th>Nombre del Documento</th>
            <th>Acción</th>
        </tr>
        <?php if (empty($archivos)): ?>
            <tr>
                <td colspan="2">No hay documentos cargados.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($archivos as $archivo): ?>
                <tr>
                    <td><?php echo htmlspecialchars($archivo); ?></td>
                    <td><a href="uploads/<?php echo urlencode($archivo); ?>" target="_blank">Ver/Descargar</a></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>
    <a href="dashboard.php" class="btn-regresar">Menú principal</a>
</body>
</html>