<?php
require_once 'config.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'Método no permitido';
    echo json_encode($response);
    exit;
}

try {
    $username = sanitizeInput($_POST['username'] ?? '');
    $email = sanitizeInput($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $full_name = sanitizeInput($_POST['full_name'] ?? '');
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validaciones
    if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
        throw new Exception('Todos los campos son obligatorios');
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Email inválido');
    }
    
    if (strlen($username) < 3 || strlen($username) > 50) {
        throw new Exception('El nombre de usuario debe tener entre 3 y 50 caracteres');
    }
    
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
        throw new Exception('El nombre de usuario solo puede contener letras, números y guiones bajos');
    }
    
    if (strlen($password) < 6) {
        throw new Exception('La contraseña debe tener al menos 6 caracteres');
    }
    
    if ($password !== $confirm_password) {
        throw new Exception('Las contraseñas no coinciden');
    }
    
    if (strlen($full_name) > 100) {
        throw new Exception('El nombre completo es demasiado largo');
    }
    
    $pdo = getDBConnection();
    
    // Verificar si el username ya existe
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->fetch()) {
        throw new Exception('El nombre de usuario ya está en uso');
    }
    
    // Verificar si el email ya existe
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        throw new Exception('El email ya está registrado');
    }
    
    // Hash de la contraseña
    $password_hash = password_hash($password, PASSWORD_BCRYPT);
    
    // Insertar nuevo usuario
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, full_name) VALUES (?, ?, ?, ?)");
    $stmt->execute([$username, $email, $password_hash, $full_name]);
    
    $user_id = $pdo->lastInsertId();
    
    // Iniciar sesión automáticamente
    $_SESSION['user_id'] = $user_id;
    $_SESSION['username'] = $username;
    
    $response['success'] = true;
    $response['message'] = 'Registro exitoso. ¡Bienvenido a CubaConnect!';
    $response['redirect'] = 'index.php';
    
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
?>
