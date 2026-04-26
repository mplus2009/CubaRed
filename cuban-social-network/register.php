<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarse - CubaConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <meta name="description" content="Crea tu cuenta en CubaConnect, la red social de los cubanos">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1>🇨🇺 CubaConnect</h1>
                <p>Únete a la comunidad cubana</p>
            </div>
            
            <div class="alert alert-error"></div>
            
            <form id="registerForm" method="POST">
                <div class="form-group">
                    <label for="full_name">Nombre Completo</label>
                    <input type="text" id="full_name" name="full_name" required 
                           placeholder="Tu nombre completo" autocomplete="name">
                </div>
                
                <div class="form-group">
                    <label for="username">Nombre de Usuario</label>
                    <input type="text" id="username" name="username" required 
                           placeholder="Elige un usuario" autocomplete="username"
                           pattern="[a-zA-Z0-9_]+" minlength="3" maxlength="50">
                    <small style="color: var(--text-secondary);">Solo letras, números y guiones bajos</small>
                </div>
                
                <div class="form-group">
                    <label for="email">Correo Electrónico</label>
                    <input type="email" id="email" name="email" required 
                           placeholder="tu@email.com" autocomplete="email">
                </div>
                
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" required 
                           placeholder="Mínimo 6 caracteres" autocomplete="new-password"
                           minlength="6">
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirmar Contraseña</label>
                    <input type="password" id="confirm_password" name="confirm_password" required 
                           placeholder="Repite tu contraseña" autocomplete="new-password">
                </div>
                
                <button type="submit" class="btn-primary" style="width: 100%;">
                    Crear Cuenta
                </button>
            </form>
            
            <div class="form-footer">
                <p>¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></p>
            </div>
        </div>
    </div>
    
    <script src="assets/js/app.js"></script>
</body>
</html>
