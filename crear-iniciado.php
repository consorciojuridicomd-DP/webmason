<?php
/**
 * CREAR USUARIO DE INICIADO - Para pruebas
 * R:. L:. S:. CABALLEROS DE LOS ANDES Nro. 181
 */

require_once 'config/config.php';

echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Crear Usuario Iniciado</title>";
echo "<style>body{background:#000;color:#f4c025;font-family:monospace;padding:20px;} .success{color:#0f0;} .error{color:#f00;}</style>";
echo "</head><body>";

echo "<h1>🔐 CREAR USUARIO DE INICIADO</h1><hr>";

try {
    $db = Database::getInstance()->getConnection();
    
    // Datos del iniciado
    $nombre_completo = "Juan Pérez García";
    $nombre_masonico = "Hiram";
    $email = "iniciado@logia181.com";
    $password = "Iniciado123!";
    $grado_masonico = "Aprendiz";
    $estado = "Activo";
    $fecha_iniciacion = "2024-01-15";
    $ocupacion = "Arquitecto";
    
    // Verificar si ya existe
    $stmt = $db->prepare("SELECT id FROM miembros WHERE email = ?");
    $stmt->execute([$email]);
    
    if ($stmt->fetch()) {
        echo "<p class='success'>✅ El usuario YA EXISTE:</p>";
        echo "<p><strong>Email:</strong> $email</p>";
        echo "<p><strong>Contraseña:</strong> $password</p>";
    } else {
        // Crear usuario
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
        
        $stmt = $db->prepare("
            INSERT INTO miembros (nombre_completo, nombre_masónico, email, password, grado_masónico, estado, fecha_iniciacion, ocupacion) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $nombre_completo,
            $nombre_masonico,
            $email,
            $hashedPassword,
            $grado_masonico,
            $estado,
            $fecha_iniciacion,
            $ocupacion
        ]);
        
        echo "<p class='success'>✅ USUARIO CREADO EXITOSAMENTE:</p>";
        echo "<table border='1' cellpadding='10' style='border-collapse:collapse;border-color:#333;'>";
        echo "<tr><th>Campo</th><th>Valor</th></tr>";
        echo "<tr><td>Nombre Completo</td><td>$nombre_completo</td></tr>";
        echo "<tr><td>Nombre Masónico</td><td>$nombre_masonico</td></tr>";
        echo "<tr><td>Email</td><td><strong>$email</strong></td></tr>";
        echo "<tr><td>Contraseña</td><td><strong>$password</strong></td></tr>";
        echo "<tr><td>Grado</td><td>$grado_masonico</td></tr>";
        echo "<tr><td>Estado</td><td>$estado</td></tr>";
        echo "<tr><td>Fecha Iniciación</td><td>$fecha_iniciacion</td></tr>";
        echo "<tr><td>Ocupación</td><td>$ocupacion</td></tr>";
        echo "</table>";
    }
    
    echo "<hr><h3>📋 TODOS LOS USUARIOS:</h3>";
    $stmt = $db->query("SELECT id, nombre_masónico, email, grado_masónico, estado FROM miembros");
    $miembros = $stmt->fetchAll();
    
    echo "<table border='1' cellpadding='10' style='border-collapse:collapse;border-color:#333;width:100%;'>";
    echo "<tr><th>ID</th><th>Nombre Masónico</th><th>Email</th><th>Grado</th><th>Estado</th></tr>";
    foreach ($miembros as $m) {
        echo "<tr>";
        echo "<td>{$m['id']}</td>";
        echo "<td>{$m['nombre_masónico']}</td>";
        echo "<td>{$m['email']}</td>";
        echo "<td>{$m['grado_masónico']}</td>";
        echo "<td>{$m['estado']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<hr><p><a href='auth/login.php' style='color:#0f0;'>Ir al Login →</a></p>";
    
} catch (PDOException $e) {
    echo "<p class='error'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "</body></html>";
?>
