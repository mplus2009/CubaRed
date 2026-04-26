# 🇨🇺 CubaConnect - Red Social para Cubanos

Una plataforma social completa similar a Instagram y Facebook, diseñada específicamente para la comunidad cubana.

## 📋 Características Principales

### Funcionalidades Implementadas

#### 👤 Autenticación
- ✅ Registro de usuarios con validación
- ✅ Inicio de sesión seguro
- ✅ Cierre de sesión
- ✅ Gestión de sesiones PHP
- ✅ Contraseñas encriptadas con bcrypt

#### 📱 Publicaciones
- ✅ Crear publicaciones con texto
- ✅ Subir imágenes (JPEG, PNG, GIF, WebP)
- ✅ Subir videos (MP4, WebM, OGG)
- ✅ Feed de noticias en tiempo real
- ✅ Sistema de likes/reacciones
- ✅ Comentarios en publicaciones
- ✅ Configurar privacidad (Público/Amigos/Privado)
- ✅ Contador de caracteres (5000 máx)

#### 💬 Mensajería
- ✅ Chat privado entre usuarios
- ✅ Conversaciones en tiempo real
- ✅ Envío de multimedia en mensajes
- ✅ Indicador de mensajes leídos
- ✅ Lista de contactos activos

#### 📸 Stories/Estados
- ✅ Publicar stories de 24 horas
- ✅ Stories con imágenes y videos
- ✅ Visualización de vistas
- ✅ Interfaz tipo Instagram

#### 🔔 Notificaciones
- ✅ Notificaciones de likes
- ✅ Notificaciones de comentarios
- ✅ Notificaciones de seguidores
- ✅ Notificaciones de mensajes
- ✅ Sistema de notificaciones en tiempo real

#### 👥 Sistema Social
- ✅ Seguir/dejar de seguir usuarios
- ✅ Lista de seguidores
- ✅ Lista de seguidos
- ✅ Sugerencias de amigos
- ✅ Perfil de usuario personalizable

#### ⚙️ Características Adicionales
- ✅ Diseño responsive (móvil, tablet, desktop)
- ✅ Búsqueda de usuarios y contenido
- ✅ Tendencias/Hashtags populares
- ✅ Marketplace (estructura lista)
- ✅ Grupos (estructura lista)
- ✅ Eventos (estructura lista)
- ✅ Reporte de contenido
- ✅ Panel de administración

## 🚀 Instalación en InfinityFree

### Paso 1: Crear Base de Datos

1. Ingresa al panel de control de InfinityFree
2. Ve a "MySQL Databases"
3. Crea una nueva base de datos
4. Anota los siguientes datos:
   - Host (ej: sql123.infinityfree.com)
   - Nombre de base de datos (ej: epiz_12345678_cubansocial)
   - Usuario (ej: epiz_12345678)
   - Contraseña

### Paso 2: Importar Base de Datos

1. Abre phpMyAdmin desde el panel de InfinityFree
2. Selecciona tu base de datos
3. Ve a la pestaña "Importar"
4. Sube el archivo `database.sql`
5. Ejecuta la importación

### Paso 3: Configurar Archivos

1. Edita el archivo `config.php`:

```php
define('DB_HOST', 'tu_host_mysql');
define('DB_NAME', 'tu_nombre_base_datos');
define('DB_USER', 'tu_usuario');
define('DB_PASS', 'tu_contraseña');
define('SITE_URL', 'https://tunsitio.infinityfreeapp.com');
```

### Paso 4: Subir Archivos

1. Usa un cliente FTP (FileZilla recomendado)
2. Conéctate a tu hosting InfinityFree
3. Sube todos los archivos a la carpeta `htdocs`
4. Asegúrate de que la carpeta `assets/uploads/` tenga permisos de escritura

### Paso 5: Configuración de Permisos

En InfinityFree, los permisos se configuran automáticamente. Si necesitas ajustar:

