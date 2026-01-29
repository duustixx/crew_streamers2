<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Crew Streamers</title>
</head>
<body>
    <div class="container">
        <h1>Crew Streamers</h1>
        <h3>Iniciar Sesion</h3>

        <?php if (isset($error)): ?>
            <div class="error">
                <?= htmlspecialchars($error)?>
            </div>
            <?php endif; ?>
        
        <form method="POST" action="index.php?controller=login&action=check">
            <input type="text" name="username" placeholder="Usuario" required>
            <button type="submit">Entrar / Crear Usuario</button>
        </form>
    
    <p><small>Si no existe se creara automaticamente</small></p>
    </div>
    
</body>
</html>