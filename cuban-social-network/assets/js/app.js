// JavaScript principal para CubaConnect

document.addEventListener('DOMContentLoaded', function() {
    // Inicializar la aplicación
    initApp();
});

function initApp() {
    // Verificar si estamos en página de autenticación o principal
    const isAuthPage = document.querySelector('.auth-container');
    
    if (isAuthPage) {
        initAuthPages();
    } else {
        initMainApp();
    }
}

function initAuthPages() {
    // Formulario de Login
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', handleLogin);
    }
    
    // Formulario de Registro
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', handleRegister);
    }
}

function initMainApp() {
    // Cargar publicaciones
    loadPosts();
    
    // Formulario de crear publicación
    const createPostForm = document.getElementById('createPostForm');
    if (createPostForm) {
        createPostForm.addEventListener('submit', handleCreatePost);
    }
    
    // Auto-resize del textarea
    const postInput = document.querySelector('.create-post-input');
    if (postInput) {
        postInput.addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = Math.min(this.scrollHeight, 150) + 'px';
        });
    }
    
    // Actualizar contador de caracteres
    if (postInput) {
        postInput.addEventListener('input', function() {
            const counter = document.querySelector('.char-counter');
            if (counter) {
                counter.textContent = `${this.value.length}/5000`;
            }
        });
    }
    
    // Botón de subir archivo
    const mediaInput = document.getElementById('mediaInput');
    if (mediaInput) {
        mediaInput.addEventListener('change', handleMediaSelect);
    }
    
    // Actualizar cada 30 segundos
    setInterval(loadPosts, 30000);
}

// Manejar Login
async function handleLogin(e) {
    e.preventDefault();
    
    const form = e.target;
    const submitBtn = form.querySelector('button[type="submit"]');
    const alertDiv = form.querySelector('.alert');
    
    // UI loading
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner" style="width:20px;height:20px;border-width:2px;"></span>';
    hideAlert(alertDiv);
    
    const formData = new FormData(form);
    
    try {
        const response = await fetch('api/login.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            showAlert(alertDiv, data.message, 'success');
            setTimeout(() => {
                window.location.href = data.redirect || 'index.php';
            }, 1000);
        } else {
            showAlert(alertDiv, data.message, 'error');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Iniciar Sesión';
        }
    } catch (error) {
        showAlert(alertDiv, 'Error de conexión. Intente nuevamente.', 'error');
        submitBtn.disabled = false;
        submitBtn.textContent = 'Iniciar Sesión';
    }
}

// Manejar Registro
async function handleRegister(e) {
    e.preventDefault();
    
    const form = e.target;
    const submitBtn = form.querySelector('button[type="submit"]');
    const alertDiv = form.querySelector('.alert');
    
    // Validar contraseñas
    const password = form.querySelector('input[name="password"]').value;
    const confirmPassword = form.querySelector('input[name="confirm_password"]').value;
    
    if (password !== confirmPassword) {
        showAlert(alertDiv, 'Las contraseñas no coinciden', 'error');
        return;
    }
    
    // UI loading
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner" style="width:20px;height:20px;border-width:2px;"></span>';
    hideAlert(alertDiv);
    
    const formData = new FormData(form);
    
    try {
        const response = await fetch('api/register.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            showAlert(alertDiv, data.message, 'success');
            setTimeout(() => {
                window.location.href = data.redirect || 'index.php';
            }, 1000);
        } else {
            showAlert(alertDiv, data.message, 'error');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Registrarse';
        }
    } catch (error) {
        showAlert(alertDiv, 'Error de conexión. Intente nuevamente.', 'error');
        submitBtn.disabled = false;
        submitBtn.textContent = 'Registrarse';
    }
}

// Cargar Publicaciones
async function loadPosts() {
    const feedContainer = document.getElementById('feedPosts');
    if (!feedContainer) return;
    
    try {
        const response = await fetch('api/get_posts.php');
        const data = await response.json();
        
        if (data.success && data.posts.length > 0) {
            feedContainer.innerHTML = data.posts.map(post => createPostHTML(post)).join('');
            
            // Agregar event listeners a los botones de like
            document.querySelectorAll('.like-btn').forEach(btn => {
                btn.addEventListener('click', handleLike);
            });
            
            // Agregar event listeners a los formularios de comentarios
            document.querySelectorAll('.comment-form').forEach(form => {
                form.addEventListener('submit', handleComment);
            });
        } else if (data.posts.length === 0) {
            feedContainer.innerHTML = `
                <div class="text-center" style="padding: 3rem;">
                    <h3 style="color: var(--text-secondary);">No hay publicaciones aún</h3>
                    <p style="color: var(--text-secondary); margin-top: 0.5rem;">¡Sé el primero en publicar!</p>
                </div>
            `;
        }
    } catch (error) {
        console.error('Error cargando posts:', error);
    }
}

