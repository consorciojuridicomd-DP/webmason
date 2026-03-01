<?php
/**
 * PRUEBA DE CONTRASEÑA
 * Verifica que las contraseñas de la BD funcionen
 */

require_once 'config/config.php';

echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Prueba de Contraseña</title>";
echo "<style>body{background:#000;color:#f4c025;font-family:monospace;padding:20px;} .success{color:#0f0;} .error{color:#f00;} pre{background:#111;padding:15px;border:1px solid #333;}</style>";
echo "</head><body>";

echo "<h1>🔐 PRUEBA DE CONTRASEÑAS</h1><hr>";

try {
    $db = Database::getInstance()->getConnection();
    
    // Obtener todos los miembros
    $stmt = $db->query("SELECT id, nombre_masónico, email, password, grado_masónico, estado FROM miembros");
    $miembros = $stmt->fetchAll();
    
    echo "<h3>Miembros en la base de datos:</h3>";
    echo "<p>Total: <strong>" . count($miembros) . "</strong></p>";
    
    if (count($miembros) === 0) {
        echo "<p class='error'>❌ No hay miembros en la base de datos. Debes ejecutar la instalación primero.</p>";
        echo "<p><a href='install.html' style='color:#0f0;'>Ir a la instalación →</a></p>";
    } else {
        echo "<table border='1' cellpadding='10' style='border-collapse:collapse;border-color:#333;width:100%;'>";
        echo "<tr><th>ID</th><th>Nombre</th><th>Email</th><th>Grado</th><th>Estado</th><th>Hash Password</th><th>Prueba</th></tr>";
        
        $testPassword = 'Admin123!';
        
        foreach ($miembros as $m) {
            $verify = password_verify($testPassword, $m['password']);
            $statusClass = $verify ? 'success' : 'error';
            $statusIcon = $verify ? '✅' : '❌';
            
            echo "<tr>";
            echo "<td>{$m['id']}</td>";
            echo "<td>{$m['nombre_masónico']}</td>";
            echo "<td>{$m['email']}</td>";
            echo "<td>{$m['grado_masónico']}</td>";
            echo "<td>{$m['estado']}</td>";
            echo "<td style='font-size:10px;'>" . substr($m['password'], 0, 30) . "...</td>";
            echo "<td class='$statusClass'>$statusIcon " . ($verify ? 'Funciona' : 'Falla') . "</td>";
            echo "</tr>";
        }
        
        echo "</table>";
        
        echo "<hr><h3>🔐 PROBAR CON ESTE EMAIL:</h3>";
        echo "<p><code>admin@logia181.com</code></p>";
        echo "<p>Contraseña: <code>Admin123!</code></p>";
        
        // Probar login directo
        echo "<hr><h3>🧪 INTENTO DE LOGIN DIRECTO:</h3>";
        $stmt = $db->prepare("SELECT * FROM miembros WHERE email = ?");
        $stmt->execute(['admin@logia181.com']);
        $user = $stmt->fetch();
        
        if ($user) {
            echo "<p class='success'>✅ Usuario encontrado</p>";
            echo "<pre>";
            print_r($user);
            echo "</pre>";
            
            $verify = password_verify($testPassword, $user['password']);
            if ($verify) {
                echo "<p class='success'>✅ La contraseña ES CORRECTA - password_verify() = true</p>";
            } else {
                echo "<p class='error'>❌ La contraseña NO coincide - password_verify() = false</p>";
                echo "<p>Intenta regenerar el hash:</p>";
                $newHash = password_hash($testPassword, PASSWORD_BCRYPT, ['cost' => 10]);
                echo "<p>Nuevo hash: <code>$newHash</code></p>";
            }
        } else {
            echo "<p class='error'>❌ Usuario admin@logia181.com NO encontrado</p>";
        }
    }
    
} catch (PDOException $e) {
    echo "<p class='error'>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<hr><p><a href='auth/login.php' style='color:#0f0;'>Ir al Login →</a></p>";
echo "</body></html>";
?>
