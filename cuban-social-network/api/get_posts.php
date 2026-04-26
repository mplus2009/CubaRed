<?php
require_once 'config.php';

header('Content-Type: application/json');

$response = ['success' => false, 'message' => '', 'posts' => []];

try {
    $pdo = getDBConnection();
    
    // Obtener posts con información del usuario
    $sql = "SELECT p.*, u.username, u.full_name, u.profile_pic,
            (SELECT COUNT(*) FROM likes WHERE post_id = p.id) as like_count,
            (SELECT COUNT(*) FROM comments WHERE post_id = p.id) as comment_count,
            (SELECT CASE WHEN user_id = ? THEN 1 ELSE 0 END FROM likes WHERE post_id = p.id AND user_id = ?) as user_liked
            FROM posts p
            JOIN users u ON p.user_id = u.id
            WHERE p.privacy = 'public' OR p.user_id = ?
            ORDER BY p.created_at DESC
            LIMIT 50";
    
    $stmt = $pdo->prepare($sql);
    $user_id = isLoggedIn() ? $_SESSION['user_id'] : null;
    $stmt->execute([$user_id, $user_id, $user_id]);
    
    $posts = $stmt->fetchAll();
    
    foreach ($posts as &$post) {
        // Obtener comentarios recientes
        $comment_stmt = $pdo->prepare("SELECT c.*, u.username, u.profile_pic FROM comments c 
                                       JOIN users u ON c.user_id = u.id 
                                       WHERE c.post_id = ? ORDER BY c.created_at DESC LIMIT 5");
        $comment_stmt->execute([$post['id']]);
        $post['recent_comments'] = $comment_stmt->fetchAll();
        
        // Formatear fecha
        $post['time_ago'] = timeAgo($post['created_at']);
    }
    
    $response['success'] = true;
    $response['posts'] = $posts;
    
} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);

function timeAgo($datetime) {
    $timestamp = strtotime($datetime);
    $diff = time() - $timestamp;
    
    if ($diff < 60) {
        return 'Ahora mismo';
    } elseif ($diff < 3600) {
        $mins = floor($diff / 60);
        return "Hace $mins minuto(s)";
    } elseif ($diff < 86400) {
        $hours = floor($diff / 3600);
        return "Hace $hours hora(s)";
    } elseif ($diff < 604800) {
        $days = floor($diff / 86400);
        return "Hace $days día(s)";
    } else {
        return date('d/m/Y', $timestamp);
    }
}
?>
