<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - CubaConnect</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <meta name="description" content="Inicia sesión en CubaConnect, la red social de los cubanos">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1>🇨🇺 CubaConnect</h1>
                <p>Conéctate con Cuba y el mundo</p>
            </div>
            
            <div class="alert alert-error"></div>
            
            <form id="loginForm" method="POST">
                <div class="form-group">
                    <label for="username">Usuario o Email</label>
                    <input type="text" id="username" name="username" required 
                           placeholder="Tu usuario o email" autocomplete="username">
                </div>
                
                <div class="form-group">
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" required 
                           placeholder="Tu contraseña" autocomplete="current-password">
                </div>
                
                <button type="submit" class="btn-primary" style="width: 100%;">
                    Iniciar Sesión
                </button>
            </form>
            
            <div class="form-footer">
                <p>¿No tienes cuenta? <a href="register.php">Regístrate aquí</a></p>
            </div>
        </div>
    </div>
    
    <script src="assets/js/app.js"></script>
</body>
</html>
