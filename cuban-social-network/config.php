<?php
// Configuración de la base de datos para InfinityFree
// Debes cambiar estos valores con los de tu hosting InfinityFree

define('DB_HOST', 'sql123.infinityfree.com'); // Cambiar por tu host de MySQL
define('DB_NAME', 'epiz_12345678_cubansocial'); // Cambiar por tu nombre de base de datos
define('DB_USER', 'epiz_12345678'); // Cambiar por tu usuario de MySQL
define('DB_PASS', 'tu_password_aqui'); // Cambiar por tu contraseña de MySQL

// Configuración general
define('SITE_NAME', 'CubaConnect');
define('SITE_URL', 'https://tunsitio.infinityfreeapp.com'); // Cambiar por tu URL real

// Configuración de uploads
define('UPLOAD_DIR', __DIR__ . '/assets/uploads/');
define('MAX_FILE_SIZE', 50 * 1024 * 1024); // 50MB máximo para videos
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
define('ALLOWED_VIDEO_TYPES', ['video/mp4', 'video/webm', 'video/ogg']);

// Configuración de sesión
ini_set('session.cookie_httponly', 1);
session_start();

// Función para conectar a la base de datos
function getDBConnection() {
    try {
        $pdo = new PDO(
            "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
        return $pdo;
    } catch (PDOException $e) {
        error_log("Error de conexión: " . $e->getMessage());
        die("Error de conexión a la base de datos. Por favor, configura correctamente config.php");
    }
}

// Función para verificar si el usuario está logueado
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Función para obtener el usuario actual
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT id, username, email, full_name, profile_pic, bio, created_at FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

// Función para sanitizar entradas
function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

// Función para generar tokens seguros
function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}

?>
