<?php
/**
 * SCRIPT DE INSTALACIÓN - Backend
 * R:. L:. S:. CABALLEROS DE LOS ANDES Nro. 181
 */

header('Content-Type: application/json');

// Configuración
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'logia_caballeros_andes';

$action = $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'connect':
            // Conectar a MySQL sin seleccionar base de datos
            $pdo = new PDO("mysql:host=$db_host;charset=utf8mb4", $db_user, $db_pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            echo json_encode([
                'success' => true,
                'message' => 'Conexión a MySQL establecida correctamente'
            ]);
            break;

        case 'create_db':
            $pdo = new PDO("mysql:host=$db_host;charset=utf8mb4", $db_user, $db_pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Crear base de datos
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            
            echo json_encode([
                'success' => true,
                'message' => "Base de datos '$db_name' creada exitosamente"
            ]);
            break;

        case 'create_tables':
            $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Crear tabla miembros
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS miembros (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    nombre_completo VARCHAR(150) NOT NULL,
                    nombre_masónico VARCHAR(100) NOT NULL,
                    email VARCHAR(150) NOT NULL UNIQUE,
                    password VARCHAR(255) NOT NULL,
                    grado_masónico ENUM('Aprendiz', 'Compañero', 'Maestro', 'Past Master') DEFAULT 'Aprendiz',
                    logia_asignacion VARCHAR(100) DEFAULT 'Caballeros de los Andes Nro. 181',
                    fecha_iniciacion DATE,
                    estado ENUM('Activo', 'Inactivo', 'Suspendido') DEFAULT 'Activo',
                    avatar VARCHAR(255) DEFAULT 'default.png',
                    telefono VARCHAR(20),
                    fecha_nacimiento DATE,
                    ocupacion VARCHAR(100),
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    INDEX idx_email (email),
                    INDEX idx_nombre_masonico (nombre_masónico),
                    INDEX idx_estado (estado)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");

            // Crear tabla password_resets
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS password_resets (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    email VARCHAR(150) NOT NULL,
                    token VARCHAR(255) NOT NULL,
                    expires_at DATETIME NOT NULL,
                    used TINYINT(1) DEFAULT 0,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    INDEX idx_email (email),
                    INDEX idx_token (token)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");

            // Crear tabla actividad_logs
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS actividad_logs (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    miembro_id INT,
                    accion VARCHAR(100) NOT NULL,
                    descripcion TEXT,
                    ip_address VARCHAR(45),
                    user_agent VARCHAR(255),
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    FOREIGN KEY (miembro_id) REFERENCES miembros(id) ON DELETE SET NULL,
                    INDEX idx_miembro (miembro_id),
                    INDEX idx_accion (accion)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");

            // Obtener lista de tablas
            $stmt = $pdo->query("SHOW TABLES");
            $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

            echo json_encode([
                'success' => true,
                'message' => 'Tablas creadas exitosamente',
                'tables' => $tables
            ]);
            break;

        case 'insert_data':
            $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Verificar si ya hay datos
            $stmt = $pdo->query("SELECT COUNT(*) FROM miembros");
            $count = $stmt->fetchColumn();
            
            if ($count > 0) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Ya existen datos en la base de datos',
                    'count' => $count
                ]);
                break;
            }

            // Password hash para 'Admin123!'
            $passwordHash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

            // Insertar miembros de ejemplo
            $stmt = $pdo->prepare("
                INSERT INTO miembros (nombre_completo, nombre_masónico, email, password, grado_masónico, estado, fecha_iniciacion, ocupacion) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");

            $miembros = [
                ['Juan Carlos Mendoza', 'Hiram Abiff', 'admin@logia181.com', $passwordHash, 'Maestro', 'Activo', '2020-01-15', 'Ingeniero'],
                ['Roberto Sánchez Torres', 'Salomón', 'roberto@logia181.com', $passwordHash, 'Compañero', 'Activo', '2021-06-20', 'Arquitecto'],
                ['Miguel Ángel Ruiz', 'Pitágoras', 'miguel@logia181.com', $passwordHash, 'Aprendiz', 'Activo', '2023-03-10', 'Médico'],
                ['Carlos Eduardo Vega', 'Euclides', 'carlos@logia181.com', $passwordHash, 'Maestro', 'Activo', '2019-08-05', 'Abogado'],
                ['Fernando López Castro', 'Newton', 'fernando@logia181.com', $passwordHash, 'Compañero', 'Activo', '2022-01-25', 'Profesor']
            ];

            foreach ($miembros as $miembro) {
                $stmt->execute($miembro);
            }

            echo json_encode([
                'success' => true,
                'message' => 'Datos de ejemplo insertados exitosamente',
                'count' => count($miembros)
            ]);
            break;

        case 'verify':
            $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Verificar tablas
            $stmt = $pdo->query("SHOW TABLES");
            $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            // Verificar miembros
            $stmt = $pdo->query("SELECT COUNT(*) FROM miembros");
            $miembrosCount = $stmt->fetchColumn();
            
            // Verificar que existan las tablas requeridas
            $requiredTables = ['miembros', 'password_resets', 'actividad_logs'];
            $missingTables = array_diff($requiredTables, $tables);
            
            if (empty($missingTables) && $miembrosCount > 0) {
                echo json_encode([
                    'success' => true,
                    'message' => "Instalación verificada. $miembrosCount miembros registrados. Tablas: " . implode(', ', $tables)
                ]);
            } else {
                throw new Exception('Faltan tablas: ' . implode(', ', $missingTables));
            }
            break;

        default:
            echo json_encode([
                'success' => false,
                'message' => 'Acción no válida'
            ]);
    }
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error de base de datos: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error: ' . $e->getMessage()
    ]);
}
?>
