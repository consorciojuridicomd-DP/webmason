<?php
/**
 * Prueba de Conexión a la Base de Datos
 * R:. L:. S:. CABALLEROS DE LOS ANDES Nro. 181
 */

echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Prueba de Conexión</title>";
echo "<style>body{background:#000;color:#f4c025;font-family:monospace;padding:20px;} .success{color:#0f0;} .error{color:#f00;} pre{background:#111;padding:15px;border:1px solid #333;}</style>";
echo "</head><body>";

echo "<h1>🔍 Prueba de Conexión - Base de Datos</h1><hr>";

// Configuración
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'logia_caballeros_andes';

echo "<h3>Configuración:</h3>";
echo "<pre>";
echo "Host: $db_host\n";
echo "Usuario: $db_user\n";
echo "Password: " . (empty($db_pass) ? '(vacío)' : '***') . "\n";
echo "Base de Datos: $db_name\n";
echo "</pre>";

// Intentar conexión
echo "<h3>Intentando conectar...</h3>";

try {
    // Sin seleccionar base de datos primero
    $dsn = "mysql:host=$db_host;charset=utf8mb4";
    $pdo = new PDO($dsn, $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
    
    echo "<p class='success'>✅ Conexión a MySQL exitosa!</p>";
    
    // Verificar si la base de datos existe
    echo "<h3>Verificando base de datos...</h3>";
    $stmt = $pdo->query("SHOW DATABASES LIKE '$db_name'");
    $db_exists = $stmt->rowCount() > 0;
    
    if ($db_exists) {
        echo "<p class='success'>✅ La base de datos '$db_name' existe!</p>";
        
        // Conectar a la base de datos
        $dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4";
        $pdo = new PDO($dsn, $db_user, $db_pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
        
        echo "<p class='success'>✅ Conexión a la base de datos exitosa!</p>";
        
        // Verificar tablas
        echo "<h3>Verificando tablas...</h3>";
        $stmt = $pdo->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        if (count($tables) > 0) {
            echo "<p class='success'>✅ Tablas encontradas: " . count($tables) . "</p>";
            echo "<ul>";
            foreach ($tables as $table) {
                echo "<li>$table</li>";
            }
            echo "</ul>";
            
            // Verificar tabla miembros
            echo "<h3>Verificando tabla miembros...</h3>";
            $stmt = $pdo->query("SELECT COUNT(*) FROM miembros");
            $count = $stmt->fetchColumn();
            echo "<p class='success'>✅ Miembros registrados: $count</p>";
            
            if ($count > 0) {
                echo "<h3>Miembros de ejemplo:</h3>";
                $stmt = $pdo->query("SELECT id, nombre_masónico, email, grado_masónico, estado FROM miembros LIMIT 5");
                $miembros = $stmt->fetchAll();
                echo "<table border='1' cellpadding='10' style='border-collapse:collapse;border-color:#333;'>";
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
            }
            
            echo "<hr><h2 class='success'>✅ TODO ESTÁ CORRECTO! El sistema está listo para usarse.</h2>";
            echo "<p><a href='auth/login.php' style='color:#f4c025;'>Ir al Login →</a></p>";
            
        } else {
            echo "<p class='error'>❌ No se encontraron tablas. Debes importar el archivo SQL.</p>";
            echo "<p>Importa el archivo: <code>database/logia_caballeros_andes.sql</code></p>";
        }
        
    } else {
        echo "<p class='error'>❌ La base de datos '$db_name' NO existe!</p>";
        echo "<h3>Solución:</h3>";
        echo "<ol>";
        echo "<li>Abre phpMyAdmin: <a href='http://localhost/phpmyadmin' target='_blank'>http://localhost/phpmyadmin</a></li>";
        echo "<li>Haz clic en 'Importar' o 'SQL'</li>";
        echo "<li>Selecciona el archivo: <code>database/logia_caballeros_andes.sql</code></li>";
        echo "<li>Ejecuta la importación</li>";
        echo "</ol>";
        
        // Intentar crear la base de datos
        echo "<h3>Intentando crear la base de datos...</h3>";
        try {
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            echo "<p class='success'>✅ Base de datos creada exitosamente!</p>";
            echo "<p>Ahora importa el archivo SQL para crear las tablas.</p>";
        } catch (Exception $e) {
            echo "<p class='error'>❌ No se pudo crear la base de datos: " . $e->getMessage() . "</p>";
        }
    }
    
} catch (PDOException $e) {
    echo "<p class='error'>❌ Error de conexión: " . $e->getMessage() . "</p>";
    echo "<h3>Posibles soluciones:</h3>";
    echo "<ul>";
    echo "<li>Verifica que MySQL/MariaDB esté corriendo en Laragon</li>";
    echo "<li>Verifica que el usuario 'root' tenga permisos</li>";
    echo "<li>Verifica que el puerto de MySQL sea el correcto (por defecto 3306)</li>";
    echo "</ul>";
}

echo "<hr>";
echo "<p style='color:#666;font-size:12px;'>R:. L:. S:. Caballeros de los Andes Nro. 181 © 6024</p>";
echo "</body></html>";
?>
