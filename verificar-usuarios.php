<?php
/**
 * VERIFICAR Y CREAR USUARIOS - Para pruebas
 * R:. L:. S:. CABALLEROS DE LOS ANDES Nro. 181
 */

require_once 'config/config.php';

echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Verificar Usuarios</title>";
echo "<style>body{background:#000;color:#f4c025;font-family:monospace;padding:20px;} .success{color:#0f0;} .error{color:#f00;} table{width:100%;border-collapse:collapse;} th,td{padding:10px;border:1px solid #333;text-align:left;}</style>";
echo "</head><body>";

echo "<h1>🔐 VERIFICAR USUARIOS EN LA BASE DE DATOS</h1><hr>";

try {
    $db = Database::getInstance()->getConnection();
    
    // Verificar si la tabla existe
    $stmt = $db->query("SHOW TABLES LIKE 'miembros'");
    if (!$stmt->fetch()) {
        echo "<p class='error'>❌ La tabla 'miembros' NO existe. Ejecuta la instalación primero.</p>";
        echo "<p><a href='database/logia_caballeros_andes.sql' style='color:#0f0;'>Ver SQL de instalación</a></p>";
        exit;
    }
    
    echo "<p class='success'>✅ La tabla 'miembros' existe</p>";
    
    // Contar miembros
    $stmt = $db->query("SELECT COUNT(*) FROM miembros");
    $count = $stmt->fetchColumn();
    echo "<p>Total de miembros: <strong>$count</strong></p>";
    
    if ($count == 0) {
        echo "<p class='error'>❌ NO hay usuarios en la base de datos. Creando usuarios de prueba...</p>";
        
        // Crear usuarios
        $passwordHash = password_hash('Admin123!', PASSWORD_BCRYPT, ['cost' => 10]);
        
        $usuarios = [
            ['Juan Carlos Mendoza', 'Hiram Abiff', 'admin@logia181.com', 'Maestro', '2020-01-15', 'Ingeniero'],
            ['Roberto Sánchez', 'Salomón', 'roberto@logia181.com', 'Compañero', '2021-06-20', 'Arquitecto'],
            ['Miguel Ruiz', 'Pitágoras', 'miguel@logia181.com', 'Aprendiz', '2023-03-10', 'Médico'],
            ['Carlos Vega', 'Euclides', 'carlos@logia181.com', 'Maestro', '2019-08-05', 'Abogado'],
            ['Fernando López', 'Newton', 'fernando@logia181.com', 'Compañero', '2022-01-25', 'Profesor'],
            ['Juan Pérez', 'Hiram', 'iniciado@logia181.com', 'Aprendiz', '2024-01-15', 'Arquitecto']
        ];
        
        $stmt = $db->prepare("
            INSERT INTO miembros (nombre_completo, nombre_masónico, email, password, grado_masónico, estado, fecha_iniciacion, ocupacion) 
            VALUES (?, ?, ?, ?, ?, 'Activo', ?, ?)
        ");
        
        foreach ($usuarios as $u) {
            try {
                $stmt->execute([$u[0], $u[1], $u[2], $passwordHash, $u[3], $u[4], $u[5]]);
                echo "<p class='success'>✅ Creado: {$u[2]} ({$u[3]})</p>";
            } catch (Exception $e) {
                echo "<p class='error'>⚠️ {$u[2]} ya existe</p>";
            }
        }
    }
    
    // Mostrar todos los usuarios
    echo "<hr><h2>📋 USUARIOS EN LA BASE DE DATOS:</h2>";
    $stmt = $db->query("SELECT id, nombre_masónico, email, grado_masónico, estado, fecha_iniciacion FROM miembros ORDER BY id");
    $miembros = $stmt->fetchAll();
    
    echo "<table>";
    echo "<tr><th>ID</th><th>Nombre Masónico</th><th>Email</th><th>Grado</th><th>Estado</th><th>Iniciación</th></tr>";
    foreach ($miembros as $m) {
        echo "<tr>";
        echo "<td>{$m['id']}</td>";
        echo "<td>{$m['nombre_masónico']}</td>";
        echo "<td><strong>{$m['email']}</strong></td>";
        echo "<td>{$m['grado_masónico']}</td>";
        echo "<td>{$m['estado']}</td>";
        echo "<td>{$m['fecha_iniciacion']}</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    echo "<hr><h2>🔐 CREDENCIALES PARA LOGIN:</h2>";
    echo "<table>";
    echo "<tr><th>Email</th><th>Contraseña</th><th>Grado</th><th>Redirige a</th></tr>";
    echo "<tr><td><strong>admin@logia181.com</strong></td><td><strong>Admin123!</strong></td><td>Maestro</td><td>Dashboard Admin</td></tr>";
    echo "<tr><td><strong>iniciado@logia181.com</strong></td><td><strong>Iniciado123!</strong></td><td>Aprendiz</td><td>Perfil Iniciado</td></tr>";
    echo "<tr><td>carlos@logia181.com</td><td>Admin123!</td><td>Maestro</td><td>Dashboard Admin</td></tr>";
    echo "<tr><td>roberto@logia181.com</td><td>Admin123!</td><td>Compañero</td><td>Perfil Iniciado</td></tr>";
    echo "<tr><td>miguel@logia181.com</td><td>Admin123!</td><td>Aprendiz</td><td>Perfil Iniciado</td></tr>";
    echo "</table>";
    
    echo "<hr><h3>🧪 PROBAR LOGIN:</h3>";
    
    // Probar login con admin
    echo "<p>Probando login con admin@logia181.com...</p>";
    $stmt = $db->prepare("SELECT * FROM miembros WHERE email = ?");
    $stmt->execute(['admin@logia181.com']);
    $user = $stmt->fetch();
    
    if ($user) {
        echo "<p class='success'>✅ Usuario encontrado</p>";
        
        $testPassword = 'Admin123!';
        if (password_verify($testPassword, $user['password'])) {
            echo "<p class='success'>✅ Contraseña CORRECTA</p>";
        } else {
            echo "<p class='error'>❌ Contraseña INCORRECTA</p>";
            echo "<p>Regenerando hash...</p>";
            $newHash = password_hash($testPassword, PASSWORD_BCRYPT, ['cost' => 10]);
            $stmt = $db->prepare("UPDATE miembros SET password = ? WHERE email = 'admin@logia181.com'");
            $stmt->execute([$newHash]);
            echo "<p class='success'>✅ Hash actualizado</p>";
        }
    } else {
        echo "<p class='error'>❌ Usuario NO encontrado</p>";
    }
    
    echo "<hr><p><a href='auth/login.php' style='color:#0f0;font-size:18px;'>🔐 IR AL LOGIN →</a></p>";
    
} catch (PDOException $e) {
    echo "<p class='error'>❌ Error: " . $e->getMessage() . "</p>";
    echo "<p>Verifica que MySQL esté corriendo en Laragon</p>";
}

echo "</body></html>";
?>
