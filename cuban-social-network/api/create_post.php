<?php
require_once 'config.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit;
}

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response['message'] = 'Método no permitido';
    echo json_encode($response);
    exit;
}

try {
    $content = sanitizeInput($_POST['content'] ?? '');
    $privacy = $_POST['privacy'] ?? 'public';
    $location = sanitizeInput($_POST['location'] ?? '');
    
    $pdo = getDBConnection();
    $user_id = $_SESSION['user_id'];
    
    // Validar contenido
    if (empty($content) && empty($_FILES['media'])) {
        throw new Exception('Debes agregar contenido o un archivo multimedia');
    }
    
    if (strlen($content) > 5000) {
        throw new Exception('El contenido es demasiado largo (máximo 5000 caracteres)');
    }
    
    $media_type = 'none';
    $media_url = null;
    $thumbnail_url = null;
    
    // Procesar archivo multimedia si existe
    if (isset($_FILES['media']) && $_FILES['media']['error'] === UPLOAD_ERR_OK) {
        $file = $_FILES['media'];
        
        if ($file['size'] > MAX_FILE_SIZE) {
            throw new Exception('El archivo es demasiado grande (máximo 50MB)');
        }
        
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime_type = $finfo->file($file['tmp_name']);
        
        $allowed_types = array_merge(ALLOWED_IMAGE_TYPES, ALLOWED_VIDEO_TYPES);
        if (!in_array($mime_type, $allowed_types)) {
            throw new Exception('Tipo de archivo no permitido');
        }
        
        // Determinar tipo de media
        if (in_array($mime_type, ALLOWED_IMAGE_TYPES)) {
            $media_type = 'image';
        } elseif (in_array($mime_type, ALLOWED_VIDEO_TYPES)) {
            $media_type = 'video';
        }
        
        // Generar nombre único para el archivo
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = uniqid() . '_' . time() . '.' . $extension;
        $upload_path = UPLOAD_DIR . $filename;
        
        // Crear directorio si no existe
        if (!is_dir(UPLOAD_DIR)) {
            mkdir(UPLOAD_DIR, 0755, true);
        }
        
        // Mover archivo subido
        if (!move_uploaded_file($file['tmp_name'], $upload_path)) {
            throw new Exception('Error al subir el archivo');
        }
        
        $media_url = SITE_URL . '/assets/uploads/' . $filename;
        
        // Generar thumbnail para videos
        if ($media_type === 'video') {
            $thumbnail_filename = 'thumb_' . $filename . '.jpg';
            $thumbnail_path = UPLOAD_DIR . $thumbnail_filename;
            // Aquí podrías usar FFmpeg para generar thumbnails si está disponible
            // Por ahora usamos una imagen por defecto
            $thumbnail_url = SITE_URL . '/assets/images/video_thumbnail.jpg';
        }
    }
    
    // Insertar post en la base de datos
    $stmt = $pdo->prepare("INSERT INTO posts (user_id, content, media_type, media_url, thumbnail_url, location, privacy) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $content, $media_type, $media_url, $thumbnail_url, $location, $privacy]);
    
    $post_id = $pdo->lastInsertId();
    
    $response['success'] = true;
    $response['message'] = 'Publicación creada exitosamente';
    $response['post_id'] = $post_id;
    
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
?>