```
chmod 755 assets/uploads/
chmod 644 *.php
```

## 📁 Estructura del Proyecto

```
cuban-social-network/
├── api/                      # Endpoints API
│   ├── login.php            # Autenticación
│   ├── register.php         # Registro
│   ├── create_post.php      # Crear posts
│   └── get_posts.php        # Obtener feed
├── assets/
│   ├── css/
│   │   └── style.css        # Estilos principales
│   ├── js/
│   │   └── app.js           # JavaScript frontend
│   └── uploads/             # Archivos subidos
├── includes/                # Componentes PHP
├── config.php               # Configuración general
├── database.sql             # Script de base de datos
├── index.php                # Página principal
├── login.php                # Inicio de sesión
├── register.php             # Registro
├── logout.php               # Cerrar sesión
├── messages.php             # Mensajes directos
├── notifications.php        # Notificaciones
├── profile.php              # Perfil de usuario
└── README.md                # Este archivo
```

## 🔧 Tecnologías Utilizadas

### Backend
- **PHP 7.4+** - Lenguaje del servidor
- **MySQL/MariaDB** - Base de datos
- **PDO** - Conexión segura a BD
- **Sessions** - Gestión de usuarios

### Frontend
- **HTML5** - Estructura semántica
- **CSS3** - Estilos modernos con variables CSS
- **JavaScript ES6+** - Interactividad
- **Fetch API** - Peticiones AJAX

## 🎨 Personalización

### Cambiar Colores

Edita `assets/css/style.css`:

```css
:root {
    --primary-color: #00A8E6;      /* Color principal */
    --secondary-color: #FF6B6B;    /* Color secundario */
    --accent-color: #4ECDC4;       /* Color de acento */
}
```

### Cambiar Logo

Busca en los archivos PHP:
```html
<span class="logo-icon">🇨🇺</span>
<span>CubaConnect</span>
```

Reemplaza con tu imagen:
```html
<img src="assets/images/logo.png" alt="CubaConnect" class="logo">
```

## 🔐 Seguridad

- ✅ Contraseñas encriptadas con bcrypt
- ✅ Protección contra SQL Injection (PDO Prepared Statements)
- ✅ Protección contra XSS (htmlspecialchars)
- ✅ Validación de archivos subidos
- ✅ Tokens de sesión seguros
- ✅ HTTPS recomendado

## 📝 Límites del Sistema

- Tamaño máximo de archivo: 50MB
- Longitud máxima de post: 5000 caracteres
- Duración de stories: 24 horas
- Tipos de imagen: JPEG, PNG, GIF, WebP
- Tipos de video: MP4, WebM, OGG

## 🐛 Solución de Problemas

### Error de conexión a la base de datos
- Verifica las credenciales en `config.php`
- Asegúrate de que la base de datos existe
- Comprueba que el usuario tiene permisos

### No se pueden subir archivos
- Verifica permisos de la carpeta `uploads/`
- Revisa el límite de upload en PHP (php.ini)
- Comprueba el espacio disponible en hosting

### Las sesiones no funcionan
- Asegúrate de que `session_start()` está llamado
- Verifica la configuración de cookies del navegador
- Limpia caché y cookies

## 📞 Soporte

Para reportar errores o solicitar características:
- Revisa los logs de error en InfinityFree
- Consulta la documentación de PHP y MySQL
- Prueba en diferentes navegadores

## 📄 Licencia

Este proyecto es de código abierto para uso educativo y personal.

## 🎯 Próximas Características

- [ ] Videollamadas
- [ ] Transmisiones en vivo
- [ ] Modo oscuro
- [ ] Aplicación móvil (React Native)
- [ ] Notificaciones push
- [ ] Historias destacadas
- [ ] IGTV/Reels
- [ ] Analytics para creadores

---

**Hecho con ❤️ para la comunidad cubana**

¡Disfruta conectándote con Cuba y el mundo! 🇨🇺