// Crear HTML de un post
function createPostHTML(post) {
    const mediaHTML = post.media_type === 'image' ? 
        `<img src="${post.media_url}" alt="Publicación" loading="lazy">` :
        post.media_type === 'video' ?
        `<video controls preload="metadata">
            <source src="${post.media_url}" type="video/mp4">
            Tu navegador no soporta videos.
        </video>` : '';
    
    return `
        <article class="post-card" data-post-id="${post.id}">
            <div class="post-header">
                <div class="post-author">
                    <img src="assets/uploads/${post.profile_pic}" alt="${post.username}" class="user-avatar">
                    <div class="author-info">
                        <h4>${escapeHTML(post.full_name)}</h4>
                        <span>@${escapeHTML(post.username)} • ${post.time_ago}</span>
                    </div>
                </div>
                <button class="post-menu-btn">⋯</button>
            </div>
            
            <div class="post-content">
                ${post.content ? `<p class="post-text">${escapeHTML(post.content)}</p>` : ''}
                ${mediaHTML ? `<div class="post-media">${mediaHTML}</div>` : ''}
            </div>
            
            <div class="post-stats">
                <span>${post.like_count || 0} me gusta</span>
                <span>${post.comment_count || 0} comentarios</span>
            </div>
            
            <div class="post-actions">
                <button class="action-btn like-btn ${post.user_liked ? 'liked' : ''}" data-post-id="${post.id}">
                    <span>${post.user_liked ? '❤️' : '🤍'}</span>
                    <span>Me gusta</span>
                </button>
                <button class="action-btn" onclick="scrollToComments(${post.id})">
                    <span>💬</span>
                    <span>Comentar</span>
                </button>
                <button class="action-btn">
                    <span>🔗</span>
                    <span>Compartir</span>
                </button>
            </div>
            
            <div class="comments-section" id="comments-${post.id}">
                ${post.recent_comments ? post.recent_comments.map(comment => `
                    <div class="comment">
                        <img src="assets/uploads/${comment.profile_pic}" alt="${comment.username}" class="user-avatar" style="width:32px;height:32px;">
                        <div class="comment-bubble">
                            <div class="comment-author">${escapeHTML(comment.username)}</div>
                            <div class="comment-text">${escapeHTML(comment.content)}</div>
                        </div>
                    </div>
                `).join('') : ''}
                
                <form class="add-comment comment-form" data-post-id="${post.id}">
                    <img src="assets/uploads/default_avatar.png" alt="Tu avatar" class="user-avatar" style="width:32px;height:32px;">
                    <input type="text" placeholder="Escribe un comentario..." name="content" required>
                    <button type="submit" class="btn-primary" style="padding:0.6rem 1rem;">Enviar</button>
                </form>
            </div>
        </article>
    `;
}

// Manejar creación de post
async function handleCreatePost(e) {
    e.preventDefault();
    
    const form = e.target;
    const submitBtn = form.querySelector('button[type="submit"]');
    const contentInput = form.querySelector('.create-post-input');
    const mediaInput = document.getElementById('mediaInput');
    
    if (!contentInput.value.trim() && !mediaInput.files[0]) {
        alert('Debes agregar contenido o un archivo multimedia');
        return;
    }
    
    submitBtn.disabled = true;
    submitBtn.textContent = 'Publicando...';
    
    const formData = new FormData(form);
    
    try {
        const response = await fetch('api/create_post.php', {
            method: 'POST',
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            contentInput.value = '';
            mediaInput.value = '';
            loadPosts();
            showAlert(document.querySelector('.create-post-card .alert'), 'Publicación creada exitosamente', 'success');
        } else {
            showAlert(document.querySelector('.create-post-card .alert'), data.message, 'error');
        }
    } catch (error) {
        showAlert(document.querySelector('.create-post-card .alert'), 'Error al crear la publicación', 'error');
    } finally {
        submitBtn.disabled = false;
        submitBtn.textContent = 'Publicar';
    }
}

// Manejar Like
async function handleLike(e) {
    const btn = e.currentTarget;
    const postId = btn.dataset.postId;
    
    // Optimistic update
    const isLiked = btn.classList.contains('liked');
    btn.classList.toggle('liked');
    btn.querySelector('span:first-child').textContent = isLiked ? '🤍' : '❤️';
    
    // TODO: Implementar API de like
    console.log('Like toggle for post:', postId);
}

// Manejar Comentario
async function handleComment(e) {
    e.preventDefault();
    
    const form = e.target;
    const postId = form.dataset.postId;
    const input = form.querySelector('input');
    const content = input.value.trim();
    
    if (!content) return;
    
    // TODO: Implementar API de comentarios
    console.log('Comment for post:', postId, content);
    input.value = '';
}

// Manejar selección de media
function handleMediaSelect(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('mediaPreview');
    
    if (file && preview) {
        const reader = new FileReader();
        reader.onload = function(e) {
            if (file.type.startsWith('image/')) {
                preview.innerHTML = `<img src="${e.target.result}" style="max-width:100%;max-height:300px;border-radius:8px;">`;
            } else if (file.type.startsWith('video/')) {
                preview.innerHTML = `<video controls style="max-width:100%;max-height:300px;border-radius:8px;"><source src="${e.target.result}"></video>`;
            }
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
}

// Scroll a comentarios
function scrollToComments(postId) {
    const commentsSection = document.getElementById(`comments-${postId}`);
    if (commentsSection) {
        commentsSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
}

// Utilidades
function showAlert(element, message, type) {
    if (element) {
        element.textContent = message;
        element.className = `alert alert-${type}`;
        element.style.display = 'block';
    }
}

function hideAlert(element) {
    if (element) {
        element.style.display = 'none';
    }
}

function escapeHTML(str) {
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

// Service Worker para notificaciones push (opcional)
if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('sw.js').catch(err => {
        console.log('Service Worker no disponible:', err);
    });
}
