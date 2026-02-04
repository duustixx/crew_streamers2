<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Crew Streamers</title>
    <link rel="stylesheet" href="css/common.css">
    <link rel="stylesheet" href="css/login.css">
</head>
<body class="login-page">
    <div class="login-container">
        <h1 class="login-title">Crew Streamers</h1>
        <h3 class="login-subtitle">Iniciar Sesión</h3>

        <?php if (isset($error) && $error): ?>
            <div class="alert alert-error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="index.php?controller=login&action=check" class="login-form">
            <input type="text" name="username" placeholder="Usuario" required>
            <button type="submit" class="btn btn-primary">Entrar / Crear Usuario</button>
        </form>
    
        <div class="login-info">
            <p><small>Si no existe se creará automáticamente</small></p>
        </div>
    </div>
</body>
</html>