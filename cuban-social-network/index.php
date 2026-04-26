<?php
require_once 'config.php';

// Redirigir al login si no está autenticado
if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - CubaConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <meta name="description" content="CubaConnect - La red social de los cubanos">
    <meta name="theme-color" content="#00A8E6">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-content">
            <a href="index.php" class="logo">
                <span class="logo-icon">🇨🇺</span>
                <span>CubaConnect</span>
            </a>
            
            <div class="search-bar">
                <input type="text" placeholder="Buscar en CubaConnect..." id="searchInput">
            </div>
            
            <div class="nav-menu">
                <a href="index.php" class="nav-item active">
                    <span>🏠</span>
                    <span>Inicio</span>
                </a>
                <a href="messages.php" class="nav-item">
                    <span>💬</span>
                    <span>Mensajes</span>
                </a>
                <a href="notifications.php" class="nav-item">
                    <span>🔔</span>
                    <span>Notificaciones</span>
                </a>
                <a href="profile.php?user=<?php echo htmlspecialchars($user['username']); ?>" class="nav-item">
                    <img src="assets/uploads/<?php echo htmlspecialchars($user['profile_pic']); ?>" 
                         alt="<?php echo htmlspecialchars($user['username']); ?>" class="user-avatar">
                </a>
                <a href="logout.php" class="nav-item" title="Cerrar sesión">
                    <span>🚪</span>
                </a>
            </div>
        </div>
    </nav>

    <!-- Contenedor Principal -->
    <div class="main-container">
        <!-- Sidebar Izquierda -->
        <aside class="sidebar left-sidebar">
            <div class="sidebar-card">
                <div class="menu-list">
                    <div class="menu-item">
                        <span class="menu-icon">👤</span>
                        <span><?php echo htmlspecialchars($user['full_name']); ?></span>
                    </div>
                    <div class="menu-item">
                        <span class="menu-icon">👥</span>
                        <span>Amigos</span>
                    </div>
                    <div class="menu-item">
                        <span class="menu-icon">🏛️</span>
                        <span>Grupos</span>
                    </div>
                    <div class="menu-item">
                        <span class="menu-icon">🏪</span>
                        <span>Marketplace</span>
                    </div>
                    <div class="menu-item">
                        <span class="menu-icon">📺</span>
                        <span>Videos</span>
                    </div>
                    <div class="menu-item">
                        <span class="menu-icon">📅</span>
                        <span>Eventos</span>
                    </div>
                    <div class="menu-item">
                        <span class="menu-icon">⚙️</span>
                        <span>Configuración</span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Feed Principal -->
        <main class="feed">
            <!-- Stories -->
            <div class="stories-container">
                <div class="stories-list" id="storiesList">
                    <!-- Story para crear -->
                    <div class="story-item">
                        <div class="story-ring" style="border-color: var(--border-color); position: relative;">
                            <img src="assets/uploads/<?php echo htmlspecialchars($user['profile_pic']); ?>" 
                                 alt="Tu historia">
                            <div style="position: absolute; bottom: 0; right: 0; background: var(--primary-color); 
                                 color: white; border-radius: 50%; width: 24px; height: 24px; 
                                 display: flex; align-items: center; justify-content: center; font-size: 1.2rem;
                                 border: 2px solid white;">+</div>
                        </div>
                        <span>Crear historia</span>
                    </div>
                    <!-- Las stories se cargarán dinámicamente -->
                </div>
            </div>

            <!-- Crear Publicación -->
            <div class="create-post-card">
                <div class="alert"></div>
                <form id="createPostForm" enctype="multipart/form-data">
                    <div class="create-post-header">
                        <img src="assets/uploads/<?php echo htmlspecialchars($user['profile_pic']); ?>" 
                             alt="<?php echo htmlspecialchars($user['username']); ?>" class="user-avatar">
                        <textarea class="create-post-input" name="content" 
                                  placeholder="¿Qué estás pensando, <?php echo htmlspecialchars(explode(' ', $user['full_name'])[0]); ?>?"
                                  maxlength="5000"></textarea>
                    </div>
                    
                    <div id="mediaPreview" class="hidden mb-2"></div>
                    
                    <input type="file" id="mediaInput" name="media" accept="image/*,video/*" hidden>
                    
                    <div class="create-post-actions">
                        <div class="post-media-buttons">
                            <button type="button" class="media-btn" onclick="document.getElementById('mediaInput').click()">
                                📷 Foto/Video
                            </button>
                            <button type="button" class="media-btn">
                                😊 Sentimiento
                            </button>
                            <button type="button" class="media-btn">
                                📍 Ubicación
                            </button>
                        </div>
                        
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <select name="privacy" style="padding: 0.5rem; border-radius: var(--radius); border: 1px solid var(--border-color);">
                                <option value="public">🌍 Público</option>
                                <option value="friends">👥 Amigos</option>
                                <option value="private">🔒 Solo yo</option>
                            </select>
                            <button type="submit" class="btn-primary">Publicar</button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Feed de Posts -->
            <div id="feedPosts">
                <div class="spinner"></div>
            </div>
        </main>

        <!-- Sidebar Derecha -->
        <aside class="sidebar right-sidebar">
            <div class="sidebar-card">
                <h3 class="sidebar-title">Contactos</h3>
                <div class="menu-list" id="contactsList">
                    <!-- Los contactos se cargarán dinámicamente -->
                    <div class="menu-item">
                        <img src="assets/uploads/default_avatar.png" alt="Usuario" class="user-avatar" style="width: 32px; height: 32px;">
                        <span>Cargando contactos...</span>
                    </div>
                </div>
            </div>
            
            <div class="sidebar-card">
                <h3 class="sidebar-title">Tendencias en Cuba 🔥</h3>
                <div style="font-size: 0.9rem;">
                    <div style="padding: 0.5rem 0; border-bottom: 1px solid var(--border-color);">
                        <strong>#LaHabana</strong>
                        <br><small style="color: var(--text-secondary);">12.5K publicaciones</small>
                    </div>
                    <div style="padding: 0.5rem 0; border-bottom: 1px solid var(--border-color);">
                        <strong>#Cuba</strong>
                        <br><small style="color: var(--text-secondary);">8.3K publicaciones</small>
                    </div>
                    <div style="padding: 0.5rem 0;">
                        <strong>#SantiagoDeCuba</strong>
                        <br><small style="color: var(--text-secondary);">5.1K publicaciones</small>
                    </div>
                </div>
            </div>
        </aside>
    </div>

    <script src="assets/js/app.js"></script>
</body>
</html>
