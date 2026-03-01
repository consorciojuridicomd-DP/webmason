<?php
/**
 * ============================================
 * CONFIGURACIÓN DE BASE DE DATOS
 * R:. L:. S:. CABALLEROS DE LOS ANDES Nro. 181
 * ============================================
 */

// Configuración de la base de datos
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'logia_caballeros_andes');
define('DB_CHARSET', 'utf8mb4');

// Configuración de la aplicación
define('APP_NAME', 'R:. L:. S:. Caballeros de los Andes Nro. 181');
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
define('APP_URL', $protocol . '://' . $host);
define('TIMEZONE', 'America/Lima');

// Configuración de sesión
define('SESSION_LIFETIME', 3600);
define('HASH_COST', 10);
define('TOKEN_EXPIRY', 3600);

date_default_timezone_set(TIMEZONE);

class Database {
    private static $instance = null;
    private $connection;
    
    private function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            $this->connection = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            die("<div style='background:#000;color:#f4c025;padding:20px;font-family:monospace;'><h2>❌ Error de Conexión</h2><p>" . htmlspecialchars($e->getMessage()) . "</p><p>Importa: database/logia_caballeros_andes.sql</p></div>");
        }
    }
    
    public static function getInstance() {
        if (self::$instance === null) self::$instance = new self();
        return self::$instance;
    }
    
    public function getConnection() { return $this->connection; }
}

function redirect($url) { header("Location: " . $url); exit; }
function isLoggedIn() { return isset($_SESSION['user_id']) && isset($_SESSION['user_email']); }
function requireAuth() { session_start(); if (!isLoggedIn()) redirect(APP_URL . '/auth/login.php'); }
function getCurrentUser() {
    if (!isLoggedIn()) return null;
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("SELECT id, nombre_completo, nombre_masónico, email, grado_masónico, avatar, estado FROM miembros WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}
function generateToken($length = 64) { return bin2hex(random_bytes($length / 2)); }
function hashPassword($password) { return password_hash($password, PASSWORD_BCRYPT, ['cost' => HASH_COST]); }
function verifyPassword($password, $hash) { return password_verify($password, $hash); }
function logActivity($accion, $descripcion = null) {
    if (!isLoggedIn()) return;
    $db = Database::getInstance()->getConnection();
    $stmt = $db->prepare("INSERT INTO actividad_logs (miembro_id, accion, descripcion, ip_address, user_agent) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $accion, $descripcion, $_SERVER['REMOTE_ADDR'] ?? null, $_SERVER['HTTP_USER_AGENT'] ?? null]);
}
function sanitize($data) { return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8'); }
function formatDate($date) {
    $months = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
    $d = new DateTime($date);
    return $d->format('d') . ' ' . $months[$d->format('n') - 1] . ' ' . $d->format('Y');
}
function getGradoColor($grado) {
    $colors = ['Aprendiz' => 'text-blue-400', 'Compañero' => 'text-yellow-400', 'Maestro' => 'text-primary', 'Past Master' => 'text-purple-400'];
    return $colors[$grado] ?? 'text-slate-400';
}
?>
