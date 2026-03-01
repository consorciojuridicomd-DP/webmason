<?php
/**
 * ACTUALIZAR CONTRASEÑAS
 * Corrige los hashes de contraseña en la base de datos
 */

require_once 'config/config.php';

echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Actualizar Contraseñas</title>";
echo "<style>body{background:#000;color:#f4c025;font-family:monospace;padding:20px;} .success{color:#0f0;} .error{color:#f00;} h1{text-shadow:0 0 15px rgba(244,192,37,0.6);} a{color:#0f0;}</style>";
echo "</head><body>";

echo "<h1>🔐 ACTUALIZAR CONTRASEÑAS</h1><hr>";

try {
    $db = Database::getInstance()->getConnection();
    
    // Contraseña por defecto
    $defaultPassword = 'Admin123!';
    
    // Generar hash correcto
    $correctHash = password_hash($defaultPassword, PASSWORD_BCRYPT, ['cost' => 10]);
    
    echo "<h3>Contraseña: <code>$defaultPassword</code></h3>";
    echo "<p>Hash correcto: <code>$correctHash</code></p>";
    
    // Actualizar todos los miembros
    $stmt = $db->prepare("UPDATE miembros SET password = ? WHERE id = ?");
    
    $stmt->execute([$correctHash, 1]);
    $stmt->execute([$correctHash, 2]);
    $stmt->execute([$correctHash, 3]);
    $stmt->execute([$correctHash, 4]);
    $stmt->execute([$correctHash, 5]);
    
    echo "<p class='success'>✅ ¡Contraseñas actualizadas exitosamente!</p>";
    echo "<p>Todos los miembros ahora tienen la contraseña: <code>Admin123!</code></p>";
    
    // Verificar
    echo "<hr><h3>🧪 VERIFICANDO:</h3>";
    
    $stmt = $db->query("SELECT id, nombre_masónico, email, password FROM miembros");
    $miembros = $stmt->fetchAll();
    
    echo "<table border='1' cellpadding='10' style='border-collapse:collapse;border-color:#333;width:100%;'>";
    echo "<tr><th>ID</th><th>Nombre</th><th>Email</th><th>Prueba</th></tr>";
    
    foreach ($miembros as $m) {
        $verify = password_verify($defaultPassword, $m['password']);
        $statusClass = $verify ? 'success' : 'error';
        $statusIcon = $verify ? '✅' : '❌';
        
        echo "<tr>";
        echo "<td>{$m['id']}</td>";
        echo "<td>{$m['nombre_masónico']}</td>";
        echo "<td>{$m['email']}</td>";
        echo "<td class='$statusClass'>$statusIcon " . ($verify ? 'Funciona' : 'Falla') . "</td>";
        echo "</tr>";
    }
    
    echo "</table>";
    
    echo "<hr><p class='success'><strong>¡LISTO! Ahora puedes usar el login con:</strong></p>";
    echo "<p>Email: <code>admin@logia181.com</code></p>";
    echo "<p>Contraseña: <code>Admin123!</code></p>";
    echo "<p><a href='auth/login.php'>Ir al Login →</a></p>";
    
} catch (PDOException $e) {
    echo "<p class='error'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "</body></html>";
?>
