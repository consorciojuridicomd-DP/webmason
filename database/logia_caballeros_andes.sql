-- ============================================
-- BASE DE DATOS - R:. L:. S:. CABALLEROS DE LOS ANDES Nro. 181
-- ============================================

CREATE DATABASE IF NOT EXISTS logia_caballeros_andes 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE logia_caballeros_andes;

-- ============================================
-- TABLA DE MIEMBROS
-- ============================================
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLA DE RECUPERACIÓN DE CONTRASEÑA
-- ============================================
CREATE TABLE IF NOT EXISTS password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL,
    token VARCHAR(255) NOT NULL,
    expires_at DATETIME NOT NULL,
    used TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_token (token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLA DE ACTIVIDAD (LOGS)
-- ============================================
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- DATOS DE EJEMPLO
-- ============================================

-- Usuario Administrador (password: Admin123!)
INSERT INTO miembros (nombre_completo, nombre_masónico, email, password, grado_masónico, estado, fecha_iniciacion, ocupacion) VALUES
('Juan Carlos Mendoza', 'Hiram Abiff', 'admin@logia181.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Maestro', 'Activo', '2020-01-15', 'Ingeniero'),
('Roberto Sánchez Torres', 'Salomón', 'roberto@logia181.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Compañero', 'Activo', '2021-06-20', 'Arquitecto'),
('Miguel Ángel Ruiz', 'Pitágoras', 'miguel@logia181.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Aprendiz', 'Activo', '2023-03-10', 'Médico'),
('Carlos Eduardo Vega', 'Euclides', 'carlos@logia181.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Maestro', 'Activo', '2019-08-05', 'Abogado'),
('Fernando López Castro', 'Newton', 'fernando@logia181.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Compañero', 'Activo', '2022-01-25', 'Profesor');

-- ============================================
-- VISTA DE RESUMEN
-- ============================================
CREATE OR REPLACE VIEW vista_resumen_miembros AS
SELECT 
    grado_masónico,
    estado,
    COUNT(*) as total
FROM miembros
GROUP BY grado_masónico, estado;

-- ============================================
-- PROCEDIMIENTO ALMACENADO - ESTADÍSTICAS
-- ============================================
DELIMITER //
CREATE PROCEDURE sp_obtener_estadisticas()
BEGIN
    SELECT 
        (SELECT COUNT(*) FROM miembros WHERE estado = 'Activo') as miembros_activos,
        (SELECT COUNT(*) FROM miembros WHERE grado_masónico = 'Aprendiz') as aprendices,
        (SELECT COUNT(*) FROM miembros WHERE grado_masónico = 'Compañero') as companeros,
        (SELECT COUNT(*) FROM miembros WHERE grado_masónico = 'Maestro') as maestros,
        (SELECT COUNT(*) FROM miembros WHERE MONTH(fecha_iniciacion) = MONTH(CURRENT_DATE())) as iniciaciones_mes;
END//
DELIMITER ;
