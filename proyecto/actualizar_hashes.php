<?php
// Incluye tu archivo de conexión a la base de datos
require_once 'conexion.php';

echo "<h1>Actualizando contraseñas a formato hash...</h1>";

// 1. Selecciona los usuarios cuyas contraseñas NO son un hash
// El patrón '$2y$%' busca los hashes generados por BCRYPT, que es el estándar
$sql = "SELECT Id_usuario, password FROM usuarios WHERE password NOT LIKE '$2y$%'";
$result = $conn->query($sql);

if ($result === false) {
    die("Error en la consulta: " . $conn->error);
}

if ($result->num_rows > 0) {
    echo "<p>Se encontraron " . $result->num_rows . " contraseñas en texto plano para actualizar.</p>";

    // 2. Prepara la consulta para actualizar cada registro
    $stmt = $conn->prepare("UPDATE usuarios SET password = ? WHERE Id_usuario = ?");

    while($row = $result->fetch_assoc()) {
        $id = $row['Id_usuario'];
        $password_plano = $row['password'];

        // 3. Verifica que la contraseña no esté vacía antes de hashearla
        if (!empty($password_plano)) {
            // Crea el hash seguro para la contraseña actual
            $hash = password_hash($password_plano, PASSWORD_BCRYPT);

            // 4. Actualiza el registro en la base de datos con el nuevo hash
            $stmt->bind_param("si", $hash, $id);
            if ($stmt->execute()) {
                echo "Usuario ID: " . $id . " - Contraseña actualizada correctamente.<br>";
            } else {
                echo "<b>Error actualizando usuario ID: " . $id . "</b><br>";
            }
        } else {
            echo "Usuario ID: " . $id . " - Contraseña vacía, se omitió.<br>";
        }
    }
    
    $stmt->close();
    echo "<h2>¡Proceso completado!</h2>";

} else {
    echo "<p>No se encontraron contraseñas en texto plano para actualizar. ¡Todo parece estar en orden!</p>";
}

$conn->close();

echo "<p style='color:red; font-weight:bold;'>ADVERTENCIA: Por seguridad, elimina este archivo (actualizar_hashes.php) de tu servidor ahora.</p>";

?>